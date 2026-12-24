<?php

namespace App\Http\Controllers\BackEnd;

use App\Exports\ReceiptListExport;
use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Models\AccountTransaction;
use App\Models\Company;
use App\Models\CustomerCompany;
use App\Models\Party;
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
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;

class PurchaseController extends Controller
{
    protected function generateReceiptNo()
    {
        return app(ReceiptNumberGenerator::class)->next('receipt_no');
    }

    /**
     * Display Purchase List
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = Receipt::with('supplier')
            ->where('type', 'Purchase-Order')
            ->when(! auth()->user()->hasRole('Super-Admin'), function ($query) {
                $query->where('created_by', auth()->id());
            });

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('receipt_no', 'like', "%{$search}%")
                    ->orWhere('po_no', 'like', "%{$search}%");
            });
        }

        if ($request->filled('supplier')) {
            $query->where('party_id', $request->supplier);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('from_date')) {
            $query->whereDate('receipt_date', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('receipt_date', '<=', $request->to_date);
        }
        if ($request->filled('company_id')) {
            $query->where('company_id', $request->company_id);
        }

        if ($request->filled('export')) {
            $format = $request->string('export')->lower()->value();
            abort_unless(in_array($format, ['xlsx', 'csv'], true), 422);

            return Excel::download(new ReceiptListExport(clone $query), 'purchase-orders.'.$format, $format === 'csv' ? \Maatwebsite\Excel\Excel::CSV : null);
        }

        $purchases = $query->latest()->paginate(10)->withQueryString();

        $suppliers = Party::whereIn('type', ['Supplier', 'Both'])
            ->where('status', 'Active')
            ->when(! auth()->user()->hasRole('Super-Admin'), function ($query) {
                $query->where('created_by', auth()->id());
            })->orderBy('name')->get();
        $companies = Company::orderBy('name')
            ->when(! $user->hasRole('Super-Admin'), function ($query) use ($user) {
                $query->where(function ($q) use ($user) {
                    $q->where('id', $user->company_id)->orWhere('created_by', $user->id);
                });
            })->get();

        return view('BackEnd.Purchase.index', compact('purchases', 'suppliers', 'companies'));
    }

    /**
     * Show Create Form
     */
    public function create()
    {
        $receiptNo = $this->generateReceiptNo();
        $poNo = app(ReceiptNumberGenerator::class)->next('po_no');
        $suppliers = Party::whereIn('type', ['Supplier', 'Both'])->where('status', 'Active')->when(! auth()->user()->hasRole('Super-Admin'), function ($query) {
            $query->where('created_by', auth()->id());
        })->orderBy('name')->get();
        $products = Product::where('status', 'Active')->when(! auth()->user()->hasRole('Super-Admin'), function ($query) {
            $query->where(function ($q) {
                $q->where('company_id', Auth::user()->company_id)
                    ->where('created_by', Auth::id());
            });
        })->orderBy('name')->get();
        $customerCompanies = CustomerCompany::where('status', 'Supplier')->when(! Auth::user()->hasRole('Super-Admin'), function ($query) {
            $query->where('created_by', Auth::id());
        })->get();

        return view('BackEnd.Purchase.create', compact('receiptNo', 'poNo', 'suppliers', 'products', 'customerCompanies'));
    }

