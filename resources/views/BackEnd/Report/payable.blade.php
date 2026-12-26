@extends('BackEnd.Layouts.layout')
@section('title', __('common.payable_report'))
@section('content')
    <div class="p-5 mt-5">

        {{-- Page Header --}}
        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
            <div>
                <h4 class="mb-1">{{ __('common.payable_report_title') }}</h4>
                <small class="text-muted">
                    {{ __('common.outstanding_purchase_supplier_balances') }}
                </small>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-outline-success"
                    href="{{ route('report.payable', array_merge(request()->query(), ['export' => 'xlsx'])) }}">{{ __('common.export_excel') }}</a>
                <a class="btn btn-outline-secondary"
                    href="{{ route('report.payable', array_merge(request()->query(), ['export' => 'csv'])) }}">{{ __('common.export_csv') }}</a>
                {{-- <button type="button" onclick="window.print()" class="btn btn-primary">
                    <i class="fa fa-print"></i> {{ __('common.print_report') }}
                </button> --}}
            </div>
        </div>

        {{-- Filters --}}
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0">{{ __('common.report_filters') }}</h5>
            </div>

            <div class="card-body">
                <form action="{{ route('report.payable') }}" method="GET">
                    <div class="row g-3">
                        {{-- Date Range --}}
                        <div class="col-12 col-sm-6 col-lg-3 col-xl-2">
                            <label class="form-label">{{ __('common.date_range') }}</label>
                            <select name="period" id="period" class="form-select select2 w-100">
                                <option value="all" {{ $period == 'all' ? 'selected' : '' }}>
                                    {{ __('common.all_dates') }}
                                </option>
                                <option value="today" {{ $period == 'today' ? 'selected' : '' }}>
                                    {{ __('common.today') }}
                                </option>
                                <option value="yesterday" {{ $period == 'yesterday' ? 'selected' : '' }}>
                                    {{ __('common.yesterday') }}
                                </option>
                                <option value="last7" {{ $period == 'last7' ? 'selected' : '' }}>
                                    {{ __('common.last_7_days') }}
                                </option>
                                <option value="last15" {{ $period == 'last15' ? 'selected' : '' }}>
                                    {{ __('common.last_15_days') }}
                                </option>
                                <option value="last30" {{ $period == 'last30' ? 'selected' : '' }}>
                                    {{ __('common.last_30_days') }}
                                </option>
                                <option value="this_month" {{ $period == 'this_month' ? 'selected' : '' }}>
                                    {{ __('common.this_month') }}
                                </option>
                                <option value="last_month" {{ $period == 'last_month' ? 'selected' : '' }}>
                                    {{ __('common.last_month') }}
                                </option>
                                <option value="this_year" {{ $period == 'this_year' ? 'selected' : '' }}>
                                    {{ __('common.this_year') }}
                                </option>
                                <option value="custom" {{ $period == 'custom' ? 'selected' : '' }}>
                                    {{ __('common.custom_date') }}
                                </option>
                            </select>
                        </div>

                        {{-- Start Date --}}
                        <div class="col-12 col-sm-6 col-lg-3 col-xl-2 custom-date">
                            <label class="form-label">{{ __('common.start_date') }}</label>
                            <input type="date" name="start_date" value="{{ request('start_date') }}"
                                class="form-control">
                        </div>

                        {{-- End Date --}}
                        <div class="col-12 col-sm-6 col-lg-3 col-xl-2 custom-date">
                            <label class="form-label">{{ __('common.end_date') }}</label>
                            <input type="date" name="end_date" value="{{ request('end_date') }}" class="form-control">
                        </div>

                        {{-- Company --}}
                        @if (auth()->user()->hasRole('Super-Admin'))
                            <div class="col-12 col-sm-6 col-lg-3 col-xl-2">
                                <label class="form-label">{{ __('common.company') }}</label>
                                <select name="company_id" class="form-select select2 w-100">
                                    <option value="">{{ __('common.all_companies') }}</option>
                                    @foreach ($companies as $company)
                                        <option value="{{ $company->id }}"
                                            {{ $companyId == $company->id ? 'selected' : '' }}>
                                            {{ $company->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        {{-- Supplier --}}
                        <div class="col-12 col-sm-6 col-lg-3 col-xl-2">
                            <label class="form-label">{{ __('common.supplier') }}</label>
                            <select name="supplier_id" class="form-select select2 w-100">
                                <option value="">{{ __('common.all_suppliers') }}</option>
                                @foreach ($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}"
                                        {{ $supplierId == $supplier->id ? 'selected' : '' }}>
                                        {{ $supplier->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Payment Status --}}
                        <div class="col-12 col-sm-6 col-lg-3 col-xl-2">
                            <label class="form-label">{{ __('common.payment_status') }}</label>
                            <select name="payment_status" class="form-select select2 w-100">
                                <option value="">{{ __('common.all_status') }}</option>
                                <option value="Pending" {{ $paymentStatus == 'Pending' ? 'selected' : '' }}>
                                    {{ __('common.pending') }}
                                </option>
                                <option value="Partial" {{ $paymentStatus == 'Partial' ? 'selected' : '' }}>
                                    {{ __('common.partial') }}
                                </option>
                                <option value="Paid" {{ $paymentStatus == 'Paid' ? 'selected' : '' }}>
                                    {{ __('common.paid') }}
                                </option>
                            </select>
                        </div>

                        {{-- Search --}}
                        <div class="col-12 col-sm-6 col-lg-6 col-xl-3">
                            <label class="form-label">{{ __('common.search') }}</label>
                            <input type="text" name="search" value="{{ $search }}" class="form-control"
                                placeholder="{{ __('common.po_invoice_receipt_supplier_phone') }}">
                        </div>

                        {{-- Filter & Reset --}}
                        <div class="col-12 col-sm-6 col-lg-6 col-xl-3">
                            <label class="form-label d-none d-sm-block">&nbsp;</label>
                            <div class="row g-2">
                                <div class="col-6">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="fa fa-search me-1"></i>
                                        {{ __('common.filter') }}
                                    </button>
                                </div>

                                <div class="col-6">
                                    <a href="{{ route('report.payable') }}" class="btn btn-secondary w-100">
                                        <i class="fa fa-refresh me-1"></i>
                                        {{ __('common.reset') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Summary Cards --}}
        <div class="row g-3 mb-3">

            <div class="col-md-3">
                <div class="card border-start border-primary border-4 shadow-sm">
                    <div class="card-body">
                        <small class="text-muted">{{ __('common.total_purchase_invoices') }}</small>
                        <div class="d-flex flex-wrap gap-3 align-items-center">
                            <h4 class="mb-0">{{ format_number($summary->total_invoices ?? 0) }}</h4>
                            <small class="text-muted">
                                {{ __('common.qty_colon') }} {{ format_number($summary->total_qty ?? 0, 2) }}
                            </small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-start border-info border-4 shadow-sm">
                    <div class="card-body">
                        <small class="text-muted">{{ __('common.total_purchase') }}</small>
                        <h4 class="mb-0">
                            ৳{{ format_number($summary->total_purchase ?? 0, 2) }}
                        </h4>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-start border-success border-4 shadow-sm">
                    <div class="card-body">
                        <small class="text-muted">{{ __('common.total_paid') }}</small>
                        <h4 class="mb-0 text-success">
                            ৳{{ format_number($summary->total_paid ?? 0, 2) }}
                        </h4>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-start border-danger border-4 shadow-sm">
                    <div class="card-body">
                        <small class="text-muted">{{ __('common.total_payable_due') }}</small>
                        <h4 class="mb-0 text-danger">
                            ৳{{ format_number($summary->total_due ?? 0, 2) }}
                        </h4>
                    </div>
                </div>
            </div>

        </div>

        {{-- Aging Summary --}}
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0">{{ __('common.payable_aging_summary') }}</h5>
                <small class="text-muted">
                    {{ __('common.invoice_age_purchase_receipt_date') }}
                </small>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-3">
                        <div class="p-3 bg-light rounded">
                            <small class="text-muted">{{ __('common.days_0_30') }}</small>
                            <h5 class="mb-0">
                                ৳{{ format_number($aging->days_0_30 ?? 0, 2) }}
                            </h5>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="p-3 bg-light rounded">
                            <small class="text-muted">{{ __('common.days_31_60') }}</small>
                            <h5 class="mb-0">
                                ৳{{ format_number($aging->days_31_60 ?? 0, 2) }}
                            </h5>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="p-3 bg-light rounded">
                            <small class="text-muted">{{ __('common.days_61_90') }}</small>
                            <h5 class="mb-0">
                                ৳{{ format_number($aging->days_61_90 ?? 0, 2) }}
                            </h5>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="p-3 bg-light rounded">
                            <small class="text-muted">{{ __('common.last_90_days') }}</small>
                            <h5 class="mb-0 text-danger">
                                ৳{{ format_number($aging->days_over_90 ?? 0, 2) }}
                            </h5>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- Report Tabs --}}
        <div class="card">

            <div class="card-header">
                <ul class="nav nav-tabs card-header-tabs" id="payableTabs" role="tablist">

                    <li class="nav-item">
                        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#invoiceWise"
                            type="button">
                            {{ __('common.invoice_wise') }}
                        </button>
                    </li>

                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#supplierWise" type="button">
                            {{ __('common.supplier_wise') }}
                        </button>
                    </li>

                </ul>
            </div>

            <div class="card-body">
                <div class="tab-content">

                    {{-- Invoice Wise --}}
                    <div class="tab-pane fade show active" id="invoiceWise">

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>{{ __('common.date') }}</th>
                                        <th>{{ __('common.receipt_no') }}</th>
                                        <th>{{ __('common.po_no') }}</th>
                                        <th>{{ __('common.supplier') }}</th>
                                        <th>{{ __('common.company') }}</th>
                                        <th>{{ __('common.branch') }}</th>
                                        <th class="text-end">{{ __('common.total') }}</th>
                                        <th class="text-end">{{ __('common.paid') }}</th>
                                        <th class="text-end">{{ __('common.due') }}</th>
                                        <th class="text-center">{{ __('common.age') }}</th>
                                        <th class="text-center">{{ __('common.status_label') }}</th>
                                        <th class="text-center">{{ __('common.created_by') }}</th>
                                        <th class="text-center">{{ __('common.payment_details') }}</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($invoices as $key => $invoice)
                                        <tr>
                                            <td>{{ $invoices->firstItem() + $key }}</td>

                                            <td>
                                                {{ \Carbon\Carbon::parse($invoice->receipt_date)->format('d M Y') }}
                                            </td>

                                            <td>
                                                {{ document_number($invoice->receipt_no, 'RC-') }}
                                            </td>

                                            <td>
                                                {{ document_number($invoice->po_no, 'PO-') }}
                                            </td>

                                            <td>
                                                <strong>
                                                    {{ $invoice->party->name ?? ($invoice->customer_name ?? __('common.not_available')) }}
                                                </strong>
                                                <br>
                                                <small class="text-muted">
                                                    {{ $invoice->party->phone ?? ($invoice->customer_phone ?? '') }}
                                                </small>
                                            </td>

                                            <td>{{ $invoice->company->name ?? '-' }}</td>

                                            <td>{{ $invoice->branch->name ?? '-' }}</td>

                                            <td class="text-end">
                                                {{ format_number($invoice->total_amount, 2) }}
                                            </td>

                                            <td class="text-end text-success">
                                                {{ format_number($invoice->paid_amount, 2) }}
                                            </td>

                                            <td class="text-end text-danger fw-bold">
                                                {{ format_number($invoice->due_amount, 2) }}
                                            </td>

                                            <td class="text-center">
                                                {{ max(0, (int) $invoice->age_days) }} {{ __('common.days') }}
                                            </td>

                                            <td class="text-center">
                                                @if ($invoice->payment_status == 'Paid')
                                                    <span class="badge bg-success">{{ __('common.paid') }}</span>
                                                @elseif($invoice->payment_status == 'Partial')
                                                    <span
                                                        class="badge bg-warning text-dark">{{ __('common.partial') }}</span>
                                                @else
                                                    <span class="badge bg-danger">{{ __('common.pending') }}</span>
                                                @endif
                                            </td>

                                            <td class="text-center">{{ $invoice->creator->name ?? '-' }}</td>

                                            <td class="text-center">
                                                @if ($invoice->payments->count())
                                                    <button class="btn btn-sm btn-outline-primary" type="button"
                                                        data-bs-toggle="collapse"
                                                        data-bs-target="#payments{{ $invoice->id }}">
                                                        {{ __('common.view') }} ({{ $invoice->payments->count() }})
                                                    </button>
                                                @else
                                                    -
                                                @endif
                                            </td>
                                        </tr>

                                        @if ($invoice->payments->count())
                                            <tr class="collapse" id="payments{{ $invoice->id }}">
                                                <td colspan="14">
                                                    <strong>{{ __('common.payment_history') }}</strong>

                                                    <div class="table-responsive mt-2">
                                                        <table class="table table-sm table-bordered mb-0">
                                                            <thead>
                                                                <tr>
                                                                    <th>{{ __('common.date') }}</th>
                                                                    <th>{{ __('common.payment_type') }}</th>
                                                                    <th>{{ __('common.account') }}</th>
                                                                    <th>{{ __('common.note') }}</th>
                                                                    <th class="text-end">{{ __('common.amount') }}</th>
                                                                </tr>
                                                            </thead>

                                                            <tbody>
                                                                @foreach ($invoice->payments as $payment)
                                                                    <tr>
                                                                        <td>
                                                                            {{ $payment->payment_date ? \Carbon\Carbon::parse($payment->payment_date)->format('d M Y') : '-' }}
                                                                        </td>

                                                                        <td>
                                                                            {{ $payment->paymentType->name ?? '-' }}
                                                                        </td>

                                                                        <td>
                                                                            {{ $payment->account->account_name ?? '-' }}
                                                                        </td>

                                                                        <td>{{ $payment->note ?? '-' }}</td>

                                                                        <td class="text-end">
                                                                            {{ format_number($payment->amount, 2) }}
                                                                        </td>
                                                                    </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endif

                                    @empty
                                        <tr>
                                            <td colspan="14" class="text-center py-4">
                                                {{ __('common.no_payable_records_found') }}
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>

                                @if ($invoices->count())
                                    <tfoot>
                                        <tr>
                                            <th colspan="7" class="text-end">{{ __('common.current_page_total') }}
                                            </th>
                                            <th class="text-end">
                                                {{ format_number($invoices->sum('total_amount'), 2) }}
                                            </th>
                                            <th class="text-end">
                                                {{ format_number($invoices->sum('paid_amount'), 2) }}
                                            </th>
                                            <th class="text-end">
                                                {{ format_number($invoices->sum('due_amount'), 2) }}
                                            </th>
                                            <th colspan="4"></th>
                                        </tr>
                                    </tfoot>
                                @endif
                            </table>
                            <div class="p-3">
                                {{ $invoices->links() }}
                            </div>
                        </div>
                    </div>

                    {{-- Supplier Wise --}}
                    <div class="tab-pane fade" id="supplierWise">

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>{{ __('party.supplier_name') }}</th>
                                        <th>{{ __('common.phone') }}</th>
                                        <th class="text-center">{{ __('common.total_invoices') }}</th>
                                        <th class="text-end">{{ __('common.total_purchase') }}</th>
                                        <th class="text-end">{{ __('common.total_paid') }}</th>
                                        <th class="text-end">{{ __('common.total_due') }}</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($supplierWise as $key => $supplier)
                                        <tr>
                                            <td>{{ $supplierWise->firstItem() + $key }}</td>

                                            <td>
                                                <strong>{{ $supplier->supplier_name }}</strong>
                                            </td>

                                            <td>{{ $supplier->supplier_phone ?: '-' }}</td>

                                            <td class="text-center">
                                                {{ format_number($supplier->total_invoices) }}
                                            </td>

                                            <td class="text-end">
                                                {{ format_number($supplier->total_purchase, 2) }}
                                            </td>

                                            <td class="text-end text-success">
                                                {{ format_number($supplier->total_paid, 2) }}
                                            </td>

                                            <td class="text-end text-danger fw-bold">
                                                {{ format_number($supplier->total_due, 2) }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center py-4">
                                                {{ __('common.no_supplier_payable_records_found') }}
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            <div class="mt-3">
                                {{ $supplierWise->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- Custom Date Visibility --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const period = document.getElementById('period');
            const customDateFields = document.querySelectorAll('.custom-date');

            function toggleCustomDate() {
                const show = period.value === 'custom';

                customDateFields.forEach(function(field) {
                    field.style.display = show ? 'block' : 'none';
                });
            }
            period.addEventListener('change', toggleCustomDate);
            toggleCustomDate();
        });
    </script>

    {{-- Print Style --}}
    <style>
        @media print {
            @page {
                margin: 20mm 12mm 24mm;
            }

            body {
                background: #fff !important;
            }

            .sidebar,
            .main-sidebar,
            .navbar,
            .header,
            .card-header,
            form,
            button,
            .pagination,
            .btn {
                display: none !important;
            }

            .card {
                border: 0 !important;
                box-shadow: none !important;
            }

            .card-body {
                padding: 5px !important;
            }

            .tab-pane {
                display: block !important;
                opacity: 1 !important;
            }

            .table {
                font-size: 10px !important;
            }

            .table th,
            .table td {
                padding: 4px !important;
            }

            .collapse {
                display: table-row !important;
            }

            .text-danger {
                color: #000 !important;
            }
        }
    </style>
@endsection
