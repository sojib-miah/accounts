@extends('BackEnd.Layouts.layout')

@section('title', __('common.invoice_details_report'))

@section('content')
    <div class="p-5">
        <div class="mt-3">
            <!-- Page Header -->
            <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="fw-bold mb-1">
                        <i class="fas fa-file-invoice-dollar text-danger"></i>
                        {{ __('common.invoice_details_report') }}
                    </h3>
                    <small class="text-muted">
                        {{ __('common.daily_monthly_yearly_invoice_summary') }}
                    </small>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a class="btn btn-outline-success"
                        href="{{ route('income.invoice', array_merge(request()->query(), ['export' => 'xlsx'])) }}">{{ __('common.export_excel') }}</a>
                    <a class="btn btn-outline-secondary"
                        href="{{ route('income.invoice', array_merge(request()->query(), ['export' => 'csv'])) }}">{{ __('common.export_csv') }}</a>
                </div>
                {{-- <div>
                    <a href="{{ route('income.receipt.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus-circle me-2"></i>
                        {{ __('common.new_invoice') }}
                    </a>
                </div> --}}
            </div>
            <!-- Summary Cards -->
            <div class="row mb-4">
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="card border-0 shadow-sm bg-primary text-white">
                        <div class="card-body">
                            <div class="d-flex flex-wrap gap-2 justify-content-between">
                                <div>
                                    <h6 class="text-white-50">{{ __('common.todays_invoice') }}</h6>
                                    <h3 class="fw-bold">
                                        {{ format_number($todayIncome, 2) }}
                                    </h3>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-calendar-day fa-3x opacity-50"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="card border-0 shadow-sm bg-success text-white">
                        <div class="card-body">
                            <div class="d-flex flex-wrap gap-2 justify-content-between">
                                <div>
                                    <h6 class="text-white-50">
                                        {{ __('common.this_month') }}
                                    </h6>
                                    <h3 class="fw-bold">
                                        {{ format_number($monthIncome, 2) }}
                                    </h3>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-calendar-alt fa-3x opacity-50"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="card border-0 shadow-sm bg-danger text-white">
                        <div class="card-body">
                            <div class="d-flex flex-wrap gap-2 justify-content-between">
                                <div>
                                    <h6 class="text-white-50">
                                        {{ __('common.this_year') }}
                                    </h6>
                                    <h3 class="fw-bold">
                                        {{ format_number($yearIncome, 2) }}
                                    </h3>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-chart-line fa-3x opacity-50"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="card border-0 shadow-sm bg-dark text-white">
                        <div class="card-body">
                            <div class="d-flex flex-wrap gap-2 justify-content-between">
                                <div>
                                    <h6 class="text-white-50">
                                        {{ __('common.total_records') }}
                                    </h6>
                                    <h3 class="fw-bold">
                                        {{ $receipts->total() }}
                                    </h3>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-list fa-3x opacity-50"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-filter"></i>
                        {{ __('common.search_filter') }}
                    </h5>
                </div>
                <div class="card-body">
                    <form method="GET">
                        <div class="row g-3 align-items-end">

                            {{-- Company --}}
                            <div class="col-12 col-sm-6 col-lg-4 col-xl-2">
                                <label class="form-label fw-bold">
                                    {{ __('common.select_company') }}
                                </label>
                                <select name="company_id" class="form-select select2 w-100">
                                    <option value="">{{ __('common.select_company') }}</option>
                                    @foreach ($companies as $company)
                                        <option value="{{ $company->id }}"
                                            {{ request('company_id') == $company->id ? 'selected' : '' }}>
                                            {{ $company->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Search --}}
                            <div class="col-12 col-sm-6 col-lg-4 col-xl-2">
                                <label class="form-label fw-bold">
                                    {{ __('common.search') }}
                                </label>
                                <input type="text" class="form-control" name="search" value="{{ request('search') }}"
                                    placeholder="{{ __('common.receipt_no_customer') }}">
                            </div>

                            {{-- Payment Status --}}
                            <div class="col-12 col-sm-6 col-lg-4 col-xl-2">
                                <label class="form-label fw-bold">
                                    {{ __('common.payment_status') }}
                                </label>
                                <select name="payment_status" class="form-select select2 w-100">
                                    <option value="">{{ __('common.all') }}</option>
                                    <option value="Paid" {{ request('payment_status') == 'Paid' ? 'selected' : '' }}>
                                        {{ __('common.paid') }}
                                    </option>
                                    <option value="Partial" {{ request('payment_status') == 'Partial' ? 'selected' : '' }}>
                                        {{ __('common.partial') }}
                                    </option>
                                    <option value="Due" {{ request('payment_status') == 'Due' ? 'selected' : '' }}>
                                        {{ __('common.due') }}
                                    </option>
                                </select>
                            </div>

                            {{-- From Date --}}
                            <div class="col-6 col-sm-6 col-lg-4 col-xl-2">
                                <label class="form-label fw-bold">
                                    {{ __('common.from_date') }}
                                </label>
                                <input type="date" name="from_date" value="{{ request('from_date') }}"
                                    class="form-control">
                            </div>

                            {{-- To Date --}}
                            <div class="col-6 col-sm-6 col-lg-4 col-xl-2">
                                <label class="form-label fw-bold">
                                    {{ __('common.to_date') }}
                                </label>
                                <input type="date" name="to_date" value="{{ request('to_date') }}" class="form-control">
                            </div>

                            {{-- Search & Reset --}}
                            <div class="col-12 col-sm-6 col-lg-4 col-xl-2">
                                <div class="row g-2">

                                    <div class="col-6">
                                        <button type="submit" class="btn btn-primary w-100">
                                            <i class="fas fa-search me-1"></i>
                                            {{ __('common.search') }}
                                        </button>
                                    </div>

                                    @if (request('company_id') ||
                                            request('search') ||
                                            request('payment_status') ||
                                            request('from_date') ||
                                            request('to_date'))
                                        <div class="col-6">
                                            <a href="{{ route('income.invoice') }}" class="btn btn-secondary w-100">
                                                <i class="fas fa-rotate-left me-1"></i>
                                                {{ __('common.reset') }}
                                            </a>
                                        </div>
                                    @else
                                        <div class="col-6">
                                            <button type="button" class="btn btn-secondary w-100" disabled>
                                                <i class="fas fa-rotate-left me-1"></i>
                                                {{ __('common.reset') }}
                                            </button>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-header d-flex flex-wrap gap-2 justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-table text-primary"></i>
                        {{ __('common.income_invoice_list') }}
                    </h5>
                    <span class="badge bg-primary fs-6">
                        {{ __('common.total_label') }} : {{ $receipts->total() }}
                    </span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered align-middle mb-0">
                            <thead class="text-center">
                                <tr>
                                    <th>{{ __('common.sn') }}</th>
                                    <th>{{ __('common.company_name') }}</th>
                                    <th>{{ __('common.date') }}</th>
                                    <th>{{ __('common.receipt_no') }}</th>
                                    <th>{{ __('common.customer_party') }}</th>
                                    <th>{{ __('common.invoice_details') }}</th>
                                    <th>{{ __('common.amount') }}</th>
                                    <th>{{ __('common.paid') }}</th>
                                    <th>{{ __('common.due') }}</th>
                                    <th>{{ __('common.status_label') }}</th>
                                    <th>{{ __('common.action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($receipts as $key=>$receipt)
                                    <tr>
                                        <td class="text-center">
                                            {{ $receipts->firstItem() + $key }}
                                        </td>
                                        <td class="text-center">
                                            {{ $receipt->company->name ?? '-' }}
                                        </td>
                                        <td class="text-center">
                                            {{ date('d-M-Y', strtotime($receipt->receipt_date)) }}
                                        </td>
                                        <td class="text-center fw-bold text-primary">
                                            {{ document_number($receipt->receipt_no, 'RC-') ?? '-' }}
                                        </td>
                                        <td>
                                            <strong>
                                                {{ $receipt->party->customerCompany->name ?? '-' }}-{{ optional($receipt->party)->name ?? '-' }}
                                            </strong>
                                            @if ($receipt->party)
                                                <br>
                                                <small class="text-muted">
                                                    {{ $receipt->party->phone ?? '-' }} |
                                                    {{ $receipt->party->email ?? '-' }}
                                                </small>
                                            @endif
                                        </td>
                                        <td>
                                            @forelse($receipt->items as $item)
                                                <div class="border rounded p-2 mb-1 bg-light">
                                                    <strong>
                                                        {{ $item->product->name ?? ($item->accountHead->name ?? '-') }}
                                                    </strong>
                                                    @if ($item->details)
                                                        <br>
                                                        <small class="text-muted">
                                                            {{ $item->details ?? '' }}
                                                        </small>
                                                    @endif
                                                    <div class="small mt-1">
                                                        {{ __('common.qty_colon') }}
                                                        <strong>{{ format_number($item->qty ?? 0) }}</strong>
                                                        |
                                                        {{ __('common.amount_colon') }}
                                                        <strong class="text-success">
                                                            {{ format_number($item->amount, 2) }}
                                                        </strong>
                                                    </div>
                                                </div>
                                            @empty
                                                <span class="text-muted">
                                                    {{ __('common.no_details') }}
                                                </span>
                                            @endforelse
                                        </td>
                                        <td class="text-end fw-bold text-danger">
                                            {{ format_number($receipt->total_amount, 2) ?? '-' }}
                                        </td>
                                        <td class="text-end text-success fw-bold">
                                            {{ format_number($receipt->paid_amount, 2) ?? '-' }}
                                        </td>
                                        <td class="text-end text-danger fw-bold">
                                            {{ format_number($receipt->due_amount, 2) ?? '-' }}
                                        </td>
                                        <td class="text-center">
                                            @if ($receipt->status === 'Cancelled')
                                                <span class="badge bg-secondary">{{ __('common.cancelled') }}</span>
                                            @elseif ($receipt->payment_status == 'Paid')
                                                <span class="badge bg-success">
                                                    {{ __('common.paid') }}
                                                </span>
                                            @elseif($receipt->payment_status == 'Partial')
                                                <span class="badge bg-warning text-dark">
                                                    {{ __('common.partial') }}
                                                </span>
                                            @else
                                                <span class="badge bg-danger">
                                                    {{ __('common.due') }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-light border-0" data-bs-toggle="dropdown">
                                                    <i class="fa fa-ellipsis-v"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end shadow">
                                                    <li class="mb-2">
                                                        <a href="{{ route('receipt.show', $receipt->id) }}"
                                                            class="dropdown-item"
                                                            title="{{ __('common.view_invoice_details') }}">
                                                            <i class="fas fa-eye"></i> {{ __('common.view') }}
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="{{ route('receipt.print', $receipt->id) }}"
                                                            target="_blank" class="dropdown-item">
                                                            <i class="fas fa-print"></i> {{ __('common.print') }}
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="11" class="text-center py-5">
                                            <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">
                                                {{ __('common.no_income_invoice_found') }}
                                            </h5>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                            @php $pageTotals = \App\Models\Receipt::pageTotals($receipts->getCollection()); @endphp
                            <tfoot>
                                <tr>
                                    <th colspan="6" class="text-end">
                                        {{ __('common.grand_total') }}
                                    </th>
                                    <th class="text-end text-danger">
                                        {{ format_number($pageTotals['total_amount'], 2) }}
                                    </th>
                                    <th class="text-end text-success">
                                        {{ format_number($pageTotals['paid_amount'], 2) }}
                                    </th>
                                    <th class="text-end text-danger">
                                        {{ format_number($pageTotals['due_amount'], 2) }}
                                    </th>
                                    <th colspan="2"></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    <div class="p-3">
                        {{ $receipts->links() }}
                    </div>
                </div>
            </div>
            <!-- Report Summary -->
            <div class="row mt-4">
                <div class="col-lg-4 mb-3">
                    <div class="card shadow-sm border-start border-4 border-danger h-100">
                        <div class="card-body">
                            <h6 class="text-muted mb-2">
                                {{ __('common.total_invoice') }}
                            </h6>
                            <h3 class="text-danger fw-bold mb-0">
                                {{ format_number($pageTotals['total_amount'], 2) }}
                            </h3>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-3">
                    <div class="card shadow-sm border-start border-4 border-success h-100">
                        <div class="card-body">
                            <h6 class="text-muted mb-2">
                                {{ __('common.total_paid') }}
                            </h6>
                            <h3 class="text-success fw-bold mb-0">
                                {{ format_number($pageTotals['paid_amount'], 2) }}
                            </h3>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 mb-3">
                    <div class="card shadow-sm border-start border-4 border-warning h-100">
                        <div class="card-body">
                            <h6 class="text-muted mb-2">
                                {{ __('common.total_due') }}
                            </h6>
                            <h3 class="text-warning fw-bold mb-0">
                                {{ format_number($pageTotals['due_amount'], 2) }}
                            </h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
