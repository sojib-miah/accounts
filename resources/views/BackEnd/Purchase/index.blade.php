@extends('BackEnd.Layouts.layout')

@section('title', __('common.purchase_list'))

@section('content')
    <div class="p-5 purchase-index-page">
        <div class="card shadow-sm mt-3">
            <div class="card-header d-flex flex-wrap gap-2 justify-content-between align-items-center">
                <h4 class="mb-0"><i class="fa-solid fa-list-ul me-2"></i> {{ __('common.purchase_list') }}</h4>
                <div>
                    @can('purchase-create')
                        <a href="{{ route('purchase.create') }}" class="btn btn-primary">
                            <i class="fa fa-plus me-2"></i> {{ __('common.create_purchase') }}
                        </a>
                    @endcan
                </div>
            </div>
            <div class="card mb-3">
                <div class="card-body">
                    <form method="GET">
                        <div class="row g-3 align-items-end purchase-filter-grid">
                            <div class="col-12 col-sm-6 col-xl-2">
                                <label>{{ __('common.select_company') }}</label>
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
                            <div class="col-12 col-sm-6 col-xl-2">
                                <label>{{ __('common.po_no') }}</label>
                                <input type="text" name="search" class="form-control" value="{{ request('search') }}"
                                    placeholder="{{ __('common.po_no') }}">
                            </div>
                            <div class="col-12 col-sm-6 col-xl-2">
                                <label>{{ __('common.supplier') }}</label>
                                <select name="supplier" class="form-select select2 w-100">
                                    <option value="">{{ __('common.all_supplier') }}</option>
                                    @foreach ($suppliers as $supplier)
                                        <option value="{{ $supplier->id }}"
                                            {{ request('supplier') == $supplier->id ? 'selected' : '' }}>
                                            {{ $supplier->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-sm-6 col-xl-2">
                                <label>{{ __('common.from_date') }}</label>
                                <input type="date" name="from_date" class="form-control"
                                    value="{{ request('from_date') }}">
                            </div>
                            <div class="col-12 col-sm-6 col-xl-2">
                                <label>{{ __('common.to_date') }}</label>
                                <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                            </div>
                            <div class="col-12 col-sm-6 col-xl-2">
                                <label>{{ __('common.status_label') }}</label>
                                <select name="status" class="form-select select2 w-100">
                                    <option value="">{{ __('common.all') }}</option>
                                    <option value="Draft" {{ request('status') == 'Draft' ? 'selected' : '' }}>
                                        {{ __('common.draft') }}
                                    </option>
                                    <option value="Completed" {{ request('status') == 'Completed' ? 'selected' : '' }}>
                                        {{ __('common.completed') }}
                                    </option>
                                    <option value="Cancelled" {{ request('status') == 'Cancelled' ? 'selected' : '' }}>
                                        {{ __('common.cancelled') }}
                                    </option>
                                </select>
                            </div>
                            <div class="col-12 d-flex flex-wrap gap-2">
                                <button class="btn btn-primary">
                                    <i class="fa fa-search me-1"></i>
                                    {{ __('common.search') }}
                                </button>
                                @if (request('search') ||
                                        request('supplier') ||
                                        request('from_date') ||
                                        request('to_date') ||
                                        request('status') ||
                                        request('company_id'))
                                    <a href="{{ route('purchase.index') }}" class="btn btn-secondary">
                                        <i class="fa-solid fa-rotate-left me-1"></i> {{ __('common.reset') }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-end gap-2 mb-3">
                    <a class="btn btn-outline-success btn-sm"
                        href="{{ route('purchase.index', array_merge(request()->query(), ['export' => 'xlsx'])) }}">{{ __('common.export_excel') }}</a>
                    <a class="btn btn-outline-secondary btn-sm"
                        href="{{ route('purchase.index', array_merge(request()->query(), ['export' => 'csv'])) }}">{{ __('common.export_csv') }}</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead>
                            <tr>
                                <th>{{ __('common.sn') }}</th>
                                <th>{{ __('common.company_name') }}</th>
                                <th>{{ __('common.date') }}</th>
                                <th>{{ __('common.po_no') }}</th>
                                <th>{{ __('common.supplier') }} {{ __('common.name') }}</th>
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
                                    <td>{{ $loop->iteration + ($purchases->firstItem() - 1) }}</td>
                                    <td>{{ $purchase->company->name ?? '-' }}</td>
                                    <td>{{ date('d-m-Y', strtotime($purchase->receipt_date)) }}</td>
                                    <td>{{ document_number($purchase->po_no ?? $purchase->receipt_no, 'PO-') }}</td>
                                    <td>{{ $purchase->supplier->customerCompany->name ?? '-' }}</td>
                                    <td>
                                        @foreach ($purchase->items as $item)
                                            <div>
                                                {{ $item->product->sku }}
                                                @if (!$loop->last)
                                                    ,
                                                @endif
                                            </div>
                                        @endforeach
                                    </td>
                                    <td>
                                        @foreach ($purchase->items as $item)
                                            <div>
                                                {{ $item->product->name }}
                                                @if (!$loop->last)
                                                    ,
                                                @endif
                                            </div>
                                        @endforeach
                                    </td>
                                    <td>
                                        @foreach ($purchase->items as $item)
                                            <div>
                                                {{ $item->product->description }}
                                                @if (!$loop->last)
                                                    ,
                                                @endif
                                            </div>
                                        @endforeach
                                    </td>
                                    <td class="text-end">{{ format_number($purchase->total_qty) }}</td>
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
                                    <td class="text-end">{{ format_number($purchase->total_amount, 2) }}</td>
                                    <td class="text-center">
                                        @if ($purchase->status == 'Completed')
                                            <span class="badge bg-success">
                                                {{ __('common.completed') }}
                                            </span>
                                        @elseif($purchase->status == 'Cancelled')
                                            <span class="badge bg-danger">
                                                {{ __('common.cancelled') }}
                                            </span>
                                        @else
                                            <span class="badge bg-warning">
                                                {{ __('common.' . strtolower($purchase->status)) }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="dropdown">
                                            <button class="btn btn-light btn-sm" data-bs-toggle="dropdown">
                                                <i class="fa fa-ellipsis-v"></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li>
                                                    <a href="{{ route('purchase.show', $purchase->id) }}"
                                                        class="dropdown-item" title="{{ __('common.view_full_page') }}">
                                                        <i class="fa fa-eye"></i> {{ __('common.view') }}
                                                    </a>
                                                </li>
                                                @can('purchase-edit')
                                                    @if ($purchase->status !== 'Completed')
                                                        <li>
                                                            <a href="{{ route('purchase.edit', $purchase->id) }}"
                                                                class="dropdown-item" title="{{ __('common.edit_purchase') }}">
                                                                <i class="fa fa-edit"></i> {{ __('common.edit') }}
                                                            </a>
                                                        </li>
                                                    @endif
                                                @endcan
                                                @can('purchase-delete')
                                                    <li>
                                                        @if ($purchase->status != 'Cancelled')
                                                            <form action="{{ route('purchase.cancel', $purchase->id) }}"
                                                                method="POST">
                                                                @csrf
                                                                @method('PATCH')

                                                                <button class="dropdown-item text-warning" type="submit"
                                                                    onclick="return confirm(@json(__('messages.cancel_purchase_confirm')))">
                                                                    <i class="fa fa-ban"></i> {{ __('common.cancel') }}
                                                                </button>
                                                            </form>
                                                        @endif
                                                    </li>
                                                @endcan
                                                @can('purchase-delete')
                                                    <li>
                                                        @if ($purchase->status === 'Cancelled' || $purchase->status === 'Draft')
                                                            <form action="{{ route('purchase.delete', $purchase->id) }}"
                                                                method="POST">
                                                                @csrf
                                                                @method('DELETE')

                                                                <button class="dropdown-item text-danger" type="submit"
                                                                    onclick="return confirm(@json(__('messages.delete_purchase_confirm')))">
                                                                    <i class="fa fa-trash"></i> {{ __('common.delete') }}
                                                                </button>
                                                            </form>
                                                        @endif
                                                    </li>
                                                @endcan
                                                @if ($purchase->status === 'Completed')
                                                    <li>
                                                        <form action="{{ route('receipt.return.store') }}" method="POST"
                                                            onsubmit="return confirm(@json(__('messages.are_you_sure_return_purchase_items')))">
                                                            @csrf

                                                            <input type="hidden" name="original_receipt_id"
                                                                value="{{ $purchase->id }}">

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
                                    <td colspan="13" class="text-center">
                                        {{ __('common.no_purchase_found') }}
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

@push('styles')
    <style>
        @media (max-width: 767.98px) {
            .purchase-index-page {
                padding: 1rem !important;
            }

            .purchase-index-page>.card>.card-header {
                align-items: stretch !important;
                flex-direction: column;
                gap: .75rem;
            }

            .purchase-index-page>.card>.card-header>div,
            .purchase-index-page>.card>.card-header .btn {
                width: 100%;
            }

            .purchase-index-page .purchase-filter-grid {
                align-items: stretch !important;
                row-gap: .75rem !important;
            }

            .purchase-index-page .purchase-filter-grid>div {
                width: 100% !important;
                min-width: 0 !important;
                max-width: 100%;
            }

            .purchase-index-page .purchase-filter-grid .select2-container {
                width: 100% !important;
            }

            .purchase-index-page .table-responsive {
                max-width: 100%;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }
        }
    </style>
@endpush
