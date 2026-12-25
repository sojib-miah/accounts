@extends('BackEnd.Layouts.layout')
@section('title', __('common.return_list'))
@section('content')
    <div class="p-5 mt-5">
        {{-- Page Header --}}
        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-1">{{ __('common.return_list') }}</h4>
                <p class="text-muted mb-0">{{ __('common.all_sales_purchase_returns') }}</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-outline-success"
                    href="{{ route('receipt.return.index', array_merge(request()->query(), ['export' => 'xlsx'])) }}">{{ __('common.export_excel') }}</a>
                <a class="btn btn-outline-secondary"
                    href="{{ route('receipt.return.index', array_merge(request()->query(), ['export' => 'csv'])) }}">{{ __('common.export_csv') }}</a>
            </div>
        </div>
        {{-- Summary Cards --}}
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <p class="text-muted mb-1">{{ __('common.total_return') }}</p>
                        <h4 class="mb-0">{{ format_number($totalReturns) }}</h4>
                        <small class="text-muted">{{ __('common.return_transactions') }}</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <p class="text-muted mb-1">{{ __('common.sales_return') }}</p>
                        <h4 class="text-danger mb-0">
                            {{ format_number($salesReturnAmount, 2) }}
                        </h4>
                        <small class="text-muted">{{ __('common.customer_returns') }}</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <p class="text-muted mb-1">{{ __('common.purchase_return') }}</p>
                        <h4 class="text-warning mb-0">
                            {{ format_number($purchaseReturnAmount, 2) }}
                        </h4>
                        <small class="text-muted">{{ __('common.supplier_returns') }}</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <p class="text-muted mb-1">{{ __('common.total_return_qty') }}</p>
                        <h4 class="mb-0">{{ format_number($totalReturnQty, 2) }}</h4>
                        <small class="text-muted">{{ __('common.returned_quantities') }}</small>
                    </div>
                </div>
            </div>
        </div>

        {{-- Filters --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <form action="{{ route('receipt.return.index') }}" method="GET">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">{{ __('common.search') }}</label>
                            <input type="text" name="search" class="form-control" value="{{ request('search') }}"
                                placeholder="{{ __('common.return_invoice_party_product') }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">{{ __('common.return_type') }}</label>
                            <select name="type" class="form-select select2">
                                <option value="">{{ __('common.all_types') }}</option>
                                <option value="Sales-Return" @selected(request('type') == 'Sales-Return')>
                                    {{ __('common.sales_return') }}
                                </option>
                                <option value="Purchase-Return" @selected(request('type') == 'Purchase-Return')>
                                    {{ __('common.purchase_return') }}
                                </option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">{{ __('common.company') }}</label>
                            <select name="company_id" class="form-select select2">
                                <option value="">{{ __('common.all_companies') }}</option>
                                @foreach ($companies as $company)
                                    <option value="{{ $company->id }}" @selected(request('company_id') == $company->id)>
                                        {{ $company->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">{{ __('common.branch') }}</label>
                            <select name="branch_id" class="form-select select2">
                                <option value="">{{ __('common.all_branches') }}</option>
                                @foreach ($branches as $branch)
                                    <option value="{{ $branch->id }}" @selected(request('branch_id') == $branch->id)>
                                        {{ $branch->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">{{ __('common.status_label') }}</label>
                            <select name="status" class="form-select select2">
                                <option value="">{{ __('common.all_status') }}</option>
                                @foreach (['Completed', 'Draft', 'Cancelled'] as $status)
                                    <option value="{{ $status }}" @selected(request('status') == $status)>
                                        {{ __('common.' . strtolower($status)) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">{{ __('common.from_date') }}</label>
                            <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">{{ __('common.to_date') }}</label>
                            <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">{{ __('common.per_page') }}</label>
                            <select name="per_page" class="form-select select2">
                                @foreach ([15, 24, 50, 100] as $number)
                                    <option value="{{ $number }}" @selected(request('per_page', 24) == $number)>
                                        {{ $number }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 d-flex flex-wrap align-items-end gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-filter me-1"></i> {{ __('common.filter') }}
                            </button>
                            <a href="{{ route('receipt.return.index') }}" class="btn btn-light border">
                                <i class="fa fa-refresh me-1"></i> {{ __('common.reset') }}
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Return Table --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white d-flex flex-wrap gap-2 justify-content-between align-items-center">
                <h5 class="mb-0">{{ __('common.return_transactions') }}</h5>
                <span class="badge bg-secondary">
                    {{ __('common.records_count', ['count' => $returns->total()]) }}
                </span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="text-center">#</th>
                                <th>{{ __('common.return_no') }}</th>
                                <th>{{ __('common.original_invoice') }}</th>
                                <th>{{ __('common.return_type') }}</th>
                                <th>{{ __('common.company_branch') }}</th>
                                <th>{{ __('common.customer_supplier') }}</th>
                                <th>{{ __('common.products') }}</th>
                                <th class="text-center">{{ __('common.qty') }}</th>
                                <th class="text-end">{{ __('common.return_amount') }}</th>
                                <th class="text-center">{{ __('common.return_date') }}</th>
                                <th class="text-center">{{ __('common.created_by') }}</th>
                                <th class="text-center">{{ __('common.status_label') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($returns as $return)
                                <tr>
                                    <td class="text-center">
                                        {{ $returns->firstItem() + $loop->index }}
                                    </td>
                                    <td>
                                        <strong>{{ document_number($return->receipt_no, 'RC-') }}</strong>
                                    </td>
                                    <td>
                                        {{ document_number($return->originalReceipt?->receipt_no, 'RC-') }}
                                        <br>
                                        <small class="text-muted">
                                            {{ document_number($return->originalReceipt?->inv_no, 'INV-', document_number($return->originalReceipt?->po_no, 'PO-', document_number($return->originalReceipt?->so_no, 'SO-', document_number($return->originalReceipt?->receipt_no, 'RC-', '')))) }}
                                        </small>
                                    </td>
                                    <td>
                                        @if ($return->type === 'Sales-Return')
                                            <span class="badge bg-danger-subtle text-danger">
                                                {{ __('common.sales_return') }}
                                            </span>
                                        @else
                                            <span class="badge bg-warning-subtle text-warning">
                                                {{ __('common.purchase_return') }}
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        {{ $return->company?->name ?? '-' }}
                                        <br>
                                        <small class="text-muted">
                                            {{ $return->branch?->name ?? '-' }}
                                        </small>
                                    </td>
                                    <td>
                                        {{ $return->party?->name ?? ($return->customer_name ?? '-') }}
                                        <br>
                                        <small class="text-muted">
                                            {{ $return->party?->phone ?? ($return->customer_phone ?? '') }}
                                        </small>
                                    </td>
                                    <td>
                                        @foreach ($return->items as $item)
                                            <div>
                                                {{ $item->product?->name ?? __('common.deleted_product') }}
                                                <small class="text-muted">
                                                    ({{ format_number($item->qty, 2) }})
                                                </small>
                                            </div>
                                        @endforeach
                                    </td>
                                    <td class="text-center">
                                        {{ format_number($return->total_qty, 2) }}
                                    </td>
                                    <td class="text-end fw-semibold">
                                        {{ format_number($return->total_amount, 2) }}
                                    </td>
                                    <td class="text-center">
                                        {{ \Carbon\Carbon::parse($return->receipt_date)->format('d-m-Y') }}
                                    </td>
                                    <td class="text-center">
                                        {{ $return->creator?->name ?? '-' }}
                                    </td>
                                    <td class="text-center">
                                        @if ($return->status === 'Completed')
                                            <span class="badge bg-success-subtle text-success">
                                                {{ __('common.completed') }}
                                            </span>
                                        @elseif($return->status === 'Draft')
                                            <span class="badge bg-warning-subtle text-warning">
                                                {{ __('common.draft') }}
                                            </span>
                                        @else
                                            <span class="badge bg-danger-subtle text-danger">
                                                {{ __('common.cancelled') }}
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="12" class="text-center py-5">
                                        <i class="fa fa-inbox fa-2x text-muted mb-2"></i>
                                        <p class="mb-0 text-muted">
                                            {{ __('common.no_return_records') }}
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="p-3">
                        {{ $returns->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
