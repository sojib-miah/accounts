@extends('BackEnd.Layouts.layout')

@section('title', __('common.inventory'))

@section('content')
    <div class="p-5">
        <div class="card shadow-sm mt-5">
            <div class="card-header">
                <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center">
                    <h4 class="mb-0"><i class="fa fa-boxes me-2"></i> {{ __('common.inventory_list') }}</h4>
                    <div>
                        <div class="d-flex flex-wrap gap-2 justify-content-end mb-2">
                            <a class="btn btn-sm btn-outline-success"
                                href="{{ route('inventory.index', array_merge(request()->query(), ['export' => 'xlsx'])) }}">{{ __('common.export_excel') }}</a>
                            <a class="btn btn-sm btn-outline-secondary"
                                href="{{ route('inventory.index', array_merge(request()->query(), ['export' => 'csv'])) }}">{{ __('common.export_csv') }}</a>
                        </div>
                        <span class="badge bg-primary me-2">
                            {{ __('common.products') }}: {{ format_number($totalProducts) }}
                        </span>
                        <span class="badge bg-success">
                            {{ __('common.qty_colon') }} {{ format_number($totalQty) }}
                        </span>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('inventory.index') }}" class="mb-4">
                    <div class="row">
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
                            <input type="text" name="search" class="form-control"
                                placeholder="{{ __('common.search_product_sku_code') }}" value="{{ request('search') }}">
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-search me-1"></i>
                                {{ __('common.search') }}
                            </button>
                            @if (request('search') || request('company_id'))
                                <a href="{{ route('inventory.index') }}" class="btn btn-secondary">
                                    <i class="fa-solid fa-rotate-left me-1"></i>
                                    {{ __('common.clear') }}
                                </a>
                            @endif
                        </div>
                    </div>
                </form>
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="card border-primary shadow-sm">
                            <div class="card-body">
                                <small class="text-muted">{{ __('common.total_products') }}</small>
                                <h4 class="mb-0">{{ format_number($totalProducts) }}</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-success shadow-sm">
                            <div class="card-body">
                                <small class="text-muted">{{ __('common.total_received_qty') }}</small>
                                <h4 class="mb-0">{{ format_number($totalQty) }}</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-info shadow-sm">
                            <div class="card-body">
                                <small class="text-muted">{{ __('common.total_purchase_value') }}</small>
                                <h4 class="mb-0">{{ format_number($totalValue, 2) }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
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
                                <th>{{ __('common.model_no_label') }}</th>
                                <th>{{ __('common.description') }}</th>
                                <th>{{ __('common.uom') }}</th>
                                <th class="text-end">{{ __('common.total_stock') }}</th>
                                <th class="text-end">{{ __('common.avg_purchase_price') }}</th>
                                <th class="text-end">{{ __('common.total_price') }}</th>
                                <th class="text-center">{{ __('common.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($products as $row)
                                @php
                                    $product = $row->product;
                                @endphp
                                <tr>
                                    <td>{{ $products->firstItem() + $loop->index }}</td>
                                    <td>{{ $product->company->name ?? '-' }}</td>
                                    <td>{{ $product->product_code ?? '-' }}</td>
                                    <td>{{ $product->sku ?? '-' }}</td>
                                    <td>{{ $product->category->name ?? '-' }}</td>
                                    <td>{{ $product->brand->name ?? '-' }}</td>
                                    <td><strong>{{ $product->name ?? '-' }}</strong></td>
                                    <td>{{ $product->model_no ?? '-' }}</td>
                                    <td>{{ $product->description ?? '-' }}</td>
                                    <td>{{ $product->unit ?? '-' }}</td>
                                    <td class="text-end">
                                        <span class="badge bg-primary">{{ format_number($product?->current_stock) }}</span>
                                    </td>
                                    <td class="text-end">{{ format_number($row->average_rate, 2) }}</td>
                                    <td class="text-end">
                                        <strong>{{ format_number((float) $product?->current_stock * (float) $row->average_rate, 2) }}</strong>
                                    </td>
                                    <td class="text-center">
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-light border-0" data-bs-toggle="dropdown">
                                                <i class="fa fa-ellipsis-v"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end shadow">
                                                <li class="mb-2">
                                                    <a href="{{ route('inventory.product.show', $product) }}"
                                                        class="dropdown-item"
                                                        title="{{ __('common.view_product_details') }}">
                                                        <i class="fa fa-eye me-1"></i>
                                                        {{ __('common.view') }}
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="14" class="text-center py-5">
                                        <i class="fa fa-box-open fa-2x text-muted"></i>
                                        <br>
                                        <span class="text-muted">{{ __('common.no_inventory_found') }}</span>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    {{-- Pagination --}}
                    <div class="p">
                        {{ $products->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
