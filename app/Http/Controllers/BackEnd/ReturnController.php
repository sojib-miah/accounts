<?php

namespace App\Http\Controllers\BackEnd;

use App\Exports\ReceiptListExport;
use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Models\AccountTransaction;
use App\Models\Branch;
use App\Models\Company;
use App\Models\Product;
use App\Models\Receipt;
use App\Models\ReceiptItem;
use App\Models\ReceiptPayment;
use App\Models\SerialNumber;
use App\Models\StockTransaction;
use App\Support\ReceiptNumberGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;

class ReturnController extends Controller
{
    public function returnIndex(Request $request)
    {
        $user = auth()->user();
        $isSuperAdmin = $user->hasRole('Super-Admin');

        $query = Receipt::with([
            'originalReceipt',
            'party',
            'company',
            'branch',
            'creator',
            'items.product',
        ])
            ->whereIn('type', ['Sales-Return', 'Purchase-Return'])
            ->when(! $isSuperAdmin, function ($query) use ($user) {
                $query->where('created_by', $user->id);
            });

        // Search
        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('receipt_no', 'like', "%{$search}%")
                    ->orWhere('so_no', 'like', "%{$search}%")
                    ->orWhere('po_no', 'like', "%{$search}%")
                    ->orWhere('inv_no', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_phone', 'like', "%{$search}%")

                    ->orWhereHas('originalReceipt', function ($original) use ($search) {
                        $original->where('receipt_no', 'like', "%{$search}%")
                            ->orWhere('so_no', 'like', "%{$search}%")
                            ->orWhere('po_no', 'like', "%{$search}%")
                            ->orWhere('inv_no', 'like', "%{$search}%");
                    })

                    ->orWhereHas('party', function ($party) use ($search) {
                        $party->where('name', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    })

                    ->orWhereHas('items.product', function ($product) use ($search) {
                        $product->where('name', 'like', "%{$search}%")
                            ->orWhere('product_code', 'like', "%{$search}%");
                    });
            });
        }

        // Return Type
        if (
            $request->filled('type') &&
            in_array($request->type, ['Sales-Return', 'Purchase-Return'])
        ) {

            $query->where('type', $request->type);
        }

        // Company Filter
        if ($request->filled('company_id')) {
            $query->where('company_id', $request->company_id);
        }

