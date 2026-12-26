@extends('BackEnd.Layouts.layout')

@section('title', __('common.inventory_product_details'))

@section('content')
    <div class="p-5">
        <div class="card shadow-sm mb-4">
            <div class="card-header">
                <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="fa fa-box me-2"></i>
                        {{ __('common.product_details') }}
                    </h4>
                    <a href="{{ route('inventory.index') }}" class="btn btn-secondary">
                        <i class="fa fa-arrow-left me-1"></i>
                        {{ __('common.back') }}
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row g-3 mb-3">
                    {{-- Product --}}
                    <div class="col-12 col-sm-6 col-lg-4 col-xl-2">
                        <label class="fw-bold">{{ __('common.product') }}</label>
                        <input type="text" class="form-control" readonly value="{{ $product->name }}">
                    </div>

                    {{-- Description --}}
                    <div class="col-12 col-sm-6 col-lg-4 col-xl-2">
                        <label class="fw-bold">{{ __('common.description') }}</label>
                        <input type="text" class="form-control" readonly value="{{ $product->description }}">
                    </div>

                    {{-- SKU --}}
                    <div class="col-12 col-sm-6 col-lg-4 col-xl-2">
                        <label class="fw-bold">{{ __('common.sku') }}</label>
                        <input type="text" class="form-control" readonly value="{{ $product->sku ?? '-' }}">
                    </div>

                    {{-- Category --}}
                    <div class="col-12 col-sm-6 col-lg-4 col-xl-2">
                        <label class="fw-bold">{{ __('common.category') }}</label>
                        <input type="text" class="form-control" readonly value="{{ $product->category->name ?? '-' }}">
                    </div>

                    {{-- Brand --}}
                    <div class="col-12 col-sm-6 col-lg-4 col-xl-2">
                        <label class="fw-bold">{{ __('common.brand') }}</label>
                        <input type="text" class="form-control" readonly value="{{ $product->brand->name ?? '-' }}">
                    </div>

                    {{-- Unit --}}
                    <div class="col-12 col-sm-6 col-lg-4 col-xl-2">
                        <label class="fw-bold">{{ __('common.unit') }}</label>
                        <input type="text" class="form-control" readonly value="{{ $product->unit ?? '-' }}">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-3">
                        <div class="card border-primary">
                            <div class="card-body">
                                <small class="text-muted">{{ __('common.total_received_qty') }}</small>
                                <h4>{{ format_number($totalQty) }}</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-success">
                            <div class="card-body">
                                <small class="text-muted">{{ __('common.current_stock') }}</small>
                                <h4>{{ format_number($product->current_stock) }}</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-info">
                            <div class="card-body">
                                <small class="text-muted">{{ __('common.average_purchase_price') }}</small>
                                <h4>{{ format_number($averageRate, 2) }}</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-warning">
                            <div class="card-body">
                                <small class="text-muted">{{ __('common.serial_count') }}</small>
                                <h4>{{ format_number($serialCount) }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card shadow-sm">
            <div class="card-header">
                <div class="row align-items-center g-3">

                    {{-- Title --}}
                    <div class="col-12 col-lg-4">
                        <h5 class="mb-0">
                            <i class="fa fa-history me-2"></i>
                            {{ __('common.purchase_history') }}
                        </h5>
                    </div>

                    {{-- Search Form --}}
                    <div class="col-12 col-lg-8">
                        <form method="GET">
                            <div class="row g-2">

                                <div class="col-12 col-md-8">
                                    <input type="text" name="search" class="form-control"
                                        placeholder="{{ __('common.search_po_receipt_supplier') }}"
                                        value="{{ request('search') }}">
                                </div>

                                <div class="col-12 col-md-4 d-flex flex-wrap gap-2">
                                    <button class="btn btn-primary">
                                        <i class="fa fa-search me-1"></i>
                                        {{ __('common.search') }}
                                    </button>
                                    @if (request('search'))
                                        <a href="{{ route('inventory.product.show', $product) }}"
                                            class="btn btn-secondary">
                                            <i class="fa-solid fa-rotate-left me-1"></i> {{ __('common.reset') }}
                                        </a>
                                    @endif
                                </div>

                            </div>
                        </form>
                    </div>

                </div>
            </div>
            <div class="card-body">
                {{-- Table --}}
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead>
                            <tr>
                                <th width="60">{{ __('common.sn') }}</th>
                                <th>{{ __('common.po_no') }}</th>
                                <th>{{ __('common.receive_date') }}</th>
                                <th>{{ __('common.supplier_company') }}</th>
                                <th>{{ __('common.supplier') }}</th>
                                <th class="text-end">{{ __('common.qty') }}</th>
                                <th class="text-end">{{ __('common.stock') }}</th>
                                <th class="text-end">{{ __('common.rate') }}</th>
                                <th class="text-end">{{ __('common.amount') }}</th>
                                <th class="text-center">{{ __('common.serial') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($items as $item)
                                <tr>
                                    <td>{{ $items->firstItem() + $loop->index }}</td>
                                    <td><strong>{{ document_number($item->receipt->po_no, 'PO-') ?? '-' }}</strong></td>
                                    <td>
                                        @if ($item->receipt->received_date)
                                            {{ \Carbon\Carbon::parse($item->receipt->received_date)->format('d-M-Y') }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>{{ $item->receipt->customerCompany->name ?? '-' }}</td>
                                    <td>{{ $item->receipt->supplier->name ?? '-' }}</td>
                                    <td class="text-end">{{ format_number($item->qty) }}</td>
                                    <td class="text-end">{{ format_number($item->product->current_stock) }}</td>
                                    <td class="text-end">{{ format_number($item->rate, 2) }}</td>
                                    <td class="text-end"><strong>{{ format_number($item->amount, 2) }}</strong></td>
                                    <td class="text-center">
                                        @if ($item->serialNumbers->count())
                                            <div style="max-width: 100%; white-space: normal; word-break: break-word;">
                                                @foreach ($item->serialNumbers as $serial)
                                                    <span class="badge bg-light text-dark border me-1 mb-1">
                                                        {{ $serial->serial_no }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        @else
                                            <span class="text-muted">{{ __('common.no_serial') }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center py-5">
                                        {{ __('common.no_purchase_history_found') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="4"></th>
                                <th colspan="2" class="text-end">Total Qty : {{ format_number($totalQty) }}</th>
                                <th colspan="3" class="text-end">Total Amount : {{ format_number($totalValue, 2) }}
                                </th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                    {{-- Pagination --}}
                    <div class="p-3">
                        {{ $items->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
