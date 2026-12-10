@extends('BackEnd.Layouts.layout')

@section('title', __('common.purchase_details'))

@section('content')
    <div class="p-5">
        <div class="card shadow mt-3">
            <div class="card-header d-flex justify-content-between">
                <h4>{{ __('common.purchase_details') }}</h4>
                <div>
                    <a href="{{ route('purchase.print', $purchase) }}" class="btn btn-outline-primary" target="_blank">{{ __('common.print_receipt') }}</a>
                    <a href="{{ route('purchase.pdf', $purchase) }}" class="btn btn-outline-danger" target="_blank">{{ __('common.download_pdf') }}</a>
                    <a href="{{ route('purchase.index') }}" class="btn btn-secondary">
                        <i class="fa-solid fa-arrow-left me-2"></i>
                        {{ __('common.back') }}
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h5>{{ $purchase->company->name ?? '' }}</h5>
                        <p>
                            {{ $purchase->branch->name ?? '' }}
                        </p>
                    </div>
                    <div class="col-md-6 text-end">
                        <table class="table table-borderless">
                            <tr>
                                <th width="150">{{ __('common.receipt_no') }}</th>
                                <td>{{ $purchase->receipt_no ?? '' }}</td>
                            </tr>
                            <tr>
                                <th>{{ __('common.purchase_date') }}</th>
                                <td>{{ date('d-m-Y', strtotime($purchase->receipt_date)) }}</td>
                            </tr>
                            <tr>
                                <th>{{ __('common.supplier_company') }}</th>
                                <td>{{ $purchase->customerCompany->name ?? '' }}</td>
                            </tr>
                            <tr>
                                <th>{{ __('party.supplier_name') }}</th>
                                <td>{{ $purchase->supplier->name ?? '' }}</td>
                            </tr>
                            <tr>
                                <th>{{ __('common.payment_status') }}</th>
                                <td>{{ $purchase->payment_status ? __('common.' . strtolower($purchase->payment_status)) : '' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th width="60">{{ __('common.sn') }}</th>
                                <th>{{ __('common.product_name') }}</th>
                                <th>{{ __('common.description') }}</th>
                                <th>{{ __('common.part_no') }}</th>
                                <th width='250'>{{ __('common.serial_no') }}</th>
                                <th>{{ __('common.unit') }}</th>
                                <th class="text-end">{{ __('common.qty') }}</th>
                                <th class="text-end">{{ __('common.rate') }}</th>
                                <th class="text-end">{{ __('common.amount') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($purchase->items as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        {{ $item->product->product_code ?? '-' }}
                                        -
                                        {{ $item->product->name ?? '-' }}
                                    </td>
                                    <td>{{ $item->product->description ?? '-' }}</td>
                                    <td>{{ $item->product->sku ?? '-' }}</td>
                                    <td>
                                        @if ($item->serialNumbers->count())
                                            {{ $item->serialNumbers->pluck('serial_no')->implode(', ') }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>{{ $item->product->unit ?? '-' }}</td>
                                    <td class="text-end">{{ number_format($item->qty) }}</td>
                                    <td class="text-end">{{ number_format($item->rate, 2) }}</td>
                                    <td class="text-end">{{ number_format($item->amount, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="row mt-4">
                    <div class="col-md-4 ms-auto">
                        <div class="border">
                            <table class="table table-bordered">
                                <tr>
                                    <th>{{ __('common.total_qty') }}</th>
                                    <td class="text-end">{{ $purchase->total_qty }}</td>
                                </tr>
                                <tr>
                                    <th>{{ __('common.sub_total') }}</th>
                                    <td class="text-end">{{ number_format($purchase->sub_total, 2) }}</td>
                                </tr>
                                <tr>
                                    <th>{{ __('common.discount') }}</th>
                                    <td class="text-end">{{ number_format($purchase->discount, 2) }}</td>
                                </tr>
                                <tr>
                                    <th>{{ __('common.vat') }}</th>
                                    <td class="text-end">{{ number_format($purchase->vat, 2) }}</td>
                                </tr>
                                <tr>
                                    <th>{{ __('common.grand_total') }}</th>
                                    <td class="text-end fw-bold">{{ number_format($purchase->total_amount, 2) }}</td>
                                </tr>
                                <tr>
                                    <th>{{ __('common.paid') }}</th>
                                    <td class="text-end">{{ number_format($purchase->paid_amount, 2) }}</td>
                                </tr>
                                <tr>
                                    <th>{{ __('common.due') }}</th>
                                    <td class="text-end text-danger">{{ number_format($purchase->due_amount, 2) }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
                @if ($purchase->remarks)
                    <div class="mt-3">
                        <strong>{{ __('common.remarks') }}</strong>
                        <hr>
                        {{ $purchase->remarks }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
