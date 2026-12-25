@extends('BackEnd.Layouts.layout')

@section('title', __('common.payment_details'))

@section('content')
    <div class="mt-5">
        <div class="p-5">
            <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
                <div>
                    <h4 class="mb-1">{{ __('common.payment_details') }}</h4>
                    <p class="text-muted mb-0">Transaction #{{ $payment->id }}</p>
                </div>
                <a href="{{ route('admin.payment.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i>
                    {{ __('common.back') }}
                </a>
            </div>
            <div class="row">
                {{-- Payment --}}
                <div class="col-md-6">
                    <div class="card shadow-sm mb-3">
                        <div class="card-header">
                            <strong>{{ __('common.payment_information') }}</strong>
                        </div>
                        <div class="card-body">
                            <table class="table table-bordered">
                                <tr>
                                    <th width="40%">{{ __('common.payment_id') }}</th>
                                    <td>{{ $payment->id }}</td>
                                </tr>
                                <tr>
                                    <th>{{ __('common.transaction_id') }}</th>
                                    <td>{{ $payment->tran_id }}</td>
                                </tr>
                                <tr>
                                    <th>{{ __('common.validation_id') }}</th>
                                    <td>{{ $payment->val_id ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>{{ __('common.amount') }}</th>
                                    <td>
                                        {{ format_number($payment->amount, 2) }}
                                        {{ $payment->currency }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>{{ __('common.status_label') }}</th>
                                    <td>
                                        @if ($payment->status === 'Paid')
                                            <span class="badge bg-success">
                                                {{ __('common.paid') }}
                                            </span>
                                        @elseif($payment->status === 'Pending')
                                            <span class="badge bg-warning text-dark">
                                                {{ __('common.pending') }}
                                            </span>
                                        @elseif($payment->status === 'Failed')
                                            <span class="badge bg-danger">
                                                {{ __('common.failed') }}
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                {{ __('common.cancelled') }}
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>{{ __('common.payment_method') }}</th>
                                    <td>
                                        {{ $payment->payment_method ?? '-' }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>{{ __('common.paid_at') }}</th>
                                    <td>
                                        {{ $payment->paid_at?->format('d M Y h:i A') ?? '-' }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>{{ __('common.created_at') }}</th>
                                    <td>
                                        {{ $payment->created_at->format('d M Y h:i A') }}
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
                {{-- Customer --}}
                <div class="col-md-6">
                    <div class="card shadow-sm mb-3">
                        <div class="card-header">
                            <strong>{{ __('common.customer_and_package') }}</strong>
                        </div>
                        <div class="card-body">
                            <table class="table table-bordered">
                                <tr>
                                    <th width="40%">{{ __('common.user') }}</th>
                                    <td>{{ $payment->user?->name ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>{{ __('common.email') }}</th>
                                    <td>{{ $payment->user?->email ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>{{ __('common.company') }}</th>
                                    <td>{{ $payment->company?->name ?? __('common.no_company') }}</td>
                                </tr>
                                <tr>
                                    <th>{{ __('common.package') }}</th>
                                    <td>{{ $payment->package?->name ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>{{ __('common.package_price') }}</th>
                                    <td>
                                        {{ format_number($payment->package?->price ?? 0, 2) }}
                                        BDT
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    {{-- Gateway Response --}}
                    @if ($payment->gateway_response)
                        <div class="card shadow-sm">
                            <div class="card-header">
                                <strong>{{ __('common.gateway_response') }}</strong>
                            </div>
                            <div class="card-body">
                                <pre class="bg-light p-3" style="max-height:400px; overflow:auto;">{{ json_encode(json_decode($payment->gateway_response), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
