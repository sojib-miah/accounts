@extends('BackEnd.Layouts.layout')

@section('title', __('common.products_list'))

@section('content')
    <div class="p-5">
        <div class="my-4">
            <h2 class="fw-bold"><i class="fa-solid fa-list-ul me-2"></i> {{ __('common.products_list') }}</h2>
        </div>
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card shadow">
                    <div class="card-body">
                        <h6>{{ __('common.total_products') }}</h6>
                        <h2>{{ $statistics['total'] }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow">
                    <div class="card-body">
                        <h6>{{ __('common.active_products') }}</h6>
                        <h2 class="text-success">{{ $statistics['active'] }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow">
                    <div class="card-body">
                        <h6>{{ __('common.inactive_products') }}</h6>
                        <h2 class="text-danger">{{ $statistics['inactive'] }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow">
                    <div class="card-body">
                        <h6>{{ __('common.low_stock_products') }}</h6>
                        <h2 class="text-warning">{{ $statistics['low_stock'] }}</h2>
                    </div>
                </div>
            </div>
        </div>
        <div class="card shadow mb-4">
            <div class="card-header">
                <form action="{{ route('product.index') }}" method="GET">
                    <div class="row g-2 align-items-center">
                        {{-- Company --}}
                        <div class="col-12 col-sm-6 col-lg-2">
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

                        {{-- Search --}}
                        <div class="col-12 col-sm-6 col-lg-2">
                            <input type="text" name="search" class="form-control"
                                placeholder="{{ __('common.search_name_code_sku') }}" value="{{ request('search') }}">
                        </div>

                        {{-- Category --}}
                        <div class="col-12 col-sm-6 col-lg-2">
                            <select name="category" class="form-select select2">
                                <option value="">{{ __('common.all_category') }}</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ request('category') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Status --}}
                        <div class="col-12 col-sm-6 col-lg-2">
                            <select name="status" class="form-select">
                                <option value="">{{ __('common.all_status') }}</option>
                                <option value="Active" {{ request('status') == 'Active' ? 'selected' : '' }}>
                                    {{ __('common.active') }}
                                </option>
                                <option value="Inactive" {{ request('status') == 'Inactive' ? 'selected' : '' }}>
                                    {{ __('common.inactive') }}
                                </option>
                            </select>
                        </div>

                        {{-- Search & Reset --}}
                        <div class="col-12 col-lg-2">
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fa fa-search me-1"></i>
                                    {{ __('common.search') }}
                                </button>

                                @if (request('search') || request('company_id') || request('category') || request('status'))
                                    <a href="{{ route('product.index') }}" class="btn btn-secondary w-100">
                                        <i class="fa-solid fa-rotate-left me-1"></i>
                                        {{ __('common.reset') }}
                                    </a>
                                @endif
                            </div>
                        </div>

                        {{-- Create Product --}}
                        @can('product-create')
                            <div class="col-12 col-lg-2">
                                <button type="button" class="btn btn-primary w-100" data-bs-toggle="modal"
                                    data-bs-target="#createProductModal">
                                    <i class="fa fa-plus me-2"></i>
                                    {{ __('common.create_product') }}
                                </button>
                            </div>
                        @endcan
                    </div>
                </form>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead>
                            <tr>
                                <th>{{ __('common.sn') }}</th>
                                <th>{{ __('common.company_name') }}</th>
                                <th>{{ __('product.product_code') }}</th>
                                <th>{{ __('common.part_no') }}</th>
                                <th>{{ __('common.category') }}</th>
                                <th>{{ __('common.item_name') }}</th>
                                <th>{{ __('common.warranty') }}</th>
                                <th>{{ __('product.description') }}</th>
                                <th class="text-center">{{ __('common.stock') }}</th>
                                <th class="text-center">{{ __('common.status_label') }}</th>
                                <th class="text-center">{{ __('common.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($products as $product)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $product->company->name ?? '-' }}</td>
                                    <td>{{ $product->product_code ?? '-' }}</td>
                                    <td>{{ $product->sku ?? '-' }}</td>
                                    <td>{{ $product->category->name ?? '-' }}</td>
                                    <td>{{ $product->name ?? '-' }}</td>
                                    <td>
                                        {{ $product->warranty_days }} Days
                                    </td>
                                    <td>{{ $product->description ?? '-' }}</td>
                                    <td class="text-center">
                                        @if ($product->current_stock <= $product->minimum_stock)
                                            <span class="badge bg-danger">
                                                {{ format_number($product->current_stock) }}
                                            </span>
                                        @else
                                            <span class="badge bg-success">
                                                {{ format_number($product->current_stock) }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if ($product->status == 'Active')
                                            <span class="badge bg-success">{{ __('common.active') }}</span>
                                        @else
                                            <span class="badge bg-danger">{{ __('common.inactive') }}</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="dropdown">
                                            <button class="btn btn-light btn-sm" data-bs-toggle="dropdown">
                                                <i class="fa fa-ellipsis-v"></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li>
                                                    <a class="dropdown-item"
                                                        href="{{ route('product.show', $product->id) }}">
                                                        <i class="fa fa-eye"></i> {{ __('common.view') }}
                                                    </a>
                                                </li>
                                                @can('product-edit')
                                                    <li>
                                                        <button type="button" class="dropdown-item" data-bs-toggle="modal"
                                                            data-bs-target="#editProductModal{{ $product->id }}">
                                                            <i class="fa fa-edit"></i> {{ __('common.edit') }}
                                                        </button>
                                                    </li>
                                                @endcan
                                                @can('product-delete')
                                                    <li>
                                                        <form action="{{ route('product.destroy', $product->id) }}"
                                                            method="POST">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="dropdown-item text-danger delete-btn">
                                                                <i class="fa fa-trash"></i> {{ __('common.delete') }}
                                                            </button>
                                                        </form>
                                                    </li>
                                                @endcan
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center">{{ __('common.no_product_found') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="p-3">
                        {{ $products->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('BackEnd.Product.partials.create')
    @include('BackEnd.Product.partials.edit')
@endsection

@push('scripts')
    @if ($errors->getBag('add')->any())
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const modalElement = document.getElementById('createProductModal');

                if (modalElement) {
                    bootstrap.Modal.getOrCreateInstance(modalElement).show();
                }
            });
        </script>
    @endif

    @if ($errors->getBag('edit')->any() && session('edit_product_id'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const productId = @json(session('edit_product_id'));
                const modal = document.getElementById('editProductModal' + productId);

                if (modal) {
                    bootstrap.Modal.getOrCreateInstance(modal).show();
                }
            });
        </script>
    @endif
@endpush
