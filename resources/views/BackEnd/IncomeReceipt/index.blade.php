@extends('BackEnd.Layouts.layout')

@section('title', __('common.invoice_list'))

@section('content')
    <div class="p-5 income-receipt-index-page">
        <div class="mt-3">
            {{-- Page Header --}}
            <div class="mb-3">
                <h2 class="fw-bold mb-0"><i class="fa-solid fa-list-ul me-2"></i> {{ __('common.invoice_list') }}</h2>
            </div>
            {{-- Card --}}
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    {{-- Top Filter --}}
                    <form method="GET" action="{{ route('income.receipt.index') }}">
                        <div class="mb-3">
                            <div class="d-flex justify-content-end align-items-center gap-2">
                                <div style="width: 200px;">
                                    <select name="company_id" class="form-select select2 w-100">
                                        <option value="">{{ __('common.select_company') }}</option>
                                        @foreach ($companies as $company)
                                            <option value="{{ $company->id }}"
                                                {{ request('company_id') == $company->id ? 'selected' : '' }}>
                                                {{ $company->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <input type="text" name="search" class="form-control"
                                        placeholder="{{ __('common.search_receipt_party') }}"
                                        value="{{ request('search') }}">
                                </div>
                                <div style="width: 100px;">
                                    <select name="per_page" class="form-select select2 w-100">
                                        <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                                        <option value="24" {{ request('per_page', 24) == 24 ? 'selected' : '' }}>24
                                        </option>
                                        <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50
                                        </option>
                                        <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100
                                        </option>
                                    </select>
                                </div>
                                <div style="width: 200px;">
                                    <select name="status" class="form-select select2 w-100">
                                        <option value="">{{ __('common.all_status') }}</option>
                                        <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>
                                            {{ __('common.pending') }}
                                        </option>
                                        <option value="Partial" {{ request('status') == 'Partial' ? 'selected' : '' }}>
                                            {{ __('common.partial') }}
                                        </option>
                                        <option value="Paid" {{ request('status') == 'Paid' ? 'selected' : '' }}>
                                            {{ __('common.paid') }}
                                        </option>
                                        <option value="Cancelled" {{ request('status') == 'Cancelled' ? 'selected' : '' }}>
                                            {{ __('common.cancelled') }}
                                        </option>
                                    </select>
                                </div>
                                <button class="btn btn-primary">
                                    <i class="fa fa-search me-1"></i>
                                    {{ __('common.search') }}
                                </button>
                                @if (request('search') || request('company_id') || request('status') || request('per_page'))
                                    <a href="{{ route('income.receipt.index') }}" class="btn btn-secondary">
                                        <i class="fa-solid fa-rotate-left me-1"></i> {{ __('common.reset') }}
                                    </a>
                                @endif
                                {{-- @can('income-receipt-create')
                                        <a href="{{ route('income.receipt.create') }}" class="btn btn-success">
                                            <i class="fa fa-plus me-2"></i>
                                            {{ __('common.create_invoice') }}
                                        </a>
                                    @endcan --}}
                            </div>
                        </div>
                    </form>
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle table-hover">
                            <thead>
                                <tr>
                                    <th>{{ __('common.sn') }}</th>
                                    <th class="text-center">{{ __('common.company_name') }}</th>
                                    <th class="text-center">{{ __('common.sales_order_no') }}</th>
                                    <th class="text-center">{{ __('common.challan_no') }}</th>
                                    <th class="text-center">{{ __('common.invoice_no') }}</th>
                                    <th class="text-center">{{ __('common.customer') }}</th>
                                    <th class="text-center">{{ __('common.product') }}</th>
                                    <th class="text-center">{{ __('common.description') }}</th>
                                    <th class="text-center">{{ __('common.quantity') }}</th>
                                    <th class="text-center">{{ __('common.created_by') }}</th>
                                    <th class="text-center">{{ __('common.date_time_upper') }}</th>
                                    <th class="text-center">{{ __('common.status_upper') }}</th>
                                    <th class="text-center" width="90">{{ __('common.action_upper') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($receipts as $receipt)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $receipt->company->name ?? '-' }}</td>
                                        <td class="text-center">
                                            <a href="{{ route('income.receipt.show', $receipt->id) }}"
                                                class="text-decoration-none fw-semibold">
                                                {{ $receipt->so_no ?? '-' }}
                                            </a>
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('income.receipt.show', $receipt->id) }}"
                                                class="text-decoration-none fw-semibold">
                                                {{ $receipt->dm_no ?? '-' }}
                                            </a>
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('income.receipt.show', $receipt->id) }}"
                                                class="text-decoration-none fw-semibold">
                                                {{ $receipt->inv_no ?? '-' }}
                                            </a>
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('income.party.profile', $receipt->party_id) }}"
                                                class="text-decoration-none">
                                                {{ $receipt->customerCompany->name ?? '-' }}
                                            </a>
                                        </td>
                                        <td class="text-center">
                                            @foreach ($receipt->items as $item)
                                                {{ $item->product->name }}
                                            @endforeach
                                        </td>
                                        <td class="text-center">
                                            @foreach ($receipt->items as $item)
                                                {{ $item->product->description }}
                                            @endforeach
                                        </td>
                                        <td class="text-center">{{ $receipt->total_qty ?? '-' }}</td>
                                        <td class="text-center">{{ $receipt->creator->name ?? '-' }}</td>
                                        <td class="text-center">{{ $receipt->created_at->format('d-m-Y h:i A') }}</td>
                                        <td class="text-center">
                                            @if ($receipt->payment_status == 'Paid')
                                                <span class="badge rounded-pill bg-success-subtle text-success px-3 py-2">
                                                    {{ __('common.paid') }}
                                                </span>
                                            @elseif($receipt->payment_status == 'Partial')
                                                <span class="badge rounded-pill bg-info-subtle text-info px-3 py-2">
                                                    {{ __('common.partial') }}
                                                </span>
                                            @else
                                                <span class="badge rounded-pill bg-warning-subtle text-warning px-3 py-2">
                                                    {{ __('common.unpaid') }}
                                                </span>
                                            @endif
                                        </td>
                                        {{-- Action --}}
                                        <td class="text-center">
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-light border-0" data-bs-toggle="dropdown">
                                                    <i class="fa fa-ellipsis-v"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end shadow">
                                                    <li>
                                                        <a class="dropdown-item"
                                                            href="{{ route('income.receipt.show', $receipt->id) }}">
                                                            <i class="fa fa-eye text-primary me-2"></i>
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
                                            <i class="fa fa-folder-open fa-4x text-secondary mb-3"></i>
                                            <br>
                                            {{ __('common.no_income_receipt_found') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="p-3">
                        {{ $receipts->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        @media (max-width: 767.98px) {
            .income-receipt-index-page .card-body form>.mb-3>.d-flex {
                display: grid !important;
                grid-template-columns: minmax(0, 1fr);
                align-items: stretch !important;
                gap: .75rem !important;
            }

            .income-receipt-index-page .card-body form>.mb-3>.d-flex>div,
            .income-receipt-index-page .card-body form>.mb-3>.d-flex>a,
            .income-receipt-index-page .card-body form>.mb-3>.d-flex>button {
                width: 100% !important;
                min-width: 0 !important;
                margin: 0;
            }
        }
    </style>
@endpush
