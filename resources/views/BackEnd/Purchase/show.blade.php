@extends('BackEnd.Layouts.layout')

@section('title', __('common.purchase_details'))

@section('content')
    <div class="purchase-details-page p-3 p-lg-4">

        {{-- Top Header --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h3 class="fw-bold mb-1">{{ __('common.purchase_details') }}</h3>
                <p class="text-muted mb-0">Purchase receipt and transaction overview</p>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('purchase.print', $purchase) }}" class="btn btn-outline-primary px-3" target="_blank">
                    <i class="fa fa-print me-2"></i>
                    {{ __('common.print_receipt') }}
                </a>

                {{-- <a href="{{ route('purchase.pdf', $purchase) }}" class="btn btn-outline-danger px-3" target="_blank">
                    <i class="fa fa-file-pdf me-2"></i>
                    {{ __('common.download_pdf') }}
                </a> --}}

                <a href="{{ route('purchase.index') }}" class="btn btn-dark px-3">
                    <i class="fa-solid fa-arrow-left me-2"></i>
                    {{ __('common.back') }}
                </a>
            </div>
        </div>

        {{-- Purchase Information --}}
        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-body p-4">
                <div class="row g-4">

                    {{-- Company --}}
                    <div class="col-lg-5">
                        <div class="d-flex flex-wrap align-items-start gap-3">
                            <div class="purchase-icon bg-primary-subtle text-primary">
                                <i class="fa fa-building"></i>
                            </div>

                            <div>
                                <h5 class="fw-bold mb-1">
                                    {{ $purchase->company->name ?? '' }}
                                </h5>
                                <p class="text-muted mb-0">
                                    <i class="fa fa-location-dot me-1"></i>
                                    {{ $purchase->branch->name ?? '' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Receipt Information --}}
                    <div class="col-lg-7">
                        <div class="row g-3">

                            <div class="col-sm-6">
                                <div class="info-box">
                                    <small class="text-muted d-block mb-1">
                                        {{ __('common.receipt_no') }}
                                    </small>
                                    <strong>{{ document_number($purchase->po_no ?? $purchase->receipt_no, 'PO-') }}</strong>
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="info-box">
                                    <small class="text-muted d-block mb-1">
                                        {{ __('common.purchase_date') }}
                                    </small>
                                    <strong>
                                        {{ $purchase->receipt_date ? \Carbon\Carbon::parse($purchase->receipt_date)->format('d M Y') : '-' }}
                                    </strong>
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="info-box">
                                    <small class="text-muted d-block mb-1">
                                        {{ __('common.supplier_company') }}
                                    </small>
                                    <strong>{{ $purchase->customerCompany->name ?? '-' }}</strong>
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="info-box">
                                    <small class="text-muted d-block mb-1">
                                        {{ __('party.supplier_name') }}
                                    </small>
                                    <strong>{{ $purchase->supplier->name ?? '-' }}</strong>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="info-box d-flex flex-wrap gap-2 align-items-center justify-content-between">
                                    <span class="text-muted">
                                        {{ __('common.payment_status') }}
                                    </span>

                                    @php
                                        $status = strtolower($purchase->payment_status ?? 'pending');

                                        $statusClass = match ($status) {
                                            'paid' => 'success',
                                            'partial' => 'warning',
                                            default => 'danger',
                                        };
                                    @endphp

                                    <span
                                        class="badge bg-{{ $statusClass }}-subtle text-{{ $statusClass }} px-3 py-2 rounded-pill">
                                        {{ $purchase->payment_status ? __('common.' . $status) : '-' }}
                                    </span>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- Product List --}}
        <div class="card border-0 shadow-sm rounded-3 mb-4">

            <div class="card-header bg-white border-bottom py-3 px-4">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <h5 class="fw-bold mb-1">
                            <i class="fa fa-boxes-stacked text-primary me-2"></i>
                            {{ __('common.product_name') }}
                        </h5>
                        <small class="text-muted">Purchased products and serial information</small>
                    </div>

                    <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill">
                        {{ $purchase->items->count() }} Products
                    </span>
                </div>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 purchase-table">
                        <thead>
                            <tr>
                                <th class="text-center" width="55">{{ __('common.sn') }}</th>
                                <th>{{ __('common.product_name') }}</th>
                                <th>{{ __('common.description') }}</th>
                                <th>{{ __('common.brand') }}</th>
                                <th>{{ __('common.part_no') }}</th>
                                <th style="min-width:200px">{{ __('common.serial_no') }}</th>
                                <th>{{ __('common.unit') }}</th>
                                <th class="text-end">{{ __('common.qty') }}</th>
                                <th class="text-end">{{ __('common.po_value') }}</th>
                                <th class="text-end">{{ __('common.vat_percentage') }}</th>
                                <th class="text-end">{{ __('common.base_price') }}</th>
                                <th class="text-end">{{ __('common.vat_amount') }}</th>
                                <th class="text-center">{{ __('common.amount') }}</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($purchase->items as $item)
                                <tr>
                                    <td class="text-center text-muted">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td>
                                        <div class="fw-semibold">
                                            {{ $item->product->name ?? '-' }}
                                        </div>
                                        <small class="text-muted">
                                            {{ $item->product->product_code ?? '-' }}
                                        </small>
                                    </td>

                                    <td class="text-muted">
                                        {{ $item->product->description ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $item->product->brand->name ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $item->product->sku ?? '-' }}
                                    </td>

                                    <td>
                                        @if ($item->purchasedSerials->count())
                                            <div class="serial-list">
                                                @foreach ($item->purchasedSerials as $serial)
                                                    <span class="serial-tag">
                                                        {{ $serial->serial_no }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>

                                    <td>{{ $item->product->unit ?? '-' }}</td>

                                    <td class="text-end fw-semibold">
                                        {{ format_number($item->qty, 2) }}
                                    </td>

                                    @php($price = $item->priceBreakdown())
                                    <td class="text-end">{{ format_number($price['po_value'], 2) }}</td>
                                    <td class="text-end">{{ format_number($price['vat_percent'], 2) }}%</td>
                                    <td class="text-end">{{ format_number($price['base_price'], 2) }}</td>
                                    <td class="text-end">{{ format_number($price['vat_amount'], 2) }}</td>

                                    <td class="text-center fw-bold">
                                        {{ format_number($item->amount, 2) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="13" class="text-center py-5 text-muted">
                                        <i class="fa fa-box-open fa-2x mb-2 d-block"></i>
                                        {{ __('common.no_product_found') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Bottom Summary --}}
        <div class="row g-4">

            {{-- Remarks --}}
            <div class="col-lg-7">
                @if ($purchase->remarks)
                    <div class="card border-0 shadow-sm rounded-3 h-100">
                        <div class="card-header bg-white py-3 px-4">
                            <h6 class="fw-bold mb-0">
                                <i class="fa fa-note-sticky text-primary me-2"></i>
                                {{ __('common.remarks') }}
                            </h6>
                        </div>

                        <div class="card-body p-4">
                            <p class="text-muted mb-0" style="white-space: pre-line;">
                                {{ $purchase->remarks }}
                            </p>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Financial Summary --}}
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-header bg-white py-3 px-4">
                        <h5 class="fw-bold mb-0">
                            <i class="fa fa-calculator text-primary me-2"></i>
                            Purchase Summary
                        </h5>
                    </div>

                    <div class="card-body p-4">

                        <div class="summary-row">
                            <span>{{ __('common.total_qty') }}</span>
                            <strong>{{ format_number($purchase->total_qty, 2) }}</strong>
                        </div>

                        <div class="summary-row">
                            <span>{{ __('common.sub_total') }}</span>
                            <strong>{{ format_number($purchase->sub_total, 2) }}</strong>
                        </div>

                        <div class="summary-row">
                            <span>{{ __('common.discount') }}</span>
                            <strong class="text-danger">
                                - {{ format_number($purchase->discount, 2) }}
                            </strong>
                        </div>

                        <div class="summary-row">
                            <span>{{ __('common.total_vat') }}</span>
                            <strong>{{ format_number($purchase->vat_total, 2) }}</strong>
                        </div>

                        <hr>

                        <div class="summary-row grand-total">
                            <span>{{ __('common.grand_total') }}</span>
                            <strong>{{ format_number($purchase->total_amount, 2) }}</strong>
                        </div>

                        <div class="summary-row mt-3">
                            <span>{{ __('common.paid') }}</span>
                            <strong class="text-success">
                                {{ format_number($purchase->paid_amount, 2) }}
                            </strong>
                        </div>

                        @include('BackEnd.partials.return-totals', ['order' => $purchase, 'asRow' => false])
                        <div class="summary-row">
                            <span>{{ __('common.due') }}</span>
                            <strong class="text-danger">
                                {{ format_number($purchase->due_amount, 2) }}
                            </strong>
                        </div>

                    </div>
                </div>
            </div>

        </div>

    </div>
@endsection

@push('styles')
    <style>
        .purchase-details-page {
            color: #343a40;
        }

        .purchase-details-page .card {
            overflow: hidden;
        }

        .purchase-icon {
            width: 52px;
            height: 52px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 22px;
            flex-shrink: 0;
        }

        .info-box {
            background: #f8f9fa;
            border: 1px solid #edf0f2;
            border-radius: 9px;
            padding: 12px 15px;
            height: 100%;
        }

        .info-box strong {
            color: #343a40;
            font-size: 14px;
            overflow-wrap: anywhere;
        }

        .purchase-table thead th {
            background: #f8f9fa;
            color: #495057;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            white-space: nowrap;
            padding: 14px 12px;
            border-bottom: 1px solid #e9ecef;
        }

        .purchase-table tbody td {
            padding: 14px 12px;
            font-size: 13px;
            vertical-align: middle;
        }

        .purchase-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .serial-list {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
        }

        .serial-tag {
            display: inline-block;
            background: #eef4ff;
            color: #315b9a;
            border: 1px solid #dce8fb;
            border-radius: 5px;
            padding: 3px 7px;
            font-size: 11px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .summary-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 9px 0;
            font-size: 14px;
        }

        .summary-row span {
            color: #6c757d;
        }

        .summary-row strong {
            text-align: right;
            font-weight: 600;
            font-variant-numeric: tabular-nums;
        }

        .summary-row.grand-total {
            background: #f0f5ff;
            border-radius: 8px;
            padding: 14px;
            margin: 0 -4px;
        }

        .summary-row.grand-total span,
        .summary-row.grand-total strong {
            color: #2457a7;
            font-size: 17px;
            font-weight: 700;
        }

        @media (max-width: 767px) {
            .purchase-details-page {
                padding: 12px !important;
            }

            .purchase-details-page .card-body {
                padding: 16px !important;
            }

            .purchase-table {
                min-width: 1100px;
            }
        }
    </style>
@endpush
