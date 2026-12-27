@extends('BackEnd.Layouts.layout')

@section('title', __('common.sales_report'))

@section('content')

    <div class="p-5 mt-5">

        {{-- Header --}}
        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-1">{{ __('common.sales_report') }}</h4>
                <p class="text-muted mb-0">{{ __('common.sales_performance_collection_details') }}</p>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-outline-success"
                    href="{{ route('report.sales', array_merge(request()->query(), ['export' => 'xlsx'])) }}">{{ __('common.export_excel') }}</a>
                <a class="btn btn-outline-secondary"
                    href="{{ route('report.sales', array_merge(request()->query(), ['export' => 'csv'])) }}">{{ __('common.export_csv') }}</a>
                {{-- <button type="button" onclick="window.print()" class="btn btn-primary">
                <i class="fa fa-print me-1"></i> {{ __('common.print_report') }}
            </button> --}}
            </div>
        </div>

        {{-- Filters --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white">
                <h6 class="mb-0">
                    <i class="fa fa-filter me-1"></i> {{ __('common.filter_sales') }}
                </h6>
            </div>

            <div class="card-body">
                <form action="{{ route('report.sales') }}" method="GET">

                    <div class="row g-3">

                        <div class="col-md-3">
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

                        <div class="col-md-2">
                            <label class="form-label">{{ __('common.payment_status') }}</label>
                            <select name="payment_status" class="form-select select2">
                                <option value="">{{ __('common.all') }}</option>
                                <option value="Pending" @selected($paymentStatus == 'Pending')>{{ __('common.pending') }}</option>
                                <option value="Partial" @selected($paymentStatus == 'Partial')>{{ __('common.partial') }}</option>
                                <option value="Paid" @selected($paymentStatus == 'Paid')>{{ __('common.paid') }}</option>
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
                                placeholder="{{ __('common.invoice_so_phone_company') }}">
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">{{ __('common.order_status') }}</label>
                            <select name="status" class="form-select select2">
                                <option value="">{{ __('common.all') }}</option>
                                <option value="Draft" @selected($status == 'Draft')>{{ __('common.draft') }}</option>
                                <option value="Completed" @selected($status == 'Completed')>{{ __('common.completed') }}
                                </option>
                                <option value="Cancelled" @selected($status == 'Cancelled')>{{ __('common.cancelled') }}
                                </option>
                            </select>
                        </div>

                        <div class="col-md-4 d-flex flex-wrap align-items-end gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-search me-1"></i> {{ __('common.apply_filter') }}
                            </button>

                            <a href="{{ route('report.sales') }}" class="btn btn-secondary">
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
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <div class="text-muted small">{{ __('common.total_orders') }}</div>
                        <h4 class="mb-0 text-primary">
                            {{ format_number($summary['total_orders']) }}
                        </h4>
                    </div>
                </div>
            </div>

            <div class="col-xl-2 col-md-4 col-6">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <div class="text-muted small">{{ __('common.total_quantity') }}</div>
                        <h4 class="mb-0 text-info">
                            {{ format_number($summary['total_qty'], 2) }}
                        </h4>
                    </div>
                </div>
            </div>

            <div class="col-xl-2 col-md-4 col-6">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <div class="text-muted small">{{ __('common.total_sales') }}</div>
                        <h5 class="mb-0 text-primary">
                            {{ format_number($summary['total_amount'], 2) }}
                        </h5>
                        <small class="text-muted">{{ __('common.bdt') }}</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-2 col-md-4 col-6">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <div class="text-muted small">{{ __('common.total_received') }}</div>
                        <h5 class="mb-0 text-success">
                            {{ format_number($summary['total_paid'], 2) }}
                        </h5>
                        <small class="text-muted">{{ __('common.bdt') }}</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-2 col-md-4 col-6">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <div class="text-muted small">{{ __('common.total_due') }}</div>
                        <h5 class="mb-0 text-danger">
                            {{ format_number($summary['total_due'], 2) }}
                        </h5>
                        <small class="text-muted">{{ __('common.bdt') }}</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-2 col-md-4 col-6">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <div class="text-muted small">{{ __('common.total_discount') }}</div>
                        <h5 class="mb-0 text-warning">
                            {{ format_number($summary['total_discount'], 2) }}
                        </h5>
                        <small class="text-muted">{{ __('common.bdt') }}</small>
                    </div>
                </div>
            </div>

        </div>

        {{-- Sales Table --}}
        <div class="card shadow-sm border-0">

            <div class="card-header bg-white d-flex flex-wrap gap-2 justify-content-between align-items-center">
                <h5 class="mb-0">{{ __('common.sales_details') }}</h5>
                <span class="badge bg-primary">
                    {{ __('common.records_count', ['count' => format_number($sales->total())]) }}
                </span>
            </div>

            <div class="card-body">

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
                                <th>{{ __('common.branch') }}</th>
                                <th class="text-end">{{ __('common.quantity') }}</th>
                                <th class="text-end">{{ __('common.total') }}</th>
                                <th class="text-end">{{ __('common.paid') }}</th>
                                <th class="text-end">{{ __('common.due') }}</th>
                                <th>{{ __('common.payment') }}</th>
                                <th>{{ __('common.status_label') }}</th>
                                <th>{{ __('common.created_by') }}</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($sales as $key => $sale)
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
                                        <strong>
                                            {{ $sale->customer_name ?? ($sale->party->name ?? __('common.not_available')) }}
                                        </strong>
                                        <br>
                                        <small class="text-muted">
                                            {{ $sale->customer_phone ?? ($sale->party->phone ?? '') }}
                                        </small>
                                    </td>

                                    <td>{{ $sale->branch->name ?? __('common.not_available') }}</td>

                                    <td class="text-end">
                                        {{ format_number($sale->total_qty, 2) }}
                                    </td>

                                    <td class="text-end fw-bold">
                                        {{ format_number($sale->total_amount, 2) }}
                                        @if ($sale->returnedTotals()['total_amount'] > 0)
                                            <br><small class="text-muted fw-normal">{{ __('common.returned_amount') }}: - {{ format_number($sale->returnedTotals()['total_amount'], 2) }}</small>
                                        @endif
                                    </td>

                                    <td class="text-end text-success">
                                        {{ format_number($sale->paid_amount, 2) }}
                                        @if ($sale->returnedTotals()['total_amount'] > 0)
                                            <br><small class="text-muted fw-normal">{{ __('common.refunded_amount') }}: - {{ format_number($sale->returnedTotals()['paid_amount'], 2) }}</small>
                                        @endif
                                    </td>

                                    <td class="text-end text-danger">
                                        {{ format_number($sale->due_amount, 2) }}
                                    </td>

                                    <td>
                                        @if ($sale->payment_status == 'Paid')
                                            <span class="badge bg-success">{{ __('common.paid') }}</span>
                                        @elseif($sale->payment_status == 'Partial')
                                            <span class="badge bg-warning text-dark">{{ __('common.partial') }}</span>
                                        @else
                                            <span class="badge bg-danger">{{ __('common.pending') }}</span>
                                        @endif
                                    </td>

                                    <td>
                                        @if ($sale->status == 'Completed')
                                            <span class="badge bg-success">{{ __('common.completed') }}</span>
                                        @elseif($sale->status == 'Cancelled')
                                            <span class="badge bg-danger">{{ __('common.cancelled') }}</span>
                                        @else
                                            <span class="badge bg-secondary">{{ __('common.draft') }}</span>
                                        @endif
                                    </td>

                                    <td>{{ $sale->creator->name ?? __('common.not_available') }}</td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="14" class="text-center py-4 text-muted">
                                        <i class="fa fa-folder-open fa-2x mb-2"></i>
                                        <br>
                                        {{ __('common.no_sales_records_found') }}
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>

                        @if ($sales->count())
                            @php $pageTotals = \App\Models\Receipt::pageTotals($sales->getCollection()); @endphp
                            <tfoot>
                                <tr>
                                    <th colspan="8" class="text-end">{{ __('common.current_page_total_label') }}</th>
                                    <th class="text-end">
                                        {{ format_number($pageTotals['total_amount'], 2) }}
                                    </th>
                                    <th class="text-end text-success">
                                        {{ format_number($pageTotals['paid_amount'], 2) }}
                                    </th>
                                    <th class="text-end text-danger">
                                        {{ format_number($pageTotals['due_amount'], 2) }}
                                    </th>
                                    <th colspan="3"></th>
                                </tr>
                            </tfoot>
                        @endif

                    </table>
                    <div class="p-3">
                        {{ $sales->links() }}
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
        });
    </script>
@endpush

@push('styles')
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
            .main-header,
            .card-header,
            form,
            button,
            .pagination,
            .btn {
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

            .badge {
                border: 1px solid #777;
                color: #000 !important;
                background: transparent !important;
            }
        }
    </style>
@endpush
