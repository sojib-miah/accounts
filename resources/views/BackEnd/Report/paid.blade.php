@extends('BackEnd.Layouts.layout')
@section('title', __('common.money_paid_report'))
@section('content')
    <div class="p-5 mt-5">
        {{-- Header --}}
        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
            <div>
                <h4 class="mb-1">{{ __('common.paid_report') }}</h4>
                <small class="text-muted">
                    {{ __('common.fully_paid_invoices_summary') }}
                </small>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-outline-success"
                    href="{{ route('report.paid', array_merge(request()->query(), ['export' => 'xlsx', 'dataset' => 'customers'])) }}">{{ __('common.export_excel') }}
                    / {{ __('common.customer') }}</a>
                <a class="btn btn-outline-secondary"
                    href="{{ route('report.paid', array_merge(request()->query(), ['export' => 'csv', 'dataset' => 'customers'])) }}">{{ __('common.export_csv') }}
                    / {{ __('common.customer') }}</a>
                <a class="btn btn-outline-success"
                    href="{{ route('report.paid', array_merge(request()->query(), ['export' => 'xlsx', 'dataset' => 'suppliers'])) }}">{{ __('common.export_excel') }}
                    / {{ __('common.supplier') }}</a>
                <a class="btn btn-outline-secondary"
                    href="{{ route('report.paid', array_merge(request()->query(), ['export' => 'csv', 'dataset' => 'suppliers'])) }}">{{ __('common.export_csv') }}
                    / {{ __('common.supplier') }}</a>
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
                <form action="{{ route('report.paid') }}" method="GET">
                    <div class="row g-3">

                        <div class="col-md-2">
                            <label class="form-label">{{ __('common.date_range') }}</label>
                            <select name="period" id="period" class="form-select select2">
                                <option value="all" {{ $period == 'all' ? 'selected' : '' }}>
                                    {{ __('common.all_dates') }}</option>
                                <option value="today" {{ $period == 'today' ? 'selected' : '' }}>{{ __('common.today') }}
                                </option>
                                <option value="yesterday" {{ $period == 'yesterday' ? 'selected' : '' }}>
                                    {{ __('common.yesterday') }}</option>
                                <option value="last7" {{ $period == 'last7' ? 'selected' : '' }}>
                                    {{ __('common.last_7_days') }}</option>
                                <option value="last15" {{ $period == 'last15' ? 'selected' : '' }}>
                                    {{ __('common.last_15_days') }}</option>
                                <option value="last30" {{ $period == 'last30' ? 'selected' : '' }}>
                                    {{ __('common.last_30_days') }}</option>
                                <option value="this_month" {{ $period == 'this_month' ? 'selected' : '' }}>
                                    {{ __('common.this_month') }}
                                </option>
                                <option value="last_month" {{ $period == 'last_month' ? 'selected' : '' }}>
                                    {{ __('common.last_month') }}
                                </option>
                                <option value="this_year" {{ $period == 'this_year' ? 'selected' : '' }}>
                                    {{ __('common.this_year') }}</option>
                                <option value="custom" {{ $period == 'custom' ? 'selected' : '' }}>
                                    {{ __('common.custom_date') }}</option>
                            </select>
                        </div>

                        <div class="col-md-2 custom-date">
                            <label class="form-label">{{ __('common.start_date') }}</label>
                            <input type="date" name="start_date" value="{{ request('start_date') }}"
                                class="form-control">
                        </div>

                        <div class="col-md-2 custom-date">
                            <label class="form-label">{{ __('common.end_date') }}</label>
                            <input type="date" name="end_date" value="{{ request('end_date') }}" class="form-control">
                        </div>

                        @if (auth()->user()->hasRole('Super-Admin'))
                            <div class="col-md-2">
                                <label class="form-label">{{ __('common.company') }}</label>
                                <select name="company_id" class="form-select select2">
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

                        <div class="col-md-2">
                            <label class="form-label">{{ __('common.customer_supplier') }}</label>
                            <select name="party_id" class="form-select select2">
                                <option value="">{{ __('common.all_customers_and_suppliers') }}</option>
                                @foreach ($parties as $party)
                                    <option value="{{ $party->id }}" {{ $partyId == $party->id ? 'selected' : '' }}>
                                        {{ $party->name }}
                                        @if ($party->phone)
                                            - {{ $party->phone }}
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">{{ __('common.search') }}</label>
                            <input type="text" name="search" value="{{ $search }}" class="form-control"
                                placeholder="{{ __('common.invoice_po_so_customer_supplier_phone') }}">
                        </div>

                        <div class="col-md-4 d-flex flex-wrap gap-2 align-items-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-search me-1"></i> {{ __('common.filter') }}
                            </button>

                            <a href="{{ route('report.paid') }}" class="btn btn-secondary">
                                <i class="fa fa-refresh me-1"></i> {{ __('common.reset') }}
                            </a>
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
                        <small class="text-muted">{{ __('common.customer_paid_invoices') }}</small>
                        <div class="d-flex flex-wrap gap-2 align-items-center">
                            <h4 class="mb-0">
                                {{ format_number($customerSummary->total_invoices ?? 0) }}
                            </h4>
                            <small class="text-muted">
                                {{ __('common.qty_colon') }} {{ format_number($customerSummary->total_qty ?? 0, 2) }}
                            </small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-start border-success border-4 shadow-sm">
                    <div class="card-body">
                        <small class="text-muted">{{ __('common.customer_total_received') }}</small>
                        <h4 class="mb-0 text-success">
                            ৳{{ format_number($customerSummary->total_paid ?? 0, 2) }}
                        </h4>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-start border-info border-4 shadow-sm">
                    <div class="card-body">
                        <small class="text-muted">{{ __('common.supplier_paid_invoices') }}</small>
                        <div class="d-flex flex-wrap gap-2 align-items-center">
                            <h4 class="mb-0">
                                {{ format_number($supplierSummary->total_invoices ?? 0) }}
                            </h4>
                            <small class="text-muted">
                                {{ __('common.qty_colon') }} {{ format_number($supplierSummary->total_qty ?? 0, 2) }}
                            </small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-start border-warning border-4 shadow-sm">
                    <div class="card-body">
                        <small class="text-muted">{{ __('common.supplier_total_paid') }}</small>
                        <h4 class="mb-0">
                            ৳{{ format_number($supplierSummary->total_paid ?? 0, 2) }}
                        </h4>
                    </div>
                </div>
            </div>

        </div>

        {{-- Customer and Supplier Main Tabs --}}
        <div class="card">

            <div class="card-header">
                <ul class="nav nav-tabs card-header-tabs" role="tablist">

                    <li class="nav-item">
                        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#customerPaid"
                            type="button">
                            <i class="fa fa-users"></i> {{ __('common.customer_paid') }}
                        </button>
                    </li>

                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#supplierPaid" type="button">
                            <i class="fa fa-truck"></i> {{ __('common.supplier_paid') }}
                        </button>
                    </li>

                </ul>
            </div>

            <div class="card-body">
                <div class="tab-content">

                    {{-- ================================================= --}}
                    {{-- CUSTOMER PAID --}}
                    {{-- ================================================= --}}
                    <div class="tab-pane fade show active" id="customerPaid">

                        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
                            <h5 class="mb-0">{{ __('common.customer_paid_report') }}</h5>
                            <span class="badge bg-success">{{ __('common.fully_paid_sales_invoices') }}</span>
                        </div>

                        <ul class="nav nav-pills mb-3" role="tablist">
                            <li class="nav-item">
                                <button class="nav-link active" data-bs-toggle="tab"
                                    data-bs-target="#customerInvoiceWise" type="button">
                                    {{ __('common.invoice_wise') }}
                                </button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#customerWise"
                                    type="button">
                                    {{ __('common.customer_wise') }}
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content">

                            {{-- Customer Invoice Wise --}}
                            <div class="tab-pane fade show active" id="customerInvoiceWise">

                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover align-middle">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>{{ __('common.date') }}</th>
                                                <th>{{ __('common.receipt_no') }}</th>
                                                <th>{{ __('common.invoice_no') }}</th>
                                                <th>{{ __('common.so_no') }}</th>
                                                <th>{{ __('common.customer') }}</th>
                                                <th>{{ __('common.company') }}</th>
                                                <th>{{ __('common.branch') }}</th>
                                                <th class="text-end">{{ __('common.qty') }}</th>
                                                <th class="text-end">{{ __('common.invoice_amount') }}</th>
                                                <th class="text-end">{{ __('common.paid_amount') }}</th>
                                                <th>{{ __('common.status_label') }}</th>
                                                <th>{{ __('common.created_by') }}</th>
                                                <th>{{ __('common.payment_details') }}</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @forelse($customerInvoices as $key => $invoice)
                                                <tr>
                                                    <td>
                                                        {{ $customerInvoices->firstItem() + $key }}
                                                    </td>

                                                    <td>
                                                        {{ $invoice->receipt_date ? \Carbon\Carbon::parse($invoice->receipt_date)->format('d M Y') : '-' }}
                                                    </td>

                                                    <td>{{ document_number($invoice->receipt_no, 'RC-') }}</td>
                                                    <td>{{ document_number($invoice->inv_no, 'INV-') }}</td>
                                                    <td>{{ document_number($invoice->so_no, 'SO-') }}</td>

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
                                                        {{ format_number($invoice->total_qty, 2) }}
                                                    </td>

                                                    <td class="text-end">
                                                        {{ format_number($invoice->total_amount, 2) }}
                                                    </td>

                                                    <td class="text-end text-success fw-bold">
                                                        {{ format_number($invoice->paid_amount, 2) }}
                                                    </td>

                                                    <td>
                                                        <span class="badge bg-success">{{ __('common.paid') }}</span>
                                                    </td>

                                                    <td>{{ $invoice->creator->name ?? '-' }}</td>

                                                    <td>
                                                        @if ($invoice->payments->count())
                                                            <button class="btn btn-sm btn-outline-primary" type="button"
                                                                data-bs-toggle="collapse"
                                                                data-bs-target="#customerPayments{{ $invoice->id }}">
                                                                <i class="fa fa-eye me-1"></i>
                                                                ({{ $invoice->payments->count() }})
                                                            </button>
                                                        @else
                                                            -
                                                        @endif
                                                    </td>
                                                </tr>

                                                @if ($invoice->payments->count())
                                                    <tr class="collapse" id="customerPayments{{ $invoice->id }}">
                                                        <td colspan="14">
                                                            <strong>{{ __('common.payment_history') }}</strong>

                                                            <div class="table-responsive mt-2">
                                                                <table class="table table-sm table-bordered mb-0">
                                                                    <thead>
                                                                        <tr>
                                                                            <th>{{ __('common.payment_date') }}</th>
                                                                            <th>{{ __('common.payment_type') }}</th>
                                                                            <th>{{ __('common.account') }}</th>
                                                                            <th>{{ __('common.note') }}</th>
                                                                            <th class="text-end">
                                                                                {{ __('common.amount') }}</th>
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
                                                        {{ __('common.no_fully_paid_customer_invoices') }}
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>

                                        @if ($customerInvoices->count())
                                            <tfoot>
                                                <tr>
                                                    <th colspan="8" class="text-end">
                                                        {{ __('common.current_page_total') }}
                                                    </th>
                                                    <th class="text-end">
                                                        {{ format_number($customerInvoices->sum('total_qty'), 2) }}
                                                    </th>
                                                    <th class="text-end">
                                                        {{ format_number($customerInvoices->sum('total_amount'), 2) }}
                                                    </th>
                                                    <th class="text-end">
                                                        {{ format_number($customerInvoices->sum('paid_amount'), 2) }}
                                                    </th>
                                                    <th colspan="3"></th>
                                                </tr>
                                            </tfoot>
                                        @endif
                                    </table>
                                    <div class="p-3">
                                        {{ $customerInvoices->links() }}
                                    </div>
                                </div>
                            </div>

                            {{-- Customer Wise --}}
                            <div class="tab-pane fade" id="customerWise">

                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover align-middle">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>{{ __('common.customer_name') }}</th>
                                                <th>{{ __('common.phone') }}</th>
                                                <th class="text-center">{{ __('common.invoices') }}</th>
                                                <th class="text-end">{{ __('common.total_qty') }}</th>
                                                <th class="text-end">{{ __('common.total_sales') }}</th>
                                                <th class="text-end">{{ __('common.total_received') }}</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @forelse($customerWise as $key => $item)
                                                <tr>
                                                    <td>{{ $customerWise->firstItem() + $key }}</td>

                                                    <td>
                                                        <strong>{{ $item->party_name }}</strong>
                                                    </td>

                                                    <td>{{ $item->party_phone ?: '-' }}</td>

                                                    <td class="text-center">
                                                        {{ format_number($item->total_invoices) }}
                                                    </td>

                                                    <td class="text-end">
                                                        {{ format_number($item->total_qty, 2) }}
                                                    </td>

                                                    <td class="text-end">
                                                        {{ format_number($item->total_amount, 2) }}
                                                    </td>

                                                    <td class="text-end text-success fw-bold">
                                                        {{ format_number($item->total_paid, 2) }}
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="7" class="text-center py-4">
                                                        {{ __('common.no_customer_data_found') }}
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>

                                        @if ($customerWise->count())
                                            <tfoot>
                                                <tr>
                                                    <th colspan="4" class="text-end">
                                                        {{ __('common.current_page_total') }}</th>
                                                    <th class="text-end">
                                                        {{ format_number($customerWise->sum('total_qty'), 2) }}
                                                    </th>
                                                    <th class="text-end">
                                                        {{ format_number($customerWise->sum('total_amount'), 2) }}
                                                    </th>
                                                    <th class="text-end">
                                                        {{ format_number($customerWise->sum('total_paid'), 2) }}
                                                    </th>
                                                </tr>
                                            </tfoot>
                                        @endif
                                    </table>
                                    <div class="p-3">
                                        {{ $customerWise->links() }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ================================================= --}}
                    {{-- SUPPLIER PAID --}}
                    {{-- ================================================= --}}
                    <div class="tab-pane fade" id="supplierPaid">

                        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
                            <h5 class="mb-0">{{ __('common.supplier_paid_report') }}</h5>
                            <span class="badge bg-success">{{ __('common.fully_paid_purchase_invoices') }}</span>
                        </div>

                        <ul class="nav nav-pills mb-3" role="tablist">

                            <li class="nav-item">
                                <button class="nav-link active" data-bs-toggle="tab"
                                    data-bs-target="#supplierInvoiceWise" type="button">
                                    {{ __('common.invoice_wise') }}
                                </button>
                            </li>

                            <li class="nav-item">
                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#supplierWise"
                                    type="button">
                                    {{ __('common.supplier_wise') }}
                                </button>
                            </li>

                        </ul>

                        <div class="tab-content">

                            {{-- Supplier Invoice Wise --}}
                            <div class="tab-pane fade show active" id="supplierInvoiceWise">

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
                                                <th class="text-end">{{ __('common.qty') }}</th>
                                                <th class="text-end">{{ __('common.purchase_amount') }}</th>
                                                <th class="text-end">{{ __('common.paid_amount') }}</th>
                                                <th>{{ __('common.status_label') }}</th>
                                                <th>{{ __('common.created_by') }}</th>
                                                <th>{{ __('common.payment_details') }}</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @forelse($supplierInvoices as $key => $invoice)
                                                <tr>
                                                    <td>
                                                        {{ $supplierInvoices->firstItem() + $key }}
                                                    </td>

                                                    <td>
                                                        {{ $invoice->receipt_date ? \Carbon\Carbon::parse($invoice->receipt_date)->format('d M Y') : '-' }}
                                                    </td>

                                                    <td>{{ document_number($invoice->receipt_no, 'RC-') }}</td>
                                                    <td>{{ document_number($invoice->po_no, 'PO-') }}</td>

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
                                                        {{ format_number($invoice->total_qty, 2) }}
                                                    </td>

                                                    <td class="text-end">
                                                        {{ format_number($invoice->total_amount, 2) }}
                                                    </td>

                                                    <td class="text-end text-success fw-bold">
                                                        {{ format_number($invoice->paid_amount, 2) }}
                                                    </td>

                                                    <td>
                                                        <span class="badge bg-success">{{ __('common.paid') }}</span>
                                                    </td>

                                                    <td>{{ $invoice->creator->name ?? '-' }}</td>

                                                    <td>
                                                        @if ($invoice->payments->count())
                                                            <button class="btn btn-sm btn-outline-primary" type="button"
                                                                data-bs-toggle="collapse"
                                                                data-bs-target="#supplierPayments{{ $invoice->id }}">
                                                                <i class="fa fa-eye me-1"></i>
                                                                ({{ $invoice->payments->count() }})
                                                            </button>
                                                        @else
                                                            -
                                                        @endif
                                                    </td>
                                                </tr>

                                                @if ($invoice->payments->count())
                                                    <tr class="collapse" id="supplierPayments{{ $invoice->id }}">
                                                        <td colspan="13">
                                                            <strong>{{ __('common.payment_history') }}</strong>

                                                            <div class="table-responsive mt-2">
                                                                <table class="table table-sm table-bordered mb-0">
                                                                    <thead>
                                                                        <tr>
                                                                            <th>{{ __('common.payment_date') }}</th>
                                                                            <th>{{ __('common.payment_type') }}</th>
                                                                            <th>{{ __('common.account') }}</th>
                                                                            <th>{{ __('common.note') }}</th>
                                                                            <th class="text-end">
                                                                                {{ __('common.amount') }}</th>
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
                                                    <td colspan="13" class="text-center py-4">
                                                        {{ __('common.no_fully_paid_supplier_invoices') }}
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>

                                        @if ($supplierInvoices->count())
                                            <tfoot>
                                                <tr>
                                                    <th colspan="7" class="text-end">
                                                        {{ __('common.current_page_total') }}
                                                    </th>
                                                    <th class="text-end">
                                                        {{ format_number($supplierInvoices->sum('total_qty'), 2) }}
                                                    </th>
                                                    <th class="text-end">
                                                        {{ format_number($supplierInvoices->sum('total_amount'), 2) }}
                                                    </th>
                                                    <th class="text-end">
                                                        {{ format_number($supplierInvoices->sum('paid_amount'), 2) }}
                                                    </th>
                                                    <th colspan="3"></th>
                                                </tr>
                                            </tfoot>
                                        @endif
                                    </table>
                                    <div class="p-3">
                                        {{ $supplierInvoices->links() }}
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
                                                <th class="text-center">{{ __('common.invoices') }}</th>
                                                <th class="text-end">{{ __('common.total_qty') }}</th>
                                                <th class="text-end">{{ __('common.total_purchase') }}</th>
                                                <th class="text-end">{{ __('common.total_paid') }}</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @forelse($supplierWise as $key => $item)
                                                <tr>
                                                    <td>{{ $supplierWise->firstItem() + $key }}</td>

                                                    <td>
                                                        <strong>{{ $item->party_name }}</strong>
                                                    </td>

                                                    <td>{{ $item->party_phone ?: '-' }}</td>

                                                    <td class="text-center">
                                                        {{ format_number($item->total_invoices) }}
                                                    </td>

                                                    <td class="text-end">
                                                        {{ format_number($item->total_qty, 2) }}
                                                    </td>

                                                    <td class="text-end">
                                                        {{ format_number($item->total_amount, 2) }}
                                                    </td>

                                                    <td class="text-end text-success fw-bold">
                                                        {{ format_number($item->total_paid, 2) }}
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="7" class="text-center py-4">
                                                        {{ __('common.no_supplier_data_found') }}
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>

                                        @if ($supplierWise->count())
                                            <tfoot>
                                                <tr>
                                                    <th colspan="4" class="text-end">
                                                        {{ __('common.current_page_total') }}</th>
                                                    <th class="text-end">
                                                        {{ format_number($supplierWise->sum('total_qty'), 2) }}
                                                    </th>
                                                    <th class="text-end">
                                                        {{ format_number($supplierWise->sum('total_amount'), 2) }}
                                                    </th>
                                                    <th class="text-end">
                                                        {{ format_number($supplierWise->sum('total_paid'), 2) }}
                                                    </th>
                                                </tr>
                                            </tfoot>
                                        @endif
                                    </table>
                                    <div class="p-3">
                                        {{ $supplierWise->links() }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- Date Filter and Tab Handling --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const period = document.getElementById('period');
            const customFields = document.querySelectorAll('.custom-date');

            function toggleCustomDate() {
                const show = period.value === 'custom';
                customFields.forEach(function(field) {
                    field.style.display = show ? 'block' : 'none';
                });
            }
            period.addEventListener('change', toggleCustomDate);
            toggleCustomDate();
            // Restore active main and inner tab after page load.
            function activateTabFromHash() {
                const hash = window.location.hash;
                if (!hash) return;
                const target = document.querySelector(
                    '[data-bs-target="' + hash + '"]'
                );
                if (target && window.bootstrap) {
                    bootstrap.Tab.getOrCreateInstance(target).show();
                }
            }
            document.querySelectorAll('[data-bs-toggle="tab"]').forEach(function(button) {
                button.addEventListener('shown.bs.tab', function(event) {
                    const target = event.target.getAttribute('data-bs-target');
                    if (target) {
                        history.replaceState(null, '', target);
                    }
                });
            });
            activateTabFromHash();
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
                font-size: 9px !important;
            }

            .table th,
            .table td {
                padding: 4px !important;
            }

            .text-success {
                color: #000 !important;
            }

            .badge {
                border: 1px solid #000;
                color: #000 !important;
                background: #fff !important;
            }
        }
    </style>
@endsection
