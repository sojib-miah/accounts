<?php

namespace App\Http\Controllers\BackEnd;

use App\Exports\ReceiptListExport;
use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Models\AccountTransaction;
use App\Models\Branch;
use App\Models\Company;
use App\Models\CustomerCompany;
use App\Models\Party;
use App\Models\PaymentType;
use App\Models\Product;
use App\Models\Receipt;
use App\Models\ReceiptItem;
use App\Models\ReceiptPayment;
use App\Models\SerialNumber;
use App\Models\StockTransaction;
use App\Support\ReceiptNumberGenerator;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use PackageHelper;

class SalesOrderController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $query = Receipt::with(['party', 'branch', 'creator', 'items', 'items.product', 'customerCompany'])
            ->whereIn('type', ['Sales-Order', 'Income', 'Challan'])
            ->when(! $user->hasRole('Super-Admin'), function ($query) use ($user) {
                $query->where('created_by', $user->id);
            });

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('receipt_no', 'like', "%{$search}%")
                    ->orWhereHas('party', function ($party) use ($search) {
                        $party->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('branch', function ($branch) use ($search) {
                        $branch->where('name', 'like', "%{$search}%");
                    });
            });
        }
        // Payment Status
        if ($request->filled('status')) {
            $query->where('payment_status', $request->status);
        }
        if ($request->filled('company_id')) {
            $query->where('company_id', $request->company_id);
        }
        if ($request->filled('export')) {
            $format = $request->string('export')->lower()->value();
            abort_unless(in_array($format, ['xlsx', 'csv'], true), 422);

            return Excel::download(new ReceiptListExport(clone $query), 'sales-orders.'.$format, $format === 'csv' ? \Maatwebsite\Excel\Excel::CSV : null);
        }

        $perPage = $request->per_page ?? 24;
        $receipts = $query->latest()->paginate($perPage)->withQueryString();
        $companies = Company::orderBy('name')
            ->when(! $user->hasRole('Super-Admin'), function ($query) use ($user) {
                $query->where(function ($q) use ($user) {
                    $q->where('id', $user->company_id)->orWhere('created_by', $user->id);
                });
            })->get();

        return view('BackEnd.SalesOrder.index', compact('receipts', 'companies'));
    }

    public function createIncome()
    {
        $companies = Company::when(! Auth::user()->hasRole('Super-Admin'), function ($q) {
            $q->where('id', Auth::user()->company_id);
        })->get();
        $branches = Branch::when(! Auth::user()->hasRole('Super-Admin'), function ($q) {
            $q->where('created_by', Auth::id())
                ->orWhere('id', Auth::user()->branch_id);
        })->latest()->get();
        $parties = Party::where('type', 'Customer')->where('status', 'Active')->when(! Auth::user()->hasRole('Super-Admin'), function ($query) {
            $query->where('created_by', Auth::id());
        })->get();
        $customerCompanies = CustomerCompany::where('status', 'Customer')->when(! Auth::user()->hasRole('Super-Admin'), function ($query) {
            $query->where('created_by', Auth::id());
        })->get();

        $products = Product::with('category')
            ->where('status', 'Active')
            ->whereHas('receiptItems.receipt', function ($q) {
                $q->where('type', 'Purchase-Order')
                    ->where('is_receive', true);
            })
            ->when(! Auth::user()->hasRole('Super-Admin'), function ($query) {
                $query->where('company_id', Auth::user()->company_id)
                    ->where('created_by', Auth::id());
            })
            ->orderBy('name')
            ->get();

        $oldItems = collect(old('product_id', []))->map(function ($productId, $index) {
            return [
                'product_id' => $productId,
                'qty' => old('qty.'.$index, 1),
                'po_value' => old('po_value.'.$index, 0),
                'vat_percent' => old('vat_percent.'.$index, 0),
                'details' => old('details.'.$index, ''),
                'serials' => json_decode(old('serial_json.'.$index, '[]'), true) ?: [],
            ];
        })->values();

        return view('BackEnd.SalesOrder.income_create', compact('branches', 'parties', 'products', 'companies', 'customerCompanies', 'oldItems'));
    }

    private function generateReceiptNo()
    {
        return app(ReceiptNumberGenerator::class)->next('receipt_no');
    }

    private function generateSONo()
    {
        return app(ReceiptNumberGenerator::class)->next('so_no');
    }

    public function store(Request $request)
    {
        $request->validate([
            'company_id' => 'required|exists:companies,id',
            'branch_id' => 'required|exists:branches,id',
            'customer_company_id' => 'required|exists:customer_companies,id',
            'party_id' => 'required|exists:parties,id',
            'receipt_date' => 'required|date',
            'product_id' => 'required|array|min:1',
            'product_id.*' => 'required|exists:products,id',
            'qty' => 'required|array',
            'qty.*' => 'required|numeric|min:1',
            'po_value' => 'required|array',
            'po_value.*' => 'required|numeric|min:0',
            'vat_percent' => 'required|array',
            'vat_percent.*' => 'required|numeric|min:0|max:100',
            'serial_json' => 'nullable|array',
            'serial_json.*' => 'nullable',
            'details' => 'nullable|array',
            'details.*' => 'nullable|string',
            'discount' => 'nullable|numeric|min:0',
            'status' => ['required', 'in:Draft,Completed'],
        ]);

        // package limit check
        if (! Auth::user()->hasRole('Super-Admin')) {
            $totalCompany = Company::where(function ($q) {
                $q->where('created_by', Auth::id())
                    ->orWhere('id', Auth::user()->company_id);
            })->count();

            if ($message = PackageHelper::checkLimit('sales_order_limit', $totalCompany)) {
                return back()->withInput()->with('error', $message);
            }
        }

        DB::beginTransaction();
        try {
            $user = Auth::user();
            $userId = $user->id;
            $companyId = (int) $request->company_id;
            if (! $user->hasRole('Super-Admin')) {
                if ($companyId != $user->company_id) {
                    throw new \Exception('You are not allowed to create sales for this company.');
                }
            }
            $branch = Branch::where('id', $request->branch_id)->firstOrFail();
            if ($branch->company_id != $companyId) {
                throw new \Exception('Selected branch does not belong to the selected company.');
            }
            $productIds = $request->product_id;
            if (count($productIds) !== count(array_unique($productIds))) {
                throw new \Exception('Duplicate product found in Sales Order.');
            }
            $totalQty = 0;
            $subTotal = 0;
            $totalVatAmount = 0;

            foreach ($productIds as $key => $productId) {
                $product = Product::where('id', $productId)->lockForUpdate()->firstOrFail();

                if (! $user->hasRole('Super-Admin') && $product->company_id != $companyId) {
                    throw new \Exception("Product {$product->name} does not belong to your company.");
                }

                $qty = (float) $request->qty[$key];
                $poValue = (float) $request->po_value[$key];

                if ($qty > (float) $product->current_stock) {
                    throw new \Exception($product->name.' stock is only '.$product->current_stock);
                }

                $totalQty += $qty;
            }
            $discount = (float) ($request->discount ?? 0);
            if ($discount > $subTotal) {
                $discount = $subTotal;
            }
            $afterDiscount = $subTotal - $discount;
            if ($afterDiscount < 0) {
                $afterDiscount = 0;
            }
            $discount = (float) ($request->discount ?? 0);
            if ($discount > $subTotal) {
                $discount = $subTotal;
            }
            $grandTotal = $subTotal + $totalVatAmount - $discount;
            if ($grandTotal < 0) {
                $grandTotal = 0;
            }
            $receipt = Receipt::create([
                'receipt_no' => $this->generateReceiptNo(),
                'so_no' => $this->generateSONo(),
                'type' => 'Sales-Order',
                'company_id' => $companyId,
                'branch_id' => $request->branch_id,
                'customer_company_id' => $request->customer_company_id,
                'party_id' => $request->party_id,
                'receipt_date' => $request->receipt_date,
                'remarks' => $request->remarks,
                'total_qty' => $totalQty,
                'sub_total' => $subTotal,
                'discount' => $discount,
                'vat' => 0,
                'total_amount' => $grandTotal,
                'paid_amount' => 0,
                'due_amount' => $grandTotal,
                'payment_status' => 'Pending',
                'status' => $request->status,
                'created_by' => $userId,
            ]);
            $usedSerials = [];
            foreach ($productIds as $key => $productId) {
                $product = Product::where('id', $productId)->lockForUpdate()->firstOrFail();
                $qty = (float) $request->qty[$key];
                $poValue = (float) $request->po_value[$key];
                $vatPercent = (float) $request->vat_percent[$key];

                $basePrice = $vatPercent > 0
                    ? ($poValue * 100) / (100 + $vatPercent)
                    : $poValue;

                $vatAmount = $poValue - $basePrice;

                $unitPrice = $poValue;
                $amount = $qty * $unitPrice;
                $serialJson = $request->serial_json[$key] ?? '[]';
                $serials = json_decode($serialJson, true);
                if (! is_array($serials)) {
                    $serials = [];
                }
                $serials = collect($serials)
                    ->map(function ($serial) {
                        return strtoupper(trim((string) $serial));
                    })
                    ->filter(function ($serial) {
                        return $serial !== '';
                    })
                    ->values()
                    ->toArray();
                if (count($serials) !== count(array_unique($serials))) {
                    throw new \Exception('Duplicate serial number found for product: '.$product->name);
                }
                foreach ($serials as $serial) {
                    if (in_array($serial, $usedSerials, true)) {
                        throw new \Exception("Serial Number {$serial} has been selected more than once.");
                    }
                    $usedSerials[] = $serial;
                }
                $availableSerialQuery = SerialNumber::where('product_id', $productId)
                    ->where('status', 'Available')
                    ->where(function ($query) use ($companyId) {
                        $query->where('company_id', $companyId)
                            ->orWhereNull('company_id');
                    })
                    ->where(function ($query) use ($request) {
                        $query->where('branch_id', $request->branch_id)
                            ->orWhereNull('branch_id');
                    });
                $availableSerialCount = $availableSerialQuery->count();
                if ($availableSerialCount > 0) {
                    if (count($serials) !== (int) $qty) {
                        throw new \Exception('Please select exactly '.(int) $qty.' serial number(s) for '.$product->name.'. Selected: '.count($serials));
                    }
                    if (count($serials) > $availableSerialCount) {
                        throw new \Exception('Only '.$availableSerialCount.' serial number(s) are available for '.$product->name.'.');
                    }
                } else {
                    throw new \Exception('No available serial number found for '.$product->name.' in the selected branch.');
                }
                $receiptItem = ReceiptItem::create([
                    'receipt_id' => $receipt->id,
                    'product_id' => $productId,
                    'qty' => $qty,

                    'po_value' => $poValue,
                    'vat_percent' => $vatPercent,
                    'base_price' => round($basePrice, 2),
                    'vat_amount' => round($vatAmount, 2),
                    'unit_price' => round($unitPrice, 2),

                    'rate' => round($unitPrice, 2),
                    'cost_price' => (float) $product->purchase_price,
                    'amount' => round($amount, 2),
                    'details' => $request->details[$key] ?? null,
                ]);
                foreach ($serials as $serial) {
                    $serialRecord = SerialNumber::where('product_id', $productId)
                        ->where('serial_no', $serial)
                        ->where('status', 'Available')
                        ->where(function ($query) use ($companyId) {
                            $query->where('company_id', $companyId)
                                ->orWhereNull('company_id');
                        })
                        ->where(function ($query) use ($request) {
                            $query->where('branch_id', $request->branch_id)
                                ->orWhereNull('branch_id');
                        })
                        ->lockForUpdate()
                        ->first();
                    if (! $serialRecord) {
                        throw new \Exception("Serial Number {$serial} ".'is no longer available.');
                    }
                    $serialRecord->update([
                        'company_id' => $companyId,
                        'branch_id' => $request->branch_id,
                        'status' => 'Sold',
                        'sale_date' => today(),
                        'receipt_id' => $receipt->id,
                        'receipt_item_id' => $receiptItem->id,
                        'updated_by' => $userId,
                    ]);
                }
                if ($qty > (float) $product->current_stock) {
                    throw new \Exception($product->name.' stock is only '.$product->current_stock);
                }
                $product->decrement('current_stock', $qty);
                $product->refresh();
                StockTransaction::create([
                    'company_id' => $receipt->company_id,
                    'branch_id' => $receipt->branch_id,
                    'product_id' => $product->id,
                    'receipt_id' => $receipt->id,
                    'transaction_type' => 'Sale',
                    'stock_in' => 0,
                    'stock_out' => $qty,
                    'balance' => $product->current_stock,
                    'transaction_date' => $receipt->receipt_date,
                    'remarks' => 'Sales Order',
                    'created_by' => $userId,
                ]);
            }
            DB::commit();

            if ($request->status === 'Draft') {
                return redirect()->route('sales.order.index')->with('success', __('messages.sales_order_saved_as_draft_successfully'));
            }

            return redirect()->route('sales.order.show', $receipt)->with('success', __('messages.sales_order_created_successfully'));
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function old_store(Request $request)
    {
        $request->validate([
            'company_id' => 'required|exists:companies,id',
            'branch_id' => 'required|exists:branches,id',
            'customer_company_id' => 'required|exists:customer_companies,id',
            'party_id' => 'required|exists:parties,id',
            'receipt_date' => 'required|date',
            'product_id' => 'required|array|min:1',
            'product_id.*' => 'required|exists:products,id',
            'qty' => 'required|array',
            'qty.*' => 'required|numeric|min:1',
            'rate' => 'required|array',
            'rate.*' => 'required|numeric|min:0',
            'serial_json' => 'nullable|array',
            'serial_json.*' => 'nullable',
            'details' => 'nullable|array',
            'details.*' => 'nullable|string',
            'discount' => 'nullable|numeric|min:0',
            'vat' => 'nullable|numeric|min:0',
            'status' => ['required', 'in:Draft,Completed'],
        ]);

        // package limit check
        if (! Auth::user()->hasRole('Super-Admin')) {
            $totalCompany = Company::where(function ($q) {
                $q->where('created_by', Auth::id())
                    ->orWhere('id', Auth::user()->company_id);
            })->count();

            if ($message = PackageHelper::checkLimit('sales_order_limit', $totalCompany)) {
                return back()->withInput()->with('error', $message);
            }
        }

        DB::beginTransaction();
        try {
            $user = Auth::user();
            $userId = $user->id;
            $companyId = (int) $request->company_id;
            if (! $user->hasRole('Super-Admin')) {
                if ($companyId != $user->company_id) {
                    throw new \Exception('You are not allowed to create sales for this company.');
                }
            }
            $branch = Branch::where('id', $request->branch_id)->firstOrFail();
            if ($branch->company_id != $companyId) {
                throw new \Exception('Selected branch does not belong to the selected company.');
            }
            $productIds = $request->product_id;
            if (count($productIds) !== count(array_unique($productIds))) {
                throw new \Exception('Duplicate product found in Sales Order.');
            }
            $totalQty = 0;
            $subTotal = 0;
            foreach ($productIds as $key => $productId) {
                $product = Product::where('id', $productId)->lockForUpdate()->firstOrFail();
                if (! $user->hasRole('Super-Admin') && $product->company_id != $companyId) {
                    throw new \Exception("Product {$product->name} does not belong to your company.");
                }
                $qty = (float) $request->qty[$key];
                $rate = (float) $request->rate[$key];
                if ($qty > (float) $product->current_stock) {
                    throw new \Exception($product->name.' stock is only '.$product->current_stock);
                }
                $totalQty += $qty;
                $subTotal += ($qty * $rate);
            }
            $discount = (float) ($request->discount ?? 0);
            if ($discount > $subTotal) {
                $discount = $subTotal;
            }
            $vatPercent = (float) ($request->vat ?? 0);
            $afterDiscount = $subTotal - $discount;
            if ($afterDiscount < 0) {
                $afterDiscount = 0;
            }
            $vatAmount = ($afterDiscount * $vatPercent) / 100;
            $grandTotal = $afterDiscount + $vatAmount;
            $receipt = Receipt::create([
                'receipt_no' => $this->generateReceiptNo(),
                'so_no' => $this->generateSONo(),
                'type' => 'Sales-Order',
                'company_id' => $companyId,
                'branch_id' => $request->branch_id,
                'customer_company_id' => $request->customer_company_id,
                'party_id' => $request->party_id,
                'receipt_date' => $request->receipt_date,
                'remarks' => $request->remarks,
                'total_qty' => $totalQty,
                'sub_total' => $subTotal,
                'discount' => $discount,
                'vat' => $vatPercent,
                'total_amount' => $grandTotal,
                'paid_amount' => 0,
                'due_amount' => $grandTotal,
                'payment_status' => 'Pending',
                'status' => $request->status,
                'created_by' => $userId,
            ]);
            $usedSerials = [];
            foreach ($productIds as $key => $productId) {
                $product = Product::where('id', $productId)->lockForUpdate()->firstOrFail();
                $qty = (float) $request->qty[$key];
                $rate = (float) $request->rate[$key];
                $amount = $qty * $rate;
                $serialJson = $request->serial_json[$key] ?? '[]';
                $serials = json_decode($serialJson, true);
                if (! is_array($serials)) {
                    $serials = [];
                }
                $serials = collect($serials)
                    ->map(function ($serial) {
                        return strtoupper(trim((string) $serial));
                    })
                    ->filter(function ($serial) {
                        return $serial !== '';
                    })
                    ->values()
                    ->toArray();
                if (count($serials) !== count(array_unique($serials))) {
                    throw new \Exception('Duplicate serial number found for product: '.$product->name);
                }
                foreach ($serials as $serial) {
                    if (in_array($serial, $usedSerials, true)) {
                        throw new \Exception("Serial Number {$serial} has been selected more than once.");
                    }
                    $usedSerials[] = $serial;
                }
                $availableSerialQuery = SerialNumber::where('product_id', $productId)
                    ->where('status', 'Available')
                    ->where(function ($query) use ($companyId) {
                        $query->where('company_id', $companyId)
                            ->orWhereNull('company_id');
                    })
                    ->where(function ($query) use ($request) {
                        $query->where('branch_id', $request->branch_id)
                            ->orWhereNull('branch_id');
                    });
                $availableSerialCount = $availableSerialQuery->count();
                if ($availableSerialCount > 0) {
                    if (count($serials) !== (int) $qty) {
                        throw new \Exception('Please select exactly '.(int) $qty.' serial number(s) for '.$product->name.'. Selected: '.count($serials));
                    }
                    if (count($serials) > $availableSerialCount) {
                        throw new \Exception('Only '.$availableSerialCount.' serial number(s) are available for '.$product->name.'.');
                    }
                } else {
                    throw new \Exception('No available serial number found for '.$product->name.' in the selected branch.');
                }
                $receiptItem = ReceiptItem::create([
                    'receipt_id' => $receipt->id,
                    'product_id' => $productId,
                    'qty' => $qty,
                    'rate' => $rate,
                    'cost_price' => (float) $product->purchase_price,
                    'amount' => $amount,
                    'details' => $request->details[$key] ?? null,
                ]);
                foreach ($serials as $serial) {
                    $serialRecord = SerialNumber::where('product_id', $productId)
                        ->where('serial_no', $serial)
                        ->where('status', 'Available')
                        ->where(function ($query) use ($companyId) {
                            $query->where('company_id', $companyId)
                                ->orWhereNull('company_id');
                        })
                        ->where(function ($query) use ($request) {
                            $query->where('branch_id', $request->branch_id)
                                ->orWhereNull('branch_id');
                        })
                        ->lockForUpdate()
                        ->first();
                    if (! $serialRecord) {
                        throw new \Exception("Serial Number {$serial} ".'is no longer available.');
                    }
                    $serialRecord->update([
                        'company_id' => $companyId,
                        'branch_id' => $request->branch_id,
                        'status' => 'Sold',
                        'sale_date' => today(),
                        'receipt_id' => $receipt->id,
                        'receipt_item_id' => $receiptItem->id,
                        'updated_by' => $userId,
                    ]);
                }
                if ($qty > (float) $product->current_stock) {
                    throw new \Exception($product->name.' stock is only '.$product->current_stock);
                }
                $product->decrement('current_stock', $qty);
                $product->refresh();
                StockTransaction::create([
                    'company_id' => $receipt->company_id,
                    'branch_id' => $receipt->branch_id,
                    'product_id' => $product->id,
                    'receipt_id' => $receipt->id,
                    'transaction_type' => 'Sale',
                    'stock_in' => 0,
                    'stock_out' => $qty,
                    'balance' => $product->current_stock,
                    'transaction_date' => $receipt->receipt_date,
                    'remarks' => 'Sales Order',
                    'created_by' => $userId,
                ]);
            }
            DB::commit();

            if ($request->status === 'Draft') {
                return redirect()->route('sales.order.index')->with('success', __('messages.sales_order_saved_as_draft_successfully'));
            }

            return redirect()->route('sales.order.show', $receipt)->with('success', __('messages.sales_order_created_successfully'));
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show(Receipt $receipt)
    {
        $user = Auth::user();
        $receipt->load([
            'company',
            'branch',
            'customerCompany',
            'party',
            'creator',
            'items.product.category',
            'items.product.brand',
            'payments.account',
            'payments.paymentType',
            'payments.user',
        ]);
        $totalQty = (float) ($receipt->total_qty ?? $receipt->items->sum('qty'));
        $paymentTypes = PaymentType::where('status', 'Active')
            ->when(
                ! $user->hasRole('Super-Admin'),
                function ($query) use ($user) {
                    $query->where('created_by', $user->id);
                }
            )
            ->orderBy('name')
            ->get();
        $accounts = Account::where('status', 'Active')
            ->when(! Auth::user()->hasRole('Super-Admin'), function ($query) {
                $query->where('company_id', Auth::user()->company_id)
                    ->where('branch_id', Auth::user()->branch_id);
            })
            ->orderBy('account_name')
            ->get();

        return view('BackEnd.SalesOrder.show', compact('receipt', 'paymentTypes', 'accounts', 'totalQty'));
    }

    public function edit(Receipt $receipt)
    {
        $receipt->load([
            'branch',
            'party',
            'creator',
            'items.category',
            'items.accountHead',
            'items.serialNumbers',
        ]);
        $companies = Company::when(! Auth::user()->hasRole('Super-Admin'), function ($q) {
            $q->where('id', Auth::user()->company_id);
        })->get();
        $branches = Branch::when(! Auth::user()->hasRole('Super-Admin'), function ($q) {
            $q->where('created_by', Auth::id())
                ->orWhere('id', Auth::user()->branch_id);
        })->latest()->get();
        $parties = Party::where('type', 'Customer')->where('status', 'Active')->when(! Auth::user()->hasRole('Super-Admin'), function ($query) {
            $query->where('created_by', Auth::id());
        })->get();
        $customerCompanies = CustomerCompany::where('status', 'Customer')
            ->when(
                ! Auth::user()->hasRole('Super-Admin'),
                function ($query) use ($receipt) {

                    $query->where(function ($q) use ($receipt) {

                        $q->where('created_by', Auth::id())
                            ->orWhere('id', $receipt->customer_company_id);
                    });
                }
            )
            ->get();

        $products = Product::with('category')
            ->where('status', 'Active')
            ->whereHas('receiptItems.receipt', function ($q) {
                $q->where('type', 'Purchase-Order')
                    ->where('is_receive', true);
            })
            ->when(! Auth::user()->hasRole('Super-Admin'), function ($query) {
                $query->where('company_id', Auth::user()->company_id)
                    ->where('created_by', Auth::id());
            })
            ->orderBy('name')
            ->get();
        $receiptItems = $receipt->items->map(function ($item) {
            return [
                'category_id' => $item->category_id,
                'account_head_id' => $item->account_head_id,
                'qty' => $item->qty,
                'rate' => $item->rate,
                'amount' => $item->amount,
                'details' => $item->details,
            ];
        });

        // $oldItems = $receipt->items->map(function ($item) {
        //     return [
        //         'product_id' => $item->product_id,
        //         'stock' => $item->product->current_stock + $item->qty,
        //         'qty' => $item->qty,
        //         'rate' => $item->rate,
        //         'details' => $item->details,
        //         'serials' => $item->serialNumbers->pluck('serial_no')->values()->toArray(),
        //     ];
        // })->values();
        $oldItems = collect(old('product_id', []))->map(function ($productId, $index) {
            $serialInput = old('serial_json.'.$index, '[]');

            return [
                'product_id' => $productId,
                'qty' => old('qty.'.$index, 1),
                'stock' => (float) (Product::find($productId)?->current_stock ?? 0) + (float) old('qty.'.$index, 1),
                'po_value' => old('po_value.'.$index, 0),
                'vat_percent' => old('vat_percent.'.$index, 0),
                'details' => old('details.'.$index, ''),
                'serials' => is_array($serialInput) ? $serialInput : (json_decode((string) $serialInput, true) ?: []),
            ];
        });

        if ($oldItems->isEmpty()) {
            $oldItems = $receipt->items->map(function ($item) {
                return [
                    'product_id' => $item->product_id,
                    'stock' => (float) $item->product->current_stock + (float) $item->qty,
                    'qty' => (float) $item->qty,

                    // Item-wise VAT fields
                    'po_value' => (float) ($item->po_value ?? $item->rate ?? 0),
                    'vat_percent' => (float) ($item->vat_percent ?? 0),

                    'details' => $item->details,
                    'serials' => $item->serialNumbers->pluck('serial_no')->values()->toArray(),
                ];
            })->values();
        }

        return view('BackEnd.SalesOrder.edit', compact('receipt', 'branches', 'parties', 'products', 'receiptItems', 'companies', 'oldItems', 'customerCompanies'));
    }

    public function update(Request $request, Receipt $receipt)
    {
        $request->validate([
            'company_id' => 'nullable|exists:companies,id',
            'branch_id' => 'required|exists:branches,id',
            'customer_company_id' => 'required|exists:customer_companies,id',
            'party_id' => 'required|exists:parties,id',
            'receipt_date' => 'required|date',

            'product_id' => 'required|array|min:1',
            'product_id.*' => 'required|exists:products,id',

            'qty' => 'required|array',
            'qty.*' => 'required|numeric|min:1',

            'po_value' => 'required|array',
            'po_value.*' => 'required|numeric|min:0',

            'vat_percent' => 'required|array',
            'vat_percent.*' => 'required|numeric|min:0|max:100',

            'serial_json' => 'nullable|array',
            'serial_json.*' => 'nullable',

            'details' => 'nullable|array',
            'details.*' => 'nullable|string',

            'discount' => 'nullable|numeric|min:0',

            'status' => ['required', 'in:Draft,Completed'],
        ]);
        if ($receipt->status === 'Cancelled') {
            return back()->withInput()->with('error', __('messages.cancelled_sales_order_cannot_be_updated'));
        }
        DB::beginTransaction();
        try {
            $user = auth()->user();
            $userId = $user->id;
            $companyId = $receipt->company_id;
            if ($request->filled('company_id')) {
                $companyId = (int) $request->company_id;
            }
            if (! $user->hasRole('Super-Admin')) {
                if ($companyId != $user->company_id) {
                    throw new \Exception(
                        'You are not allowed to update this Sales Order.'
                    );
                }
            }
            $branch = Branch::findOrFail($request->branch_id);
            if ($branch->company_id != $companyId) {
                throw new \Exception(
                    'Selected branch does not belong to the selected company.'
                );
            }
            $productIds = $request->product_id;
            if (count($productIds) !== count(array_unique($productIds))) {
                throw new \Exception(
                    'Duplicate product found in Sales Order.'
                );
            }
            foreach ($receipt->items as $oldItem) {
                Product::where('id', $oldItem->product_id)->increment('current_stock', $oldItem->qty);
            }

            SerialNumber::where('receipt_id', $receipt->id)
                ->update([
                    'status' => 'Available',
                    'sale_date' => null,
                    'receipt_id' => null,
                    'receipt_item_id' => null,
                    'updated_by' => $userId,
                ]);
            StockTransaction::where('receipt_id', $receipt->id)->delete();
            $receipt->items()->delete();
            $totalQty = 0;
            $subTotal = 0;
            $totalVatAmount = 0;

            foreach ($productIds as $key => $productId) {

                $product = Product::where('id', $productId)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (! $user->hasRole('Super-Admin') && $product->company_id != $companyId) {
                    throw new \Exception(
                        "Product {$product->name} does not belong to your company."
                    );
                }

                $qty = (float) $request->qty[$key];
                $poValue = (float) $request->po_value[$key];
                $vatPercent = (float) $request->vat_percent[$key];

                if ($qty > (float) $product->current_stock) {
                    throw new \Exception(
                        $product->name.' available stock is only '.$product->current_stock
                    );
                }

                // PO Value is VAT-inclusive
                $basePrice = $vatPercent > 0
                    ? ($poValue * 100) / (100 + $vatPercent)
                    : $poValue;

                $vatAmount = $poValue - $basePrice;

                $totalQty += $qty;
                $subTotal += ($basePrice * $qty);
                $totalVatAmount += ($vatAmount * $qty);
            }

            // Discount
            $discount = (float) ($request->discount ?? 0);

            if ($discount > $subTotal) {
                $discount = $subTotal;
            }

            // VAT is already included in each item's PO Value
            $grandTotal = ($subTotal + $totalVatAmount) - $discount;

            if ($grandTotal < 0) {
                $grandTotal = 0;
            }

            // Payment calculation
            $paidAmount = (float) ($receipt->paid_amount ?? 0);

            $dueAmount = $grandTotal - $paidAmount;

            if ($dueAmount < 0) {
                $dueAmount = 0;
            }

            if ($paidAmount <= 0) {
                $paymentStatus = 'Pending';
            } elseif ($paidAmount >= $grandTotal) {
                $paymentStatus = 'Paid';
            } else {
                $paymentStatus = 'Partial';
            }

            $receipt->update([
                'company_id' => $companyId,
                'branch_id' => $request->branch_id,
                'customer_company_id' => $request->customer_company_id,
                'party_id' => $request->party_id,
                'receipt_date' => $request->receipt_date,
                'remarks' => $request->remarks,
                'total_qty' => $totalQty,
                'sub_total' => $subTotal,
                'discount' => $discount,
                'vat' => 0,
                'total_amount' => $grandTotal,
                'paid_amount' => $paidAmount,
                'due_amount' => $dueAmount,
                'payment_status' => $paymentStatus,
                'status' => $request->status,
                'updated_by' => $userId,
            ]);
            $usedSerials = [];
            foreach ($productIds as $key => $productId) {
                $product = Product::where('id', $productId)->lockForUpdate()->firstOrFail();
                $qty = (float) $request->qty[$key];
                $poValue = (float) $request->po_value[$key];
                $vatPercent = (float) $request->vat_percent[$key];

                $basePrice = $vatPercent > 0
                    ? ($poValue * 100) / (100 + $vatPercent)
                    : $poValue;

                $vatAmount = $poValue - $basePrice;

                $unitPrice = $poValue;
                $amount = $qty * $unitPrice;
                $serialJson = $request->serial_json[$key] ?? '[]';
                $serials = json_decode($serialJson, true);
                if (! is_array($serials)) {
                    $serials = [];
                }
                $serials = collect($serials)
                    ->map(function ($serial) {
                        return strtoupper(trim((string) $serial));
                    })
                    ->filter(function ($serial) {
                        return $serial !== '';
                    })->values()->toArray();
                if (count($serials) !== count(array_unique($serials))) {
                    throw new \Exception(
                        'Duplicate serial number found for product: '.$product->name
                    );
                }
                foreach ($serials as $serial) {
                    if (in_array($serial, $usedSerials, true)) {
                        throw new \Exception(
                            "Serial Number {$serial} has been selected more than once."
                        );
                    }
                    $usedSerials[] = $serial;
                }
                $availableSerialQuery = SerialNumber::where('product_id', $productId)->where('status', 'Available')
                    ->where(function ($query) use ($companyId) {
                        $query->where('company_id', $companyId)->orWhereNull('company_id');
                    })
                    ->where(function ($query) use ($request) {
                        $query->where('branch_id', $request->branch_id)->orWhereNull('branch_id');
                    });
                $availableSerialCount = $availableSerialQuery->count();
                if ($availableSerialCount > 0) {
                    if (count($serials) != (int) $qty) {
                        throw new \Exception(
                            'Please select exactly '.(int) $qty.' serial number(s) for '.$product->name.'. Selected: '.count($serials)
                        );
                    }
                    if (count($serials) > $availableSerialCount) {
                        throw new \Exception(
                            'Only '.$availableSerialCount.' serial number(s) are available for '.$product->name.'.'
                        );
                    }
                } else {
                    throw new \Exception(
                        'No available serial number found for '.$product->name.' in the selected branch.'
                    );
                }
                $receiptItem = ReceiptItem::create([
                    'receipt_id' => $receipt->id,
                    'product_id' => $productId,
                    'qty' => $qty,

                    'po_value' => round($poValue, 2),
                    'vat_percent' => round($vatPercent, 2),
                    'base_price' => round($basePrice, 2),
                    'vat_amount' => round($vatAmount, 2),
                    'unit_price' => round($unitPrice, 2),

                    // Keep rate for existing reports and compatibility
                    'rate' => round($unitPrice, 2),

                    'cost_price' => (float) $product->purchase_price,
                    'amount' => round($amount, 2),
                    'details' => $request->details[$key] ?? null,
                ]);
                foreach ($serials as $serial) {
                    $serialRecord = SerialNumber::where('product_id', $productId)->where('serial_no', $serial)->where('status', 'Available')
                        ->where(function ($query) use ($companyId) {
                            $query->where('company_id', $companyId)->orWhereNull('company_id');
                        })
                        ->where(function ($query) use ($request) {
                            $query->where('branch_id', $request->branch_id)->orWhereNull('branch_id');
                        })->lockForUpdate()->first();
                    if (! $serialRecord) {
                        throw new \Exception(
                            "Serial Number {$serial} is no longer available."
                        );
                    }
                    $serialRecord->update([
                        'company_id' => $companyId,
                        'branch_id' => $request->branch_id,
                        'status' => 'Sold',
                        'sale_date' => today(),
                        'receipt_id' => $receipt->id,
                        'receipt_item_id' => $receiptItem->id,
                        'updated_by' => $userId,
                    ]);
                }
                if ($qty > (float) $product->current_stock) {
                    throw new \Exception(
                        $product->name.' available stock is only '.$product->current_stock
                    );
                }
                $product->decrement('current_stock', $qty);
                $product->refresh();
                StockTransaction::create([
                    'company_id' => $companyId,
                    'branch_id' => $request->branch_id,
                    'product_id' => $product->id,
                    'receipt_id' => $receipt->id,
                    'transaction_type' => 'Sale',
                    'stock_in' => 0,
                    'stock_out' => $qty,
                    'balance' => $product->current_stock,
                    'transaction_date' => $request->receipt_date,
                    'remarks' => 'Sales Order Update',
                    'created_by' => $userId,
                ]);
            }
            DB::commit();

            if ($request->status === 'Draft') {
                return redirect()->route('sales.order.index')->with('success', __('messages.sales_order_saved_as_draft_successfully'));
            }

            return redirect()->route('sales.order.show', $receipt)->with('success', __('messages.sales_order_updated_successfully'));
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function old_update(Request $request, Receipt $receipt)
    {
        $request->validate([
            'company_id' => 'nullable|exists:companies,id',
            'branch_id' => 'required|exists:branches,id',
            'customer_company_id' => 'required|exists:customer_companies,id',
            'party_id' => 'required|exists:parties,id',
            'receipt_date' => 'required|date',
            'product_id' => 'required|array|min:1',
            'product_id.*' => 'required|exists:products,id',
            'qty' => 'required|array',
            'qty.*' => 'required|numeric|min:1',
            'rate' => 'required|array',
            'rate.*' => 'required|numeric|min:0',
            'serial_json' => 'nullable|array',
            'serial_json.*' => 'nullable',
            'details' => 'nullable|array',
            'details.*' => 'nullable|string',
            'discount' => 'nullable|numeric|min:0',
            'vat' => 'nullable|numeric|min:0',
            'status' => ['required', 'in:Draft,Completed'],
        ]);
        if ($receipt->status === 'Cancelled') {
            return back()->withInput()->with('error', __('messages.cancelled_sales_order_cannot_be_updated'));
        }
        DB::beginTransaction();
        try {
            $user = auth()->user();
            $userId = $user->id;
            $companyId = $receipt->company_id;
            if ($request->filled('company_id')) {
                $companyId = (int) $request->company_id;
            }
            if (! $user->hasRole('Super-Admin')) {
                if ($companyId != $user->company_id) {
                    throw new \Exception(
                        'You are not allowed to update this Sales Order.'
                    );
                }
            }
            $branch = Branch::findOrFail($request->branch_id);
            if ($branch->company_id != $companyId) {
                throw new \Exception(
                    'Selected branch does not belong to the selected company.'
                );
            }
            $productIds = $request->product_id;
            if (count($productIds) !== count(array_unique($productIds))) {
                throw new \Exception(
                    'Duplicate product found in Sales Order.'
                );
            }
            foreach ($receipt->items as $oldItem) {
                Product::where('id', $oldItem->product_id)->increment('current_stock', $oldItem->qty);
            }

            SerialNumber::where('receipt_id', $receipt->id)
                ->update([
                    'status' => 'Available',
                    'sale_date' => null,
                    'receipt_id' => null,
                    'receipt_item_id' => null,
                    'updated_by' => $userId,
                ]);
            StockTransaction::where('receipt_id', $receipt->id)->delete();
            $receipt->items()->delete();
            $totalQty = 0;
            $subTotal = 0;
            foreach ($productIds as $key => $productId) {
                $product = Product::where('id', $productId)->lockForUpdate()->firstOrFail();
                if (! $user->hasRole('Super-Admin') && $product->company_id != $companyId) {
                    throw new \Exception(
                        "Product {$product->name} does not belong to your company."
                    );
                }
                $qty = (float) $request->qty[$key];
                $rate = (float) $request->rate[$key];
                if ($qty > (float) $product->current_stock) {
                    throw new \Exception(
                        $product->name.' available stock is only '.$product->current_stock
                    );
                }
                $totalQty += $qty;
                $subTotal += ($qty * $rate);
            }
            $discount = (float) ($request->discount ?? 0);
            if ($discount > $subTotal) {
                $discount = $subTotal;
            }
            $vatPercent = (float) ($request->vat ?? 0);
            $afterDiscount = $subTotal - $discount;
            if ($afterDiscount < 0) {
                $afterDiscount = 0;
            }
            $vatAmount = ($afterDiscount * $vatPercent) / 100;
            $grandTotal = $afterDiscount + $vatAmount;
            $paidAmount = (float) ($receipt->paid_amount ?? 0);
            $dueAmount = $grandTotal - $paidAmount;
            if ($dueAmount < 0) {
                $dueAmount = 0;
            }
            if ($paidAmount <= 0) {
                $paymentStatus = 'Pending';
            } elseif ($paidAmount >= $grandTotal) {
                $paymentStatus = 'Paid';
            } else {
                $paymentStatus = 'Partial';
            }

            $receipt->update([
                'company_id' => $companyId,
                'branch_id' => $request->branch_id,
                'customer_company_id' => $request->customer_company_id,
                'party_id' => $request->party_id,
                'receipt_date' => $request->receipt_date,
                'remarks' => $request->remarks,
                'total_qty' => $totalQty,
                'sub_total' => $subTotal,
                'discount' => $discount,
                'vat' => $vatPercent,
                'total_amount' => $grandTotal,
                'paid_amount' => $paidAmount,
                'due_amount' => $dueAmount,
                'payment_status' => $paymentStatus,
                'status' => $request->status,
                'updated_by' => $userId,
            ]);
            $usedSerials = [];
            foreach ($productIds as $key => $productId) {
                $product = Product::where('id', $productId)->lockForUpdate()->firstOrFail();
                $qty = (float) $request->qty[$key];
                $rate = (float) $request->rate[$key];
                $amount = $qty * $rate;
                $serialJson = $request->serial_json[$key] ?? '[]';
                $serials = json_decode($serialJson, true);
                if (! is_array($serials)) {
                    $serials = [];
                }
                $serials = collect($serials)
                    ->map(function ($serial) {
                        return strtoupper(trim((string) $serial));
                    })
                    ->filter(function ($serial) {
                        return $serial !== '';
                    })->values()->toArray();
                if (count($serials) !== count(array_unique($serials))) {
                    throw new \Exception(
                        'Duplicate serial number found for product: '.$product->name
                    );
                }
                foreach ($serials as $serial) {
                    if (in_array($serial, $usedSerials, true)) {
                        throw new \Exception(
                            "Serial Number {$serial} has been selected more than once."
                        );
                    }
                    $usedSerials[] = $serial;
                }
                $availableSerialQuery = SerialNumber::where('product_id', $productId)->where('status', 'Available')
                    ->where(function ($query) use ($companyId) {
                        $query->where('company_id', $companyId)->orWhereNull('company_id');
                    })
                    ->where(function ($query) use ($request) {
                        $query->where('branch_id', $request->branch_id)->orWhereNull('branch_id');
                    });
                $availableSerialCount = $availableSerialQuery->count();
                if ($availableSerialCount > 0) {
                    if (count($serials) != (int) $qty) {
                        throw new \Exception(
                            'Please select exactly '.(int) $qty.' serial number(s) for '.$product->name.'. Selected: '.count($serials)
                        );
                    }
                    if (count($serials) > $availableSerialCount) {
                        throw new \Exception(
                            'Only '.$availableSerialCount.' serial number(s) are available for '.$product->name.'.'
                        );
                    }
                } else {
                    throw new \Exception(
                        'No available serial number found for '.$product->name.' in the selected branch.'
                    );
                }
                $receiptItem = ReceiptItem::create([
                    'receipt_id' => $receipt->id,
                    'product_id' => $productId,
                    'qty' => $qty,
                    'rate' => $rate,
                    'cost_price' => (float) $product->purchase_price,
                    'amount' => $amount,
                    'details' => $request->details[$key] ?? null,
                ]);
                foreach ($serials as $serial) {
                    $serialRecord = SerialNumber::where('product_id', $productId)->where('serial_no', $serial)->where('status', 'Available')
                        ->where(function ($query) use ($companyId) {
                            $query->where('company_id', $companyId)->orWhereNull('company_id');
                        })
                        ->where(function ($query) use ($request) {
                            $query->where('branch_id', $request->branch_id)->orWhereNull('branch_id');
                        })->lockForUpdate()->first();
                    if (! $serialRecord) {
                        throw new \Exception(
                            "Serial Number {$serial} is no longer available."
                        );
                    }
                    $serialRecord->update([
                        'company_id' => $companyId,
                        'branch_id' => $request->branch_id,
                        'status' => 'Sold',
                        'sale_date' => today(),
                        'receipt_id' => $receipt->id,
                        'receipt_item_id' => $receiptItem->id,
                        'updated_by' => $userId,
                    ]);
                }
                if ($qty > (float) $product->current_stock) {
                    throw new \Exception(
                        $product->name.' available stock is only '.$product->current_stock
                    );
                }
                $product->decrement('current_stock', $qty);
                $product->refresh();
                StockTransaction::create([
                    'company_id' => $companyId,
                    'branch_id' => $request->branch_id,
                    'product_id' => $product->id,
                    'receipt_id' => $receipt->id,
                    'transaction_type' => 'Sale',
                    'stock_in' => 0,
                    'stock_out' => $qty,
                    'balance' => $product->current_stock,
                    'transaction_date' => $request->receipt_date,
                    'remarks' => 'Sales Order Update',
                    'created_by' => $userId,
                ]);
            }
            DB::commit();

            if ($request->status === 'Draft') {
                return redirect()->route('sales.order.index')->with('success', __('messages.sales_order_saved_as_draft_successfully'));
            }

            return redirect()->route('sales.order.show', $receipt)->with('success', __('messages.sales_order_updated_successfully'));
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function profile(Request $request, Party $party)
    {
        $user = Auth::user();
        $receiptQuery = Receipt::with([
            'creator',
            'branch',
            'company',
        ])
            ->where('party_id', $party->id);

        if ($request->filled('search')) {

            $search = $request->search;

            $receiptQuery->where(function ($q) use ($search) {
                $q->where('receipt_no', 'like', "%{$search}%")
                    ->orWhere('remarks', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {

            $receiptQuery->where(
                'payment_status',
                $request->status
            );
        }

        $receipts = $receiptQuery
            ->latest()
            ->paginate(20, ['*'], 'receipt_page')
            ->withQueryString();

        $paymentQuery = ReceiptPayment::with([
            'receipt',
            'paymentType',
            'account',
            'user',
        ])
            ->whereHas('receipt', function ($q) use ($party) {

                $q->where('party_id', $party->id);
            });

        if ($request->filled('payment_search')) {

            $search = $request->payment_search;

            $paymentQuery->where(function ($q) use ($search) {

                $q->where('amount', 'like', "%{$search}%")
                    ->orWhere('note', 'like', "%{$search}%")

                    ->orWhereHas('receipt', function ($r) use ($search) {

                        $r->where('receipt_no', 'like', "%{$search}%");
                    });
            });
        }

        $payments = $paymentQuery
            ->latest()
            ->paginate(20, ['*'], 'payment_page')
            ->withQueryString();
        $invoice = Receipt::where('party_id', $party->id);

        $summary = [
            'receipt_count' => (clone $invoice)->count(),
            'qty' => (clone $invoice)->sum('total_qty'),
            'net' => (clone $invoice)->sum('total_amount'),
            'paid' => (clone $invoice)->sum('paid_amount'),
            'due' => (clone $invoice)->sum('due_amount'),
        ];

        $paymentTypes = PaymentType::where('status', 'Active')
            ->when(
                ! $user->hasRole('Super-Admin'),
                function ($query) use ($user) {
                    $query->where('created_by', $user->id);
                }
            )
            ->orderBy('name')
            ->get();

        $accounts = Account::where('status', 'Active')
            ->where('current_balance', '>', 0)
            ->with('paymentType')
            ->when(
                ! Auth::user()->hasRole('Super-Admin'),
                function ($query) {
                    $query->where('created_by', Auth::id());
                }
            )
            ->orderBy('account_name')
            ->get();

        return view(
            'BackEnd.SalesOrder.profile',
            compact(
                'party',
                'receipts',
                'payments',
                'summary',
                'paymentTypes',
                'accounts'
            )
        );
    }

    public function duePayment(Request $request, Party $party)
    {
        $user = Auth::user();
        $userId = $user->id;
        $request->validate([
            'payment_type_id' => ['required', 'exists:payment_types,id'],
            'account_id' => ['required', 'exists:accounts,id'],
            'payment_date' => ['required', 'date'],
            'amount' => ['required', 'numeric', 'gt:0'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);
        DB::beginTransaction();
        try {
            $paymentType = PaymentType::where('id', $request->payment_type_id)->where('status', 'Active')->first();
            if (! $paymentType) {
                throw new \Exception(
                    'Selected payment type is not active.'
                );
            }
            $account = Account::where('id', $request->account_id)->where('status', 'Active')->lockForUpdate()->first();
            if (! $account) {
                throw new \Exception(
                    'Selected account is not available.'
                );
            }
            if ((int) $account->payment_type_id !== (int) $paymentType->id) {
                throw new \Exception(
                    'Selected account does not belong to the selected payment type.'
                );
            }
            if (! $user->hasRole('Super-Admin') && (int) $account->company_id !== (int) $user->company_id) {
                throw new \Exception(
                    'You are not allowed to use this account.'
                );
            }
            if (! $user->hasRole('Super-Admin') && (int) $account->branch_id !== (int) $user->branch_id) {
                throw new \Exception(
                    'You are not allowed to use this account.'
                );
            }
            $amount = round((float) $request->amount, 2);
            if ($amount <= 0) {
                throw new \Exception(
                    'Payment amount must be greater than zero.'
                );
            }
            $receipts = Receipt::where('party_id', $party->id)
                ->where('type', 'Sales-Order')
                // ->where('status', 'Completed')
                ->where('due_amount', '>', 0)->orderBy('receipt_date', 'asc')->orderBy('id', 'asc')->lockForUpdate()->get();

            if ($receipts->isEmpty()) {
                throw new \Exception(
                    'This party has no outstanding due amount.'
                );
            }
            $totalDue = round(
                (float) $receipts->sum('due_amount'),
                2
            );
            if ($amount > $totalDue) {
                throw new \Exception(
                    'Payment amount cannot be greater than total due amount. '.'Total Due: '.format_number($totalDue, 2).' TK'
                );
            }
            $currentBalance = round(
                (float) $account->current_balance,
                2
            );
            $remainingPayment = $amount;
            foreach ($receipts as $receipt) {
                if ($remainingPayment <= 0) {
                    break;
                }
                $due = round(
                    (float) $receipt->due_amount,
                    2
                );
                $payAmount = min($remainingPayment, $due);
                ReceiptPayment::create([
                    'receipt_id' => $receipt->id,
                    'payment_type_id' => $paymentType->id,
                    'account_id' => $account->id,
                    'payment_date' => $request->payment_date,
                    'amount' => $payAmount,
                    'note' => $request->note,
                    'created_by' => $userId,
                ]);
                $receipt->paid_amount = round(
                    (float) $receipt->paid_amount +
                    $payAmount,
                    2
                );
                $receipt->due_amount = round(
                    (float) $receipt->due_amount -
                    $payAmount,
                    2
                );
                if ($receipt->due_amount <= 0.01) {
                    $receipt->due_amount = 0;
                    $receipt->payment_status = 'Paid';
                } elseif ($receipt->paid_amount > 0) {
                    $receipt->payment_status = 'Partial';
                } else {
                    $receipt->payment_status = 'Pending';
                }
                $receipt->updated_by = $userId;
                $receipt->save();
                $currentBalance = round(
                    $currentBalance + $payAmount,
                    2
                );
                $account->current_balance = $currentBalance;
                $account->updated_by = $userId;
                $account->save();
                AccountTransaction::create([
                    'company_id' => $account->company_id,
                    'account_id' => $account->id,
                    'receipt_id' => $receipt->id,
                    'transaction_date' => $request->payment_date,
                    'voucher_no' => $receipt->so_no ?? $receipt->receipt_no,
                    'transaction_type' => 'Sales-Order',
                    'purpose' => 'Party Due Payment - '.$receipt->receipt_no,
                    'credit' => $payAmount,
                    'debit' => 0,
                    'balance' => $currentBalance,
                    'created_by' => $userId,
                ]);
                $remainingPayment = round(
                    $remainingPayment - $payAmount,
                    2
                );
            }
            DB::commit();

            return back()->with('success', __('messages.due_payment_completed_successfully'));
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    private function generateDMNo()
    {
        return app(ReceiptNumberGenerator::class)->next('dm_no');
    }

    private function generateInvoiceNo()
    {
        return app(ReceiptNumberGenerator::class)->next('inv_no');
    }

    public function convertChallan(Receipt $receipt)
    {
        if ($receipt->is_challan) {
            return back()->with('error', __('messages.already_converted_to_challan'));
        }
        $receipt->update([
            'is_challan' => true,
            'dm_no' => $this->generateDMNo(),
        ]);

        return back()->with('success', __('messages.converted_to_challan_successfully'));
    }

    public function convertIncome(Receipt $receipt)
    {
        if ($receipt->is_invoice) {
            return back()->with('error', __('messages.already_converted_to_invoice'));
        }
        $receipt->update([
            'is_invoice' => true,
            'inv_no' => $this->generateInvoiceNo(),
        ]);

        return back()->with('success', __('messages.converted_to_invoice_successfully'));
    }

    public function print(Request $request, Receipt $receipt)
    {
        $receipt->load([
            'company',
            'branch',
            'party',
            'creator',
            'items.product',
            'items.category',
            'items.accountHead',
            'payments.paymentType',
            'payments.account',
            'payments.user',
        ]);

        $design = $request->validate(['design' => 'nullable|in:modern,classic,compact,thermal'])['design'] ?? 'modern';

        return view('BackEnd.SalesOrder.print', compact('receipt', 'design'));
    }

    public function pdf(Request $request, Receipt $receipt)
    {
        $validated = $request->validate([
            'design' => 'nullable|in:modern,classic,compact,thermal',
            'header' => 'nullable|in:yes,no',
            'copy' => 'nullable|in:ORIGINAL,DUPLICATE',
        ]);

        $receipt->load([
            'company',
            'branch',
            'party',
            'creator',
            'items.product',
            'items.category',
            'items.accountHead',
            'items.serialNumbers',
            'payments.paymentType',
            'payments.account',
            'payments.user',
        ]);

        $design = $validated['design'] ?? 'modern';
        $header = $validated['header'] ?? 'yes';
        $copyType = $validated['copy'] ?? 'ORIGINAL';

        $pdf = Pdf::loadView('BackEnd.SalesOrder.pdf', compact(
            'receipt',
            'design',
            'header',
            'copyType'
        ));

        if ($design === 'thermal') {
            $itemCount = $receipt->items->count();
            $paymentCount = $receipt->payments->count();

            $height = max(150, 120 + ($itemCount * 20) + ($paymentCount * 14));

            $pdf->setPaper([
                0,
                0,
                80 * 2.83465,
                $height * 2.83465,
            ]);
        } else {
            $pdf->setPaper('a4', 'portrait');
        }

        $this->configureBengaliPdfFont($pdf);

        return $pdf->stream(
            ($receipt->receipt_no ?? 'invoice-'.$receipt->id).'.pdf'
        );
    }

    public function availableSerials(Request $request, Product $product)
    {
        $user = Auth::user();
        $branchId = $request->branch_id;
        if (empty($branchId)) {
            return response()->json(['success' => false, 'message' => 'Please select a branch first.'], 422);
        }
        $branch = Branch::find($branchId);
        if (! $branch) {
            return response()->json(['success' => false, 'message' => 'Selected branch not found.'], 404);
        }
        $companyId = $branch->company_id;
        if (! $user->hasRole('Super-Admin')) {
            if ($companyId && (int) $companyId !== (int) $user->company_id) {
                return response()->json(['success' => false, 'message' => 'You are not allowed to access this branch.'], 403);
            }
        }
        $serials = SerialNumber::query()
            ->where('product_id', $product->id)
            ->where('status', 'Available')
            ->where(function ($query) use ($companyId) {
                if ($companyId) {
                    $query->where('company_id', $companyId)->orWhereNull('company_id');
                } else {
                    $query->whereNull('company_id');
                }
            })
            ->where(function ($query) use ($branchId) {
                $query->where('branch_id', $branchId)->orWhereNull('branch_id');
            })
            ->orderBy('serial_no')
            ->get([
                'id',
                'serial_no',
                'product_id',
                'company_id',
                'branch_id',
                'status',
                'receipt_id',
                'receipt_item_id',
            ]);

        return response()->json([
            'success' => true,
            'product' => [
                'id' => $product->id,
                'name' => $product->name,
                'sku' => $product->sku,
                'stock' => $product->current_stock,
            ],
            'serials' => $serials,
            'count' => $serials->count(),
        ]);
    }

    public function serials(Receipt $receipt, Product $product)
    {
        $user = auth()->user();

        if (! $user->hasRole('Super-Admin')) {
            if ($product->company_id != $user->company_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized product.',
                ], 403);
            }

            if ($receipt->company_id != $user->company_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized sales order.',
                ], 403);
            }
        }

        $companyId = $receipt->company_id;
        $branchId = $receipt->branch_id;

        $serials = SerialNumber::where('product_id', $product->id)
            ->where(function ($query) use ($companyId) {
                $query->where('company_id', $companyId)
                    ->orWhereNull('company_id');
            })
            ->where(function ($query) use ($branchId) {
                $query->where('branch_id', $branchId)
                    ->orWhereNull('branch_id');
            })
            ->where(function ($query) use ($receipt) {

                $query->where('status', 'Available')

                    ->orWhere(function ($q) use ($receipt) {
                        $q->where('status', 'Sold')
                            ->where('receipt_id', $receipt->id);
                    });
            })
            ->orderBy('serial_no')
            ->get([
                'id',
                'serial_no',
                'status',
                'receipt_id',
                'receipt_item_id',
                'company_id',
                'branch_id',
            ]);

        return response()->json([
            'success' => true,

            'serials' => $serials->map(function ($serial) use ($receipt) {

                return [
                    'id' => $serial->id,

                    'serial_no' => $serial->serial_no,

                    'status' => $serial->status,
                    'selected' => $serial->status === 'Sold'
                        && (int) $serial->receipt_id === (int) $receipt->id,
                ];
            })->values(),
        ]);
    }
}
