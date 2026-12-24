@extends('BackEnd.Layouts.layout')

@section('title', __('common.warehouse'))

@section('content')
    <div class="p-5">
        <div class="card shadow-sm mt-3">
            <div class="card-header">
                <div>
                    {{-- Title --}}
                    <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap mb-3">
                        <div>
                            <h4><i class="fa fa-warehouse me-2"></i> {{ __('common.warehouse_receive_list') }}</h4>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            <a class="btn btn-outline-success"
                                href="{{ route('warehouse.index', array_merge(request()->query(), ['export' => 'xlsx'])) }}">{{ __('common.export_excel') }}</a>
                            <a class="btn btn-outline-secondary"
                                href="{{ route('warehouse.index', array_merge(request()->query(), ['export' => 'csv'])) }}">{{ __('common.export_csv') }}</a>
                        </div>
                    </div>

                    {{-- Filters --}}
                    <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap">
                        <div>
                            <form action="{{ route('warehouse.index') }}" method="GET"
                                class="d-flex justify-content-center align-items-center gap-2 flex-wrap">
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
                                    <input type="search" name="search" class="form-control" value="{{ $search }}"
                                        placeholder="{{ __('common.po_part_no_item_name') }}">
                                </div>
                                <div style="width: 200px;">
                                    <select name="party_id" class="form-select select2 w-100">
                                        <option value="">{{ __('common.all_suppliers') }}</option>
                                        @foreach ($suppliers as $supplier)
                                            <option value="{{ $supplier->id }}"
                                                {{ $supplierId == $supplier->id ? 'selected' : '' }}>
                                                {{ $supplier->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div style="width: 200px;">
                                    <select name="status" class="form-select select2 w-100">
                                        <option value="">{{ __('common.all_status') }}</option>
                                        <option value="Draft" {{ $status == 'Draft' ? 'selected' : '' }}>
                                            {{ __('common.waiting_receive') }}
                                        </option>
                                        <option value="Completed" {{ $status == 'Completed' ? 'selected' : '' }}>
                                            {{ __('common.completed') }}
                                        </option>
                                        <option value="Cancelled" {{ $status == 'Cancelled' ? 'selected' : '' }}>
                                            {{ __('common.cancelled') }}
                                        </option>
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa fa-search me-1"></i>
                                    {{ __('common.search') }}
                                </button>
                                @if (request('search') || request('company_id') || request('party_id') || request('status'))
                                    <a href="{{ route('warehouse.index') }}" class="btn btn-secondary">
                                        <i class="fa-solid fa-rotate-left me-1"></i> {{ __('common.reset') }}
                                    </a>
                                @endif
                            </form>
                        </div>
                        {{-- Pending --}}
                        <div>
                            <div class="d-inline-flex align-items-center gap-2">
                                <span class="text-muted small">{{ __('common.pending') }}</span>
                                <span class="badge bg-warning text-dark fs-6">
                                    {{ format_number($pendingCount) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead>
                            <tr>
                                <th>{{ __('common.sn') }}</th>
                                <th>{{ __('common.company_name') }}</th>
                                <th>{{ __('common.date') }}</th>
                                <th>{{ __('common.po_no') }}</th>
                                <th>{{ __('common.supplier') }}</th>
                                <th>{{ __('common.brand') }}</th>
                                <th>{{ __('common.part_no') }}</th>
                                <th>{{ __('common.item_name') }}</th>
                                <th>{{ __('common.description') }}</th>
                                <th class="text-end">{{ __('common.qty') }}</th>
                                <th class="text-end">{{ __('common.unit_price') }}</th>
                                <th class="text-end">{{ __('common.total_price') }}</th>
                                <th class="text-center">{{ __('common.status_label') }}</th>
                                <th class="text-center">{{ __('common.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($purchases as $purchase)
                                <tr>
                                    <td>{{ $purchases->firstItem() + $loop->index }}</td>
                                    <td>{{ $purchase->company->name ?? '-' }}</td>
                                    <td>{{ $purchase->receipt_date ? date('d-m-Y', strtotime($purchase->receipt_date)) : '' }}
                                    </td>
                                    <td><strong>{{ document_number($purchase->po_no, 'PO-') }}</strong></td>
                                    <td>{{ $purchase->supplier->name ?? '-' }}</td>
                                    <td>
                                        @foreach ($purchase->items as $item)
                                            <div>
                                                {{ $item->product->brand->name ?? '-' }}
                                                @if (!$loop->last)
                                                    ,
                                                @endif
                                            </div>
                                        @endforeach
                                    </td>
                                    <td>
                                        @foreach ($purchase->items as $item)
                                            <div>
                                                {{ $item->product->sku ?? '-' }}
                                                @if (!$loop->last)
                                                    ,
                                                @endif
                                            </div>
                                        @endforeach
                                    </td>
                                    <td>
                                        @foreach ($purchase->items as $item)
                                            <div>
                                                {{ $item->product->name ?? '-' }}
                                                @if (!$loop->last)
                                                    ,
                                                @endif
                                            </div>
                                        @endforeach
                                    </td>
                                    <td>
                                        @foreach ($purchase->items as $item)
                                            <div>
                                                {{ $item->product->description ?? '-' }}
                                                @if (!$loop->last)
                                                    ,
                                                @endif
                                            </div>
                                        @endforeach
                                    </td>
                                    <td class="text-end">
                                        {{ format_number($purchase->total_qty) }}
                                    </td>
                                    <td class="text-end">
                                        @foreach ($purchase->items as $item)
                                            <div>
                                                {{ format_number($item->rate, 2) }}
                                                @if (!$loop->last)
                                                    ,
                                                @endif
                                            </div>
                                        @endforeach
                                    </td>
                                    <td class="text-end">
                                        {{ format_number($purchase->total_amount, 2) }}
                                    </td>
                                    <td class="text-center">
                                        @if ($purchase->status == 'Completed')
                                            <span class="badge bg-success">
                                                {{ __('common.completed') }}
                                            </span>
                                        @elseif ($purchase->status == 'Cancelled')
                                            <span class="badge bg-danger">
                                                {{ __('common.cancelled') }}
                                            </span>
                                        @else
                                            <span class="badge bg-warning text-dark">
                                                {{ __('common.waiting_receive') }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-light border-0" data-bs-toggle="dropdown">
                                                <i class="fa fa-ellipsis-v"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end shadow">
                                                <li class="mb-2">
                                                    <a href="{{ route('warehouse.show', $purchase) }}"
                                                        class="dropdown-item" title="{{ __('common.view') }}">
                                                        <i class="fa fa-eye"></i> {{ __('common.view') }}
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="13" class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="fa fa-search fa-2x mb-2"></i>
                                            <div class="fw-semibold">
                                                {{ __('common.no_purchase_found') }}
                                            </div>
                                        </div>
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
