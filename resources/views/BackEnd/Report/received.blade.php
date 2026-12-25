@extends('BackEnd.Layouts.layout')
@section('title', __('common.money_received_report'))

@section('content')
    <div class="p-5 mt-5">

        {{-- Header --}}
        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
            <div>
                <h4 class="mb-1">{{ __('common.money_received_report') }}</h4>
                <small class="text-muted">{{ __('common.customer_payment_collection_report') }}</small>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-outline-success"
                    href="{{ route('report.received', array_merge(request()->query(), ['export' => 'xlsx'])) }}">{{ __('common.export_excel') }}</a>
                <a class="btn btn-outline-secondary"
                    href="{{ route('report.received', array_merge(request()->query(), ['export' => 'csv'])) }}">{{ __('common.export_csv') }}</a>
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
                <form action="{{ route('report.received') }}" method="GET">
                    <div class="row g-3">

                        <div class="col-md-2">
                            <label class="form-label">{{ __('common.payment_date_range') }}</label>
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
                            <label class="form-label">{{ __('common.customer') }}</label>
                            <select name="customer_id" class="form-select select2">
                                <option value="">{{ __('common.all_customers') }}</option>
                                @foreach ($customers as $customer)
                                    <option value="{{ $customer->id }}"
                                        {{ $customerId == $customer->id ? 'selected' : '' }}>
                                        {{ $customer->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">{{ __('common.payment_type') }}</label>
                            <select name="payment_type_id" class="form-select select2">
                                <option value="">{{ __('common.all_payment_types') }}</option>
                                @foreach ($paymentTypes as $type)
                                    <option value="{{ $type->id }}"
                                        {{ $paymentTypeId == $type->id ? 'selected' : '' }}>
                                        {{ $type->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">{{ __('common.account') }}</label>
                            <select name="account_id" class="form-select select2">
                                <option value="">{{ __('common.all_accounts') }}</option>
                                @foreach ($accounts as $account)
                                    <option value="{{ $account->id }}"
                                        {{ $accountId == $account->id ? 'selected' : '' }}>
                                        {{ $account->account_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">{{ __('common.search') }}</label>
                            <input type="text" name="search" value="{{ $search }}" class="form-control"
                                placeholder="{{ __('common.invoice_so_customer_phone_account') }}">
                        </div>

                        <div class="col-md-2 gap-2 d-flex flex-wrap gap-2 align-items-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-search me-1"></i> {{ __('common.filter') }}
                            </button>

                            <a href="{{ route('report.received') }}" class="btn btn-secondary">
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
                        <small class="text-muted">{{ __('common.total_transactions') }}</small>
                        <h4 class="mb-0">
                            {{ format_number($summary->total_transactions ?? 0) }}
                        </h4>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-start border-info border-4 shadow-sm">
                    <div class="card-body">
                        <small class="text-muted">{{ __('common.total_invoices') }}</small>
                        <h4 class="mb-0">
                            {{ format_number($summary->total_invoices ?? 0) }}
                        </h4>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-start border-success border-4 shadow-sm">
                    <div class="card-body">
                        <small class="text-muted">{{ __('common.total_received') }}</small>
                        <h4 class="mb-0 text-success">
                            ৳{{ format_number($summary->total_received ?? 0, 2) }}
                        </h4>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-start border-warning border-4 shadow-sm">
                    <div class="card-body">
                        <small class="text-muted">{{ __('common.average_payment') }}</small>
                        <h4 class="mb-0">
                            ৳{{ format_number($summary->average_payment ?? 0, 2) }}
                        </h4>
                    </div>
                </div>
            </div>

        </div>

        {{-- Payment Type and Account Summary --}}
        <div class="row g-3 mb-3">

            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <h5 class="mb-0">{{ __('common.payment_type_wise_summary') }}</h5>
                        <div class="d-flex flex-wrap gap-2"><a class="btn btn-sm btn-outline-success"
                                href="{{ route('report.received', array_merge(request()->query(), ['export' => 'xlsx', 'dataset' => 'payment_types'])) }}">{{ __('common.export_excel') }}</a><a
                                class="btn btn-sm btn-outline-secondary"
                                href="{{ route('report.received', array_merge(request()->query(), ['export' => 'csv', 'dataset' => 'payment_types'])) }}">{{ __('common.export_csv') }}</a>
                        </div>
                    </div>

                    <div class="card-body table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>{{ __('common.payment_type') }}</th>
                                    <th class="text-center">{{ __('common.transactions') }}</th>
                                    <th class="text-end">{{ __('common.received') }}</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($paymentTypeWise as $item)
                                    <tr>
                                        <td>{{ $item->payment_type_name ?? __('common.unknown') }}</td>
                                        <td class="text-center">
                                            {{ format_number($item->total_transactions) }}
                                        </td>
                                        <td class="text-end fw-bold">
                                            ৳{{ format_number($item->total_received, 2) }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center">{{ __('common.no_payment_data_found') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                            @if ($paymentTypeWise->count())
                                <tfoot>
                                    <tr>
                                        <th colspan="2">{{ __('common.total') }}</th>
                                        <th class="text-end">
                                            ৳{{ format_number($paymentTypeWise->sum('total_received'), 2) }}
                                        </th>
                                    </tr>
                                </tfoot>
                            @endif
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <h5 class="mb-0">{{ __('common.account_wise_summary') }}</h5>
                        <div class="d-flex flex-wrap gap-2"><a class="btn btn-sm btn-outline-success"
                                href="{{ route('report.received', array_merge(request()->query(), ['export' => 'xlsx', 'dataset' => 'accounts'])) }}">{{ __('common.export_excel') }}</a><a
                                class="btn btn-sm btn-outline-secondary"
                                href="{{ route('report.received', array_merge(request()->query(), ['export' => 'csv', 'dataset' => 'accounts'])) }}">{{ __('common.export_csv') }}</a>
                        </div>
                    </div>

                    <div class="card-body table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>{{ __('common.account') }}</th>
                                    <th class="text-center">{{ __('common.transactions') }}</th>
                                    <th class="text-end">{{ __('common.received') }}</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($accountWise as $item)
                                    <tr>
                                        <td>{{ $item->account_name ?? __('common.unknown_account') }}</td>
                                        <td class="text-center">
                                            {{ format_number($item->total_transactions) }}
                                        </td>
                                        <td class="text-end fw-bold">
                                            ৳{{ format_number($item->total_received, 2) }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center">{{ __('common.no_account_data_found') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                            @if ($accountWise->count())
                                <tfoot>
                                    <tr>
                                        <th colspan="2">{{ __('common.total') }}</th>
                                        <th class="text-end">
                                            ৳{{ format_number($accountWise->sum('total_received'), 2) }}
                                        </th>
                                    </tr>
                                </tfoot>
                            @endif
                        </table>
                    </div>
                </div>
            </div>

        </div>

        {{-- Report Tabs --}}
        <div class="card">
            <div class="card-header">
                <ul class="nav nav-tabs card-header-tabs" role="tablist">

                    <li class="nav-item">
                        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#transactionWise"
                            type="button">
                            {{ __('common.transaction_wise') }}
                        </button>
                    </li>

                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#invoiceWise" type="button">
                            {{ __('common.invoice_wise') }}
                        </button>
                    </li>

                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#customerWise" type="button">
                            {{ __('common.customer_wise') }}
                        </button>
                    </li>

                </ul>
            </div>

            <div class="card-body">
                <div class="tab-content">

                    {{-- {{ __('common.transaction_wise') }} --}}
                    <div class="tab-pane fade show active" id="transactionWise">
                        <div class="d-flex flex-wrap justify-content-end gap-2 mb-3"><a
                                class="btn btn-sm btn-outline-success"
                                href="{{ route('report.received', array_merge(request()->query(), ['export' => 'xlsx', 'dataset' => 'transactions'])) }}">{{ __('common.export_excel') }}</a><a
                                class="btn btn-sm btn-outline-secondary"
                                href="{{ route('report.received', array_merge(request()->query(), ['export' => 'csv', 'dataset' => 'transactions'])) }}">{{ __('common.export_csv') }}</a>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>{{ __('common.payment_date') }}</th>
                                        <th>{{ __('common.receipt_no') }}</th>
                                        <th>{{ __('common.invoice_no') }}</th>
                                        <th>{{ __('common.so_no') }}</th>
                                        <th>{{ __('common.customer') }}</th>
                                        <th>{{ __('common.company') }}</th>
                                        <th>{{ __('common.payment_type') }}</th>
                                        <th>{{ __('common.account') }}</th>
                                        <th class="text-end">{{ __('common.received') }}</th>
                                        <th>{{ __('common.note') }}</th>
                                        <th>{{ __('common.received_by') }}</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($transactions as $key => $item)
                                        <tr>
                                            <td>{{ $transactions->firstItem() + $key }}</td>

                                            <td>
                                                {{ $item->payment_date ? \Carbon\Carbon::parse($item->payment_date)->format('d M Y') : '-' }}
                                            </td>

                                            <td>{{ document_number($item->receipt_no, 'RC-') }}</td>
                                            <td>{{ document_number($item->inv_no, 'INV-') }}</td>
                                            <td>{{ document_number($item->so_no, 'SO-') }}</td>

                                            <td>
                                                <strong>
                                                    {{ $item->customer_name_from_party ?? ($item->customer_name ?? __('common.not_available')) }}
                                                </strong>
                                                <br>
                                                <small class="text-muted">
                                                    {{ $item->customer_phone_from_party ?? ($item->customer_phone ?? '') }}
                                                </small>
                                            </td>

                                            <td>{{ $item->company_name ?? '-' }}</td>

                                            <td>{{ $item->payment_type_name ?? '-' }}</td>

                                            <td>{{ $item->account_name ?? '-' }}</td>

                                            <td class="text-end text-success fw-bold">
                                                {{ format_number($item->amount, 2) }}
                                            </td>

                                            <td>{{ $item->note ?? '-' }}</td>

                                            <td>{{ $item->creator_name ?? '-' }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="12" class="text-center py-4">
                                                {{ __('common.no_received_transactions_found') }}
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>

                                @if ($transactions->count())
                                    <tfoot>
                                        <tr>
                                            <th colspan="9" class="text-end">{{ __('common.current_page_total') }}
                                            </th>
                                            <th class="text-end">
                                                {{ format_number($transactions->sum('amount'), 2) }}
                                            </th>
                                            <th colspan="2"></th>
                                        </tr>
                                    </tfoot>
                                @endif
                            </table>
                            <div class="p-3">
                                {{ $transactions->links() }}
                            </div>
                        </div>
                    </div>

                    {{-- Invoice Wise --}}
                    <div class="tab-pane fade" id="invoiceWise">
                        <div class="d-flex flex-wrap justify-content-end gap-2 mb-3"><a
                                class="btn btn-sm btn-outline-success"
                                href="{{ route('report.received', array_merge(request()->query(), ['export' => 'xlsx', 'dataset' => 'invoices'])) }}">{{ __('common.export_excel') }}</a><a
                                class="btn btn-sm btn-outline-secondary"
                                href="{{ route('report.received', array_merge(request()->query(), ['export' => 'csv', 'dataset' => 'invoices'])) }}">{{ __('common.export_csv') }}</a>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>{{ __('common.receipt_no') }}</th>
                                        <th>{{ __('common.invoice_no') }}</th>
                                        <th>{{ __('common.so_no') }}</th>
                                        <th>{{ __('common.customer') }}</th>
                                        <th>{{ __('common.company') }}</th>
                                        <th class="text-center">{{ __('common.transactions') }}</th>
                                        <th class="text-end">{{ __('common.invoice_total') }}</th>
                                        <th class="text-end">{{ __('common.total_paid') }}</th>
                                        <th class="text-end">{{ __('common.due') }}</th>
                                        <th class="text-end">{{ __('common.received_in_period') }}</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($invoiceWise as $key => $item)
                                        <tr>
                                            <td>{{ $invoiceWise->firstItem() + $key }}</td>

                                            <td>{{ document_number($item->receipt_no, 'RC-') }}</td>
                                            <td>{{ document_number($item->inv_no, 'INV-') }}</td>
                                            <td>{{ document_number($item->so_no, 'SO-') }}</td>

                                            <td>
                                                {{ $item->party_name ?? ($item->customer_name ?? __('common.not_available')) }}
                                                <br>
                                                <small class="text-muted">
                                                    {{ $item->party_phone ?? ($item->customer_phone ?? '') }}
                                                </small>
                                            </td>

                                            <td>{{ $item->company_name ?? '-' }}</td>

                                            <td class="text-center">
                                                {{ format_number($item->total_transactions) }}
                                            </td>

                                            <td class="text-end">
                                                {{ format_number($item->total_amount, 2) }}
                                            </td>

                                            <td class="text-end text-success">
                                                {{ format_number($item->paid_amount, 2) }}
                                            </td>

                                            <td class="text-end text-danger">
                                                {{ format_number($item->due_amount, 2) }}
                                            </td>

                                            <td class="text-end fw-bold text-success">
                                                {{ format_number($item->total_received_in_period, 2) }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="11" class="text-center py-4">
                                                {{ __('common.no_invoice_received_data_found') }}
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            <div class="p-3">
                                {{ $invoiceWise->appends(request()->except('invoice_page'))->links() }}
                            </div>
                        </div>
                    </div>

                    {{-- Customer Wise --}}
                    <div class="tab-pane fade" id="customerWise">
                        <div class="d-flex flex-wrap justify-content-end gap-2 mb-3"><a
                                class="btn btn-sm btn-outline-success"
                                href="{{ route('report.received', array_merge(request()->query(), ['export' => 'xlsx', 'dataset' => 'customers'])) }}">{{ __('common.export_excel') }}</a><a
                                class="btn btn-sm btn-outline-secondary"
                                href="{{ route('report.received', array_merge(request()->query(), ['export' => 'csv', 'dataset' => 'customers'])) }}">{{ __('common.export_csv') }}</a>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>{{ __('common.customer') }}</th>
                                        <th>{{ __('common.phone') }}</th>
                                        <th class="text-center">{{ __('common.invoices') }}</th>
                                        <th class="text-center">{{ __('common.transactions') }}</th>
                                        <th class="text-end">{{ __('common.total_received') }}</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($customerWise as $key => $item)
                                        <tr>
                                            <td>{{ $customerWise->firstItem() + $key }}</td>

                                            <td>
                                                <strong>
                                                    {{ $item->party_name ?? ($item->customer_name ?? __('common.not_available')) }}
                                                </strong>
                                            </td>

                                            <td>
                                                {{ $item->party_phone ?? ($item->customer_phone ?? '-') }}
                                            </td>

                                            <td class="text-center">
                                                {{ format_number($item->total_invoices) }}
                                            </td>

                                            <td class="text-center">
                                                {{ format_number($item->total_transactions) }}
                                            </td>

                                            <td class="text-end fw-bold text-success">
                                                {{ format_number($item->total_received, 2) }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-4">
                                                {{ __('common.no_customer_received_data_found') }}
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            <div class="p-3">
                                {{ $customerWise->appends(request()->except('customer_page'))->links() }}
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>

    {{-- Custom Date Filter --}}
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

            // Keep selected tab after filtering or pagination.
            const tabButtons = document.querySelectorAll('[data-bs-toggle="tab"]');

            tabButtons.forEach(function(button) {
                button.addEventListener('shown.bs.tab', function(event) {
                    if (event.target.dataset.bsTarget) {
                        history.replaceState(null, '', event.target.dataset.bsTarget);
                    }
                });
            });

            if (window.location.hash) {
                const target = document.querySelector(
                    '[data-bs-target="' + window.location.hash + '"]'
                );

                if (target && window.bootstrap) {
                    bootstrap.Tab.getOrCreateInstance(target).show();
                }
            }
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

            .card-header {
                display: block !important;
                padding: 5px !important;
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

            .text-success,
            .text-danger {
                color: #000 !important;
            }
        }
    </style>
@endsection
