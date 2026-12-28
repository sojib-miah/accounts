@extends('BackEnd.Layouts.layout')

@section('title', __('common.sales_order_details'))

@section('content')
    {{-- @php
        $printDesign = request('design', 'modern');
    @endphp --}}
    {{-- <div class="d-flex flex-wrap justify-content-end gap-2 px-3 pt-3">
            <label class="align-self-center" for="sales-print-design">{{ __('common.invoice_design') }}</label>
            <select id="sales-print-design" class="form-select w-auto"
                onchange="const d=this.value;document.querySelectorAll('.sales-print-link').forEach(a=>a.href=a.dataset.base+'?design='+d)">
                @foreach (['modern', 'classic', 'compact'] as $design)
                    <option value="{{ $design }}" @selected($printDesign === $design)>{{ __('common.' . $design) }}</option>
                @endforeach
            </select>
            <a class="btn btn-outline-primary sales-print-link" data-base="{{ route('sales.order.print', $receipt) }}"
                href="{{ route('sales.order.print', ['receipt' => $receipt->id, 'design' => $printDesign]) }}"
                target="_blank">{{ __('common.print_invoice') }}</a>
            <a class="btn btn-outline-danger sales-print-link" data-base="{{ route('sales.order.pdf', $receipt) }}"
                href="{{ route('sales.order.pdf', ['receipt' => $receipt->id, 'design' => $printDesign]) }}"
                target="_blank">{{ __('common.download_pdf') }}</a>
        </div> --}}
    <div class="p-5">
        <div class="row mt-3">
            <!-- top SIDE -->
            <div class="col-lg-12">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <img src="{{ optional(setting())->logo ? asset('uploads/settings/' . setting()->logo) : asset('default-favicon.png') }}"
                                    height="55">
                            </div>
                            <div class="col-md-6">
                                <div class="row g-2">
                                    {{-- SO No --}}
                                    <div class="col-12">
                                        <div class="row align-items-center g-2">
                                            <div class="col-4 col-md-3 col-lg-4 text-md-end">
                                                <b>{{ __('common.so_no') }}</b>
                                            </div>
                                            <div class="col-8 col-md-9 col-lg-8">
                                                <input type="text" class="form-control" readonly
                                                    value="{{ $receipt->so_no }}">
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Date --}}
                                    <div class="col-12">
                                        <div class="row align-items-center g-2">
                                            <div class="col-4 col-md-3 col-lg-4 text-md-end">
                                                <b>{{ __('common.date_colon') }}</b>
                                            </div>
                                            <div class="col-8 col-md-9 col-lg-8">
                                                <input type="text" class="form-control" readonly
                                                    value="{{ \Carbon\Carbon::parse($receipt->receipt_date)->format('d-m-Y') }}">
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Created By --}}
                                    <div class="col-12">
                                        <div class="row align-items-center g-2">
                                            <div class="col-4 col-md-3 col-lg-4 text-md-end">
                                                <b>{{ __('common.by_colon') }}</b>
                                            </div>
                                            <div class="col-8 col-md-9 col-lg-8">
                                                <input type="text" class="form-control" readonly
                                                    value="{{ $receipt->creator->name ?? '' }}">
                                            </div>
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
                                        {{ $receipt->branch->company->name ?? '' }}</p>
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
                            <!-- company customer -->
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

                {{-- Sales Order Product List --}}
                <div class="card shadow-sm border-0 mt-3">
                    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-3"
                        style="padding:8px!important;">
                        <h3 class="mb-0 fw-bold">
                            <i class="fa-solid fa-list-ul me-2"></i>
                            {{ __('common.sales_order_product_list') }}
                        </h3>
                        <div class="d-flex flex-wrap gap-3 align-items-center">
                            <div>
                                <strong>{{ __('common.payment_status') }} :</strong>
                            </div>
                            <div>
                                @if ($receipt->payment_status == 'Paid')
                                    <span class="text-success fw-bold mb-0">{{ __('common.paid') }}</span>
                                @elseif($receipt->payment_status == 'Partial')
                                    <span class="text-warning fw-bold mb-0">{{ __('common.partial') }}</span>
                                @else
                                    <span class="text-danger fw-bold mb-0">{{ __('common.pending') }}</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th width="60" class="text-center">{{ __('common.sn') }}</th>
                                        <th>{{ __('common.product_code') }}</th>
                                        <th>{{ __('common.part_no') }}</th>
                                        <th>{{ __('common.category') }}</th>
                                        <th>{{ __('common.brand') }}</th>
                                        <th>{{ __('common.product_name') }}</th>
                                        <th class="text-center">{{ __('common.unit') }}</th>
                                        <th class="text-end">{{ __('common.qty') }}</th>
                                        <th class="text-end">{{ __('common.po_value') }}</th>
                                        <th class="text-end">{{ __('common.vat_percent') }}</th>
                                        <th class="text-end">{{ __('common.base_price') }}</th>
                                        <th class="text-end">{{ __('common.vat_amount') }}</th>
                                        <th class="text-end">{{ __('common.unit_price') }}</th>
                                        <th class="text-end">{{ __('common.amount') }}</th>
                                        <th>{{ __('common.remarks') }}</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @php
                                        $totalQty = 0;
                                        $totalVatAmount = 0;
                                    @endphp

                                    @forelse($receipt->items as $item)
                                        @php
                                            $qty = (float) $item->qty;
                                            [
                                                'po_value' => $poValue,
                                                'vat_percent' => $vatPercent,
                                                'base_price' => $basePrice,
                                                'vat_amount' => $vatAmount,
                                            ] = $item->priceBreakdown();
                                            $unitPrice = (float) ($item->rate ?? $poValue);
                                            $amount = (float) ($item->amount ?? $qty * $unitPrice);

                                            $totalQty += $qty;
                                            $totalVatAmount += $vatAmount * $qty;
                                        @endphp

                                        <tr>
                                            <td class="text-center">{{ $loop->iteration }}</td>

                                            <td>{{ $item->product->product_code ?? '-' }}</td>
                                            <td>{{ $item->product->sku ?? '-' }}</td>
                                            <td>{{ $item->product->category->name ?? '-' }}</td>
                                            <td>{{ $item->product->brand->name ?? '-' }}</td>

                                            <td>
                                                <strong>{{ $item->product->name ?? '-' }}</strong>
                                            </td>

                                            <td class="text-center">
                                                {{ $item->product->unit ?? '-' }}
                                            </td>

                                            <td class="text-end">
                                                {{ format_number($qty, 2) }}
                                            </td>

                                            <td class="text-end">
                                                {{ format_number($poValue, 2) }}
                                            </td>

                                            <td class="text-end">
                                                {{ format_number($vatPercent, 2) }}%
                                            </td>

                                            <td class="text-end">
                                                {{ format_number($basePrice, 2) }}
                                            </td>

                                            <td class="text-end">
                                                {{ format_number($vatAmount, 2) }}
                                            </td>

                                            <td class="text-end">
                                                {{ format_number($unitPrice, 2) }}
                                            </td>

                                            <td class="text-end fw-bold">
                                                {{ format_number($amount, 2) }}
                                            </td>

                                            <td>{{ $item->details }}</td>
                                        </tr>

                                    @empty
                                        <tr>
                                            <td colspan="15" class="text-center text-muted py-4">
                                                {{ __('common.no_product_found') }}
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- bottom SIDE -->
        <div class="row mt-4 align-items-stretch">
            {{-- Receipt Notes --}}
            <div class="col-lg-8">
                <div>
                    <strong>{{ __('common.sales_order_notes') }}</strong>
                    <textarea class="form-control" rows="6" readonly>{{ $receipt->remarks }}</textarea>
                </div>
                {{-- Action Buttons --}}
                <div class="row g-2 mt-5 border-top pt-4">
                    {{-- Create / Print Challan --}}
                    @if (!$receipt->is_challan)
                        <div class="col-12 col-sm-6 col-lg-3">
                            <form action="{{ route('sales.order.convert.challan', $receipt->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-success w-100"
                                    onclick="return confirm(@js(__('messages.create_to_challan')))">
                                    <i class="fa-solid fa-arrows-to-circle me-2"></i>
                                    {{ __('common.create_challan') }}
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="col-12 col-sm-6 col-lg-3">
                            <a href="{{ route('challan.print', $receipt->id) }}" target="_blank"
                                class="btn btn-success w-100">
                                <i class="fa fa-print me-2"></i>
                                {{ __('common.print_challan') }}
                            </a>
                        </div>
                    @endif

                    {{-- Create / Print Invoice --}}
                    @if (!$receipt->is_invoice)
                        <div class="col-12 col-sm-6 col-lg-3">
                            <form action="{{ route('sales.order.convert.income', $receipt->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-secondary w-100"
                                    onclick="return confirm(@js(__('messages.create_to_invoice')))">
                                    <i class="fa-solid fa-arrows-to-circle me-2"></i>
                                    {{ __('common.create_invoice') }}
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="col-12 col-sm-6 col-lg-3">
                            <a href="{{ route('sales.order.print', $receipt->id) }}" target="_blank"
                                class="btn btn-secondary w-100">
                                <i class="fa fa-print me-2"></i>
                                {{ __('common.print_invoice') }}
                            </a>
                        </div>
                    @endif

                    {{-- Bill Payment --}}
                    @if ($receipt->payment_status != 'Paid' && $receipt->status != 'Cancelled')
                        <div class="col-12 col-sm-6 col-lg-3">
                            @if ($receipt->is_challan && $receipt->is_invoice)
                                <button class="btn btn-primary w-100" data-bs-toggle="modal"
                                    data-bs-target="#paymentModal">
                                    <i class="fa fa-money-bill-wave me-2"></i>
                                    {{ __('common.bill_pay') }}
                                </button>
                            @else
                                <button type="button" class="btn btn-primary w-100"
                                    onclick="Swal.fire({
                        icon: 'warning',
                        text: @js(__('messages.please_create_challan_and_invoice_before_payment'))
                    })">
                                    <i class="fa fa-money-bill-wave me-2"></i>
                                    {{ __('common.bill_pay') }}
                                </button>
                            @endif
                        </div>
                    @endif

                    {{-- Modify --}}
                    @if ($receipt->status != 'Cancelled' && $receipt->payment_status != 'Paid' && !$receipt->is_invoice)
                        @can('income-receipt-edit')
                            <div class="col-12 col-sm-6 col-lg-3">
                                <a href="{{ route('sales.order.edit', $receipt->id) }}"
                                    class="btn btn-warning text-white w-100">
                                    <i class="fa fa-edit me-2"></i>
                                    {{ __('common.modify') }}
                                </a>
                            </div>
                        @endcan
                    @endif

                    {{-- Delete --}}
                    @if ($receipt->payment_status === 'Pending' || $receipt->status === 'Cancelled' || $receipt->status === 'Draft')
                        @can('income-receipt-delete')
                            <div class="col-12 col-sm-6 col-lg-3">
                                <form action="{{ route('purchase.delete', $receipt->id) }}" method="POST"
                                    onsubmit="return confirm(@js(__('messages.delete_receipt_confirm')));">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-danger w-100" type="submit">
                                        <i class="fa fa-trash me-2"></i>
                                        {{ __('common.delete') }}
                                    </button>
                                </form>
                            </div>
                        @endcan
                    @endif

                    {{-- PDF Challan --}}
                    @if ($receipt->is_challan)
                        <div class="col-12 col-sm-6 col-lg-3">
                            <a href="{{ route('challan.pdf', ['receipt' => $receipt->id, 'design' => 'classic']) }}"
                                target="_blank" class="btn btn-dark w-100">
                                <i class="fa fa-file-pdf me-2"></i>
                                {{ __('common.pdf_challan') }}
                            </a>
                        </div>
                    @endif

                    {{-- PDF Invoice --}}
                    @if ($receipt->is_invoice)
                        <div class="col-12 col-sm-6 col-lg-3">
                            <a href="{{ route('sales.order.pdf', ['receipt' => $receipt->id, 'design' => 'classic']) }}"
                                target="_blank" class="btn btn-info w-100">
                                <i class="fa fa-file-pdf me-2"></i>
                                {{ __('common.pdf_invoice') }}
                            </a>
                        </div>
                    @endif

                    {{-- Back --}}
                    <div class="col-12 col-sm-6 col-lg-3">
                        <a href="{{ route('sales.order.index') }}" class="btn btn-secondary w-100">
                            <i class="fa-solid fa-arrow-left me-2"></i>
                            {{ __('common.back') }}
                        </a>
                    </div>
                </div>
            </div>

            {{-- Total Section --}}
            <div class="col-lg-4 d-flex flex-wrap gap-2">
                <div class="card shadow-sm mb-3 flex-fill">
                    <div class="card-body">
                        <table class="table">
                            <tr>
                                <th width="180">{{ __('common.total_qty') }}</th>
                                <td class="text-end">
                                    {{ format_number($totalQty, 2) }}
                                </td>
                            </tr>

                            <tr>
                                <th>{{ __('common.sub_total') }}</th>
                                <td class="text-end">
                                    {{ format_number($receipt->sub_total, 2) }}
                                </td>
                            </tr>

                            <tr>
                                <th>Total VAT</th>
                                <td class="text-end">
                                    {{ format_number($totalVatAmount, 2) }}
                                </td>
                            </tr>

                            <tr>
                                <th>{{ __('common.discount') }}</th>
                                <td class="text-end text-danger">
                                    {{ format_number($receipt->discount, 2) }}
                                </td>
                            </tr>

                            <tr class="table-primary">
                                <th>{{ __('common.grand_total') }}</th>
                                <td class="text-end fw-bold">
                                    {{ format_number($receipt->total_amount, 2) }}
                                </td>
                            </tr>

                            <tr class="table-success">
                                <th>{{ __('common.paid_amount') }}</th>
                                <td class="text-end fw-bold">
                                    {{ format_number($receipt->paid_amount, 2) }}
                                </td>
                            </tr>

                            @include('BackEnd.partials.return-totals', ['order' => $receipt])
                            <tr class="table-danger">
                                <th>{{ __('common.due_amount') }}</th>
                                <td class="text-end fw-bold">
                                    {{ format_number($receipt->due_amount, 2) }}
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Payment Summary --}}
        {{-- <div class="card shadow-sm border-0 mt-3">
                <div class="card-header">
                    <strong>{{ __('common.payment_summary') }}</strong>
                </div>
                <div class="card-body p-0">
                    <table class="table table-bordered mb-0">
                        <tr>
                            <th>{{ __('common.total_amount') }}</th>
                            <td class="text-end">
                                {{ format_number($receipt->total_amount, 2) }}
                            </td>
                        </tr>
                        <tr>
                            <th>{{ __('common.paid') }}</th>
                            <td class="text-end text-success">
                                {{ format_number($receipt->paid_amount, 2) }}
                            </td>
                        </tr>
                        <tr>
                            <th>{{ __('common.due') }}</th>
                            <td class="text-end text-danger fw-bold">
                                {{ format_number($receipt->due_amount, 2) }}
                            </td>
                        </tr>
                    </table>
                </div>
            </div> --}}
    </div>

    <!-- Beautiful Payment Modal -->
    <div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="paymentModalLabel" aria-hidden="true"
        data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <form action="{{ route('income.receipt.payment.store', $receipt->id) }}" method="POST"
                    id="paymentForm">
                    @csrf
                    <!-- Header -->
                    <div class="modal-header text-white border-0 px-4 py-3">
                        <div>
                            <h4 class="modal-title fw-bold mb-1" id="paymentModalLabel">
                                <i class="fa fa-money-bill-wave me-2"></i>
                                {{ __('common.bill_payment') }}
                            </h4>
                            <small class="opacity-75">
                                {{ __('common.receipt_no_colon') }} {{ document_number($receipt->receipt_no, 'RC-') }}
                            </small>
                        </div>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="{{ __('common.close') }}">
                        </button>
                    </div>
                    <!-- Body -->
                    <div class="modal-body p-4">
                        <!-- Payment Summary -->
                        <div class="row g-3 mb-4">
                            <!-- Total -->
                            <div class="col-md-4">
                                <div class="payment-summary-card border shadow rounded-3 p-3 h-100">
                                    <div class="d-flex flex-wrap gap-2 align-items-center mb-2">
                                        <div class="icon-box bg-primary-subtle text-primary">
                                            <i class="fa fa-file-invoice-dollar"></i>
                                        </div>
                                        <span class="text-muted ms-2">
                                            {{ __('common.total_amount') }}
                                        </span>
                                    </div>
                                    <h4 class="fw-bold mb-0">
                                        {{ format_number($receipt->total_amount, 2) }}
                                        <small class="fs-6 text-muted">{{ __('common.tk') }}</small>
                                    </h4>
                                </div>
                            </div>
                            <!-- Paid -->
                            <div class="col-md-4">
                                <div class="payment-summary-card shadow border rounded-3 p-3 h-100">
                                    <div class="d-flex flex-wrap gap-2 align-items-center mb-2">
                                        <div class="icon-box bg-success-subtle text-success">
                                            <i class="fa fa-check-circle"></i>
                                        </div>
                                        <span class="text-muted ms-2">
                                            {{ __('common.paid_amount') }}
                                        </span>
                                    </div>
                                    <h4 class="fw-bold text-success mb-0">
                                        {{ format_number($receipt->paid_amount, 2) }}
                                        <small class="fs-6 text-muted">{{ __('common.tk') }}</small>
                                    </h4>
                                </div>
                            </div>
                            <!-- Due -->
                            <div class="col-md-4">
                                <div class="payment-summary-card shadow border border-danger rounded-3 p-3 h-100">
                                    <div class="d-flex flex-wrap gap-2 align-items-center mb-2">
                                        <div class="icon-box bg-danger-subtle text-danger">
                                            <i class="fa fa-exclamation-circle"></i>
                                        </div>
                                        <span class="text-muted ms-2">
                                            {{ __('common.remaining_due') }}
                                        </span>
                                    </div>
                                    <h4 class="fw-bold text-danger mb-0">
                                        {{ format_number($receipt->due_amount, 2) }}
                                        <small class="fs-6 text-muted">{{ __('common.tk') }}</small>
                                    </h4>
                                </div>
                            </div>
                        </div>
                        <!-- Payment Information -->
                        <div class="card border-0 shadow rounded-3">
                            <div class="card-body p-4">
                                <h6 class="fw-bold mb-4">
                                    <i class="fa fa-credit-card me-2 text-primary"></i>
                                    {{ __('common.payment_information') }}
                                </h6>
                                <div class="row g-3">
                                    {{-- Payment Type --}}
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">
                                            {{ __('common.payment_type') }}
                                            <span class="text-danger">*</span>
                                        </label>
                                        <select id="payment_type_id" name="payment_type_id"
                                            class="form-select select2 @error('payment_type_id') is-invalid @enderror"
                                            required>
                                            <option value="">{{ __('common.select_payment_type') }}</option>
                                            @foreach ($paymentTypes as $type)
                                                <option value="{{ $type->id }}">
                                                    {{ $type->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('payment_type_id')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    {{-- Account --}}
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">{{ __('common.account') }} <span
                                                class="text-danger">*</span></label>
                                        <select id="account_id" name="account_id"
                                            class="form-select select2 @error('account_id') is-invalid @enderror" required>
                                            <option value="">
                                                {{ __('common.select_payment_type_first') }}
                                            </option>
                                        </select>
                                        @error('account_id')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                        <div id="account_balance" class="mt-2"></div>
                                    </div>
                                    <!-- Paid Amount -->
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">{{ __('common.payment_amount') }} <span
                                                class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text">{{ __('common.tk') }}</span>
                                            <input type="number" min="0.01" step="0.01"
                                                max="{{ $receipt->due_amount }}" id="payment_amount" name="amount"
                                                class="form-control fw-bold @error('amount') is-invalid @enderror"
                                                value="{{ $receipt->due_amount }}" required>
                                            @error('amount')
                                                <small class="invalid-feedback">{{ $message }}</small>
                                            @enderror
                                        </div>
                                        <small class="text-muted">
                                            {{ __('common.maximum_payable') }}
                                            <strong>{{ format_number($receipt->due_amount, 2) }}
                                                TK</strong>
                                        </small>
                                    </div>
                                    <!-- Payment Date -->
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">
                                            {{ __('common.payment_date') }}
                                            <span class="text-danger">*</span>
                                        </label>
                                        <input type="date" name="payment_date"
                                            class="form-control @error('payment_date') is-invalid @enderror"
                                            value="{{ date('Y-m-d') }}" required>
                                        @error('payment_date')
                                            <small class="invalid-feedback">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <!-- Note -->
                                    <div class="col-12">
                                        <label class="form-label fw-semibold">
                                            {{ __('common.payment_note') }}
                                        </label>
                                        <textarea name="note" rows="3" class="form-control @error('note') is-invalid @enderror"
                                            placeholder="{{ __('common.write_a_payment_note') }}">{{ old('note') }}</textarea>
                                        @error('note')
                                            <small class="invalid-feedback">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Payment Warning -->
                        <div class="alert alert-warning d-flex flex-wrap gap-2 align-items-start mt-4 mb-0">
                            <i class="fa fa-info-circle fs-5 me-3 mt-1"></i>
                            <div>
                                <strong>{{ __('common.payment_information') }}</strong>
                                <div class="small mt-1">
                                    {{ __('common.sufficient_balance_message') }}
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Footer -->
                    <div class="modal-footer border-0 px-4 py-3">
                        <button type="button" class="btn btn-light border px-4" data-bs-dismiss="modal">
                            <i class="fa fa-times me-1"></i>
                            {{ __('common.cancel') }}
                        </button>
                        <button type="submit" class="btn btn-primary px-4" id="paymentSubmitBtn">
                            <i class="fa fa-check-circle me-1"></i>
                            {{ __('common.confirm_payment') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        #paymentModal .modal-content {
            border-radius: 18px;
        }

        #paymentModal .modal-header {
            min-height: 80px;
        }

        #paymentModal .form-control,
        #paymentModal .form-select {
            min-height: 44px;
            border-radius: 8px;
        }

        #paymentModal textarea.form-control {
            min-height: 90px;
        }

        .payment-summary-card {
            transition: all .2s ease;
        }

        .payment-summary-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, .06);
        }

        .icon-box {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            font-size: 16px;
        }

        #account_balance {
            padding-left: 3px;
        }

        #paymentSubmitBtn {
            min-width: 170px;
            min-height: 44px;
            border-radius: 8px;
            font-weight: 600;
        }
    </style>
@endpush

@push('scripts')
    @include('BackEnd.Script.salespayment')
@endpush
