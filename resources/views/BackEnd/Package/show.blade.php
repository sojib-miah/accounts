@extends('BackEnd.Layouts.layout')

@section('title', __('common.package_details'))

@section('content')
    <div class="p-5 mt-5">
        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-4">
            <div>
                <h3 class="mb-1">
                    <i class="fa-solid fa-list-ul me-2"></i>
                    {{ $package->name }}

                </h3>
                <small class="text-muted">
                    {{ __('common.package_information') }}
                </small>
            </div>
            <div>
                <a href="{{ route('package.index') }}" class="btn btn-secondary">
                    <i class="fa fa-arrow-left me-1"></i>
                    {{ __('common.back') }}
                </a>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card border-start border-primary border-4 shadow-sm">
                    <div class="card-body">
                        <small class="text-muted">
                            {{ __('common.price') }}
                        </small>
                        <h3 class="text-primary mt-2">
                            {{ format_number($package->price, 2) }}
                        </h3>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card border-start border-success border-4 shadow-sm">
                    <div class="card-body">
                        <small class="text-muted">
                            {{ __('common.status_label') }}
                        </small>
                        <h4 class="mt-2">
                            @if ($package->is_active)
                                <span class="badge bg-success">
                                    {{ __('common.active') }}
                                </span>
                            @else
                                <span class="badge bg-danger">

                                    {{ __('common.inactive') }}
                                </span>
                            @endif
                        </h4>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card border-start border-info border-4 shadow-sm">
                    <div class="card-body">
                        <small class="text-muted">
                            {{ __('common.created') }}
                        </small>
                        <h5 class="mt-2">
                            {{ $package->created_at->format('d M Y') }}
                        </h5>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card border-start border-warning border-4 shadow-sm">
                    <div class="card-body">
                        <small class="text-muted">
                            {{ __('common.last_updated') }}
                        </small>
                        <h5 class="mt-2">
                            {{ $package->updated_at->format('d M Y') }}
                        </h5>
                    </div>
                </div>
            </div>
        </div>
        <div class="card shadow-sm mt-3">
            <div class="card-header">
                <h5 class="mb-0">
                    {{ __('common.package_details') }}
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-bordered">
                            <tr>
                                <th width="45%">{{ __('common.package_name') }}</th>
                                <td>{{ $package->name }}</td>
                            </tr>
                            <tr>
                                <th>{{ __('common.price') }}</th>
                                <td>{{ format_number($package->price, 2) }}</td>
                            </tr>
                            <tr>
                                <th>{{ __('common.company_limit') }}</th>
                                <td>{{ $package->company_limit }}</td>
                            </tr>
                            <tr>
                                <th>{{ __('common.branch_limit') }}</th>
                                <td>{{ $package->branch_limit }}</td>
                            </tr>
                            <tr>
                                <th>{{ __('common.user_limit') }}</th>
                                <td>{{ $package->user_limit }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-bordered">
                            <tr>
                                <th width="45%">{{ __('common.supplier_limit') }}</th>
                                <td>{{ $package->supplier_limit }}</td>
                            </tr>
                            <tr>
                                <th>{{ __('common.customer_limit') }}</th>
                                <td>{{ $package->customer_limit }}</td>
                            </tr>
                            <tr>
                                <th>{{ __('common.payment_type_limit') }}</th>
                                <td>{{ $package->payment_type_limit }}</td>
                            </tr>
                            <tr>
                                <th>{{ __('common.account_limit') }}</th>
                                <td>{{ $package->account_limit }}</td>
                            </tr>
                            <tr>
                                <th>{{ __('common.product_limit') }}</th>
                                <td>{{ $package->product_limit }}</td>
                            </tr>
                            <tr>
                                <th>{{ __('common.sales_order_limit') }}</th>
                                <td>{{ $package->sales_order_limit }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="card shadow-sm mt-4">
            <div class="card-header">
                <h5 class="mb-0">
                    {{ __('common.additional_information') }}
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-bordered">
                            <tr>
                                <th width="45%">{{ __('common.storage_limit') }}</th>
                                <td>
                                    {{ $package->storage_limit }} MB
                                </td>
                            </tr>
                            <tr>
                                <th>{{ __('common.status_label') }}</th>
                                <td>
                                    @if ($package->is_active)
                                        <span class="badge bg-success">
                                            {{ __('common.active') }}
                                        </span>
                                    @else
                                        <span class="badge bg-danger">
                                            {{ __('common.inactive') }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <label class="fw-bold">
                            {{ __('common.remarks') }}
                        </label>
                        <div class="border rounded p-3">
                            {{ $package->remarks ?: __('common.no_remarks_available') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
