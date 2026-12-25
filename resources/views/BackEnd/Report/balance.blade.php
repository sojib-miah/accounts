@extends('BackEnd.Layouts.layout')

@section('title', __('common.balance_stock_report'))

@section('content')

    <div class="p-5 mt-3 report-balance-page">
        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-1">{{ __('common.balance_stock_report') }}</h4>
                <p class="text-muted mb-0">{{ __('common.current_account_balance_inventory_details') }}</p>
            </div>
            {{-- <div class="d-flex flex-wrap gap-2">
                <button onclick="window.print()" class="btn btn-primary">
                    <i class="fa fa-print me-1"></i> {{ __('common.print_report') }}
                </button>
            </div> --}}
        </div>

        {{-- Summary Cards --}}
        <div class="row g-3 mb-4">

            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="text-muted">{{ __('common.total_opening_balance') }}</div>
                        <h4 class="mb-0 text-primary">
                            {{ format_number($totalOpeningBalance, 2) }}
                        </h4>
                        <small class="text-muted">{{ __('common.bdt') }}</small>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="text-muted">{{ __('common.total_current_balance') }}</div>
                        <h4 class="mb-0 text-success">
                            {{ format_number($totalCurrentBalance, 2) }}
                        </h4>
                        <small class="text-muted">{{ __('common.bdt') }}</small>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="text-muted">{{ __('common.total_products') }}</div>
                        <h4 class="mb-0 text-info">
                            {{ format_number($totalProducts) }}
                        </h4>
                        <small class="text-muted">{{ __('common.products') }}</small>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="text-muted">{{ __('common.total_stock_value') }}</div>
                        <h4 class="mb-0 text-warning">
                            {{ format_number($totalStockValue, 2) }}
                        </h4>
                        <small class="text-muted">{{ __('common.bdt') }}</small>
                    </div>
                </div>
            </div>

        </div>

        {{-- Filters --}}
        <div class="card mb-4">
            <div class="card-body">
                <form action="{{ route('report.balance') }}" method="GET">
                    <div class="row g-3">

                        <div class="col-md-3">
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

                        <div class="col-md-3">
                            <label class="form-label">{{ __('common.branch') }}</label>
                            <select name="branch_id" class="form-select select2">
                                <option value="">{{ __('common.all_branches') }}</option>
                                @foreach ($branches as $branch)
                                    <option value="{{ $branch->id }}" {{ $branchId == $branch->id ? 'selected' : '' }}>
                                        {{ $branch->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">{{ __('common.search') }}</label>
                            <input type="text" name="search" class="form-control" value="{{ $search }}"
                                placeholder="{{ __('common.search_account_product_code') }}">
                        </div>

                        <div class="col-md-2 d-flex flex-wrap gap-2 align-items-end gap-2">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fa fa-search me-1"></i> {{ __('common.filter') }}
                            </button>
                            <a href="{{ route('report.balance') }}" class="btn btn-secondary">
                                <i class="fa fa-refresh me-1"></i> {{ __('common.reset') }}
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Report Tabs --}}
        <div class="card">
            <div class="card-header bg-white">
                <ul class="nav nav-tabs card-header-tabs" role="tablist">

                    <li class="nav-item">
                        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#accountBalance"
                            type="button">
                            <i class="fa fa-university me-1"></i>
                            {{ __('common.current_account_balance_details') }}
                        </button>
                    </li>

                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#stockDetails" type="button">
                            <i class="fa fa-cubes me-1"></i>
                            {{ __('common.stock_details') }}
                        </button>
                    </li>

                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#stockTransactions" type="button">
                            <i class="fa fa-exchange me-1"></i>
                            {{ __('common.stock_transactions') }}
                        </button>
                    </li>

                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#accountTransactions" type="button">
                            <i class="fa fa-exchange me-1"></i>
                            {{ __('common.account_transactions') }}
                        </button>
                    </li>

                </ul>
            </div>

            <div class="card-body">
                <div class="tab-content">

                    {{-- {{ __('common.current_account_balance_details') }} --}}
                    <div class="tab-pane fade show active" id="accountBalance">
                        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
                            <h5>{{ __('common.current_account_balance_details') }}</h5>
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <a class="btn btn-sm btn-outline-success"
                                    href="{{ route('report.balance', array_merge(request()->query(), ['export' => 'xlsx', 'dataset' => 'accounts'])) }}">{{ __('common.export_excel') }}</a>
                                <a class="btn btn-sm btn-outline-secondary"
                                    href="{{ route('report.balance', array_merge(request()->query(), ['export' => 'csv', 'dataset' => 'accounts'])) }}">{{ __('common.export_csv') }}</a>
                            </div>
                            <div>
                                <span class="badge bg-success">
                                    {{ __('common.accounts_count', ['count' => $accounts->total()]) }}
                                </span>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>{{ __('common.sl') }}</th>
                                        <th>{{ __('common.account_name') }}</th>
                                        <th>{{ __('common.account_number') }}</th>
                                        <th>{{ __('common.account_holder') }}</th>
                                        <th>{{ __('common.company') }}</th>
                                        <th>{{ __('common.branch') }}</th>
                                        <th>{{ __('common.payment_type') }}</th>
                                        <th class="text-end">{{ __('common.opening_balance') }}</th>
                                        <th class="text-end">{{ __('common.current_balance') }}</th>
                                        <th class="text-center">{{ __('common.status_label') }}</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($accounts as $key => $account)
                                        <tr>
                                            <td>{{ $accounts->firstItem() + $key }}</td>
                                            <td>
                                                <strong>{{ $account->account_name }}</strong>
                                            </td>
                                            <td>{{ $account->account_number }}</td>
                                            <td>{{ $account->account_holder_name }}</td>
                                            <td>{{ $account->company->name ?? __('common.not_available') }}</td>
                                            <td>{{ $account->branch->name ?? __('common.not_available') }}</td>
                                            <td>{{ $account->paymentType->name ?? __('common.not_available') }}</td>
                                            <td class="text-end">
                                                {{ format_number($account->opening_balance, 2) }}
                                            </td>
                                            <td class="text-end fw-bold text-success">
                                                {{ format_number($account->current_balance, 2) }}
                                            </td>
                                            <td class="text-center">
                                                <span
                                                    class="badge {{ $account->status == 'Active' ? 'bg-success' : 'bg-secondary' }}">
                                                    {{ __('common.' . strtolower($account->status)) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="10" class="text-center text-muted py-4">
                                                {{ __('common.no_account_balance_found') }}
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            <div class="p-3">
                                {{ $accounts->links() }}
                            </div>
                        </div>
                    </div>

                    {{-- {{ __('common.stock_details') }} --}}
                    <div class="tab-pane fade" id="stockDetails">
                        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
                            <div>
                                <h5 class="mb-0">{{ __('common.product_stock_details') }}</h5>
                                <small class="text-muted">
                                    {{ __('common.total_stock') }}: {{ format_number($totalStock, 2) }}
                                </small>
                            </div>
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <a class="btn btn-sm btn-outline-success"
                                    href="{{ route('report.balance', array_merge(request()->query(), ['export' => 'xlsx', 'dataset' => 'products'])) }}">{{ __('common.export_excel') }}</a>
                                <a class="btn btn-sm btn-outline-secondary"
                                    href="{{ route('report.balance', array_merge(request()->query(), ['export' => 'csv', 'dataset' => 'products'])) }}">{{ __('common.export_csv') }}</a>
                            </div>
                            <div>
                                <span class="badge bg-info">
                                    {{ __('common.products_count', ['count' => $products->total()]) }}
                                </span>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>{{ __('common.sl') }}</th>
                                        <th>{{ __('common.product_code') }}</th>
                                        <th>{{ __('common.product_name') }}</th>
                                        <th>{{ __('common.model') }}</th>
                                        <th>{{ __('common.category') }}</th>
                                        <th>{{ __('common.brand') }}</th>
                                        <th class="text-end">{{ __('common.purchase_price') }}</th>
                                        <th class="text-end">{{ __('common.sale_price') }}</th>
                                        <th class="text-end">{{ __('common.current_stock') }}</th>
                                        <th>{{ __('common.unit') }}</th>
                                        <th class="text-end">{{ __('common.stock_value') }}</th>
                                        <th class="text-end">{{ __('common.minimum_stock') }}</th>
                                        <th>{{ __('common.status_label') }}</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($products as $key => $product)
                                        <tr>
                                            <td>{{ $products->firstItem() + $key }}</td>
                                            <td>{{ $product->product_code }}</td>
                                            <td>
                                                <strong>{{ $product->name }}</strong>
                                            </td>
                                            <td>{{ $product->model_no ?? __('common.not_available') }}</td>
                                            <td>{{ $product->category->name ?? __('common.not_available') }}</td>
                                            <td>{{ $product->brand->name ?? __('common.not_available') }}</td>
                                            <td class="text-end">
                                                {{ format_number($product->purchase_price, 2) }}
                                            </td>
                                            <td class="text-end">
                                                {{ format_number($product->sale_price, 2) }}
                                            </td>
                                            <td
                                                class="text-end fw-bold {{ $product->current_stock <= $product->minimum_stock ? 'text-danger' : 'text-success' }}">
                                                {{ format_number($product->current_stock, 2) }}
                                            </td>
                                            <td>{{ $product->unit }}</td>
                                            <td class="text-end fw-bold">
                                                {{ format_number($product->current_stock * $product->purchase_price, 2) }}
                                            </td>
                                            <td class="text-end">
                                                {{ format_number($product->minimum_stock, 2) }}
                                            </td>
                                            <td>
                                                @if ($product->current_stock <= 0)
                                                    <span class="badge bg-danger">{{ __('common.out_of_stock') }}</span>
                                                @elseif($product->current_stock <= $product->minimum_stock)
                                                    <span
                                                        class="badge bg-warning text-dark">{{ __('common.low_stock') }}</span>
                                                @else
                                                    <span class="badge bg-success">{{ __('common.available') }}</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="13" class="text-center text-muted py-4">
                                                {{ __('common.no_product_stock_found') }}
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            <div class="p-3">
                                {{ $products->links() }}
                            </div>
                        </div>
                    </div>

                    {{-- {{ __('common.stock_transactions') }} --}}
                    <div class="tab-pane fade" id="stockTransactions">
                        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
                            <h5 class="mb-0">{{ __('common.stock_transaction_history') }}</h5>
                            <div class="d-flex flex-wrap gap-2"><a class="btn btn-sm btn-outline-success"
                                    href="{{ route('report.balance', array_merge(request()->query(), ['export' => 'xlsx', 'dataset' => 'stock'])) }}">{{ __('common.export_excel') }}</a><a
                                    class="btn btn-sm btn-outline-secondary"
                                    href="{{ route('report.balance', array_merge(request()->query(), ['export' => 'csv', 'dataset' => 'stock'])) }}">{{ __('common.export_csv') }}</a>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>{{ __('common.sl') }}</th>
                                        <th>{{ __('common.date') }}</th>
                                        <th>{{ __('common.product') }}</th>
                                        <th>{{ __('common.product_code') }}</th>
                                        <th>{{ __('common.branch') }}</th>
                                        <th>{{ __('common.voucher_no') }}</th>
                                        <th class="text-center">{{ __('common.transaction_type') }}</th>
                                        <th class="text-end">{{ __('common.stock_in') }}</th>
                                        <th class="text-end">{{ __('common.stock_out') }}</th>
                                        <th class="text-end">{{ __('common.balance') }}</th>
                                        <th class="text-center">{{ __('common.remarks') }}</th>
                                        <th class="text-center">{{ __('common.created_by') }}</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($stockTransactions as $key => $transaction)
                                        <tr>
                                            <td>{{ $stockTransactions->firstItem() + $key }}</td>
                                            <td>
                                                {{ \Carbon\Carbon::parse($transaction->transaction_date)->format('d M Y') }}
                                            </td>
                                            <td>{{ $transaction->product->name ?? __('common.not_available') }}</td>
                                            <td>{{ $transaction->product->product_code ?? __('common.not_available') }}
                                            </td>
                                            <td>{{ $transaction->branch->name ?? __('common.not_available') }}</td>
                                            <td>
                                                {{ document_number($transaction->receipt?->receipt_no, 'RC-', __('common.not_available')) }}
                                            </td>
                                            <td class="text-center">
                                                <span class="badge bg-primary">
                                                    {{ $transaction->transaction_type }}
                                                </span>
                                            </td>
                                            <td class="text-end text-success">
                                                {{ format_number($transaction->stock_in, 2) }}
                                            </td>
                                            <td class="text-end text-danger">
                                                {{ format_number($transaction->stock_out, 2) }}
                                            </td>
                                            <td class="text-end fw-bold">
                                                {{ format_number($transaction->balance, 2) }}
                                            </td>
                                            <td class="text-center">
                                                {{ $transaction->remarks ?? __('common.not_available') }}</td>
                                            <td class="text-center">
                                                {{ $transaction->creator->name ?? __('common.not_available') }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="12" class="text-center text-muted py-4">
                                                {{ __('common.no_stock_transactions_found') }}
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            <div class="p-3">
                                {{ $stockTransactions->links() }}
                            </div>
                        </div>
                    </div>

                    {{-- {{ __('common.account_transactions') }} --}}
                    <div class="tab-pane fade" id="accountTransactions">

                        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
                            <h5 class="mb-0">{{ __('common.account_transaction_history') }}</h5>
                            <div class="d-flex flex-wrap gap-2"><a class="btn btn-sm btn-outline-success"
                                    href="{{ route('report.balance', array_merge(request()->query(), ['export' => 'xlsx', 'dataset' => 'transactions'])) }}">{{ __('common.export_excel') }}</a><a
                                    class="btn btn-sm btn-outline-secondary"
                                    href="{{ route('report.balance', array_merge(request()->query(), ['export' => 'csv', 'dataset' => 'transactions'])) }}">{{ __('common.export_csv') }}</a>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>{{ __('common.sl') }}</th>
                                        <th>{{ __('common.date') }}</th>
                                        <th>{{ __('common.account_name') }}</th>
                                        <th>{{ __('common.account_number') }}</th>
                                        <th>{{ __('common.company') }}</th>
                                        <th>{{ __('common.branch') }}</th>
                                        <th class="text-center">{{ __('common.transaction_type') }}</th>
                                        <th class="text-end">{{ __('common.debit_bdt') }}</th>
                                        <th class="text-end">{{ __('common.credit_bdt') }}</th>
                                        <th class="text-end">{{ __('common.balance_bdt') }}</th>
                                        <th class="text-center">{{ __('common.remarks') }}</th>
                                        <th class="text-center">{{ __('common.created_by') }}</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($transactions as $key => $transaction)
                                        <tr>
                                            <td>{{ $transactions->firstItem() + $key }}</td>
                                            <td>
                                                {{ \Carbon\Carbon::parse($transaction->transaction_date)->format('d M Y') }}
                                            </td>
                                            <td>{{ $transaction->account->account_name ?? __('common.not_available') }}
                                            </td>
                                            <td>{{ $transaction->account->account_number ?? __('common.not_available') }}
                                            </td>
                                            <td>{{ $transaction->account->company->name ?? __('common.not_available') }}
                                            </td>
                                            <td>{{ $transaction->account->branch->name ?? __('common.not_available') }}
                                            </td>
                                            <td class="text-center">
                                                <span class="badge bg-primary">
                                                    {{ $transaction->transaction_type }}
                                                </span>
                                            </td>
                                            <td class="text-end text-danger">
                                                {{ format_number($transaction->debit, 2) }}
                                            </td>
                                            <td class="text-end text-success">
                                                {{ format_number($transaction->credit, 2) }}
                                            </td>
                                            <td class="text-end fw-bold">
                                                {{ format_number($transaction->balance, 2) }}
                                            </td>
                                            <td class="text-center">
                                                {{ $transaction->remarks ?? __('common.not_available') }}</td>
                                            <td class="text-center">
                                                {{ $transaction->creator->name ?? __('common.not_available') }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="12" class="text-center text-muted py-4">
                                                {{ __('common.no_stock_transactions_found') }}
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            <div class="p-3">
                                {{ $stockTransactions->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        @media print {
            @page {
                margin: 20mm 12mm 24mm;
            }
        }

        @media (max-width: 767.98px) {
            .report-balance-page {
                padding: 1rem !important;
            }

            .report-balance-page .table-responsive {
                overflow-x: auto;
            }
        }
    </style>
@endpush
