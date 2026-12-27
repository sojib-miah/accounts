<?php

namespace App\Http\Controllers\BackEnd;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Category;
use App\Models\Company;
use App\Models\Party;
use App\Models\PaymentType;
use App\Models\Receipt;
use App\Support\ItemisedReceipt;
use App\Support\ReceiptNumberGenerator;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ChallanController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $query = Receipt::with(['party', 'branch', 'creator', 'items', 'customerCompany'])->where('is_challan', true)->when(! $user->hasRole('Super-Admin'), function ($query) use ($user) {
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
        if ($request->filled('company_id')) {
            $query->where('company_id', $request->company_id);
        }
        // Payment Status
        if ($request->filled('status')) {
            $query->where('payment_status', $request->status);
        }
        $perPage = $request->per_page ?? 24;
        $receipts = $query->latest()->paginate($perPage)->withQueryString();
        $companies = Company::orderBy('name')
            ->when(! $user->hasRole('Super-Admin'), function ($query) use ($user) {
                $query->where(function ($q) use ($user) {
                    $q->where('id', $user->company_id)->orWhere('created_by', $user->id);
                });
            })->get();

        return view('BackEnd.Challan.index', compact('receipts', 'companies'));
    }

    public function createChallan()
    {
        $companies = Company::when(! Auth::user()->hasRole('Super-Admin'), function ($q) {
            $q->where('id', Auth::user()->company_id);
        })->get();
        $branches = Branch::when(! Auth::user()->hasRole('Super-Admin'), function ($q) {
            $q->where('created_by', Auth::id())
                ->orWhere('id', Auth::user()->branch_id);
        })->latest()->get();
        $parties = Party::where('type', 'Income')->where('status', 'Active')->when(! Auth::user()->hasRole('Super-Admin'), function ($query) {
            $query->where('created_by', Auth::id());
        })->get();

        $categories = Category::where('type', 'Income')->where('status', 'Active')->when(! Auth::user()->hasRole('Super-Admin'), function ($query) {
            $query->where('created_by', Auth::id());
        })->get();

        return view('BackEnd.Challan.challan_create', compact('branches', 'parties', 'categories', 'companies'));
    }

    private function generateReceiptNo()
    {
        return app(ReceiptNumberGenerator::class)->next('receipt_no');
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:Income,Expense,Challan',
            'company_id' => 'nullable',
            'branch_id' => 'required|exists:branches,id',
            'party_id' => 'required|exists:parties,id',
            'receipt_date' => 'required|date',
            'items' => 'required',
        ]);

        DB::beginTransaction();
        try {
            ['items' => $items, 'totals' => $totals] = ItemisedReceipt::calculate($request->items, $request->discount, $request->vat);
            $receipt = Receipt::create([
                'receipt_no' => $this->generateReceiptNo(),
                'type' => $request->type,
                'company_id' => $request->company_id,
                'branch_id' => $request->branch_id,
                'party_id' => $request->party_id,
                'receipt_date' => $request->receipt_date,
                'remarks' => $request->remarks,
                ...$totals,
                'paid_amount' => 0,
                'due_amount' => $totals['total_amount'],
                'payment_status' => 'Pending',
                'status' => 'Completed',
                'created_by' => Auth::id(),
            ]);
            $receipt->items()->createMany($items);
            DB::commit();

            return redirect()->route('challan.show', $receipt->id)->with('success', __('messages.challan_created_successfully'));
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show(Receipt $receipt)
    {
        $receipt->load([
            'company',
            'branch',
            'customerCompany',
            'party',
            'creator',
            'items.category',
            'items.product',
            'items.accountHead',
            'payments.account',
            'payments.paymentType',
            'payments.user',
        ]);
        $totalQty = (float) ($receipt->total_qty ?? $receipt->items->sum('qty'));
        $paymentTypes = PaymentType::where('status', 'Active')->when(! Auth::user()->hasRole('Super-Admin'), function ($query) {
            $query->where('created_by', Auth::id());
        })->get();

        return view('BackEnd.Challan.show', compact('receipt', 'paymentTypes', 'totalQty'));
    }

    public function edit(Receipt $receipt)
    {
        $receipt->load([
            'branch',
            'party',
            'creator',
            'items.category',
            'items.accountHead',
        ]);
        $companies = Company::when(! Auth::user()->hasRole('Super-Admin'), function ($q) {
            $q->where('id', Auth::user()->company_id);
        })->get();
        $branches = Branch::when(! Auth::user()->hasRole('Super-Admin'), function ($q) {
            $q->where('created_by', Auth::id())
                ->orWhere('id', Auth::user()->branch_id);
        })->latest()->get();
        $parties = Party::where('type', 'Income')->where('status', 'Active')->when(! Auth::user()->hasRole('Super-Admin'), function ($query) {
            $query->where('created_by', Auth::id());
        })->get();

        $categories = Category::where('type', 'Income')->where('status', 'Active')->when(! Auth::user()->hasRole('Super-Admin'), function ($query) {
            $query->where('created_by', Auth::id());
        })->get();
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

        return view('BackEnd.Challan.edit', compact('receipt', 'branches', 'parties', 'categories', 'receiptItems', 'companies'));
    }

    public function update(Request $request, Receipt $receipt)
    {
        $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'party_id' => 'required|exists:parties,id',
            'receipt_date' => 'required|date',
            'items' => 'required',
        ]);
        if ($receipt->status === 'Cancelled') {
            return back()->withInput()->with('error', __('messages.cancelled_receipt_cannot_be_updated'));
        }
        DB::beginTransaction();
        try {
            ['items' => $items, 'totals' => $totals] = ItemisedReceipt::calculate($request->items, $request->discount, $request->vat);
            $receipt->update([
                'branch_id' => $request->branch_id,
                'party_id' => $request->party_id,
                'receipt_date' => $request->receipt_date,
                'remarks' => $request->remarks,
                ...$totals,
                ...$receipt->paymentStateFor($totals['total_amount']),
                'updated_by' => auth()->id(),
            ]);
            $receipt->items()->delete();
            $receipt->items()->createMany($items);
            DB::commit();

            return redirect()->route('challan.show', $receipt->id)->with('success', __('messages.challan_updated_successfully'));
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withInput()->with('error', $e->getMessage());
        }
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

        $validated = $request->validate([
            'design' => 'nullable|in:modern,classic,compact,pos',
            'header' => 'nullable|in:yes,no',
            'copy' => 'nullable|in:ORIGINAL,DUPLICATE',
        ]);

        $design = $validated['design'] ?? 'modern';
        $header = $validated['header'] ?? 'yes';
        $copyType = $validated['copy'] ?? 'ORIGINAL';

        return view('BackEnd.Challan.print', compact(
            'receipt',
            'design',
            'header',
            'copyType'
        ));
    }

    public function pdf(Request $request, Receipt $receipt)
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

        $validated = $request->validate([
            'design' => 'nullable|in:modern,classic,compact,pos',
            'header' => 'nullable|in:yes,no',
            'copy' => 'nullable|in:ORIGINAL,DUPLICATE',
        ]);

        $design = $validated['design'] ?? 'modern';
        $header = $validated['header'] ?? 'yes';
        $copyType = $validated['copy'] ?? 'ORIGINAL';

        $data = compact(
            'receipt',
            'design',
            'header',
            'copyType'
        );
        $pdf = $design === 'pos'
            ? $this->narrowReceiptPdf('BackEnd.Challan.pdf', $data)
            : Pdf::loadView('BackEnd.Challan.pdf', $data)->setPaper('a4', 'portrait');

        $this->configureBengaliPdfFont($pdf);

        return $pdf->stream(
            'Challan-'.($receipt->dm_no ?? $receipt->receipt_no).'.pdf'
        );
    }
}
