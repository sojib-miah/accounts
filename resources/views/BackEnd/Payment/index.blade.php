@extends('BackEnd.Layouts.layout')

@section('title', __('common.payment_list'))

@section('content')
    <div class="mt-5">
        <div class="p-5">
            {{-- Header --}}
            <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
                <div>
                    <h4 class="mb-1"><i class="fa-solid fa-list-ul me-2"></i> {{ __('common.payment_list') }}</h4>
                    <p class="text-muted mb-0">{{ __('common.manage_package_payments') }}</p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a class="btn btn-outline-success"
                        href="{{ route('admin.payment.index', array_merge(request()->query(), ['export' => 'xlsx'])) }}">{{ __('common.export_excel') }}</a>
                    <a class="btn btn-outline-secondary"
                        href="{{ route('admin.payment.index', array_merge(request()->query(), ['export' => 'csv'])) }}">{{ __('common.export_csv') }}</a>
                </div>
            </div>
            {{-- Filter --}}
            <div class="card shadow-sm mb-3">
                <div class="card-body">
                    <form action="{{ route('admin.payment.index') }}" method="GET">
                        <div class="row g-2 align-items-center">
                            {{-- Search --}}
                            <div class="col-12 col-sm-6 col-lg-3">
                                <input type="search" name="search" value="{{ request('search') }}" class="form-control"
                                    placeholder="{{ __('common.search_transaction_user_package') }}">
                            </div>
                            {{-- Status --}}
                            <div class="col-12 col-sm-6 col-lg-2">
                                <select name="status" class="form-select select2 w-100">
                                    <option value="">{{ __('common.all_status') }}</option>
                                    <option value="Pending" {{ request('status') === 'Pending' ? 'selected' : '' }}>
                                        {{ __('common.pending') }}
                                    </option>
                                    <option value="Paid" {{ request('status') === 'Paid' ? 'selected' : '' }}>
                                        {{ __('common.paid') }}
                                    </option>
                                    <option value="Failed" {{ request('status') === 'Failed' ? 'selected' : '' }}>
                                        {{ __('common.failed') }}
                                    </option>
                                    <option value="Cancelled" {{ request('status') === 'Cancelled' ? 'selected' : '' }}>
                                        {{ __('common.cancelled') }}
                                    </option>
                                </select>
                            </div>

                            {{-- Date From --}}
                            <div class="col-6 col-sm-6 col-lg-2">
                                <input type="date" name="date_from" value="{{ request('date_from') }}"
                                    class="form-control">
                            </div>

                            {{-- Date To --}}
                            <div class="col-6 col-sm-6 col-lg-2">
                                <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control">
                            </div>

                            {{-- Search, Reset & Reload --}}
                            <div class="col-12 col-lg-3">
                                <div class="row g-2">

                                    {{-- Search Button --}}
                                    <div class="col-4">
                                        <button type="submit" class="btn btn-primary w-100">
                                            <i class="fas fa-search me-1"></i>
                                            {{ __('common.search') }}
                                        </button>
                                    </div>

                                    {{-- Reset Button --}}
                                    <div class="col-4">
                                        @if (request()->hasAny(['search', 'status', 'date_from', 'date_to']))
                                            <a href="{{ route('admin.payment.index') }}" class="btn btn-secondary w-100">
                                                <i class="fas fa-refresh me-1"></i>
                                                {{ __('common.reset') }}
                                            </a>
                                        @endif
                                    </div>

                                    {{-- Reload Button --}}
                                    <div class="col-4">
                                        <a href="{{ route('admin.payment.index') }}" class="btn btn-success w-100">
                                            <i class="fas fa-refresh me-1"></i>
                                            {{ __('common.reload') }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            {{-- Payment Table --}}
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>{{ __('common.sn') }}</th>
                                    <th>{{ __('common.user') }}</th>
                                    <th>{{ __('common.package') }}</th>
                                    <th>{{ __('common.company') }}</th>
                                    <th>{{ __('common.transaction_id') }}</th>
                                    <th>{{ __('common.amount') }}</th>
                                    <th>{{ __('common.payment_method') }}</th>
                                    <th>{{ __('common.status_label') }}</th>
                                    <th>{{ __('common.paid_at') }}</th>
                                    <th class="text-center">{{ __('common.action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($payments as $payment)
                                    <tr>
                                        <td>{{ $payment->id }}</td>
                                        <td>
                                            <strong>
                                                {{ $payment->user?->name ?? '-' }}
                                            </strong>
                                            <br>
                                            <small class="text-muted">
                                                {{ $payment->user?->email ?? '-' }}
                                            </small>
                                        </td>
                                        <td>{{ $payment->package?->name ?? '-' }}</td>
                                        <td>
                                            @if ($payment->company)
                                                {{ $payment->company->name }}
                                            @else
                                                <span class="text-muted">
                                                    {{ __('common.no_company') }}
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            <small>
                                                {{ $payment->tran_id }}
                                            </small>
                                        </td>
                                        <td>
                                            <strong>
                                                {{ format_number($payment->amount, 2) }}
                                            </strong>
                                            {{ $payment->currency }}
                                        </td>
                                        <td>
                                            {{ $payment->payment_method ?? '-' }}
                                        </td>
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
                                            @elseif($payment->status === 'Cancelled')
                                                <span class="badge bg-secondary">
                                                    {{ __('common.cancelled') }}
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($payment->paid_at)
                                                {{ $payment->paid_at->format('d M Y h:i A') }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-light border-0" data-bs-toggle="dropdown">
                                                    <i class="fa fa-ellipsis-v"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end">
                                                    <li>
                                                        <a href="{{ route('admin.payment.show', $payment->id) }}"
                                                            class="dropdown-item">
                                                            <i class="fas fa-eye me-2"></i>
                                                            {{ __('common.view') }}
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <hr class="dropdown-divider">
                                                    </li>
                                                    @if ($payment->status !== 'Paid')
                                                        <li>
                                                            <form
                                                                action="{{ route('admin.payment.update-status', $payment->id) }}"
                                                                method="POST"
                                                                onsubmit="return confirm(@json(__('messages.delete_payment_confirm')));">
                                                                @csrf
                                                                @method('PATCH')
                                                                <input type="hidden" name="status" value="Paid">
                                                                <button type="submit" class="dropdown-item text-success">
                                                                    <i class="fas fa-check me-2"></i>
                                                                    {{ __('common.mark_as_paid') }}
                                                                </button>
                                                            </form>
                                                        </li>
                                                    @endif
                                                    @if ($payment->status !== 'Failed')
                                                        <li>
                                                            <form
                                                                action="{{ route('admin.payment.update-status', $payment->id) }}"
                                                                method="POST">
                                                                @csrf
                                                                @method('PATCH')
                                                                <input type="hidden" name="status" value="Failed">
                                                                <button type="submit" class="dropdown-item text-danger">
                                                                    <i class="fas fa-times me-2"></i>
                                                                    {{ __('common.mark_as_failed') }}
                                                                </button>
                                                            </form>
                                                        </li>
                                                    @endif
                                                    @if ($payment->status !== 'Cancelled')
                                                        <li>
                                                            <form
                                                                action="{{ route('admin.payment.update-status', $payment->id) }}"
                                                                method="POST">
                                                                @csrf
                                                                @method('PATCH')
                                                                <input type="hidden" name="status" value="Cancelled">
                                                                <button type="submit" class="dropdown-item text-secondary">
                                                                    <i class="fas fa-ban me-2"></i>
                                                                    {{ __('common.cancel') }}
                                                                </button>
                                                            </form>
                                                        </li>
                                                    @endif
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="10" class="text-center py-5">
                                            <i class="fas fa-credit-card fa-2x text-muted mb-2"></i>
                                            <div class="text-muted">
                                                {{ __('common.no_payment_found') }}
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="p-3">
                        {{ $payments->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .select2-container {
            width: 100% !important;
            max-width: 100%;
        }

        .select2-container .select2-selection--single {
            height: 38px;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 36px;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 36px;
        }
    </style>
@endpush
