@extends('BackEnd.Layouts.layout')

@section('title', __('common.product_details'))

@section('content')
    <div class="p-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold">{{ __('common.product_details') }}</h3>
            <div>
                <a href="{{ route('product.index') }}" class="btn btn-secondary">
                    <i class="fa-solid fa-arrow-left me-2"></i>
                    {{ __('common.back') }}
                </a>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-4">
                <div class="card shadow">
                    <div class="card-body text-center">
                        <i class="fa fa-box fa-5x text-primary mb-3"></i>
                        <h3>{{ $product->name }}</h3>
                        <p>{{ $product->product_code }}</p>
                        @if ($product->status == 'Active')
                            <span class="badge bg-success">{{ __('common.active') }}</span>
                        @else
                            <span class="badge bg-danger">{{ __('common.inactive') }}</span>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="card shadow">
                    <div class="card-header">
                        <h5>{{ __('common.product_information') }}</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <tr>
                                <th width="200">{{ __('product.product_code') }}</th>
                                <td>{{ $product->product_code }}</td>
                            </tr>
                            <tr>
                                <th>{{ __('product.product_name') }}</th>
                                <td>{{ $product->name }}</td>
                            </tr>
                            <tr>
                                <th>{{ __('common.brand_name') }}</th>
                                <td>{{ $product->brand->name ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>{{ __('common.category') }}</th>
                                <td>{{ $product->category->name ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>{{ __('common.model_number') }}</th>
                                <td>{{ $product->model_no ?: '-' }}</td>
                            </tr>
                            <tr>
                                <th>{{ __('common.barcode') }}</th>
                                <td>{{ $product->barcode ?: '-' }}</td>
                            </tr>
                            <tr>
                                <th>{{ __('common.sku') }}</th>
                                <td>{{ $product->sku ?: '-' }}</td>
                            </tr>
                            <tr>
                                <th>{{ __('common.unit') }}</th>
                                <td>{{ $product->unit }}</td>
                            </tr>
                            <tr>
                                <th>{{ __('product.purchase_price') }}</th>
                                <td>{{ number_format($product->purchase_price, 2) }}</td>
                            </tr>
                            <tr>
                                <th>{{ __('product.sale_price') }}</th>
                                <td>{{ number_format($product->sale_price, 2) }}</td>
                            </tr>
                            <tr>
                                <th>{{ __('product.minimum_stock') }}</th>
                                <td>{{ number_format($product->minimum_stock) }}</td>
                            </tr>
                            <tr>
                                <th>{{ __('product.current_stock') }}</th>
                                <td>
                                    @if ($product->current_stock <= $product->minimum_stock)
                                        <span class="badge bg-danger">{{ number_format($product->current_stock) }}</span>
                                    @else
                                        <span class="badge bg-success">{{ number_format($product->current_stock) }}</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>{{ __('common.created_by') }}</th>
                                <td>{{ $product->creator->name ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>{{ __('common.created_at') }}</th>
                                <td>{{ $product->created_at->format('d M Y h:i A') }}</td>
                            </tr>
                            <tr>
                                <th>{{ __('product.description') }}</th>
                                <td>{{ $product->description ?: '-' }}</td>
                            </tr>
                            <tr>
                                <th>{{ __('common.warranty') }}</th>
                                <td>
                                    @if ($product->start_warranty && $product->end_warranty)
                                        @php
                                            $today = now();
                                            $endWarranty = \Carbon\Carbon::parse($product->end_warranty);

                                            $warrantyDays = (int) floor($today->diffInDays($endWarranty, false));
                                        @endphp

                                        @if ($warrantyDays > 0)
                                            {{ $warrantyDays }} days remaining
                                        @elseif($warrantyDays == 0)
                                            Last day
                                        @else
                                            Warranty expired
                                        @endif
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
