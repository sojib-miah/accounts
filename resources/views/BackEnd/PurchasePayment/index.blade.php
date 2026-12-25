@extends('BackEnd.Layouts.layout')

@section('title', __('common.make_payment_list'))

@section('content')
    <div class="p-5">
        <div class="mt-3 card">
            {{-- Header --}}
            <div class="card-header">
                <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-4">
                    <h4 class="mb-0"><i class="fa-solid fa-list-ul me-2"></i> {{ __('common.make_payment_list') }}</h4>
                    <div class="d-flex flex-wrap gap-2">
                        <a class="btn btn-outline-success"
                            href="{{ route('purchase.payment.index', array_merge(request()->query(), ['export' => 'xlsx'])) }}">{{ __('common.export_excel') }}</a>
                        <a class="btn btn-outline-secondary"
                            href="{{ route('purchase.payment.index', array_merge(request()->query(), ['export' => 'csv'])) }}">{{ __('common.export_csv') }}</a>
                    </div>
                    <form action="{{ route('purchase.payment.index') }}" method="GET" class="d-flex flex-wrap gap-2">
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
                            <input type="search" name="search" value="{{ request('search') }}" class="form-control"
                                placeholder="{{ __('common.search_po_supplier') }}">
                        </div>
                        <button class="btn btn-primary">
                            <i class="fa fa-search me-1"></i>
                            {{ __('common.search') }}
                        </button>
                        @if (request('search') || request('company_id'))
                            <a href="{{ route('purchase.payment.index') }}" class="btn btn-secondary">
                                <i class="fa-solid fa-rotate-left me-1"></i> {{ __('common.reset') }}
                            </a>
                        @endif
                    </form>
                </div>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead>
                            <tr>
                                <th>{{ __('common.sn') }}</th>
                                <th>{{ __('common.company_name') }}</th>
                                <th>{{ __('common.po_no') }}</th>
                                <th>{{ __('common.date') }}</th>
                                <th>{{ __('common.supplier_company') }}</th>
                                <th>{{ __('common.supplier') }}</th>
                                <th class="text-end">{{ __('common.total') }}</th>
                                <th class="text-end">{{ __('common.paid') }}</th>
                                <th class="text-end">{{ __('common.due') }}</th>
                                <th class="text-center">{{ __('common.status_label') }}</th>
                                <th class="text-center">{{ __('common.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($purchases as $purchase)
                                <tr>
                                    <td>{{ $purchases->firstItem() + $loop->index }}</td>
                                    <td>{{ $purchase->company->name ?? '-' }}</td>
                                    <td>
                                        <strong>{{ document_number($purchase->po_no ?? $purchase->receipt_no, 'PO-') }}</strong>
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($purchase->receipt_date)->format('d-m-Y') }}</td>
                                    <td>{{ $purchase->party->customerCompany->name ?? '-' }}</td>
                                    <td>
                                        {{ $purchase->party->name ?? '-' }}
                                        @if ($purchase->party?->phone)
                                            <br>
                                            <small class="text-muted">{{ $purchase->party->phone }}</small>
                                        @endif
                                    </td>
                                    <td class="text-end">{{ format_number($purchase->total_amount, 2) }}</td>
                                    <td class="text-success text-end">{{ format_number($purchase->paid_amount, 2) }}</td>
                                    <td class="text-danger fw-bold text-end">{{ format_number($purchase->due_amount, 2) }}
                                    </td>
                                    <td class="text-center">
                                        @if ($purchase->payment_status === 'Pending')
                                            <span class="badge bg-danger">{{ __('common.pending') }}</span>
                                        @elseif($purchase->payment_status === 'Partial')
                                            <span class="badge bg-warning">{{ __('common.partial') }}</span>
                                        @else
                                            <span class="badge bg-success">{{ __('common.paid') }}</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-light border-0" data-bs-toggle="dropdown">
                                                <i class="fa fa-ellipsis-v"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end shadow">
                                                <li class="mb-2">
                                                    @if ($purchase->payment_status != 'Paid')
                                                        <a href="{{ route('purchase.payment.show', $purchase->id) }}"
                                                            class="dropdown-item">
                                                            <i class="fa fa-money-bill-wave me-2"></i>
                                                            {{ __('common.payment') }}
                                                        </a>
                                                    @else
                                                        <a href="{{ route('purchase.payment.show', $purchase->id) }}"
                                                            class="dropdown-item">
                                                            <i class="fa-regular fa-eye me-2"></i>
                                                            {{ __('common.view') }}
                                                        </a>
                                                    @endif
                                                </li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="11" class="text-center py-4">
                                        <i class="fa fa-info-circle me-1"></i>
                                        {{ __('common.no_pending_purchase_payment') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="p-3">
                        {{ $purchases->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
