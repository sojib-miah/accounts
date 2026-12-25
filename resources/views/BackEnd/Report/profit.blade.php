@extends('BackEnd.Layouts.layout')

@section('title', __('common.profit_report'))

@section('content')

    <div class="p-5 mt-5">

        {{-- Header --}}
        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-1">{{ __('common.profit_loss_report') }}</h4>
                <p class="text-muted mb-0">{{ __('common.sales_revenue_analysis') }}</p>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-outline-success"
                    href="{{ route('report.profit', array_merge(request()->query(), ['export' => 'xlsx'])) }}">{{ __('common.export_excel') }}</a>
                <a class="btn btn-outline-secondary"
                    href="{{ route('report.profit', array_merge(request()->query(), ['export' => 'csv'])) }}">{{ __('common.export_csv') }}</a>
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
                <form action="{{ route('report.profit') }}" method="GET">

                    <div class="row g-3">

                        <div class="col-md-2">
                            <label class="form-label">{{ __('common.date_range') }}</label>
                            <select name="period" id="period" class="form-select select2">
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
                                <option value="all" @selected($period == 'all')>{{ __('common.all_time') }}</option>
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

                        <div class="col-md-2">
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

                        <div class="col-md-2">
                            <label class="form-label">{{ __('common.customer_name') }}</label>
                            <input type="text" name="customer_name" value="{{ $customerName }}" class="form-control"
                                placeholder="{{ __('common.search_customer_name') }}">
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">{{ __('common.search_invoice_order_product') }}</label>
                            <input type="text" name="search" value="{{ $search }}" class="form-control"
                                placeholder="{{ __('common.invoice_so_product') }}">
                        </div>

                        <div class="col-md-3 d-flex flex-wrap align-items-end gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-search me-1"></i> {{ __('common.apply_filter') }}
                            </button>

                            <a href="{{ route('report.profit') }}" class="btn btn-secondary">
                                <i class="fa fa-refresh me-1"></i> {{ __('common.reset') }}
                            </a>
                        </div>

                    </div>

                </form>
            </div>
        </div>

        {{-- Summary Cards --}}
        <div class="row g-3 mb-4">

            <div class="col-xl-2 col-md-4 col-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted small">{{ __('common.total_orders') }}</div>
                        <h4 class="mb-0 text-primary">
                            {{ format_number($summary->total_orders) }}
                        </h4>
                    </div>
                </div>
            </div>

            <div class="col-xl-2 col-md-4 col-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted small">{{ __('common.total_quantity') }}</div>
                        <h4 class="mb-0 text-info">
                            {{ format_number($summary->total_qty, 2) }}
                        </h4>
                    </div>
                </div>
            </div>

            <div class="col-xl-2 col-md-4 col-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted small">{{ __('common.total_sales') }}</div>
                        <h5 class="mb-0">
                            {{ format_number($totalSales, 2) }}
                        </h5>
                        <small class="text-muted">{{ __('common.bdt') }}</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-2 col-md-4 col-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted small">{{ __('common.total_cost_cogs') }}</div>
                        <h5 class="mb-0 text-danger">
                            {{ format_number($totalCost, 2) }}
                        </h5>
                        <small class="text-muted">{{ __('common.bdt') }}</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-2 col-md-4 col-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted small">{{ __('common.gross_profit_loss') }}</div>
                        <h5 class="mb-0 {{ $grossProfit >= 0 ? 'text-success' : 'text-danger' }}">
                            {{ format_number($grossProfit, 2) }}
                        </h5>
                        <small class="text-muted">{{ __('common.bdt') }}</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-2 col-md-4 col-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted small">{{ __('common.profit_margin') }}</div>
                        <h5 class="mb-0 {{ $profitMargin >= 0 ? 'text-success' : 'text-danger' }}">
                            {{ format_number($profitMargin, 2) }}%
                        </h5>
                    </div>
                </div>
            </div>

        </div>

        {{-- Profit Tabs --}}
        <div class="card shadow-sm border-0">

            <div class="card-header bg-white">
                <ul class="nav nav-tabs card-header-tabs">

                    <li class="nav-item">
                        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#invoiceProfit"
                            type="button">
                            <i class="fa fa-file-invoice me-1"></i>
                            {{ __('common.invoice_wise_profit') }}
                        </button>
                    </li>

                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#productProfit" type="button">
                            <i class="fa fa-cubes me-1"></i>
                            {{ __('common.product_wise_profit') }}
                        </button>
                    </li>

                </ul>
            </div>

            <div class="card-body">

                <div class="tab-content">

                    {{-- {{ __('common.invoice_wise_profit') }} --}}
                    <div class="tab-pane fade show active" id="invoiceProfit">

                        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
                            <h5 class="mb-0">{{ __('common.invoice_wise_profit') }} {{ __('common.details') }}</h5>
                            <span class="badge bg-primary">
                                {{ format_number($sales->total()) }} {{ __('common.invoices_count') }}
                            </span>
                        </div>

                        <div class="table-responsive">

                            <table class="table table-bordered table-hover align-middle">

                                <thead>
                                    <tr>
                                        <th>{{ __('common.sl') }}</th>
                                        <th>{{ __('common.date') }}</th>
                                        <th>{{ __('common.invoice_no') }}</th>
                                        <th>{{ __('common.order_no') }}</th>
                                        <th>{{ __('common.company') }}</th>
                                        <th>{{ __('common.customer') }}</th>
                                        <th class="text-end">{{ __('common.quantity') }}</th>
                                        <th class="text-end">{{ __('common.sales_amount') }}</th>
                                        <th class="text-end">{{ __('common.cost_of_goods_sold') }}</th>
                                        <th class="text-end">{{ __('common.gross_profit') }}</th>
                                        <th class="text-end">{{ __('common.margin') }}</th>
                                        <th>{{ __('common.created_by') }}</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @forelse($sales as $key => $sale)
                                        @php
                                            $invoiceProfit = (float) $sale->gross_profit;
                                            $invoiceMargin =
                                                $sale->total_amount > 0
                                                    ? ($invoiceProfit / $sale->total_amount) * 100
                                                    : 0;
                                        @endphp

                                        <tr>

                                            <td>{{ $sales->firstItem() + $key }}</td>

                                            <td>
                                                {{ \Carbon\Carbon::parse($sale->receipt_date)->format('d M Y') }}
                                            </td>

                                            <td>
                                                <strong>{{ document_number($sale->inv_no, 'INV-', document_number($sale->receipt_no, 'RC-')) }}</strong>
                                            </td>

                                            <td>{{ document_number($sale->so_no, 'SO-', __('common.not_available')) }}</td>

                                            <td>{{ $sale->company->name ?? __('common.not_available') }}</td>

                                            <td>
                                                {{ $sale->customer_name ?? ($sale->party->name ?? __('common.not_available')) }}
                                                <br>
                                                <small class="text-muted">
                                                    {{ $sale->customer_phone ?? ($sale->party->phone ?? '') }}
                                                </small>
                                            </td>

                                            <td class="text-end">
                                                {{ format_number($sale->total_qty, 2) }}
                                            </td>

                                            <td class="text-end">
                                                {{ format_number($sale->total_amount, 2) }}
                                            </td>

                                            <td class="text-end text-danger">
                                                {{ format_number($sale->total_cost, 2) }}
                                            </td>

                                            <td
                                                class="text-end fw-bold {{ $invoiceProfit >= 0 ? 'text-success' : 'text-danger' }}">
                                                {{ format_number($invoiceProfit, 2) }}
                                            </td>

                                            <td class="text-end">
                                                {{ format_number($invoiceMargin, 2) }}%
                                            </td>

                                            <td>{{ $sale->creator->name ?? __('common.not_available') }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="12" class="text-center py-4 text-muted">
                                                {{ __('common.no_profit_records_found') }}
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                                @if ($sales->count())
                                    <tfoot>
                                        <tr>
                                            <th colspan="7" class="text-end">
                                                {{ __('common.current_page_total_label') }}
                                            </th>
                                            <th class="text-end">
                                                {{ format_number($sales->sum('total_amount'), 2) }}
                                            </th>
                                            <th class="text-end text-danger">
                                                {{ format_number($sales->sum('total_cost'), 2) }}
                                            </th>
                                            <th class="text-end text-success">
                                                {{ format_number($sales->sum('gross_profit'), 2) }}
                                            </th>
                                            <th colspan="2"></th>
                                        </tr>
                                    </tfoot>
                                @endif
                            </table>
                            <div class="p-3">
                                {{ $sales->links() }}
                            </div>
                        </div>
                    </div>

                    {{-- Product Wise Profit --}}
                    <div class="tab-pane fade" id="productProfit">
                        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
                            <h5 class="mb-0">{{ __('common.product_wise_profit_details') }}</h5>
                            <div class="d-flex flex-wrap align-items-center gap-2"><a
                                    class="btn btn-sm btn-outline-success"
                                    href="{{ route('report.profit', array_merge(request()->query(), ['export' => 'xlsx', 'dataset' => 'products'])) }}">{{ __('common.export_excel') }}</a><a
                                    class="btn btn-sm btn-outline-secondary"
                                    href="{{ route('report.profit', array_merge(request()->query(), ['export' => 'csv', 'dataset' => 'products'])) }}">{{ __('common.export_csv') }}</a><span
                                    class="badge bg-primary">
                                    {{ __('common.products_count', ['count' => format_number($productProfits->total())]) }}
                                </span></div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>{{ __('common.sl') }}</th>
                                        <th>{{ __('common.product_code') }}</th>
                                        <th>{{ __('common.product_name') }}</th>
                                        <th class="text-end">{{ __('common.sold_quantity') }}</th>
                                        <th class="text-end">{{ __('common.sales_amount') }}</th>
                                        <th class="text-end">{{ __('common.cost_of_goods_sold') }}</th>
                                        <th class="text-end">{{ __('common.gross_profit') }}</th>
                                        <th class="text-end">{{ __('common.profit_margin') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($productProfits as $key => $product)
                                        @php
                                            $productProfit = (float) $product->gross_profit;
                                            $productMargin =
                                                $product->total_sales > 0
                                                    ? ($productProfit / $product->total_sales) * 100
                                                    : 0;
                                        @endphp
                                        <tr>
                                            <td>{{ $productProfits->firstItem() + $key }}</td>
                                            <td>{{ $product->product_code ?? __('common.not_available') }}</td>
                                            <td>
                                                <strong>{{ $product->product_name ?? __('common.deleted_product') }}</strong>
                                            </td>
                                            <td class="text-end">
                                                {{ format_number($product->total_qty, 2) }}
                                            </td>
                                            <td class="text-end">
                                                {{ format_number($product->total_sales, 2) }}
                                            </td>
                                            <td class="text-end text-danger">
                                                {{ format_number($product->total_cost, 2) }}
                                            </td>
                                            <td
                                                class="text-end fw-bold {{ $productProfit >= 0 ? 'text-success' : 'text-danger' }}">
                                                {{ format_number($productProfit, 2) }}
                                            </td>
                                            <td class="text-end">
                                                {{ format_number($productMargin, 2) }}%
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center py-4 text-muted">
                                                {{ __('common.no_product_profit_records_found') }}
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>

                                @if ($productProfits->count())
                                    <tfoot>
                                        <tr>
                                            <th colspan="3" class="text-end">
                                                {{ __('common.current_page_total_label') }}</th>

                                            <th class="text-end">
                                                {{ format_number($productProfits->sum('total_qty'), 2) }}
                                            </th>

                                            <th class="text-end">
                                                {{ format_number($productProfits->sum('total_sales'), 2) }}
                                            </th>

                                            <th class="text-end text-danger">
                                                {{ format_number($productProfits->sum('total_cost'), 2) }}
                                            </th>

                                            <th class="text-end text-success">
                                                {{ format_number($productProfits->sum('gross_profit'), 2) }}
                                            </th>

                                            <th></th>
                                        </tr>
                                    </tfoot>
                                @endif
                            </table>
                            <div class="p-3">
                                {{ $productProfits->links() }}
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

            // Preserve selected tab during pagination/filter navigation
            const tabButtons = document.querySelectorAll('[data-bs-toggle="tab"]');

            tabButtons.forEach(function(button) {
                button.addEventListener('shown.bs.tab', function() {
                    const target = button.getAttribute('data-bs-target');
                    history.replaceState(null, '', target);
                });
            });

            if (window.location.hash) {
                const targetButton = document.querySelector(
                    '[data-bs-target="' + window.location.hash + '"]'
                );

                if (targetButton && window.bootstrap) {
                    bootstrap.Tab.getOrCreateInstance(targetButton).show();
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

            .container-fluid {
                width: 100% !important;
                max-width: 100% !important;
                padding: 0 !important;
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
