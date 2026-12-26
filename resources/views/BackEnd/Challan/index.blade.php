@extends('BackEnd.Layouts.layout')

@section('title', __('common.challan_list'))

@section('content')
    <div class="p-5 challan-index-page">
        <div class="mt-3 card">
            <div class="card-header">
                <div class="row align-items-center g-3">
                    {{-- Title --}}
                    <div class="col-12 col-lg-3">
                        <h2 class="fw-bold mb-0">
                            <i class="fa-solid fa-list-ul me-2"></i>
                            {{ __('common.challan_list') }}
                        </h2>
                    </div>

                    {{-- Filter Form --}}
                    <div class="col-12 col-lg-9">
                        <form method="GET" action="{{ route('challan.index') }}">
                            <div class="row g-2 align-items-center">
                                {{-- Company --}}
                                <div class="col-12 col-sm-6 col-xl-3">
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

                                {{-- Search --}}
                                <div class="col-12 col-sm-6 col-xl-3">
                                    <input type="text" name="search" class="form-control"
                                        placeholder="{{ __('common.search_receipt_party') }}"
                                        value="{{ request('search') }}">
                                </div>

                                {{-- Per Page --}}
                                <div class="col-12 col-sm-6 col-xl-2">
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

                                {{-- Status --}}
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

                                {{-- Search Button --}}
                                <div class="col-6 col-sm-auto">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="fa fa-search me-1"></i>
                                        {{ __('common.search') }}
                                    </button>
                                </div>

                                {{-- Reset Button --}}
                                @if (request('search') || request('company_id') || request('status') || request('per_page'))
                                    <div class="col-6 col-sm-auto">
                                        <a href="{{ route('challan.index') }}" class="btn btn-secondary w-100">
                                            <i class="fa-solid fa-rotate-left me-1"></i>
                                            {{ __('common.reset') }}
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="card-body">
                {{-- Table --}}
                <div class="table-responsive">
                    <table class="table table-bordered align-middle table-hover">
                        <thead>
                            <tr>
                                <th>{{ __('common.sn') }}</th>
                                <th class="text-center">{{ __('common.company_name') }}</th>
                                <th class="text-center">{{ __('common.sales_order_no') }}</th>
                                <th class="text-center">{{ __('common.challan') }} No</th>
                                <th class="text-center">{{ __('common.customer_name_misspelled') }}</th>
                                <th class="text-center">{{ __('common.product_name') }}</th>
                                <th class="text-center">{{ __('common.description_misspelled') }}</th>
                                <th class="text-center">{{ __('common.quantity') }}</th>
                                <th class="text-center">{{ __('common.created_by') }}</th>
                                <th class="text-center">{{ __('common.date_time_upper') }}</th>
                                <th class="text-center">{{ __('common.action_upper') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($receipts as $receipt)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $receipt->company->name ?? '-' }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('challan.show', $receipt->id) }}"
                                            class="text-decoration-none fw-semibold">
                                            {{ $receipt->so_no ?? '-' }}
                                        </a>
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('challan.show', $receipt->id) }}"
                                            class="text-decoration-none fw-semibold">
                                            {{ $receipt->dm_no ?? '-' }}
                                        </a>
                                    </td>
                                    <td class="text-center">{{ $receipt->customerCompany->name ?? '-' }}</td>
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
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-light border-0" data-bs-toggle="dropdown">
                                                <i class="fa fa-ellipsis-v"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end shadow">
                                                <li>
                                                    <a class="dropdown-item"
                                                        href="{{ route('challan.show', $receipt->id) }}">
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
                                    <td colspan="11" class="text-center py-5">
                                        <i class="fa fa-folder-open fa-4x text-secondary mb-3"></i>
                                        <br>
                                        {{ __('common.no_challan_found') }}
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
@endsection

@push('styles')
    <style>
        @media (max-width: 767.98px) {
            .challan-index-page .card-body form>.mb-3>.d-flex {
                display: grid !important;
                grid-template-columns: minmax(0, 1fr);
                align-items: stretch !important;
                gap: .75rem !important;
            }

            .challan-index-page .card-body form>.mb-3>.d-flex>div,
            .challan-index-page .card-body form>.mb-3>.d-flex>a,
            .challan-index-page .card-body form>.mb-3>.d-flex>button {
                width: 100% !important;
                min-width: 0 !important;
                margin: 0;
            }
        }
    </style>
@endpush
