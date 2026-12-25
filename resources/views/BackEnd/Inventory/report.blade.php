@extends('BackEnd.Layouts.layout')

@section('title', __('common.stock_report'))

@section('content')
    <div class="p-5">
        <div class="card mt-3 shadow-sm">
            {{-- HEADER --}}
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h4 class="mb-0">
                            <i class="fa fa-chart-column me-2"></i>
                            {{ __('common.stock_report') }}
                        </h4>
                    </div>
                    <div class="col-md-6 text-md-end mt-2 mt-md-0">
                        <a href="{{ route('inventory.report', array_merge(request()->query(), ['export' => 'xlsx'])) }}"
                            class="btn btn-outline-success">
                            {{ __('common.export_excel') }}
                        </a>
                        <a href="{{ route('inventory.report', array_merge(request()->query(), ['export' => 'csv'])) }}"
                            class="btn btn-outline-secondary">
                            {{ __('common.export_csv') }}
                        </a>
                        <a href="{{ route('inventory.print', request()->query()) }}" target="_blank"
                            class="btn btn-success">
                            <i class="fa fa-print me-1"></i>
                            {{ __('common.print') }}
                        </a>
                        <a href="{{ route('inventory.pdf', request()->query()) }}" target="_blank" class="btn btn-danger">
                            <i class="fa fa-file-pdf me-1"></i>
                            {{ __('dashboard.pdf') }}
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('inventory.report') }}" class="mb-4">
                    <div class="row g-2 align-items-end">
                        <div class="col-md-3">
                            <select name="company_id" class="form-select select2 form-control">
                                <option value="">{{ __('common.select_company') }}</option>
                                @foreach ($companies as $company)
                                    <option value="{{ $company->id }}"
                                        {{ request('company_id') == $company->id ? 'selected' : '' }}>
                                        {{ $company->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">{{ __('common.from_date') }}</label>
                            <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">{{ __('common.to_date') }}</label>
                            <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                        </div>
                        <div class="col-md-1">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fa fa-search me-1"></i>
                                {{ __('common.search') }}
                            </button>
                        </div>
                        <div class="col-md-1">
                            @if (request()->hasAny(['from_date', 'to_date', 'company_id']))
                                <a href="{{ route('inventory.report') }}" class="btn btn-secondary w-100">
                                    <i class="fa fa-refresh me-1"></i>
                                    {{ __('common.reset') }}
                                </a>
                            @endif
                            </a>
                        </div>
                    </div>
                </form>
                <div class="row g-3 mb-4">
                    {{-- Products --}}
                    <div class="col-xl-3 col-md-6">
                        <div class="card border-primary shadow-sm">
                            <div class="card-body">
                                <div class="d-flex flex-wrap gap-2 justify-content-between">
                                    <div>
                                        <small class="text-muted">{{ __('common.total_products') }}</small>
                                        <h4 class="mb-0 text-primary">{{ format_number($totalProducts) }}</h4>
                                    </div>
                                    <i class="fa fa-boxes fa-2x text-primary"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- Received Qty --}}
                    <div class="col-xl-3 col-md-6">
                        <div class="card border-info shadow-sm">
                            <div class="card-body">
                                <div class="d-flex flex-wrap gap-2 justify-content-between">
                                    <div>
                                        <small class="text-muted">{{ __('common.received_qty') }}</small>
                                        <h4 class="mb-0 text-info">{{ format_number($totalReceivedQty) }}</h4>
                                    </div>
                                    <i class="fa fa-arrow-down fa-2x text-info"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- Current Stock --}}
                    <div class="col-xl-3 col-md-6">
                        <div class="card border-warning shadow-sm">
                            <div class="card-body">
                                <div class="d-flex flex-wrap gap-2 justify-content-between">
                                    <div>
                                        <small class="text-muted">{{ __('common.current_stock') }}</small>
                                        <h4 class="mb-0 text-warning">{{ format_number($totalCurrentStock) }}</h4>
                                    </div>
                                    <i class="fa fa-cubes fa-2x text-warning"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- Stock Value --}}
                    <div class="col-xl-3 col-md-6">
                        <div class="card border-success shadow-sm">
                            <div class="card-body">
                                <div class="d-flex flex-wrap gap-2 justify-content-between">
                                    <div>
                                        <small class="text-muted">{{ __('common.current_stock_value') }}</small>
                                        <h4 class="mb-0 text-success">{{ format_number($totalStockValue, 2) }}</h4>
                                    </div>
                                    <i class="fa fa-money-bill-wave fa-2x text-success"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead>
                            <tr>
                                <th width="50">{{ __('common.sn') }}</th>
                                <th>{{ __('common.company_name') }}</th>
                                <th>{{ __('common.product_code') }}</th>
                                <th>{{ __('common.part_no') }}</th>
                                <th>{{ __('common.category') }}</th>
                                <th>{{ __('common.brand') }}</th>
                                <th>{{ __('common.product') }}</th>
                                <th>{{ __('common.unit') }}</th>
                                <th class="text-end">{{ __('common.received_qty') }}</th>
                                <th class="text-end">{{ __('common.purchase_price') }}</th>
                                <th class="text-end">{{ __('common.sale_price') }}</th>
                                <th class="text-end">{{ __('common.current_stock') }}</th>
                                <th class="text-end">{{ __('common.stock_value') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($products as $product)
                                @php
                                    $receivedQty = $product->receiptItems
                                        ->filter(function ($item) {
                                            return $item->receipt &&
                                                $item->receipt->type === 'Purchase-Order' &&
                                                $item->receipt->is_receive == true;
                                        })
                                        ->sum('qty');
                                    $stockValue = $product->current_stock * $product->purchase_price;
                                @endphp
                                <tr>
                                    <td>{{ $products->firstItem() + $loop->index }}</td>
                                    <td>{{ $product->company->name ?? '-' }}</td>
                                    <td>{{ $product->product_code ?? '-' }}</td>
                                    <td>{{ $product->sku ?? '-' }}</td>
                                    <td>{{ $product->category->name ?? '-' }}</td>
                                    <td>{{ $product->brand->name ?? '-' }}</td>
                                    <td><strong>{{ $product->name }}</strong></td>
                                    <td>{{ $product->unit ?? '-' }}</td>
                                    <td class="text-end">{{ format_number($receivedQty) }}</td>
                                    <td class="text-end">{{ format_number($product->purchase_price, 2) }}</td>
                                    <td class="text-end">{{ format_number($product->sale_price, 2) }}</td>
                                    <td class="text-end">
                                        @if ($product->current_stock <= 0)
                                            <span
                                                class="badge bg-danger">{{ format_number($product->current_stock) }}</span>
                                        @else
                                            <strong>{{ format_number($product->current_stock) }}</strong>
                                        @endif
                                    </td>
                                    <td class="text-end"><strong>{{ format_number($stockValue, 2) }}</strong></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="13" class="text-center py-5">{{ __('common.no_stock_data_found') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                        {{-- PAGE TOTAL --}}
                        @if ($products->count())
                            <tfoot>
                                <tr>
                                    <th colspan="8" class="text-end">{{ __('common.page_total') }}</th>
                                    <th class="text-end">
                                        {{ format_number(
                                            $products->sum(function ($product) {
                                                return $product->receiptItems->filter(function ($item) {
                                                        return $item->receipt &&
                                                            $item->receipt->type === 'Purchase-Order' &&
                                                            $item->receipt->is_receive == true;
                                                    })->sum('qty');
                                            }),
                                        ) }}
                                    </th>
                                    <th colspan="2"></th>
                                    <th class="text-end">{{ format_number($products->sum('current_stock')) }}</th>
                                    <th class="text-end">
                                        {{ format_number(
                                            $products->sum(function ($product) {
                                                return $product->current_stock * $product->purchase_price;
                                            }),
                                            2,
                                        ) }}
                                    </th>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>
                {{-- PAGINATION --}}
                <div class="mt-3">
                    {{ $products->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
