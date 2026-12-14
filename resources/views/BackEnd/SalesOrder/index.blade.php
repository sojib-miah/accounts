@extends('BackEnd.Layouts.layout')

@section('title', __('common.sales_order_list'))

@section('content')
    <div class="p-5 sales-order-index-page">
        <div class="mt-3">
            {{-- Page Header --}}
            <div class="mb-3 d-flex flex-wrap justify-content-between align-items-center">
                <div>
                    <h2 class="fw-bold"><i class="fa-solid fa-list-ul me-2"></i> {{ __('common.sales_order_list') }}</h2>
                </div>
                <div class="d-flex flex-wrap justify-content-end gap-2">
                    <a class="btn btn-outline-success btn-sm"
                        href="{{ route('sales.order.index', array_merge(request()->query(), ['export' => 'xlsx'])) }}">{{ __('common.export_excel') }}</a>
                    <a class="btn btn-outline-secondary btn-sm"
                        href="{{ route('sales.order.index', array_merge(request()->query(), ['export' => 'csv'])) }}">{{ __('common.export_csv') }}</a>
                </div>
            </div>
            {{-- Card --}}
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    {{-- Top Filter --}}
                    <form method="GET" action="{{ route('sales.order.index') }}">
                        <div class="mb-3">
                            <div class="row g-2 align-items-end sales-order-filter-row">
                                <div class="col-12 col-sm-6 col-xl-2">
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
                                <div class="col-12 col-sm-6 col-xl-3">
                                    <input type="text" name="search" class="form-control"
                                        placeholder="{{ __('common.search_receipt_party') }}"
                                        value="{{ request('search') }}">
                                </div>
                                <div class="col-6 col-sm-4 col-xl-1">
                                    <select name="per_page" class="form-select select2 w-100">
                                        <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10
                                        </option>
                                        <option value="24" {{ request('per_page', 24) == 24 ? 'selected' : '' }}>24
                                        </option>
                                        <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50
                                        </option>
                                        <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100
                                        </option>
                                    </select>
                                </div>
                                <div class="col-12 col-sm-6 col-xl-2">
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
                                <div class="col-6 col-sm-4 col-xl-auto">
                                    <button class="btn btn-primary w-100">
                                        <i class="fa fa-search me-1"></i>
                                        {{ __('common.search') }}
                                    </button>
                                </div>
                                @if (request('search') || request('status') || request('company_id') || request('per_page'))
                                    <div class="col-6 col-sm-4 col-xl-auto">
                                        <a href="{{ route('sales.order.index') }}" class="btn btn-secondary w-100">
                                            <i class="fa-solid fa-rotate-left me-1"></i> {{ __('common.reset') }}
                                        </a>
                                    </div>
                                @endif
                                @can('income-receipt-create')
                                    <div class="col-12 col-sm-6 col-xl-auto ms-xl-auto">
                                        <a href="{{ route('sales.order.create') }}" class="btn btn-success w-100 text-wrap">
                                            <i class="fa fa-plus me-2"></i>
                                            {{ __('common.create_sales_order') }}
                                        </a>
                                    </div>
                                @endcan
                            </div>
                        </div>
                    </form>
                    {{-- Table --}}
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle table-hover">
                            <thead>
                                <tr>
                                    <th>{{ __('common.sn') }}</th>
                                    <th class="text-center">{{ __('common.company_name') }}</th>
                                    <th class="text-center">{{ __('common.order_no') }}</th>
                                    <th class="text-center">{{ __('common.customer') }}</th>
                                    <th class="text-center">{{ __('common.product') }}</th>
                                    <th class="text-center">{{ __('common.description') }}</th>
                                    <th class="text-center">{{ __('common.quantity') }}</th>
                                    <th class="text-center">{{ __('common.created_by') }}</th>
                                    <th class="text-center">{{ __('common.date_time_upper') }}</th>
                                    <th class="text-center">{{ __('common.payment_status') }}</th>
                                    <th class="text-center">{{ __('common.status_upper') }}</th>
                                    <th class="text-center">{{ __('common.action_upper') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($receipts as $receipt)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $receipt->company->name ?? '-' }}</td>
                                        <td class="text-center">
                                            <a href="{{ route('sales.order.show', $receipt->id) }}"
                                                class="text-decoration-none fw-semibold">
                                                {{ $receipt->so_no ?? '-' }}
                                            </a>
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('sales.order.profile', $receipt->party_id) }}"
                                                class="text-decoration-none">
                                                {{ $receipt->customerCompany->name ?? '-' }}
                                            </a>
                                        </td>
                                        <td class="text-center">
                                            @foreach ($receipt->items as $item)
                                                {{ $item->product->name ?? '-' }}
                                            @endforeach
                                        </td>
                                        <td class="text-center">
                                            @foreach ($receipt->items as $item)
                                                {{ $item->product->description ?? '-' }}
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
                                        <td class="text-center">
                                            @if ($receipt->status == 'Completed')
                                                <span class="badge rounded-pill bg-success-subtle text-success px-3 py-2">
                                                    {{ __('common.completed') }}
                                                </span>
                                            @elseif($receipt->status == 'Draft')
                                                <span class="badge rounded-pill bg-warning-subtle text-warning px-3 py-2">
                                                    {{ __('common.draft') }}
                                                </span>
                                            @elseif($receipt->status == 'Cancelled')
                                                <span class="badge rounded-pill bg-danger-subtle text-danger px-3 py-2">
                                                    {{ __('common.cancelled') }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-light border-0" data-bs-toggle="dropdown">
                                                    <i class="fa fa-ellipsis-v"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end shadow">
                                                    <li>
                                                        <a class="dropdown-item"
                                                            href="{{ route('sales.order.show', $receipt->id) }}">
                                                            <i class="fa fa-eye text-primary me-2"></i>
                                                            {{ __('common.view') }}
                                                        </a>
                                                    </li>
                                                    {{-- <li>
                                                        <form action="{{ route('receipt.toggle-status', $receipt->id) }}"
                                                            method="POST">
                                                            @csrf
                                                            @method('PATCH')

                                                            <button type="submit" class="dropdown-item">
                                                                @if ($receipt->status === 'Completed')
                                                                    <i class="fa-regular fa-file me-2"></i>
                                                                    Draft
                                                                @else
                                                                    <i class="fa-solid fa-check me-2"></i>
                                                                    Completed
                                                                @endif
                                                            </button>
                                                        </form>
                                                    </li> --}}
                                                    @if ($receipt->status != 'Cancelled')
                                                        <li>
                                                            <form action="{{ route('purchase.cancel', $receipt->id) }}"
                                                                method="POST">
                                                                @csrf
                                                                @method('PATCH')

                                                                <button class="dropdown-item text-warning" type="submit"
                                                                    onclick="return confirm(@json(__('messages.cancel_receipt_confirm')))">
                                                                    <i class="fa fa-ban"></i> {{ __('common.cancel') }}
                                                                </button>
                                                            </form>
                                                        </li>
                                                    @endif
                                                    @if ($receipt->payment_status === 'Pending' || $receipt->status === 'Cancelled' || $receipt->status === 'Draft')
                                                        <li>
                                                            <form action="{{ route('purchase.delete', $receipt->id) }}"
                                                                method="POST">
                                                                @csrf
                                                                @method('DELETE')

                                                                <button class="dropdown-item text-danger" type="submit"
                                                                    onclick="return confirm(@json(__('messages.delete_receipt_confirm')))">
                                                                    <i class="fa fa-trash"></i> {{ __('common.delete') }}
                                                                </button>
                                                            </form>
                                                        </li>
                                                    @endif
                                                    @if ($receipt->status === 'Completed')
                                                        <li>
                                                            <form action="{{ route('receipt.return.store') }}"
                                                                method="POST"
                                                                onsubmit="return confirm(@json(__('messages.are_you_sure_return_sales_items')))">
                                                                @csrf

                                                                <input type="hidden" name="original_receipt_id"
                                                                    value="{{ $receipt->id }}">

                                                                <button class="dropdown-item text-danger" type="submit">
                                                                    <i class="fa fa-undo me-2"></i>
                                                                    {{ __('common.return_item') }}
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
                                        <td colspan="12" class="text-center py-5">
                                            <i class="fa fa-folder-open fa-4x text-secondary mb-3"></i>
                                            <br>
                                            {{ __('common.no_income_receipt_found') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                        <div class="p-3">
                            {{ $receipts->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .sales-order-index-page .sales-order-filter-row>[class*="col-"] {
            min-width: 0;
        }

        .sales-order-index-page .sales-order-filter-row .select2-container {
            width: 100% !important;
            max-width: 100%;
        }

        @media (max-width: 767.98px) {
            .sales-order-index-page {
                padding: 1rem !important;
            }

            .sales-order-index-page .sales-order-filter-row>[class*="col-"] {
                flex: 0 0 auto;
            }

            .sales-order-index-page .sales-order-filter-row .btn {
                min-height: 2.5rem;
                white-space: normal;
            }
        }
    </style>
@endpush
