@extends('BackEnd.Layouts.layout')

@section('title', __('common.payment_result'))

@section('content')
    <div class="container py-5">
        <div class="card mt-5 shadow-sm mx-auto" style="max-width: 650px;">
            <div class="card-body p-4 text-center">

                @if (session('info'))
                    <div class="alert alert-info">
                        {{ session('info') }}
                    </div>
                @endif

                @if ($payment->status === 'Paid')
                    <div class="text-success mb-3">
                        <i class="fas fa-check-circle fa-3x"></i>
                    </div>
                    <h3>{{ __('common.payment_successful') }}</h3>
                    <p>{{ __('common.subscription_payment_completed') }}</p>
                @elseif($payment->status === 'Pending')
                    <h3>{{ __('common.payment_pending') }}</h3>
                    <p>{{ __('common.payment_awaiting_confirmation') }}</p>
                @elseif($payment->status === 'Cancelled')
                    <h3>{{ __('common.payment_cancelled') }}</h3>
                    <p>{{ __('common.you_cancelled_payment') }}</p>
                @else
                    <h3>{{ __('common.payment_not_completed') }}</h3>
                    <p>{{ __('common.payment_status_sentence', ['status' => __('common.' . strtolower($payment->status))]) }}</p>
                @endif

                <hr>

                <div class="text-start">
                    <p>
                        <strong>{{ __('common.transaction_id_colon') }}</strong>
                        {{ $payment->tran_id }}
                    </p>
                    <p>
                        <strong>{{ __('common.package_colon') }}</strong>
                        {{ $payment->package->name ?? __('common.not_available') }}
                    </p>
                    <p>
                        <strong>{{ __('common.amount_colon') }}</strong>
                        BDT {{ number_format((float) $payment->amount, 2) }}
                    </p>
                    <p>
                        <strong>{{ __('common.payment_method_colon') }}</strong>
                        {{ $payment->payment_method ?? __('common.not_available') }}
                    </p>
                    <p>
                        <strong>{{ __('common.payment_date_colon') }}</strong>
                        {{ $payment->paid_at?->format('d M Y, h:i A') ?? __('common.not_paid') }}
                    </p>
                    <p>
                        <strong>{{ __('common.status_colon') }}</strong>
                        <span
                            class="badge
                        {{ $payment->status === 'Paid'
                            ? 'bg-success'
                            : ($payment->status === 'Pending'
                                ? 'bg-warning text-dark'
                                : 'bg-danger') }}">
                            {{ __('common.' . strtolower($payment->status)) }}
                        </span>
                    </p>
                </div>

                <a href="{{ route('dashboard.index') }}" class="btn btn-primary mt-3">
                    {{ __('common.go_to_dashboard') }}
                </a>

            </div>
        </div>
    </div>
@endsection