    /**
     * Save Purchase
     */
    public function store(Request $request)
    {
        $request->validate([
            'receipt_date' => 'required|date',
            'customer_company_id' => 'required|exists:customer_companies,id',
            'party_id' => 'required|exists:parties,id',
            'product_id' => 'required|array|min:1',
            'product_id.*' => 'required|exists:products,id',
            'qty' => 'required|array',
            'qty.*' => 'required|numeric|min:1',
            'rate' => 'required|array',
            'rate.*' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'vat' => 'nullable|numeric|min:0',
            'paid_amount' => 'nullable|numeric|min:0',
            'serial_json' => 'nullable|array',
            'serial_json.*' => 'nullable',
        ]);
        DB::beginTransaction();
        try {
            $companyId = auth()->user()->company_id;
            $branchId = auth()->user()->branch_id;
            $userId = auth()->id();
            $receipt = Receipt::create([
                'receipt_no' => $this->generateReceiptNo(),
                'po_no' => app(ReceiptNumberGenerator::class)->next('po_no'),
                'type' => 'Purchase-Order',
                'company_id' => $companyId,
                'branch_id' => $branchId,
                'customer_company_id' => $request->customer_company_id,
                'party_id' => $request->party_id,
                'receipt_date' => $request->receipt_date,
                'remarks' => $request->remarks,
                'discount' => $request->discount ?? 0,
                'vat' => $request->vat ?? 0,
                'paid_amount' => $request->paid_amount ?? 0,
                'status' => 'Draft',
                'is_receive' => false,
                'created_by' => $userId,
            ]);
            $totalQty = 0;
            $subTotal = 0;
            foreach ($request->product_id as $key => $productId) {
                $qty = (float) $request->qty[$key];
                $rate = (float) $request->rate[$key];
                $amount = $qty * $rate;
                $product = Product::findOrFail($productId);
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

                if (count($serials) > 0 && count($serials) != $qty) {

                    throw new \Exception(
                        "Serial quantity does not match Qty for product: {$product->name}. ".
                        "Qty: {$qty}, Serial: ".count($serials)
                    );
                }
                if (count($serials) !== count(array_unique($serials))) {

                    throw new \Exception(
                        "Duplicate serial number found for product: {$product->name}"
                    );
                }
                foreach ($serials as $serial) {

                    $exists = SerialNumber::where('company_id', $companyId)
                        ->where('serial_no', $serial)
                        ->exists();

                    if ($exists) {

                        throw new \Exception(
                            "Duplicate Serial Number: {$serial}"
                        );
                    }
                }
                $receiptItem = ReceiptItem::create([
                    'receipt_id' => $receipt->id,
                    'product_id' => $productId,
                    'qty' => $qty,
                    'rate' => $rate,
                    'amount' => $amount,
                ]);
                foreach ($serials as $serial) {
                    SerialNumber::create([
                        'company_id' => $companyId,
                        'branch_id' => $branchId,
                        'product_id' => $productId,
                        'receipt_id' => $receipt->id,
                        'receipt_item_id' => $receiptItem->id,
                        'serial_no' => $serial,
                        'status' => 'Pending',
                        'created_by' => $userId,
                    ]);
                }
                $totalQty += $qty;
                $subTotal += $amount;
            }
            $discount = (float) ($request->discount ?? 0);
            $vatPercent = (float) ($request->vat ?? 0);
            $afterDiscount = $subTotal - $discount;
            if ($afterDiscount < 0) {
                $afterDiscount = 0;
            }
            $vatAmount = ($afterDiscount * $vatPercent) / 100;
            $grandTotal = $afterDiscount + $vatAmount;
            $paid = (float) ($request->paid_amount ?? 0);
            $due = $grandTotal - $paid;
            if ($due < 0) {
                $due = 0;
            }
            if ($paid <= 0) {
                $paymentStatus = 'Pending';
            } elseif ($due <= 0) {
                $paymentStatus = 'Paid';
            } else {
                $paymentStatus = 'Partial';
            }
            $receipt->update([
                'total_qty' => $totalQty,
                'sub_total' => $subTotal,
                'total_amount' => $grandTotal,
                'vat' => $vatPercent,
                'discount' => $discount,
                'paid_amount' => $paid,
                'due_amount' => $due,
                'payment_status' => $paymentStatus,
            ]);
            DB::commit();

            return redirect()->route('purchase.index')->with('success', __('messages.purchase_saved_successfully'));
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Show Purchase
     */
    public function show(Receipt $purchase)
    {
        $purchase->load([
            'supplier',
            'company',
            'branch',
            'items.product',
            'items.serialNumbers',
            'customerCompany',
        ]);

        return view('BackEnd.Purchase.show', compact('purchase'));
    }

    public function print(Request $request, Receipt $purchase)
    {
        $purchase->load([
            'supplier',
            'company',
            'branch',
            'items.product',
            'items.serialNumbers',
            'customerCompany',
            'payments.paymentType',
            'payments.account',
            'payments.user',
        ]);

        $design = $request->validate(['design' => 'nullable|in:modern,classic,compact,pos'])['design'] ?? 'modern';

        return view('BackEnd.Purchase.print', compact('purchase', 'design'));
    }

    public function pdf(Request $request, $id)
    {
        $purchase = Receipt::with([
            'company',
            'branch',
            'supplier',
            'customerCompany',
            'creator',
            'items.product',
            'items.serialNumbers',
            'payments.paymentType',
            'payments.account',
            'payments.user',
        ])->findOrFail($id);

        $validated = $request->validate([
            'design' => 'nullable|in:modern,classic,compact,pos',
            'header' => 'nullable|in:yes,no',
            'copy' => 'nullable|in:ORIGINAL,DUPLICATE',
        ]);

        $design = $validated['design'] ?? 'modern';
        $header = $validated['header'] ?? 'yes';
        $copyType = $validated['copy'] ?? 'ORIGINAL';

        $pdf = Pdf::loadView('BackEnd.Purchase.pdf', compact(
            'purchase',
            'design',
            'header',
            'copyType'
        ));

        if ($design === 'pos') {
            $itemCount = $purchase->items->count();
            $paymentCount = $purchase->payments->count();

            $height = max(180, 140 + ($itemCount * 16) + ($paymentCount * 12));

            $pdf->setPaper([
                0,
                0,
                80 * 2.83465,
                $height * 2.83465,
            ]);
        } else {
            $pdf->setPaper('a4', 'portrait');
        }

        return $pdf->stream(
            'Purchase-'.$purchase->receipt_no.'.pdf'
        );
    }

    /**
     * Edit Purchase
     */
    public function edit(Receipt $purchase)
    {
        if ($purchase->status == 'Cancelled') {
            return redirect()->route('purchase.index')->with('error', __('messages.cancelled_purchase_cannot_be_edited'));
        }
        $purchase->load('items.product', 'items.serialNumbers', 'party');
        if (is_array(old('product_id'))) {
            $formItems = collect(old('product_id'))->map(function ($productId, $index) {
                $product = Product::find($productId);
                $serialInput = old('serial_json.'.$index, '[]');

                return [
                    'product_id' => $productId,
                    'description' => $product?->description ?? '',
                    'unit' => $product?->unit ?? '',
                    'stock' => $product?->current_stock ?? 0,
                    'qty' => old('qty.'.$index, 1),
                    'rate' => old('rate.'.$index, 0),
                    'amount' => (float) old('qty.'.$index, 1) * (float) old('rate.'.$index, 0),
                    'serials' => is_array($serialInput) ? $serialInput : (json_decode((string) $serialInput, true) ?: []),
                ];
            })->values();
        } else {
            $formItems = $purchase->items->map(function ($item) {
                return [
                    'product_id' => $item->product_id,
                    'description' => $item->product->description,
                    'unit' => $item->product->unit,
                    'stock' => $item->product->current_stock,
                    'qty' => $item->qty,
                    'rate' => $item->rate,
                    'amount' => $item->amount,
                    'serials' => $item->serialNumbers->pluck('serial_no')->values()->toArray(),
                ];
            });
        }
        $suppliers = Party::whereIn('type', ['Supplier', 'Both'])->where('status', 'Active')->when(! auth()->user()->hasRole('Super-Admin'), function ($query) {
            $query->where('created_by', auth()->id());
        })->orderBy('name')->get();
        $products = Product::where('status', 'Active')->when(! auth()->user()->hasRole('Super-Admin'), function ($query) {
            $query->where(function ($q) {
                $q->where('company_id', Auth::user()->company_id)
                    ->where('created_by', Auth::id());
            });
        })->orderBy('name')->get();
        $customerCompanies = CustomerCompany::where('status', 'Supplier')->when(! Auth::user()->hasRole('Super-Admin'), function ($query) {
            $query->where('created_by', Auth::id());
        })->get();

        return view('BackEnd.Purchase.edit', compact('purchase', 'suppliers', 'products', 'customerCompanies', 'formItems'));
    }

    /**
     * Update Purchase
     */
    public function update(Request $request, Receipt $purchase)
    {
        $request->validate([
            'receipt_date' => 'required|date',
            'customer_company_id' => 'required|exists:customer_companies,id',
            'party_id' => 'required|exists:parties,id',
            'product_id' => 'required|array|min:1',
            'product_id.*' => 'required|exists:products,id',
            'qty' => 'required|array',
            'qty.*' => 'required|numeric|min:1',
            'rate' => 'required|array',
            'rate.*' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'vat' => 'nullable|numeric|min:0',
            'paid_amount' => 'nullable|numeric|min:0',
            'serial_json' => 'nullable|array',
            'serial_json.*' => 'nullable',
        ]);
        if ($purchase->status == 'Cancelled') {
            return back()->with('error', __('messages.cancelled_purchase_cannot_be_updated'));
        }
        DB::beginTransaction();
        try {
            $companyId = auth()->user()->company_id;
            $branchId = auth()->user()->branch_id;
            $userId = auth()->id();
            $wasReceived = (bool) $purchase->is_receive;
            if ($wasReceived) {
                foreach ($purchase->items as $oldItem) {
                    Product::where('id', $oldItem->product_id)->decrement('current_stock', $oldItem->qty);
                }
            }
            StockTransaction::where('receipt_id', $purchase->id)->where('transaction_type', 'Purchase')->delete();
            SerialNumber::where('receipt_id', $purchase->id)->delete();
            $purchase->items()->delete();
            $purchase->update([
                'customer_company_id' => $request->customer_company_id,
                'party_id' => $request->party_id,
                'receipt_date' => $request->receipt_date,
                'remarks' => $request->remarks,
                'discount' => $request->discount ?? 0,
                'vat' => $request->vat ?? 0,
                'paid_amount' => $request->paid_amount ?? 0,
                'updated_by' => $userId,
            ]);
            $totalQty = 0;
            $subTotal = 0;
            foreach ($request->product_id as $key => $productId) {
                $product = Product::findOrFail(
                    $productId
                );
                $qty = (float) $request->qty[$key];
                $rate = (float) $request->rate[$key];
                $amount = $qty * $rate;
                $receiptItem = ReceiptItem::create([
                    'receipt_id' => $purchase->id,
                    'product_id' => $productId,
                    'qty' => $qty,
                    'rate' => $rate,
                    'amount' => $amount,
                ]);
                $totalQty += $qty;
                $subTotal += $amount;
                $serialJson = $request->serial_json[$key] ?? '[]';
                $serials = json_decode($serialJson, true);

                if (! is_array($serials)) {
                    $serials = [];
                }
                $serials = collect($serials)
                    ->map(function ($serial) {
                        return strtoupper(
                            trim(
                                (string) $serial
                            )
                        );
                    })
                    ->filter(function ($serial) {
                        return $serial !== '';
                    })->values()->toArray();
                if (count($serials) > 0 && count($serials) != $qty) {
                    throw new \Exception(
                        'Serial quantity does not match Qty for product: '.$product->name.'. Qty: '.$qty.', Serial: '.count($serials)
                    );
                }
                if (count($serials) !== count(array_unique($serials))) {
                    throw new \Exception(
                        'Duplicate serial found for product: '.$product->name
                    );
                }
                foreach ($serials as $serial) {
                    $exists = SerialNumber::where('company_id', $companyId)->where('serial_no', $serial)->exists();
                    if ($exists) {
                        throw new \Exception('Duplicate Serial Number: '.$serial);
                    }
                }
                foreach ($serials as $serial) {
                    SerialNumber::create([
                        'company_id' => $companyId,
                        'branch_id' => $branchId,
                        'product_id' => $productId,
                        'receipt_id' => $purchase->id,
                        'receipt_item_id' => $receiptItem->id,
                        'serial_no' => $serial,
                        'status' => $wasReceived ? 'Available' : 'Pending',
                        'receive_date' => $wasReceived ? today() : null,
                        'created_by' => $userId,
                    ]);
                }
                if ($wasReceived) {
                    $product->increment('current_stock', $qty);
                    $product->update([
                        'purchase_price' => $rate,
                    ]);
                    $product->refresh();
                    StockTransaction::create([
                        'company_id' => $purchase->company_id,
                        'branch_id' => $purchase->branch_id,
                        'product_id' => $product->id,
                        'receipt_id' => $purchase->id,
                        'transaction_type' => 'Purchase',
                        'stock_in' => $qty,
                        'stock_out' => 0,
                        'balance' => $product->current_stock,
                        'transaction_date' => $purchase->receipt_date,
                        'remarks' => 'Purchase Update',
                        'created_by' => $userId,
                    ]);
                }
            }
            $discount = (float) ($request->discount ?? 0);
            $vatPercent = (float) ($request->vat ?? 0);
            $afterDiscount = $subTotal - $discount;
            if ($afterDiscount < 0) {
                $afterDiscount = 0;
            }
            $vatAmount = ($afterDiscount * $vatPercent) / 100;
            $grand = $afterDiscount + $vatAmount;
            $paid = (float) ($request->paid_amount ?? 0);
            $due = $grand - $paid;
            if ($due < 0) {
                $due = 0;
            }
            if ($paid <= 0) {
                $paymentStatus = 'Pending';
            } elseif ($due <= 0) {
                $paymentStatus = 'Paid';
            } else {
                $paymentStatus = 'Partial';
            }
            $purchase->update([
                'total_qty' => $totalQty,
                'sub_total' => $subTotal,
                'vat' => $vatPercent,
                'discount' => $discount,
                'total_amount' => $grand,
                'paid_amount' => $paid,
                'due_amount' => $due,
                'payment_status' => $paymentStatus,
            ]);
            DB::commit();

            return redirect()->route('purchase.index')->with('success', __('messages.purchase_updated_successfully'));
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Delete Purchase
     */
    public function cancel(Receipt $purchase)
    {
        if ($purchase->status === 'Cancelled') {
            return back()->with('error', __('messages.purchase_is_already_cancelled'));
        }
        try {
            DB::transaction(function () use ($purchase) {
                $items = ReceiptItem::where('receipt_id', $purchase->id)->lockForUpdate()->get();
                $stockTransactions = StockTransaction::where('receipt_id', $purchase->id)->lockForUpdate()->get();
                $stockToReverse = [];
                foreach ($stockTransactions as $transaction) {
                    $productId = $transaction->product_id;
                    $stockToReverse[$productId] = ($stockToReverse[$productId] ?? 0) + (float) $transaction->stock_in - (float) $transaction->stock_out;
                }
                foreach ($items as $item) {
                    if (! $item->product_id) {
                        continue;
                    }
                    if (! array_key_exists($item->product_id, $stockToReverse)) {
                        $stockToReverse[$item->product_id] = (float) $item->qty;
                    }
                }
                foreach ($stockToReverse as $productId => $quantity) {
                    $product = Product::where('id', $productId)->lockForUpdate()->first();
                    if ($product) {
                        $product->decrement('current_stock', $quantity);
                    }
                }
                $accountTransactions = AccountTransaction::where('receipt_id', $purchase->id)->lockForUpdate()->get();
                foreach ($accountTransactions as $transaction) {
                    if (! $transaction->account_id) {
                        continue;
                    }
                    $account = Account::where('id', $transaction->account_id)->lockForUpdate()->first();
                    if (! $account) {
                        continue;
                    }
                    $reverseAmount = (float) $transaction->credit - (float) $transaction->debit;
                    $account->decrement('current_balance', $reverseAmount);
                }
                // SerialNumber::where('receipt_id', $purchase->id)->delete();
                StockTransaction::where('receipt_id', $purchase->id)->delete();
                AccountTransaction::where('receipt_id', $purchase->id)->delete();
                ReceiptPayment::where('receipt_id', $purchase->id)->delete();
                // ReceiptItem::where('receipt_id', $purchase->id)->delete();
                $purchase->update([
                    'status' => 'Cancelled',
                    'updated_by' => auth()->id(),
                    // 'total_qty' => 0,
                    // 'sub_total' => 0,
                    // 'discount' => 0,
                    // 'vat' => 0,
                    // 'total_amount' => 0,
                    // 'paid_amount' => 0,
                    // 'due_amount' => 0,
                    'payment_status' => 'Pending',
                ]);
            });
            $type = $purchase->type;
            if ($type == 'Expense') {
                return redirect()->route('receipt.expense.index')->with('success', __('messages.expense_receipt_deleted_successfully'));
            } elseif ($type == 'Income') {
                return redirect()->route('income.receipt.index')->with('success', __('messages.income_receipt_deleted_successfully'));
            } elseif ($type == 'Challan') {
                return redirect()->route('challan.index')->with('success', __('messages.challan_deleted_successfully'));
            } elseif ($type == 'Sales-Order') {
                return redirect()->route('sales.order.index')->with('success', __('messages.sales_order_deleted_successfully'));
            } elseif ($type == 'Purchase-Order') {
                return redirect()->route('purchase.index')->with('success', __('messages.purchase_order_deleted_successfully'));
            } elseif ($type == 'Direct-Income') {
                return redirect()->route('direct.income.index')->with('success', __('messages.direct_income_deleted_successfully'));
            }
        } catch (\Throwable $e) {
            Log::error('Cancellation failed', [
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', __('messages.cancellation_failed_please_check_the_stock_and_related_records'));
        }
    }

    public function destroy(Receipt $purchase)
    {
        try {
            DB::transaction(function () use ($purchase) {
                $items = ReceiptItem::where('receipt_id', $purchase->id)->lockForUpdate()->get();
                $stockTransactions = StockTransaction::where('receipt_id', $purchase->id)->lockForUpdate()->get();
                $stockToReverse = [];
                foreach ($stockTransactions as $transaction) {
                    $productId = $transaction->product_id;
                    $stockToReverse[$productId] = ($stockToReverse[$productId] ?? 0) + (float) $transaction->stock_in - (float) $transaction->stock_out;
                }
                foreach ($items as $item) {
                    if (! $item->product_id) {
                        continue;
                    }
                    if (! array_key_exists($item->product_id, $stockToReverse)) {
                        $stockToReverse[$item->product_id] = (float) $item->qty;
                    }
                }
                foreach ($stockToReverse as $productId => $quantity) {
                    $product = Product::where('id', $productId)->lockForUpdate()->first();
                    if ($product) {
                        $product->decrement('current_stock', $quantity);
                    }
                }
                $accountTransactions = AccountTransaction::where('receipt_id', $purchase->id)->lockForUpdate()->get();
                foreach ($accountTransactions as $transaction) {
                    if (! $transaction->account_id) {
                        continue;
                    }
                    $account = Account::where('id', $transaction->account_id)->lockForUpdate()->first();
                    if (! $account) {
                        continue;
                    }
                    $reverseAmount = (float) $transaction->credit - (float) $transaction->debit;
                    $account->decrement('current_balance', $reverseAmount);
                }
                SerialNumber::where('receipt_id', $purchase->id)->delete();
                StockTransaction::where('receipt_id', $purchase->id)->delete();
                AccountTransaction::where('receipt_id', $purchase->id)->delete();
                ReceiptPayment::where('receipt_id', $purchase->id)->delete();
                ReceiptItem::where('receipt_id', $purchase->id)->delete();
                $purchase->delete();
            });
            $type = $purchase->type;
            if ($type == 'Expense') {
                return redirect()->route('receipt.expense.index')->with('success', __('messages.expense_receipt_deleted_successfully'));
            } elseif ($type == 'Income') {
                return redirect()->route('income.receipt.index')->with('success', __('messages.income_receipt_deleted_successfully'));
            } elseif ($type == 'Challan') {
                return redirect()->route('challan.index')->with('success', __('messages.challan_deleted_successfully'));
            } elseif ($type == 'Sales-Order') {
                return redirect()->route('sales.order.index')->with('success', __('messages.sales_order_deleted_successfully'));
            } elseif ($type == 'Purchase-Order') {
                return redirect()->route('purchase.index')->with('success', __('messages.purchase_order_deleted_successfully'));
            } elseif ($type == 'Direct-Income') {
                return redirect()->route('direct.income.index')->with('success', __('messages.direct_income_deleted_successfully'));
            }
        } catch (\Throwable $e) {
            Log::error('Deletion failed', [
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', __('messages.deletion_failed_please_check_related_records_and_database_constraints'));
        }
    }

    public function supplierCompanyParties(CustomerCompany $customerCompany)
    {
        $user = Auth::user();

        if (! $user->hasRole('Super-Admin')) {

            if ($customerCompany->created_by != $user->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not allowed to access this supplier company.',
                ], 403);
            }
        }

        $parties = Party::where('customer_company_id', $customerCompany->id)
            ->whereIn('type', ['Supplier', 'Both'])
            ->where('status', 'Active')
            ->when(
                ! $user->hasRole('Super-Admin'),
                function ($query) use ($user) {
                    $query->where('created_by', $user->id);
                }
            )
            ->orderBy('name')
            ->get([
                'id',
                'party_id',
                'name',
                'designation',
                'phone',
                'email',
                'address',
                'status',
            ]);

        return response()->json([
            'success' => true,
            'parties' => $parties,
        ]);
    }

    public function checkSerial(Request $request)
    {
        $request->validate([
            'serial_no' => 'required|string|max:255',
        ]);

        $serial = strtoupper(trim($request->serial_no));

        $exists = SerialNumber::whereRaw(
            'UPPER(TRIM(serial_no)) = ?',
            [$serial]
        )->exists();

        if ($exists) {
            return response()->json([
                'exists' => true,
                'message' => "Serial Number '{$serial}' already exists.",
            ]);
        }

        return response()->json([
            'exists' => false,
            'message' => 'Serial Number is available.',
        ]);
    }

    public function editCheckSerial(Request $request)
    {
        $request->validate([
            'serial_no' => 'required|string',
            'product_id' => 'required|exists:products,id',
            'receipt_id' => 'nullable|exists:receipts,id',
        ]);

        $serial = strtoupper(trim($request->serial_no));

        $query = SerialNumber::whereRaw(
            'UPPER(TRIM(serial_no)) = ?',
            [$serial]
        );

        $serialNumber = $query->first();

        if (! $serialNumber) {

            return response()->json([
                'exists' => false,
                'belongs_to_current_receipt' => false,
            ]);
        }
        $belongsToCurrentReceipt =
            $request->receipt_id &&
            (int) $serialNumber->receipt_id ===
            (int) $request->receipt_id;

        return response()->json([
            'exists' => true,

            'belongs_to_current_receipt' => $belongsToCurrentReceipt,

            'message' => $belongsToCurrentReceipt
                ? 'Serial belongs to current purchase order.'
                : 'Serial number already exists.',
        ]);
    }
}