        // Branch Filter
        if ($request->filled('branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }

        // Status Filter
        if (
            $request->filled('status') &&
            in_array($request->status, ['Draft', 'Completed', 'Cancelled'])
        ) {

            $query->where('status', $request->status);
        }

        // Date Filter
        if ($request->filled('from_date')) {
            $query->whereDate('receipt_date', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('receipt_date', '<=', $request->to_date);
        }

        $summaryQuery = clone $query;

        $totalReturns = (clone $summaryQuery)->count();

        $totalReturnAmount = (clone $summaryQuery)->sum('total_amount');

        $salesReturnAmount = (clone $summaryQuery)
            ->where('type', 'Sales-Return')
            ->sum('total_amount');

        $purchaseReturnAmount = (clone $summaryQuery)
            ->where('type', 'Purchase-Return')
            ->sum('total_amount');

        $totalReturnQty = (clone $summaryQuery)->sum('total_qty');

        if ($request->filled('export')) {
            $format = strtolower($request->string('export')->value());
            abort_unless(in_array($format, ['xlsx', 'csv'], true), 422);

            return Excel::download(new ReceiptListExport(clone $summaryQuery), 'return-report.'.$format, $format === 'csv' ? \Maatwebsite\Excel\Excel::CSV : null);
        }

        $perPage = (int) $request->per_page;

        if (! in_array($perPage, [15, 24, 50, 100])) {
            $perPage = 24;
        }

        $returns = $query->latest('id')
            ->paginate($perPage)
            ->withQueryString();

        $companies = Company::orderBy('name')
            ->when(! $isSuperAdmin, function ($query) use ($user) {
                $query->where(function ($q) use ($user) {
                    $q->where('id', $user->company_id)
                        ->orWhere('created_by', $user->id);
                });
            })
            ->get();

        $branches = Branch::when(! $isSuperAdmin, function ($query) use ($user) {
            $query->where('company_id', $user->company_id);
        })
            ->when($request->filled('company_id'), function ($query) use ($request) {
                $query->where('company_id', $request->company_id);
            })
            ->orderBy('name')
            ->get();

        return view('BackEnd.Return.index', compact(
            'returns',
            'companies',
            'branches',
            'totalReturns',
            'totalReturnAmount',
            'salesReturnAmount',
            'purchaseReturnAmount',
            'totalReturnQty'
        ));
    }

    public function storeReturn(Request $request)
    {
        $request->validate([
            'original_receipt_id' => 'required|exists:receipts,id',
        ]);

        $user = auth()->user();

        try {

            [$returnReceipt, $adjusted, $refunded] = DB::transaction(function () use ($request, $user) {

                $originalReceipt = Receipt::with('items')
                    ->where('id', $request->original_receipt_id)
                    ->when(! $user->hasRole('Super-Admin'), function ($query) use ($user) {
                        $query->where('created_by', $user->id);
                    })
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($originalReceipt->status !== 'Completed') {
                    throw ValidationException::withMessages([
                        'receipt' => 'Only completed invoices can be returned.',
                    ]);
                }

                if (! in_array($originalReceipt->type, ['Sales-Order', 'Purchase-Order'])) {
                    throw ValidationException::withMessages([
                        'receipt' => 'Invalid invoice type.',
                    ]);
                }

                $isSalesReturn = $originalReceipt->type === 'Sales-Order';

                $returnType = $isSalesReturn
                    ? 'Sales-Return'
                    : 'Purchase-Return';

                $returnItems = [];
                $totalQty = 0;
                $subTotal = 0;

                foreach ($originalReceipt->items->whereNotNull('product_id') as $item) {

                    $alreadyReturned = ReceiptItem::where('product_id', $item->product_id)
                        ->whereHas('receipt', function ($query) use ($originalReceipt, $returnType) {
                            $query->where('original_receipt_id', $originalReceipt->id)
                                ->where('type', $returnType)
                                ->where('status', 'Completed');
                        })
                        ->sum('qty');

                    $returnableQty = max(0, (float) $item->qty - (float) $alreadyReturned);

                    // Only units that are still in stock can go back to the supplier.
                    $serials = $isSalesReturn ? null : SerialNumber::where('purchase_item_id', $item->id);

                    if ($serials?->clone()->exists()) {
                        $returnableQty = min($returnableQty, $serials->where('status', 'Available')->count());
                    }

                    if ($returnableQty <= 0) {
                        continue;
                    }

                    $product = Product::where('id', $item->product_id)
                        ->lockForUpdate()
                        ->firstOrFail();

                    if (! $isSalesReturn) {

                        $availableStock = (float) StockTransaction::where('company_id', $originalReceipt->company_id)
                            ->where('branch_id', $originalReceipt->branch_id)
                            ->where('product_id', $item->product_id)
                            ->selectRaw('COALESCE(SUM(stock_in - stock_out), 0) as balance')
                            ->value('balance');

                        if ($returnableQty > $availableStock) {
                            throw ValidationException::withMessages([
                                'stock' => "Insufficient stock for {$product->name}. Available: {$availableStock}",
                            ]);
                        }
                    }

                    $rate = (float) $item->rate;
                    $amount = round($returnableQty * $rate, 2);

                    $returnItems[] = [
                        'original_item' => $item,
                        'product' => $product,
                        'qty' => $returnableQty,
                        'rate' => $rate,
                        'cost_price' => (float) $item->cost_price,
                        'amount' => $amount,
                    ];

                    $totalQty += $returnableQty;
                    $subTotal += $amount;
                }

                if (empty($returnItems)) {
                    throw ValidationException::withMessages([
                        'receipt' => 'All items have already been returned.',
                    ]);
                }

                // The customer or supplier only gets back what was really charged, so the
                // return carries its share of the discount of the original order.
                $orderAmount = (float) $originalReceipt->items->sum('amount');
                $earlierReturns = $originalReceipt->returns()->where('status', 'Completed')->withSum('items', 'amount')->get();
                $returnedAmount = (float) $earlierReturns->sum('items_sum_amount') + $subTotal;
                $isLastReturn = round($returnedAmount, 2) >= round($orderAmount, 2);
                $returnTotal = $isLastReturn
                    ? round((float) $originalReceipt->total_amount - (float) $earlierReturns->sum('total_amount'), 2)
                    : round($orderAmount > 0 ? $subTotal * (float) $originalReceipt->total_amount / $orderAmount : 0, 2);
                $returnTotal = max(0, min($returnTotal, round($subTotal, 2)));
                $baseTotal = round(collect($returnItems)->sum(fn (array $row): float => $row['qty'] * ReceiptItem::splitVat($row['rate'], (float) $row['original_item']->vat_percent)['base_price']), 2);

                $returnReceipt = Receipt::create([
                    'receipt_no' => app(ReceiptNumberGenerator::class)->next('receipt_no'),

                    'type' => $returnType,
                    'original_receipt_id' => $originalReceipt->id,

                    'company_id' => $originalReceipt->company_id,
                    'branch_id' => $originalReceipt->branch_id,
                    'party_id' => $originalReceipt->party_id,
                    'customer_company_id' => $originalReceipt->customer_company_id,

                    'receipt_date' => now()->toDateString(),

                    'customer_name' => $originalReceipt->customer_name,
                    'customer_phone' => $originalReceipt->customer_phone,

                    'remarks' => 'Return against '.$originalReceipt->receipt_no,

                    'total_qty' => $totalQty,
                    'sub_total' => $baseTotal,
                    'discount' => round($subTotal - $returnTotal, 2),
                    'vat' => 0,
                    'total_amount' => $returnTotal,

                    'paid_amount' => 0,
                    'due_amount' => 0,
                    'payment_status' => 'Pending',

                    'status' => 'Completed',
                    'created_by' => $user->id,
                    'updated_by' => $user->id,
                ]);

                foreach ($returnItems as $row) {

                    $item = $row['original_item'];
                    $product = $row['product'];
                    $qty = $row['qty'];

                    ReceiptItem::create([
                        'receipt_id' => $returnReceipt->id,
                        'category_id' => $item->category_id,
                        'account_head_id' => $item->account_head_id,
                        'product_id' => $item->product_id,
                        'qty' => $qty,
                        'po_value' => $item->po_value,
                        'vat_percent' => $item->vat_percent,
                        'base_price' => $item->base_price,
                        'vat_amount' => $item->vat_amount,
                        'unit_price' => $item->unit_price,
                        'rate' => $row['rate'],
                        'cost_price' => $row['cost_price'],
                        'amount' => $row['amount'],
                        'details' => 'Return against '.$originalReceipt->receipt_no,
                    ]);

                    if ($isSalesReturn) {

                        $stockIn = $qty;
                        $stockOut = 0;

                        $product->current_stock = (float) $product->current_stock + $qty;
                    } else {

                        $stockIn = 0;
                        $stockOut = $qty;

                        $product->current_stock = (float) $product->current_stock - $qty;
                    }

                    $product->save();

                    SerialNumber::where($isSalesReturn ? 'receipt_item_id' : 'purchase_item_id', $item->id)
                        ->where('status', $isSalesReturn ? 'Sold' : 'Available')
                        ->update([
                            'status' => $isSalesReturn ? 'Available' : 'Returned',
                            'sale_date' => null,
                            'updated_by' => $user->id,
                        ]);

                    StockTransaction::create([
                        'company_id' => $originalReceipt->company_id,
                        'branch_id' => $originalReceipt->branch_id,
                        'product_id' => $item->product_id,
                        'receipt_id' => $returnReceipt->id,
                        'transaction_type' => $isSalesReturn
                            ? 'Sales Return'
                            : 'Purchase Return',
                        'stock_in' => $stockIn,
                        'stock_out' => $stockOut,
                        'balance' => $product->current_stock,
                        'transaction_date' => now()->toDateString(),
                        'remarks' => 'Return against '.$originalReceipt->receipt_no,
                        'created_by' => $user->id,
                    ]);
                }

                [$adjusted, $refunded] = $this->settleReturn($originalReceipt, $returnReceipt, $user->id);

                return [$returnReceipt, $adjusted, $refunded];
            });

            return redirect()->back()->with(
                'success',
                __('messages.return_completed', [
                    'number' => document_number($returnReceipt->receipt_no, 'RC-'),
                    'total' => format_number($returnReceipt->total_amount, 2),
                    'adjusted' => format_number($adjusted, 2),
                    'refunded' => format_number($refunded, 2),
                ])
            );
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->with('error', $e->getMessage());
        } catch (\DomainException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        } catch (\Throwable $e) {

            report($e);

            return redirect()->back()->with(
                'error',
                'Return failed. Please check the invoice and stock.'
            );
        }
    }

    /**
     * Settle the value of a return: first it lowers what is still due on the
     * original order, the rest goes back through the accounts it was paid with.
     *
     * @return array{0: float, 1: float} The amount taken off the due and the refunded amount.
     */
    private function settleReturn(Receipt $order, Receipt $return, int $userId): array
    {
        $isSalesReturn = $return->type === 'Sales-Return';
        $total = round((float) $return->total_amount, 2);
        $adjusted = min($total, round((float) $order->due_amount, 2));
        $toRefund = round($total - $adjusted, 2);
        $refunded = 0.0;

        $earlierRefunds = ReceiptPayment::whereIn('receipt_id', $order->returns()->where('id', '!=', $return->id)->select('id'))
            ->selectRaw('account_id, SUM(amount) as total')->groupBy('account_id')->pluck('total', 'account_id');
        $payments = $order->payments()->latest('id')->get()->groupBy('account_id');

        foreach ($payments as $accountId => $rows) {
            $refundable = round((float) $rows->sum('amount') - (float) ($earlierRefunds[$accountId] ?? 0), 2);
            $amount = min($refundable, round($toRefund - $refunded, 2));
            $account = $amount > 0 ? Account::where('id', $accountId)->lockForUpdate()->first() : null;

            if (! $account) {
                continue;
            }
            if ($isSalesReturn && round((float) $account->current_balance, 2) < $amount) {
                throw new \DomainException(__('messages.account_balance_too_low_to_refund', ['account' => $account->account_name]));
            }

            $balance = round((float) $account->current_balance + ($isSalesReturn ? -$amount : $amount), 2);
            $account->update(['current_balance' => $balance, 'updated_by' => $userId]);
            AccountTransaction::create([
                'company_id' => $account->company_id,
                'account_id' => $account->id,
                'receipt_id' => $return->id,
                'transaction_date' => $return->receipt_date,
                'voucher_no' => $return->receipt_no,
                'transaction_type' => $order->type,
                'purpose' => 'Refund for return against '.$order->receipt_no,
                'credit' => $isSalesReturn ? 0 : $amount,
                'debit' => $isSalesReturn ? $amount : 0,
                'balance' => $balance,
                'created_by' => $userId,
            ]);
            ReceiptPayment::create([
                'receipt_id' => $return->id,
                'payment_type_id' => $rows->first()->payment_type_id,
                'account_id' => $account->id,
                'payment_date' => $return->receipt_date,
                'amount' => $amount,
                'note' => 'Refund for return against '.$order->receipt_no,
                'created_by' => $userId,
            ]);
            $refunded = round($refunded + $amount, 2);
        }

        $open = round($toRefund - $refunded, 2);
        $return->update([
            'paid_amount' => $refunded,
            'due_amount' => $open,
            'payment_status' => $open <= 0 ? 'Paid' : ($refunded > 0 ? 'Partial' : 'Pending'),
        ]);

        $due = round((float) $order->due_amount - $adjusted, 2);
        $order->update([
            'due_amount' => $due,
            'payment_status' => $due <= 0 ? 'Paid' : $order->payment_status,
            'updated_by' => $userId,
        ]);

        return [$adjusted, $refunded];
    }
}
