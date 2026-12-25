@extends('BackEnd.Layouts.layout')

@section('title', __('common.items_details'))

@section('content')
    <div class="mt-3">
        <div class="p-5">
            <div class="row">
                <!-- top SIDE -->
                <div class="col-lg-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <div class="row">
                                <!-- Company Logo -->
                                <div class="col-md-6">
                                    <img src="{{ optional(setting())->logo ? asset('uploads/settings/' . setting()->logo) : asset('default-favicon.ico') }}"
                                        height="55">
                                </div>
                                <!-- Receipt Info -->
                                <div class="col-md-6">
                                    <div class="row">
                                        <div class="d-flex flex-wrap justify-content-center align-items-center gap-2">
                                            <div class="col-4 text-end">
                                                <b>{{ __('common.challan_no_colon') }}</b>
                                            </div>
                                            <div class="col-8">
                                                <input type="text" class="form-control" readonly
                                                    value="{{ document_number($receipt->dm_no, 'DM-') }}">
                                            </div>
                                        </div>
                                        <div class="d-flex flex-wrap justify-content-center align-items-center gap-2">
                                            <div class="col-4 text-end mt-2">
                                                <b>{{ __('common.date_colon') }}</b>
                                            </div>
                                            <div class="col-8 mt-2">
                                                <input type="text" class="form-control" readonly
                                                    value="{{ \Carbon\Carbon::parse($receipt->receipt_date)->format('d-m-Y') }}">
                                            </div>
                                        </div>
                                        <div class="d-flex flex-wrap justify-content-center align-items-center gap-2">
                                            <div class="col-4 text-end mt-2">
                                                <b>{{ __('common.by_colon') }}</b>
                                            </div>
                                            <div class="col-8 mt-2">
                                                <input type="text" class="form-control" readonly
                                                    value="{{ $receipt->creator->name ?? '' }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <!-- Company -->
                                <div class="col-md-3">
                                    <label class="form-label fw-bold">
                                        {{ __('common.company_name') }}
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control" readonly
                                        value="{{ $receipt->company->name ?? '' }}">
                                    <div class="mt-3">
                                        <p class="mb-1"><b>{{ __('common.company_name_space_colon') }}</b>
                                            {{ $receipt->company->name ?? '' }}</p>
                                    </div>
                                </div>
                                <!-- Branch -->
                                <div class="col-md-3">
                                    <label class="form-label fw-bold">
                                        {{ __('common.branch_name') }}
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control" readonly
                                        value="{{ $receipt->branch->name ?? '' }}">
                                    <div class="mt-3">
                                        <p class="mb-1"><b>{{ __('common.company_name_space_colon') }}</b>
                                            {{ $receipt->branch->company->name ?? '' }}
                                        </p>
                                        <p class="mb-1">
                                            <b>{{ __('common.branch_name_colon') }}</b>
                                            {{ $receipt->branch->name ?? '' }}
                                        </p>
                                        <p class="mb-1">
                                            <b>{{ __('common.mobile_colon') }}</b>
                                            {{ $receipt->branch->phone_one ?? '' }}
                                        </p>
                                        <p class="mb-1">
                                            <b>{{ __('common.email_colon') }}</b>
                                            {{ $receipt->branch->email ?? '' }}
                                        </p>
                                        <p class="mb-1">
                                            <b>{{ __('common.address_colon') }}</b>
                                            {{ $receipt->branch->address ?? '' }}
                                        </p>
                                    </div>
                                </div>
                                <!-- customer company -->
                                <div class="col-md-3">
                                    <label class="form-label fw-bold">
                                        {{ __('common.customer_name') }}
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control" readonly
                                        value="{{ $receipt->customerCompany->name ?? '' }}">
                                    <div class="mt-3">
                                        <p class="mb-1">
                                            <b>{{ __('common.name_colon') }}</b>
                                            {{ $receipt->customerCompany->name ?? '' }}
                                        </p>
                                        <p class="mb-1">
                                            <b>{{ __('common.mobile_colon') }}</b>
                                            {{ $receipt->customerCompany->phone ?? '' }}
                                        </p>
                                        <p class="mb-1">
                                            <b>{{ __('common.email_colon') }}</b>
                                            {{ $receipt->customerCompany->email ?? '' }}
                                        </p>
                                        <p class="mb-1">
                                            <b>{{ __('common.address_colon') }}</b>
                                            {{ $receipt->customerCompany->address ?? '' }}
                                        </p>
                                    </div>
                                </div>
                                <!-- customer -->
                                <div class="col-md-3">
                                    <label class="form-label fw-bold">
                                        {{ __('common.contact_name') }}
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control" readonly
                                        value="{{ $receipt->party->name ?? '' }}">
                                    <div class="mt-3">
                                        <p class="mb-1">
                                            <b>{{ __('common.name_colon') }}</b>
                                            {{ $receipt->party->name ?? '' }}
                                        </p>
                                        <p class="mb-1">
                                            <b>{{ __('common.designation_colon') }}</b>
                                            {{ $receipt->party->designation ?? '' }}
                                        </p>
                                        <p class="mb-1">
                                            <b>{{ __('common.mobile_colon') }}</b>
                                            {{ $receipt->party->phone ?? '' }}
                                        </p>
                                        <p class="mb-1">
                                            <b>{{ __('common.email_colon') }}</b>
                                            {{ $receipt->party->email ?? '' }}
                                        </p>
                                        <p class="mb-1">
                                            <b>{{ __('common.address_colon') }}</b>
                                            {{ $receipt->party->address ?? '' }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- bottom SIDE -->
            <div class="row mt-4">
                <div class="col-lg-9">
                    {{-- Income Receipt List --}}
                    <div class="card shadow-sm border-0">
                        <div class="card-header" style="padding: 8px !important;">
                            <h3 class="mb-0 fw-bold"><i class="fa-solid fa-tag me-2"></i> {{ __('common.delivery_items') }}
                            </h3>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th width="60" class="text-center">{{ __('common.sn') }}</th>
                                            <th>{{ __('common.part_no') }}</th>
                                            <th>{{ __('common.item_description') }}</th>
                                            <th width="90" class="text-center">{{ __('common.qty') }}</th>
                                            <th>{{ __('common.remarks') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $totalQty = 0;
                                        @endphp
                                        @forelse($receipt->items as $item)
                                            @php
                                                $totalQty += $item->qty;
                                            @endphp
                                            <tr>
                                                <td class="text-center">{{ $loop->iteration }}</td>
                                                <td>{{ $item->product->sku ?? '-' }}</td>
                                                <td>{{ $item->product->description ?? '-' }}</td>
                                                <td class="text-center">{{ format_number($item->qty) }}</td>
                                                <td>{{ $item->details }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center text-muted py-4">
                                                    {{ __('common.no_item_found') }}</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3">
                    {{-- Receipt Notes --}}
                    <div class="card shadow-sm border-0 mb-3">
                        <div class="card-header">
                            <strong>{{ __('common.delivery_notes') }}</strong>
                            <span class="text-danger">*</span>
                        </div>
                        <div class="card-body">
                            <textarea class="form-control" rows="6" readonly>{{ $receipt->remarks }}</textarea>
                        </div>
                    </div>
                    {{-- Action Buttons --}}
                    {{-- @if ($receipt->status != 'Cancelled')
                    @can('income-challan-edit')
                        <a href="{{ route('challan.edit', $receipt->id) }}"
                            class="btn btn-warning btn-lg d-block mb-2 text-white">
                            <i class="fa fa-edit me-2"></i>
                            {{ __('common.modify') }}
                        </a>
                    @endcan
                @endif --}}
                    <a href="{{ route('challan.print', $receipt->id) }}" target="_blank"
                        class="btn d-block mb-2 btn-primary btn-lg">
                        <i class="fa fa-print me-2"></i>
                        {{ __('common.print') }}
                    </a>
                    <a href="{{ route('challan.pdf', ['receipt' => $receipt->id, 'design' => 'classic']) }}"
                        target="_blank" class="btn btn-dark btn-lg d-block mb-2">
                        <i class="fa fa-file-pdf me-2"></i> {{ __('dashboard.pdf') }}
                    </a>
                    {{-- <a href="{{ route('challan.pdf', ['receipt' => $receipt->id, 'design' => 'modern']) }}"
                            target="_blank" class="btn btn-danger">
                            <i class="fa fa-file-pdf me-1"></i> {{ __('common.modern_pdf') }}
                        </a>
                        <a href="{{ route('challan.pdf', ['receipt' => $receipt->id, 'design' => 'compact']) }}"
                            target="_blank" class="btn btn-secondary">
                            <i class="fa fa-file-pdf me-1"></i> {{ __('common.compact_pdf') }}
                        </a>
                        <a href="{{ route('challan.pdf', ['receipt' => $receipt->id, 'design' => 'delivery']) }}"
                            target="_blank" class="btn btn-primary">
                            <i class="fa fa-file-pdf me-1"></i> {{ __('common.delivery_pdf') }}
                        </a> --}}
                    <a href="{{ route('challan.index') }}" class="btn btn-secondary btn-lg d-block">
                        <i class="fa-solid fa-arrow-left me-2"></i>
                        {{ __('common.back') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
