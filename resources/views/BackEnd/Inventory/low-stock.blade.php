@extends('BackEnd.Layouts.layout')

@section('title', __('common.low_stock_products'))

@section('content')
    <div class="p-5">
        <div class="card shadow-sm mt-5">
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h4 class="mb-0">
                            <i class="fa fa-triangle-exclamation text-danger me-2"></i>
                            {{ __('common.low_stock_products') }}
                        </h4>
                        <small class="text-muted">{{ __('common.low_stock_products_description') }}</small>
                    </div>
                    <div class="col-md-6 text-md-end mt-2 mt-md-0">
                        <a href="{{ route('inventory.index') }}" class="btn btn-primary">
                            <i class="fa fa-boxes me-2"></i>
                            {{ __('common.inventory') }}
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row g-3 mb-4">
                    {{-- LOW STOCK --}}
                    <div class="col-xl-3 col-md-6">
                        <div class="card border-warning shadow-sm h-100">
                            <div class="card-body">
                                <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center">
                                    <div>
                                        <div class="text-muted small">{{ __('common.low_stock_products') }}</div>
                                        <h3 class="mb-0 text-warning">{{ format_number($lowStockCount) }}</h3>
                                    </div>
                                    <div>
                                        <i class="fa fa-triangle-exclamation fa-2x text-warning"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- OUT OF STOCK --}}
                    <div class="col-xl-3 col-md-6">
                        <div class="card border-danger shadow-sm h-100">
                            <div class="card-body">
                                <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center">
                                    <div>
                                        <div class="text-muted small">{{ __('common.out_of_stock') }}</div>
                                        <h3 class="mb-0 text-danger">{{ format_number($outOfStockCount) }}</h3>
                                    </div>
                                    <div><i class="fa fa-circle-xmark fa-2x text-danger"></i></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- LOW STOCK QTY --}}
                    <div class="col-xl-3 col-md-6">
                        <div class="card border-primary shadow-sm h-100">
                            <div class="card-body">
                                <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center">
                                    <div>
                                        <div class="text-muted small">{{ __('common.current_low_stock_qty') }}</div>
                                        <h3 class="mb-0 text-primary">{{ format_number($lowStockQty) }}</h3>
                                    </div>
                                    <div><i class="fa fa-box-open fa-2x text-primary"></i></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- STOCK VALUE --}}
                    <div class="col-xl-3 col-md-6">
                        <div class="card border-success shadow-sm h-100">
                            <div class="card-body">
                                <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center">
                                    <div>
                                        <div class="text-muted small">{{ __('common.low_stock_value') }}</div>
                                        <h3 class="mb-0 text-success">{{ format_number($lowStockValue, 2) }}</h3>
                                    </div>
                                    <div><i class="fa fa-money-bill-wave fa-2x text-success"></i></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <form method="GET" action="{{ route('inventory.lowStock') }}" class="mb-3">
                    <div class="row g-2">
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
                        <div class="col-md-5">
                            <div class="input-group">
                                <input type="text" name="search" class="form-control"
                                    placeholder="{{ __('common.search_product_details') }}"
                                    value="{{ request('search') }}">
                                <button type="submit" class="btn btn-danger">
                                    <i class="fa fa-search me-2"></i>
                                    {{ __('common.search') }}
                                </button>
                            </div>
                        </div>
                        @if (request('search') || request('company_id'))
                            <div class="col-md-2">
                                <a href="{{ route('inventory.lowStock') }}" class="btn btn-secondary">
                                    <i class="fa fa-refresh me-2"></i>
                                    {{ __('common.clear') }}
                                </a>
                            </div>
                        @endif
                    </div>
                </form>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead>
                            <tr>
                                <th>{{ __('common.sn') }}</th>
                                <th>{{ __('common.company_name') }}</th>
                                <th>{{ __('common.product_code') }}</th>
                                <th>{{ __('common.part_no') }}</th>
                                <th>{{ __('common.category') }}</th>
                                <th>{{ __('common.brand') }}</th>
                                <th>{{ __('common.product_name') }}</th>
                                <th>{{ __('common.unit') }}</th>
                                <th class="text-end">{{ __('common.current_stock') }}</th>
                                <th class="text-end">{{ __('common.minimum_stock') }}</th>
                                <th class="text-end">{{ __('common.purchase_price') }}</th>
                                <th class="text-end">{{ __('common.sale_price') }}</th>
                                <th class="text-end">{{ __('common.stock_value') }}</th>
                                <th class="text-center">{{ __('common.status_label') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($products as $product)
                                @php
                                    $stockValue = (float) $product->current_stock * (float) $product->purchase_price;
                                @endphp
                                <tr>
                                    <td>{{ $products->firstItem() + $loop->index }}</td>
                                    <td>{{ $product->company->name ?? '-' }}</td>
                                    <td>
                                        <span class="fw-semibold">{{ $product->product_code ?? '-' }}</span>
                                    </td>
                                    <td>
                                        <span class="fw-semibold">{{ $product->sku ?? '-' }}</span>
                                    </td>
                                    <td>{{ $product->category->name ?? '-' }}</td>
                                    <td>{{ $product->brand->name ?? '-' }}</td>
                                    <td><strong>{{ $product->name }}</strong></td>
                                    <td>{{ $product->unit ?? '-' }}</td>
                                    <td class="text-end">
                                        @if ($product->current_stock <= 0)
                                            <span class="badge bg-danger">
                                                {{ format_number($product->current_stock) }}
                                            </span>
                                        @else
                                            <span class="badge bg-warning text-dark">
                                                {{ format_number($product->current_stock) }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <span class="fw-semibold">{{ format_number($product->minimum_stock) }}</span>
                                    </td>
                                    <td class="text-end">{{ format_number($product->purchase_price, 2) }}</td>
                                    <td class="text-end">{{ format_number($product->sale_price, 2) }}</td>
                                    <td class="text-end">
                                        <strong>{{ format_number($stockValue, 2) }}</strong>
                                    </td>
                                    <td class="text-center">
                                        @if ($product->current_stock <= 0)
                                            <span class="badge bg-danger">
                                                <i class="fa fa-circle-xmark me-1"></i>
                                                {{ __('common.out_of_stock') }}
                                            </span>
                                        @else
                                            <span class="badge bg-warning text-dark">
                                                <i class="fa fa-triangle-exclamation me-1"></i>
                                                {{ __('common.low_stock') }}
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="14" class="text-center py-5">
                                        <i class="fa fa-circle-check fa-2x text-success mb-2"></i>
                                        <br>
                                        <strong>{{ __('common.no_low_stock_products_found') }}</strong>
                                        <br>
                                        <small
                                            class="text-muted">{{ __('common.received_products_above_minimum') }}</small>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if ($products->count())
                            <tfoot>
                                <tr>
                                    <th colspan="8" class="text-end">{{ __('common.page_total_colon') }}</th>
                                    <th class="text-end">{{ format_number($products->sum('current_stock')) }}</th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th class="text-end">
                                        {{ format_number(
                                            $products->sum(function ($product) {
                                                return $product->current_stock * $product->purchase_price;
                                            }),
                                            2,
                                        ) }}
                                    </th>
                                    <th></th>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>
                <div class="mt-3">
                    {{ $products->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
