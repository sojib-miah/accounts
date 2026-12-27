<?php

namespace App\Http\Controllers\BackEnd;

use App\Exports\ReceiptListExport;
use App\Http\Controllers\Controller;
use App\Http\Middleware\EnsureOwnsRecord;
use App\Models\Company;
use App\Models\Party;
use App\Models\Product;
use App\Models\Receipt;
use App\Models\ReceiptItem;
use App\Models\SerialNumber;
use App\Models\StockTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class WarehouseController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $search = trim($request->search ?? '');
        $supplierId = $request->party_id;
        $status = $request->status;

        $suppliers = Party::when(
            ! $user->hasRole('Super-Admin'),
            function ($query) use ($user) {
                $query->where('created_by', $user->id);
            }
        )->where('type', 'Supplier')->where('status', 'Active')->orderBy('name')->get();

        $purchaseQuery = Receipt::with([
            'supplier',
            'items.product',
        ])
            ->where('type', 'Purchase-Order')
            ->when(
                ! $user->hasRole('Super-Admin'),
                function ($query) use ($user) {
                    $query->where('created_by', $user->id);
                }
            )
            ->when($request->filled('company_id'), function ($query) use ($request) {
                $query->where('company_id', $request->company_id);
            })
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    // PO No
                    $q->where('po_no', 'like', "%{$search}%")
                        // Supplier
                        ->orWhereHas('supplier', function ($supplierQuery) use ($search) {
                            $supplierQuery->where('name', 'like', "%{$search}%");
                        })
                        // Product information
                        ->orWhereHas('items.product', function ($productQuery) use ($search) {
                            $productQuery
                                ->where('sku', 'like', "%{$search}%")
                                ->orWhere('name', 'like', "%{$search}%")
                                ->orWhere('description', 'like', "%{$search}%");
                        })
                        // Receipt item details
                        ->orWhereHas('items', function ($itemQuery) use ($search) {
                            $itemQuery->where('details', 'like', "%{$search}%");
                        });
                });
            })
            ->when($supplierId, function ($query) use ($supplierId) {
                $query->where('party_id', $supplierId);
            })
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })->latest();
        $pendingCount = (clone $purchaseQuery)->where('status', 'Draft')->count();
        if ($request->filled('export')) {
            $format = strtolower($request->string('export')->value());
            abort_unless(in_array($format, ['xlsx', 'csv'], true), 422);

            return Excel::download(new ReceiptListExport(clone $purchaseQuery), 'warehouse-received-list.'.$format, $format === 'csv' ? \Maatwebsite\Excel\Excel::CSV : null);
        }
        $purchases = $purchaseQuery->paginate(10)->withQueryString();

        $companies = Company::orderBy('name')
            ->when(! $user->hasRole('Super-Admin'), function ($query) use ($user) {
                $query->where(function ($q) use ($user) {
                    $q->where('id', $user->company_id)->orWhere('created_by', $user->id);
                });
            })->get();

        return view(
            'BackEnd.Warehouse.index',
            compact(
                'purchases',
                'suppliers',
                'search',
                'supplierId',
                'status',
                'pendingCount',
                'companies',
            )
        );
    }

    public function show(Receipt $receipt)
    {
        if ($receipt->status == 'Cancelled') {
            return redirect()->route('warehouse.index')->with('error', __('messages.cancelled_warehouse_cannot_be_view'));
        }
        $receipt->load([
            'supplier.customerCompany',
            'items.product',
            'items.serialNumbers',
            'company',
            'branch',
        ]);

        return view('BackEnd.Warehouse.show', compact('receipt'));
    }

    public function updateSerial(Request $request, Receipt $receipt, ReceiptItem $receiptItem)
    {
        DB::beginTransaction();
        try {
            if ($receiptItem->receipt_id != $receipt->id) {
                throw new \Exception('Invalid purchase item.');
            }
            $product = Product::findOrFail($receiptItem->product_id);
            $serialJson = $request->input('serial_json', '[]');
            $serials = json_decode($serialJson, true);
            if (! is_array($serials)) {
                throw new \Exception('Invalid serial data.');
            }
            $serials = collect($serials)->map(function ($serial) {
                return strtoupper(trim((string) $serial));
            })->filter(function ($serial) {
                return $serial !== '';
            })->values()->toArray();
            if (count($serials) !== count(array_unique($serials))) {
                throw new \Exception('Duplicate serial number found.');
            }
            if (count($serials) > 0 && count($serials) != (int) $receiptItem->qty) {
                throw new \Exception(
                    $product->name.' serial quantity does not match Qty. '.'Qty: '.$receiptItem->qty.', Serial: '.count($serials)
                );
            }
            $companyId = $receipt->company_id;
            $ownerId = $receipt->created_by;
            foreach ($serials as $serial) {
                $exists = SerialNumber::ownedBy($companyId, $ownerId)
                    ->where('serial_no', $serial)
                    ->where(function ($query) use ($receiptItem) {
                        $query->whereNull('receipt_item_id')
                            ->orWhere('receipt_item_id', '!=', $receiptItem->id);
                    })->exists();
                if ($exists) {
                    throw new \Exception('Duplicate Serial Number: '.$serial);
                }
            }
            SerialNumber::where('receipt_item_id', $receiptItem->id)->delete();
            foreach ($serials as $serial) {
                SerialNumber::create([
                    'company_id' => $companyId,
                    'branch_id' => $receipt->branch_id ?? auth()->user()->branch_id,
                    'product_id' => $receiptItem->product_id,
                    'receipt_id' => $receipt->id,
                    'receipt_item_id' => $receiptItem->id,
                    'serial_no' => $serial,
                    'status' => $receipt->is_receive ? 'Available' : 'Pending',
                    'receive_date' => $receipt->is_receive ? today() : null,
                    'created_by' => $ownerId,
                    'updated_by' => auth()->id(),
                ]);
            }
            DB::commit();

            return back()->with('success', __('messages.serial_numbers_updated_successfully'));
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function receive(Request $request, Receipt $receipt)
    {
        abort_unless($receipt->type === 'Purchase-Order', 404);
        if ($receipt->status === 'Cancelled') {
            return back()->with('error', __('messages.cancelled_receipt_cannot_be_updated'));
        }
        if ($receipt->is_receive) {
            return back()->with('error', __('messages.this_purchase_has_already_been_received'));
        }
        DB::beginTransaction();
        try {
            $receipt->load([
                'items.product',
                'items.serialNumbers',
            ]);
            foreach ($receipt->items as $item) {
                $product = $item->product;
                $qty = (int) $item->qty;
                $serialCount = $item->serialNumbers->count();
                if ($serialCount === 0) {
                    throw new \Exception('Serial number is required for '.$product->name.'. Please add serial number before receiving.');
                }
                if ($serialCount !== $qty) {
                    throw new \Exception('Serial quantity does not match Qty for '.$product->name.'. '.'Qty: '.$qty.', Serial: '.$serialCount);
                }
                $serials = $item->serialNumbers->pluck('serial_no')
                    ->map(function ($serial) {
                        return strtoupper(
                            trim($serial)
                        );
                    })->filter()->values()->toArray();
                if (count($serials) !== count(array_unique($serials))) {
                    throw new \Exception('Duplicate serial number found for '.$product->name);
                }
            }
            foreach ($receipt->items as $item) {
                $product = $item->product;
                $product->increment('current_stock', $item->qty);
                $product->purchase_price = $item->rate;
                $product->save();
                $product->refresh();
                StockTransaction::create([
                    'company_id' => $receipt->company_id,
                    'branch_id' => $receipt->branch_id,
                    'product_id' => $product->id,
                    'receipt_id' => $receipt->id,
                    'transaction_type' => 'Purchase',
                    'stock_in' => $item->qty,
                    'stock_out' => 0,
                    'balance' => $product->current_stock,
                    'transaction_date' => $receipt->receipt_date,
                    'remarks' => 'Purchase Receive',
                    'created_by' => auth()->id(),
                ]);
                SerialNumber::where('receipt_item_id', $item->id)->update([
                    'status' => 'Available',
                    'receive_date' => today(),
                    'updated_by' => auth()->id(),
                ]);
            }
            $receipt->update([
                'is_receive' => true,
                'received_date' => now()->toDateString(),
                'received_by' => auth()->id(),
                'status' => 'Completed',
            ]);
            DB::commit();

            return redirect()->route('warehouse.index')->with('success', __('messages.goods_received_successfully'));
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', $e->getMessage());
        }
    }

    public function checkSerial(Request $request)
    {
        $request->validate([
            'serial_no' => 'required|string',
            'receipt_item_id' => 'required|exists:receipt_items,id',
        ]);

        $serial = strtoupper(trim($request->serial_no));

        $receipt = ReceiptItem::findOrFail($request->receipt_item_id)->receipt;
        abort_unless($request->user()->hasRole('Super-Admin') || EnsureOwnsRecord::allows($request->user(), $receipt), 403);

        $exists = SerialNumber::ownedBy($receipt->company_id, $receipt->created_by)
            ->whereRaw('UPPER(TRIM(serial_no)) = ?', [$serial])
            ->first();

        // This company does not use the serial yet
        if (! $exists) {
            return response()->json([
                'exists' => false,
                'allowed' => true,
            ]);
        }

        /*
     * Edit page:
     * If this serial already belongs to the same receipt item,
     * allow it.
     */
        if ((int) $exists->receipt_item_id === (int) $request->receipt_item_id) {
            return response()->json([
                'exists' => true,
                'allowed' => true,
                'same_item' => true,
            ]);
        }

        // Serial belongs to another receipt/item
        return response()->json([
            'exists' => true,
            'allowed' => false,
            'same_item' => false,
            'message' => 'This serial number already exists in the system.',
        ]);
    }
}
