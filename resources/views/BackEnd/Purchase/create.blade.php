@extends('BackEnd.Layouts.layout')

@section('title', __('common.add_purchase'))

@section('content')
    <div class="p-5 mt-3">
        <form action="{{ route('purchase.store') }}" method="POST">
            @csrf
            @include('BackEnd.Purchase.partials.form')
            <div class="card mt-3">
                <div class="card-header d-flex flex-wrap gap-2 justify-content-between">
                    <h5 class="mb-0"><i class="fa-solid fa-tag me-2"></i> {{ __('common.purchase_items') }}</h5>
                    <button type="button" class="btn btn-primary btn-sm" id="addRow">
                        <i class="fa fa-plus me-2"></i>
                        {{ __('product.add_product') }}
                    </button>
                </div>
                <div class="card-body">
                    @include('BackEnd.Purchase.partials.items')
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-md-8">
                    <label class="form-label">
                        {{ __('common.remarks') }}
                    </label>
                    <textarea name="remarks" rows="5" class="form-control"
                        placeholder="{{ __('common.write_remarks_if_necessary') }}">{{ old('remarks') }}</textarea>
                </div>
                <div class="col-md-4">
                    <table class="table border">
                        <tr>
                            <th>{{ __('common.total_qty') }}</th>
                            <td>
                                <input type="text" id="totalQty" name="total_qty" class="form-control text-end" readonly
                                    value="{{ old('total_qty', 0) }}">
                            </td>
                        </tr>
                        <tr>
                            <th>{{ __('common.sub_total') }}</th>
                            <td>
                                <input type="text" id="subTotal" name="sub_total" class="form-control text-end" readonly
                                    value="{{ old('sub_total', 0) }}">
                            </td>
                        </tr>
                        <tr>
                            <th>{{ __('common.discount') }}</th>
                            <td>
                                <input type="number" step="1" id="discount" name="discount"
                                    value="{{ old('discount', 0) }}" class="form-control text-end">
                            </td>
                        </tr>
                        <tr>
                            <th>{{ __('common.vat') }} (%)</th>
                            <td>
                                <input type="number" step="1" id="vat" name="vat"
                                    value="{{ old('vat', 0) }}" class="form-control text-end">
                            </td>
                        </tr>
                        <tr>
                            <th>{{ __('common.grand_total') }}</th>
                            <td>
                                <input type="text" id="grandTotal" class="form-control text-end" readonly
                                    value="{{ old('total_amount', 0) }}">
                            </td>
                        </tr>
                        <tr class="d-none">
                            <th>{{ __('common.paid_amount') }}</th>
                            <td>
                                <input type="number" step="1" id="paidAmount" name="paid_amount"
                                    value="{{ old('paid_amount', 0) }}" class="form-control text-end">
                            </td>
                        </tr>
                        <tr>
                            <th>{{ __('common.due_amount') }}</th>
                            <td>
                                <input type="text" id="dueAmount" class="form-control text-end" readonly
                                    value="{{ old('due_amount', 0) }}">
                            </td>
                        </tr>
                    </table>

                    <div class="row g-2 mt-3">
                        <div class="col-12 col-md-6">
                            <a href="{{ route('purchase.index') }}" class="btn btn-secondary w-100">
                                <i class="fa-solid fa-arrow-left me-2"></i>
                                {{ __('common.back') }}
                            </a>
                        </div>

                        <div class="col-12 col-md-6">
                            <button type="submit" class="btn btn-success w-100">
                                <i class="fa fa-save me-2"></i>
                                {{ __('common.save_purchase') }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Serial Modal -->
    <div class="modal fade" id="serialModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">
                        <i class="fa fa-barcode me-2"></i>
                        {{ __('common.serial_imei_number') }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal">
                    </button>
                </div>
                <div class="modal-body">
                    <!-- Product Name -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            {{ __('common.product') }}
                        </label>
                        <input type="text" id="serialProductName" class="form-control" readonly>
                    </div>
                    <!-- Serial Input -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            {{ __('common.serial_number') }}
                        </label>
                        <div class="input-group">
                            <input type="text" id="serialInput" class="form-control"
                                placeholder="{{ __('common.enter_serial_number') }}" autocomplete="off">
                            <button type="button" class="btn btn-primary" id="addSerial">
                                <i class="fa fa-plus"></i>
                                {{ __('common.add') }}
                            </button>
                        </div>
                    </div>
                    <!-- Status -->
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <div class="alert alert-primary py-2 mb-0">
                                <strong>{{ __('common.total_serial') }} :</strong>
                                <span id="serialCount">
                                    0
                                </span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="alert alert-success py-2 mb-0">
                                <strong>{{ __('common.total_qty') }} :</strong>
                                <span id="requiredQty">
                                    0
                                </span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="alert alert-warning py-2 mb-0 text-center">
                                <span id="serialStatus">
                                    {{ __('common.waiting') }}
                                </span>
                            </div>
                        </div>
                    </div>
                    <!-- Serial List -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th width="70">
                                        SL
                                    </th>
                                    <th>
                                        {{ __('common.serial_imei_number') }}
                                    </th>
                                    <th width="80" class="text-center">
                                        {{ __('common.action') }}
                                    </th>
                                </tr>
                            </thead>
                            <tbody id="serialList">
                                <tr>
                                    <td colspan="3" class="text-center text-muted">
                                        {{ __('common.no_serial_added') }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">
                        <small class="text-danger">
                            <b>{{ __('common.note') }} :</b>
                            {{ __('common.add_serial_instruction') }}
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fa fa-times me-1"></i>
                        {{ __('common.close') }}
                    </button>
                    <button type="button" id="saveSerial" class="btn btn-success">
                        <i class="fa fa-save me-1"></i>
                        {{ __('common.save') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    @include('BackEnd.Purchase.partials.script')
@endpush
