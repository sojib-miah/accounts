<?php

namespace App\Http\Controllers\BackEnd;

use App\Exports\ReceiptListExport;
use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Receipt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class PaymentDetailesController extends Controller
{
    public function expenseDetails(Request $request)
    {
        $user = Auth::user();

        $query = Receipt::with([
            'party',
            'branch',
            'items.accountHead',
            'payments.paymentType',
            'creator',
            'company',
            'returns',
        ])->where('type', 'Expense')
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
                    });
            });
        }

        // Payment Status
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        // Date Filter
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
            $format = strtolower($request->string('export')->value());
            abort_unless(in_array($format, ['xlsx', 'csv'], true), 422);

            return Excel::download(new ReceiptListExport(clone $query), 'expense-details.'.$format, $format === 'csv' ? \Maatwebsite\Excel\Excel::CSV : null);
        }
        $receipts = $query->latest()->paginate(10)->withQueryString();

        // Summary Query
        $summary = Receipt::where('type', 'Expense')
            ->where('status', '!=', 'Cancelled')
            ->when(! $user->hasRole('Super-Admin'), function ($query) use ($user) {
                $query->where('created_by', $user->id);
            });
        $todayExpense = (clone $summary)->whereDate('receipt_date', today())->sum('total_amount');
        $monthExpense = (clone $summary)->whereMonth('receipt_date', now()->month)->whereYear('receipt_date', now()->year)->sum('total_amount');
        $yearExpense = (clone $summary)->whereYear('receipt_date', now()->year)->sum('total_amount');

        $totalExpense = (clone $summary)->sum('total_amount');
        $totalPaid = (clone $summary)->sum('paid_amount');
        $totalDue = (clone $summary)->sum('due_amount');

        $companies = Company::orderBy('name')
            ->when(! $user->hasRole('Super-Admin'), function ($query) use ($user) {
                $query->where(function ($q) use ($user) {
                    $q->where('id', $user->company_id)->orWhere('created_by', $user->id);
                });
            })->get();

        return view(
            'BackEnd.Report.expense_details',
            compact(
                'receipts',
                'todayExpense',
                'monthExpense',
                'yearExpense',
                'totalExpense',
                'totalPaid',
                'totalDue',
                'companies'
            )
        );
    }

    public function incomeInvoice(Request $request)
    {
        $user = Auth::user();
        $baseQuery = Receipt::where('type', 'Sales-Order')
            ->where('is_invoice', true)
            ->when(
                ! $user->hasRole('Super-Admin'),
                function ($query) use ($user) {
                    $query->where('created_by', $user->id);
                }
            );

        $query = (clone $baseQuery)->with([
            'party',
            'company',
            'branch',
            'items.accountHead',
            'items.product',
            'payments.paymentType',
            'payments.account',
            'creator',
            'returns',
        ]);

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('receipt_no', 'like', "%{$search}%")
                    ->orWhere('inv_no', 'like', "%{$search}%")
                    ->orWhere('so_no', 'like', "%{$search}%")
                    ->orWhere('remarks', 'like', "%{$search}%")
                    ->orWhereHas('party', function ($party) use ($search) {
                        $party->where('name', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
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
            $format = strtolower($request->string('export')->value());
            abort_unless(in_array($format, ['xlsx', 'csv'], true), 422);

            return Excel::download(new ReceiptListExport(clone $query), 'income-invoices.'.$format, $format === 'csv' ? \Maatwebsite\Excel\Excel::CSV : null);
        }
        $receipts = $query->latest('receipt_date')->latest('id')->paginate(10)->withQueryString();
        $summary = (clone $baseQuery)->where('status', '!=', 'Cancelled');
        $totals = Receipt::netTotals($summary);
        $todayIncome = Receipt::netTotals((clone $summary)->whereDate('receipt_date', today()))['total_amount'];
        $monthIncome = Receipt::netTotals((clone $summary)->whereMonth('receipt_date', now()->month)->whereYear('receipt_date', now()->year))['total_amount'];
        $yearIncome = Receipt::netTotals((clone $summary)->whereYear('receipt_date', now()->year))['total_amount'];
        $totalIncome = $totals['total_amount'];
        $totalPaid = $totals['total_paid'];
        $totalDue = $totals['total_due'];
        $totalInvoice = (clone $summary)->count();
        $paidInvoice = (clone $summary)->where('payment_status', 'Paid')->count();
        $partialInvoice = (clone $summary)->where('payment_status', 'Partial')->count();
        $pendingInvoice = (clone $summary)->where('payment_status', 'Pending')->count();

        $companies = Company::orderBy('name')
            ->when(! $user->hasRole('Super-Admin'), function ($query) use ($user) {
                $query->where(function ($q) use ($user) {
                    $q->where('id', $user->company_id)->orWhere('created_by', $user->id);
                });
            })->get();

        return view(
            'BackEnd.Report.income_invoice',
            compact(
                'receipts',
                'todayIncome',
                'monthIncome',
                'yearIncome',
                'totalIncome',
                'totalPaid',
                'totalDue',
                'totalInvoice',
                'paidInvoice',
                'partialInvoice',
                'pendingInvoice',
                'companies'
            )
        );
    }
}
