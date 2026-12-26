@extends('BackEnd.Layouts.layout')

@section('title', __('common.create_sales_order'))

@push('styles')
    <style>
        .sales-order-table-scroll {
            max-width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .sales-order-items-table {
            width: 100%;
            min-width: 2030px;
            table-layout: fixed;
        }

        .sales-order-items-table th,
        .sales-order-items-table td {
            white-space: nowrap;
            vertical-align: middle;
        }

        .sales-order-items-table .form-control,
        .sales-order-items-table .form-select,
        .sales-order-items-table .select2-container {
            min-width: 100%;
        }

        .sales-order-items-table .details,
        .sales-order-items-table .description {
            min-width: 220px;
        }
    </style>
@endpush

@section('content')
    <div class="p-5">
        <div class="mt-3">
            <form action="{{ route('sales.order.store') }}" method="POST" id="receiptForm">
                @csrf
                <input type="hidden" name="company_id" value="{{ auth()->user()->company_id }}">
                <input type="hidden" name="items" id="items_json">
                <div>
                    <div class="row">
                        <!-- LEFT -->
                        <div class="col-lg-12">
                            <div class="card shadow-sm">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <img src="{{ optional(setting())->logo ? asset('uploads/settings/' . setting()->logo) : asset('default-favicon.png') }}"
                                                height="55">
                                        </div>
                                        <div class="col-md-6">
                                            <div class="row g-2">
                                                {{-- Receipt Date --}}
                                                <div class="col-12">
                                                    <div class="row align-items-center g-2">
                                                        <div class="col-4 col-md-3 col-lg-4 text-md-end">
                                                            <b>{{ __('common.date_space_colon') }}</b>
                                                        </div>

                                                        <div class="col-8 col-md-9 col-lg-8">
                                                            <input type="date" name="receipt_date" class="form-control"
                                                                value="{{ old('receipt_date', date('Y-m-d')) }}">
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
                                                                value="{{ auth()->user()->name }}">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="row">
                                        {{-- company --}}
                                        <div class="col-md-3">
                                            <label class="form-label">{{ __('common.company_name') }} <span
                                                    class="text-danger">*</span></label>
                                            <select name="company_id" id="company_id" class="form-select select2" required>
                                                <option value="">{{ __('common.select_company') }}</option>
                                                @foreach ($companies as $company)
                                                    <option value="{{ $company->id }}" @selected(old('company_id') == $company->id)>
                                                        {{ $company->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <div class="mt-3">
                                                <p><b>{{ __('common.company_name_space_colon') }}</b> <span
                                                        id="name"></span></p>
                                            </div>
                                        </div>
                                        <!-- Branch -->
                                        <div class="col-md-3">
                                            <label class="form-label">{{ __('common.branch_name') }} <span
                                                    class="text-danger">*</span></label>
                                            <select name="branch_id" id="branch_id" class="form-select select2" required>
                                                <option value="">{{ __('common.select_branch') }}</option>
                                            </select>
                                            <div class="mt-3">
                                                <p class="mb-1"><b>{{ __('common.company_name_space_colon') }}</b> <span
                                                        id="company_name"></span></p>
                                                <p class="mb-1"><b>{{ __('common.branch_name_space_colon') }}</b> <span
                                                        id="branch_name"></span></p>
                                                <p class="mb-1"><b>{{ __('common.mobile_space_colon') }}</b> <span
                                                        id="branch_phone"></span></p>
                                                <p class="mb-1"><b>{{ __('common.email_space_colon') }}</b> <span
                                                        id="branch_email"></span></p>
                                                <p class="mb-1"><b>{{ __('common.address_space_colon') }}</b> <span
                                                        id="branch_address"></span></p>
                                            </div>
                                        </div>
                                        <!-- customer company-->
                                        <div class="col-md-3">
                                            <label class="form-label">
                                                {{ __('common.customer_name') }} <span class="text-danger">*</span>
                                            </label>
                                            <select name="customer_company_id" id="customer_company_id"
                                                class="form-select select2" required>
                                                <option value="">{{ __('common.select_customer') }}</option>
                                                @foreach ($customerCompanies as $company)
                                                    <option value="{{ $company->id }}" @selected(old('customer_company_id') == $company->id)>
                                                        {{ $company->name }}</option>
                                                @endforeach
                                            </select>
                                            <div class="mt-3">
                                                <p class="mb-1"><b>{{ __('common.name_space_colon') }}</b> <span
                                                        id="customer_company_name"></span></p>
                                                <p class="mb-1"><b>{{ __('common.mobile_space_colon') }}</b> <span
                                                        id="customer_company_phone"></span>
                                                </p>
                                                <p class="mb-1"><b>{{ __('common.email_space_colon') }}</b> <span
                                                        id="customer_company_email"></span>
                                                </p>
                                                <p class="mb-1"><b>{{ __('common.address_space_colon') }}</b> <span
                                                        id="customer_company_address"></span></p>
                                            </div>
                                        </div>
                                        <!-- customer  -->
                                        <div class="col-md-3">
                                            <label class="form-label">
                                                {{ __('common.contact_name') }} <span class="text-danger">*</span>
                                            </label>
                                            <select name="party_id" id="party_id" class="form-select select2" required>
                                                <option value="">{{ __('common.select_customer') }}</option>
                                            </select>
                                            <div class="mt-3">
                                                <p class="mb-1"><b>{{ __('common.name_space_colon') }}</b> <span
                                                        id="party_name"></span></p>
                                                <p class="mb-1"><b>{{ __('common.designation_space_colon') }}</b> <span
                                                        id="party_designation"></span>
                                                </p>
                                                <p class="mb-1"><b>{{ __('common.mobile_space_colon') }}</b> <span
                                                        id="party_phone"></span></p>
                                                <p class="mb-1"><b>{{ __('common.email_space_colon') }}</b> <span
                                                        id="party_email"></span></p>
                                                <p class="mb-1"><b>{{ __('common.address_space_colon') }}</b> <span
                                                        id="party_address"></span></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{-- Income Item List --}}
                            <div class="card shadow-sm mt-3">
                                <div class="card-header d-flex flex-wrap gap-2 justify-content-between">
                                    <h4><i class="fa-brands fa-product-hunt me-2"></i> {{ __('common.products') }}</h4>
                                    <div>
                                        <button type="button" class="btn btn-primary" id="addRow">
                                            <i class="fa fa-plus me-2"></i>
                                            {{ __('product.add_product') }}
                                        </button>
                                    </div>
                                </div>
                                <div class="card-body p-0">
                                    <div class="table-responsive sales-order-table-scroll">
                                        <table class="table table-bordered mb-0 sales-order-items-table">
                                            <colgroup>
                                                <col style="width:70px">
                                                <col style="width:260px">
                                                <col style="width:230px">
                                                <col style="width:175px">
                                                <col style="width:115px">
                                                <col style="width:115px">
                                                <col style="width:160px">
                                                <col style="width:120px">
                                                <col style="width:150px">
                                                <col style="width:150px">
                                                <col style="width:150px">
                                                <col style="width:160px">
                                                <col style="width:240px">
                                                <col style="width:85px">
                                            </colgroup>
                                            <thead>
                                                <tr>
                                                    <th class="text-center">{{ __('common.sn') }}</th>
                                                    <th style="min-width:250px;">{{ __('common.product_code') }} -
                                                        {{ __('common.product') }}</th>
                                                    <th>{{ __('common.description') }}</th>
                                                    <th>{{ __('common.serial_no') }}</th>
                                                    <th>{{ __('common.stock') }}</th>
                                                    <th>{{ __('common.qty') }}</th>
                                                    <th>{{ __('common.po_value') }} (Unit)</th>
                                                    <th>{{ __('common.vat_percentage') }}</th>
                                                    <th>{{ __('common.base_price') }}</th>
                                                    <th>{{ __('common.vat_amount') }}</th>
                                                    <th>{{ __('common.unit_price') }}</th>
                                                    <th>{{ __('common.total_price') }}</th>
                                                    <th>{{ __('common.remarks') }}</th>
                                                    <th>{{ __('common.action') }}</th>
                                                </tr>
                                            </thead>
                                            <tbody id="salesBody"></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            {{-- Total --}}
                            <div class="row mt-4">
                                <div class="col-md-8">
                                    <label>{{ __('common.remarks') }}</label>
                                    <textarea name="remarks" rows="5" class="form-control">{{ old('remarks') }}</textarea>
                                </div>
                                <div class="col-md-4">
                                    <div class="table-responsive">
                                        <table class="table table-bordered border">
                                            <tr>
                                                <th>{{ __('common.total_qty') }}</th>
                                                <td>
                                                    <input id="total_qty" readonly class="form-control text-end">
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>{{ __('common.sub_total') }}</th>
                                                <td>
                                                    <input id="sub_total" readonly class="form-control text-end">
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>{{ __('common.discount') }}</th>
                                                <td>
                                                    <input type="text" inputmode="decimal" name="discount"
                                                        id="discount" value="{{ old('discount', 0) }}"
                                                        class="form-control text-end sales-number">
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>{{ __('common.total_vat') }}</th>
                                                <td>
                                                    <input type="text" id="total_vat" class="form-control text-end"
                                                        value="0.00" readonly>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>{{ __('common.grand_total') }}</th>
                                                <td>
                                                    <input id="grand_total" readonly
                                                        class="form-control text-end fw-bold">
                                                </td>
                                            </tr>
                                        </table>
                                    </div>

                                    <div class="row g-2 mt-2">
                                        {{-- Back Button --}}
                                        <div class="col-12 col-md-4">
                                            <a href="{{ route('sales.order.index') }}" class="btn btn-secondary w-100">
                                                <i class="fa-solid fa-arrow-left me-1"></i>
                                                {{ __('common.back') }}
                                            </a>
                                        </div>

                                        {{-- Save as Draft --}}
                                        <div class="col-12 col-md-4">
                                            <button type="submit" name="status" value="Draft"
                                                class="btn btn-primary w-100">
                                                <i class="fa-regular fa-floppy-disk me-1"></i>
                                                {{ __('common.save_as_draft') }}
                                            </button>
                                        </div>

                                        {{-- Confirm Button --}}
                                        <div class="col-12 col-md-4">
                                            <button type="submit" name="status" value="Completed"
                                                class="btn btn-success w-100">
                                                <i class="fa-regular fa-floppy-disk me-1"></i>
                                                {{ __('common.confirm') }}
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- SERIAL NUMBER MODAL --}}
    <div class="modal fade" id="serialModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static"
        data-bs-keyboard="false">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                {{-- HEADER --}}
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fa fa-barcode me-2"></i>
                        {{ __('common.select_serial_numbers') }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                {{-- BODY --}}
                <div class="modal-body">
                    {{-- Product information --}}
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="fw-bold">{{ __('common.product') }}</label>
                            <input type="text" id="serialProductName" class="form-control" readonly>
                        </div>
                        <div class="col-md-3">
                            <label class="fw-bold">{{ __('common.required_qty') }}</label>
                            <input type="text" id="serialRequiredQty" class="form-control text-end" readonly>
                        </div>
                        <div class="col-md-3">
                            <label class="fw-bold">{{ __('common.selected') }}</label>
                            <input type="text" id="serialSelectedQty" class="form-control text-end" readonly>
                        </div>
                    </div>
                    {{-- Search --}}
                    <div class="mb-3">
                        <input type="text" id="serialSearch" class="form-control"
                            placeholder="{{ __('common.search_serial_number') }}">
                    </div>
                    {{-- Select all --}}
                    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-2">
                        <div>
                            <label class="form-check-label">
                                <input type="checkbox" id="selectAllSerial" class="form-check-input me-1">
                                {{ __('common.select_all') }}
                            </label>
                        </div>
                        <div>
                            <span id="serialAvailableText" class="badge bg-secondary">
                                0 {{ __('common.available') }}
                            </span>
                        </div>
                    </div>
                    {{-- Serial list --}}
                    <div id="serialList" class="border rounded p-2" style="max-height: 350px; overflow-y: auto;">
                        <div class="text-center text-muted py-4">
                            {{ __('common.select_product_first') }}
                        </div>
                    </div>

                    <div id="serialModalError" class="alert alert-danger mt-3 d-none">
                    </div>
                </div>
                {{-- FOOTER --}}
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fa-solid fa-xmark me-1"></i> {{ __('common.close') }}
                    </button>
                    <button type="button" class="btn btn-primary" id="saveSerialSelection">
                        <i class="fa fa-check me-1"></i>
                        {{ __('common.add_selected') }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script type="text/template" id="salesRowTemplate">
        <tr>
            <td class="sl text-center">1</td>

            <td>
                <select name="product_id[]" class="form-select product select2" required>
                    <option value="">{{ __('common.select_product') }}</option>

                    @foreach($products as $product)
                        <option value="{{ $product->id }}"
                            data-stock="{{ $product->current_stock }}"
                            data-price="{{ $product->sale_price }}"
                            data-code="{{ $product->product_code }}"
                            data-unit="{{ $product->unit }}"
                            data-description="{{ $product->description }}">
                            {{ $product->sku }}-{{ $product->name }} (Stock:{{ format_number($product->current_stock) }})
                        </option>
                    @endforeach
                </select>
            </td>

            <td>
                <input type="text" name="description[]" class="form-control description"
                    readonly placeholder="{{ __('common.product_description') }}">
            </td>

            <td class="text-center">
                <button type="button" class="btn btn-info btn-sm serialBtn" disabled>
                    <i class="fa fa-barcode me-1"></i> Serial
                </button>

                <input type="hidden" name="serial_json[]" class="serial_json" value="[]">

                <div class="serialCountText mt-1">
                    <small class="text-muted">{{ __('common.no_serial') }}</small>
                </div>
            </td>

            <td>
                <input type="text" class="form-control stock text-end" readonly>
            </td>

            <td>
                <input type="text" inputmode="decimal" min="1" name="qty[]"
                    class="form-control qty text-end sales-number" value="1">
            </td>

            <td>
                <input type="text" inputmode="decimal" step="0.01" min="0"
                    name="po_value[]" class="form-control po_value text-end sales-number" value="0">
            </td>

            <td>
                <input type="text" inputmode="decimal" step="0.01" min="0" max="100"
                    name="vat_percent[]" class="form-control vat_percent text-end sales-number" value="0">
            </td>

            <td>
                <input type="text" class="form-control base_price text-end" value="0.00" readonly>
            </td>

            <td>
                <input type="text" class="form-control vat_amount text-end" value="0.00" readonly>
            </td>

            <td>
                <input type="text" class="form-control unit_price text-end" value="0.00" readonly>
            </td>

            <td>
                <input type="text" class="form-control total text-end" value="0.00" readonly>
            </td>

            <td>
                <input type="text" name="details[]" class="form-control details"
                    placeholder="{{ __('common.remarks') }}">
            </td>

            <td class="text-center">
                <button type="button" class="btn btn-danger remove">
                    <i class="fa fa-trash"></i>
                </button>
            </td>
        </tr>
    </script>
@endsection

@push('scripts')
    @include('BackEnd.Script.addscript')
@endpush
