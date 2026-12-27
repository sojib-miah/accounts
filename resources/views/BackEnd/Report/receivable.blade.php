@extends('BackEnd.Layouts.layout')

@section('title', __('common.receivable_report'))

@section('content')

    <div class="p-5 mt-5">

        {{-- Header --}}
        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-1">{{ __('common.accounts_receivable_report') }}</h4>
                <p class="text-muted mb-0">{{ __('common.outstanding_customer_invoices_collection_details') }}</p>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-outline-success"
                    href="{{ route('report.receivable', array_merge(request()->query(), ['export' => 'xlsx'])) }}">{{ __('common.export_excel') }}</a>
                <a class="btn btn-outline-secondary"
                    href="{{ route('report.receivable', array_merge(request()->query(), ['export' => 'csv'])) }}">{{ __('common.export_csv') }}</a>
                {{-- <button type="button" onclick="window.print()" class="btn btn-primary">
                    <i class="fa fa-print me-1"></i> {{ __('common.print_report') }}
                </button> --}}
            </div>
        </div>

        {{-- Filters --}}
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white">
                <h6 class="mb-0">
                    <i class="fa fa-filter me-1"></i> {{ __('common.report_filters') }}
                </h6>
            </div>

            <div class="card-body">
                <form action="{{ route('report.receivable') }}" method="GET">

                    <div class="row g-3">

                        <div class="col-md-3">
                            <label class="form-label">{{ __('common.date_range') }}</label>
                            <select name="period" id="period" class="form-select select2">
                                <option value="all" @selected($period == 'all')>{{ __('common.all_time') }}</option>
                                <option value="today" @selected($period == 'today')>{{ __('common.today') }}</option>
                                <option value="yesterday" @selected($period == 'yesterday')>{{ __('common.yesterday') }}
                                </option>
                                <option value="last_7_days" @selected($period == 'last_7_days')>{{ __('common.last_7_days') }}
                                </option>
                                <option value="last_15_days" @selected($period == 'last_15_days')>{{ __('common.last_15_days') }}
                                </option>
                                <option value="last_30_days" @selected($period == 'last_30_days')>{{ __('common.last_30_days') }}
                                </option>
                                <option value="this_month" @selected($period == 'this_month')>{{ __('common.this_month') }}
                                </option>
                                <option value="last_month" @selected($period == 'last_month')>{{ __('common.last_month') }}
                                </option>
                                <option value="this_year" @selected($period == 'this_year')>{{ __('common.this_year') }}
                                </option>
                                <option value="custom" @selected($period == 'custom')>{{ __('common.custom_date') }}</option>
                            </select>
                        </div>

                        <div class="col-md-2 custom-date">
                            <label class="form-label">{{ __('common.from_date') }}</label>
                            <input type="date" name="from_date" value="{{ request('from_date') }}" class="form-control">
                        </div>

                        <div class="col-md-2 custom-date">
                            <label class="form-label">{{ __('common.to_date') }}</label>
                            <input type="date" name="to_date" value="{{ request('to_date') }}" class="form-control">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">{{ __('common.company') }}</label>
                            <select name="company_id" class="form-select select2">
                                <option value="">{{ __('common.all_companies') }}</option>
                                @foreach ($companies as $company)
                                    <option value="{{ $company->id }}" @selected($companyId == $company->id)>
                                        {{ $company->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">{{ __('common.customer_name') }}</label>
                            <input type="text" name="customer_name" value="{{ $customerName }}" class="form-control"
                                placeholder="{{ __('common.search_customer_name') }}">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">{{ __('common.search_invoice_order') }}</label>
                            <input type="text" name="search" value="{{ $search }}" class="form-control"
                                placeholder="{{ __('common.invoice_so_phone') }}">
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">{{ __('common.payment_status') }}</label>
                            <select name="payment_status" class="form-select select2">
                                <option value="">{{ __('common.all') }}</option>
                                <option value="Pending" @selected($paymentStatus == 'Pending')>{{ __('common.pending') }}</option>
                                <option value="Partial" @selected($paymentStatus == 'Partial')>{{ __('common.partial') }}</option>
                                <option value="Paid" @selected($paymentStatus == 'Paid')>{{ __('common.paid') }}</option>
                            </select>
                        </div>

                        <div class="col-md-4 d-flex flex-wrap align-items-end gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-search me-1"></i> {{ __('common.apply_filter') }}
                            </button>

                            <a href="{{ route('report.receivable') }}" class="btn btn-secondary">
                                <i class="fa fa-refresh me-1"></i> {{ __('common.reset') }}
                            </a>
                        </div>

                    </div>
                </form>
            </div>
        </div>

        {{-- Summary Cards --}}
        <div class="row g-3 mb-4">

            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted small">{{ __('common.total_receivable') }}</div>
                        <h4 class="mb-0 text-danger">
                            ৳{{ format_number($summary->total_receivable, 2) }}
                        </h4>
                        <small class="text-muted">{{ __('common.outstanding_amount') }}</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted small">{{ __('common.total_invoices') }}</div>
                        <h4 class="mb-0 text-primary">
                            {{ format_number($summary->total_invoices) }}
                        </h4>
                        <small class="text-muted">{{ __('common.unpaid_partially_paid') }}</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted small">{{ __('common.invoice_amount') }}</div>
                        <h4 class="mb-0">
                            ৳{{ format_number($summary->total_invoice_amount, 2) }}
                        </h4>
                        <small class="text-muted">{{ __('common.total_sales_amount') }}</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted small">{{ __('common.total_received') }}</div>
                        <h4 class="mb-0 text-success">
                            ৳{{ format_number($summary->total_received, 2) }}
                        </h4>
                        <small class="text-muted">{{ __('common.collected_against_these_invoices') }}</small>
                    </div>
                </div>
            </div>

        </div>

        {{-- Aging Summary --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white">
                <h6 class="mb-0">
                    <i class="fa fa-clock me-1"></i> {{ __('common.receivable_aging_analysis') }}
                </h6>
                <small class="text-muted">
                    {{ __('common.aging_calculated_invoice_date') }}
                </small>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-3">
                        <div class="p-3 rounded bg-light">
                            <div class="text-muted small">{{ __('common.days_0_30') }}</div>
                            <h5 class="mb-0 text-success">
                                ৳{{ format_number($aging->days_0_30, 2) }}
                            </h5>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="p-3 rounded bg-light">
                            <div class="text-muted small">{{ __('common.days_31_60') }}</div>
                            <h5 class="mb-0 text-primary">
                                ৳{{ format_number($aging->days_31_60, 2) }}
                            </h5>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="p-3 rounded bg-light">
                            <div class="text-muted small">{{ __('common.days_61_90') }}</div>
                            <h5 class="mb-0 text-warning">
                                ৳{{ format_number($aging->days_61_90, 2) }}
                            </h5>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="p-3 rounded bg-light">
                            <div class="text-muted small">{{ __('common.last_90_days') }}</div>
                            <h5 class="mb-0 text-danger">
                                ৳{{ format_number($aging->days_over_90, 2) }}
                            </h5>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- Receivable Tabs --}}
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white">
                <ul class="nav nav-tabs card-header-tabs">
                    <li class="nav-item">
                        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#invoiceReceivable"
                            type="button">
                            <i class="fa fa-file-invoice me-1"></i>
                            {{ __('common.invoice_wise_receivable') }}
                        </button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#customerReceivable"
                            type="button">
                            <i class="fa fa-users me-1"></i>
                            {{ __('common.customer_wise_receivable') }}
                        </button>
                    </li>
                </ul>
            </div>
            <div class="card-body">
                <div class="tab-content">
                    {{-- {{ __('common.invoice_wise_receivable') }} --}}
                    <div class="tab-pane fade show active" id="invoiceReceivable">
                        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
                            <h5 class="mb-0">{{ __('common.invoice_wise_outstanding') }}</h5>
                            <span class="badge bg-danger">
                                {{ __('common.invoices_count_label', ['count' => format_number($receivables->total())]) }}
                            </span>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>{{ __('common.sl') }}</th>
                                        <th>{{ __('common.invoice_date') }}</th>
                                        <th>{{ __('common.invoice_no') }}</th>
                                        <th>{{ __('common.order_no') }}</th>
                                        <th>{{ __('common.company') }}</th>
                                        <th>{{ __('common.customer') }}</th>
                                        <th>{{ __('common.branch') }}</th>
                                        <th class="text-end">{{ __('common.invoice_amount') }}</th>
                                        <th class="text-end">{{ __('common.received') }}</th>
                                        <th class="text-end">{{ __('common.due_amount') }}</th>
                                        <th class="text-center">{{ __('common.age') }}</th>
                                        <th class="text-center">{{ __('common.payment_status') }}</th>
                                        <th class="text-center">{{ __('common.created_by') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($receivables as $key => $receipt)
                                        <tr>
                                            <td>{{ $receivables->firstItem() + $key }}</td>
                                            <td>
                                                {{ \Carbon\Carbon::parse($receipt->receipt_date)->format('d M Y') }}
                                            </td>
                                            <td>
                                                <strong>
                                                    {{ document_number($receipt->inv_no, 'INV-', document_number($receipt->receipt_no, 'RC-')) }}
                                                </strong>
                                            </td>
                                            <td>{{ document_number($receipt->so_no, 'SO-') ?? __('common.not_available') }}
                                            </td>
                                            <td>{{ $receipt->company->name ?? __('common.not_available') }}</td>
                                            <td>
                                                <strong>
                                                    {{ $receipt->customer_name ?? ($receipt->party->name ?? __('common.not_available')) }}
                                                </strong>
                                                <br>
                                                <small class="text-muted">
                                                    {{ $receipt->customer_phone ?? ($receipt->party->phone ?? '') }}
                                                </small>
                                            </td>
                                            <td>{{ $receipt->branch->name ?? __('common.not_available') }}</td>
                                            <td class="text-end">
                                                {{ format_number($receipt->total_amount, 2) }}
                                            </td>
                                            <td class="text-end text-success">
                                                {{ format_number($receipt->paid_amount, 2) }}
                                            </td>
                                            <td class="text-end fw-bold text-danger">
                                                {{ format_number($receipt->due_amount, 2) }}
                                            </td>
                                            <td class="text-center">
                                                @if ($receipt->age_days <= 30)
                                                    <span class="badge bg-success">
                                                        {{ $receipt->age_days }} {{ __('common.days') }}
                                                    </span>
                                                @elseif($receipt->age_days <= 60)
                                                    <span class="badge bg-primary">
                                                        {{ $receipt->age_days }} {{ __('common.days') }}
                                                    </span>
                                                @elseif($receipt->age_days <= 90)
                                                    <span class="badge bg-warning text-dark">
                                                        {{ $receipt->age_days }} {{ __('common.days') }}
                                                    </span>
                                                @else
                                                    <span class="badge bg-danger">
                                                        {{ $receipt->age_days }} {{ __('common.days') }}
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if ($receipt->payment_status == 'Partial')
                                                    <span
                                                        class="badge bg-warning text-dark">{{ __('common.partial') }}</span>
                                                @else
                                                    <span class="badge bg-danger">{{ __('common.pending') }}</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                {{ $receipt->creator->name ?? __('common.not_available') }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="13" class="text-center text-muted py-4">
                                                <i class="fa fa-folder-open fa-2x mb-2"></i>
                                                <br>
                                                {{ __('common.no_outstanding_receivables_found') }}
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                                @if ($receivables->count())
                                    <tfoot>
                                        <tr>
                                            <th colspan="7" class="text-end">
                                                {{ __('common.current_page_total_label') }}
                                            </th>
                                            <th class="text-end">
                                                {{ format_number($receivables->sum('total_amount'), 2) }}
                                            </th>
                                            <th class="text-end text-success">
                                                {{ format_number($receivables->sum('paid_amount'), 2) }}
                                            </th>
                                            <th class="text-end text-danger">
                                                {{ format_number($receivables->sum('due_amount'), 2) }}
                                            </th>
                                            <th colspan="3"></th>
                                        </tr>
                                    </tfoot>
                                @endif
                            </table>
                            <div class="p-3">
                                {{ $receivables->links() }}
                            </div>
                        </div>
                    </div>

                    {{-- {{ __('common.customer_wise_receivable') }} --}}
                    <div class="tab-pane fade" id="customerReceivable">

                        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
                            <h5 class="mb-0">{{ __('common.customer_wise_outstanding') }}</h5>

                            <span class="badge bg-primary">
                                {{ __('common.customers_count', ['count' => format_number($customerReceivables->total())]) }}
                            </span>
                        </div>

                        <div class="table-responsive">

                            <table class="table table-bordered table-hover align-middle">

                                <thead>
                                    <tr>
                                        <th>{{ __('common.sl') }}</th>
                                        <th>{{ __('common.customer_name') }}</th>
                                        <th>{{ __('common.phone') }}</th>
                                        <th class="text-end">{{ __('common.total_invoices') }}</th>
                                        <th class="text-end">{{ __('common.invoice_amount') }}</th>
                                        <th class="text-end">{{ __('common.received') }}</th>
                                        <th class="text-end">{{ __('common.outstanding') }}</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @forelse($customerReceivables as $key => $customer)
                                        <tr>

                                            <td>{{ $customerReceivables->firstItem() + $key }}</td>

                                            <td>
                                                <strong>
                                                    {{ $customer->customer_name ?? ($customer->party->name ?? __('common.not_available')) }}
                                                </strong>
                                            </td>

                                            <td>{{ $customer->customer_phone ?? ($customer->party->phone ?? __('common.not_available')) }}</td>

                                            <td class="text-end">
                                                {{ format_number($customer->total_invoices) }}
                                            </td>

                                            <td class="text-end">
                                                {{ format_number($customer->total_amount, 2) }}
                                            </td>

                                            <td class="text-end text-success">
                                                {{ format_number($customer->total_paid, 2) }}
                                            </td>

                                            <td class="text-end fw-bold text-danger">
                                                {{ format_number($customer->total_due, 2) }}
                                            </td>

                                        </tr>

                                    @empty

                                        <tr>
                                            <td colspan="7" class="text-center text-muted py-4">
                                                {{ __('common.no_customer_receivables_found') }}
                                            </td>
                                        </tr>
                                    @endforelse

                                </tbody>

                                @if ($customerReceivables->count())
                                    <tfoot>
                                        <tr>
                                            <th colspan="4" class="text-end">
                                                {{ __('common.current_page_total_label') }}
                                            </th>

                                            <th class="text-end">
                                                {{ format_number($customerReceivables->sum('total_amount'), 2) }}
                                            </th>

                                            <th class="text-end text-success">
                                                {{ format_number($customerReceivables->sum('total_paid'), 2) }}
                                            </th>

                                            <th class="text-end text-danger">
                                                {{ format_number($customerReceivables->sum('total_due'), 2) }}
                                            </th>
                                        </tr>
                                    </tfoot>
                                @endif
                            </table>
                            <div class="p-3">
                                {{ $customerReceivables->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const period = document.getElementById('period');
            const customDateFields = document.querySelectorAll('.custom-date');

            function toggleCustomDates() {
                const show = period.value === 'custom';

                customDateFields.forEach(function(field) {
                    field.style.display = show ? '' : 'none';
                });
            }

            period.addEventListener('change', toggleCustomDates);
            toggleCustomDates();

            // Preserve the selected tab when navigating
            document.querySelectorAll('[data-bs-toggle="tab"]').forEach(function(button) {
                button.addEventListener('shown.bs.tab', function() {
                    history.replaceState(null, '', button.getAttribute('data-bs-target'));
                });
            });

            if (window.location.hash) {
                const button = document.querySelector(
                    '[data-bs-target="' + window.location.hash + '"]'
                );

                if (button && window.bootstrap) {
                    bootstrap.Tab.getOrCreateInstance(button).show();
                }
            }
        });
    </script>
@endpush

@push('styles')
    <style>
        @media print {
            @page {
                margin: 20mm 12mm 24mm;
            }

            .sidebar,
            .main-sidebar,
            .navbar,
            .main-header,
            form,
            button,
            .pagination,
            .btn,
            .card-header {
                display: none !important;
            }

            .card {
                border: none !important;
                box-shadow: none !important;
            }

            .table-responsive {
                overflow: visible !important;
            }

            table {
                font-size: 9px !important;
            }

            th,
            td {
                padding: 4px !important;
            }
        }
    </style>
@endpush
