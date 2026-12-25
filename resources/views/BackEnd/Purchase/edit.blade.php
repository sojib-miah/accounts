@extends('BackEnd.Layouts.layout')

@section('title', __('common.edit_purchase'))

@section('content')
    <div class="mt-3">
        <div class="p-5">
            <form action="{{ route('purchase.update', $purchase->id) }}" method="POST">
                @csrf
                @method('PUT')
                @include('BackEnd.Purchase.partials.edit-form')
                <div class="card shadow-sm mt-3">
                    <div class="card-header d-flex flex-wrap gap-2 justify-content-between align-items-center">
                        <h5 class="mb-0">
                            {{ __('common.purchase_items') }}
                        </h5>
                        <button type="button" class="btn btn-primary btn-sm" id="addRow">
                            <i class="fa fa-plus me-2"></i>
                            {{ __('product.add_product') }}
                        </button>
                    </div>
                    <div class="card-body">
                        @include('BackEnd.Purchase.partials.edit-items')
                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col-md-8">
                        <label class="form-label">
                            {{ __('common.remarks') }}
                        </label>
                        <textarea name="remarks" rows="5" class="form-control"
                            placeholder="{{ __('common.write_remarks_if_necessary') }}">{{ old('remarks', $purchase->remarks) }}</textarea>
                    </div>
                    <div class="col-md-4">
                        <table class="table border">
                            <tr>
                                <th>{{ __('common.total_qty') }}</th>
                                <td>
                                    <input type="text" id="totalQty" name="total_qty" class="form-control text-end"
                                        value="{{ old('total_qty', $purchase->total_qty) }}" readonly>
                                </td>
                            </tr>
                            <tr>
                                <th>{{ __('common.sub_total') }}</th>
                                <td>
                                    <input type="text" id="subTotal" name="sub_total" class="form-control text-end"
                                        value="{{ old('sub_total', format_number($purchase->sub_total, 2, '.', '')) }}"
                                        readonly>
                                </td>
                            </tr>
                            <tr>
                                <th>{{ __('common.discount') }}</th>
                                <td>
                                    <input type="number" step="1" id="discount" name="discount"
                                        class="form-control text-end" value="{{ old('discount', $purchase->discount) }}">
                                </td>
                            </tr>
                            <tr>
                                <th>{{ __('common.vat') }}</th>
                                <td>
                                    <input type="number" step="1" id="vat" name="vat"
                                        class="form-control text-end" value="{{ old('vat', $purchase->vat) }}">
                                </td>
                            </tr>
                            <tr>
                                <th>{{ __('common.grand_total') }}</th>
                                <td>
                                    <input type="text" id="grandTotal" class="form-control text-end"
                                        value="{{ old('total_amount', format_number($purchase->total_amount, 2, '.', '')) }}"
                                        readonly>
                                </td>
                            </tr>
                            <tr class="d-none">
                                <th>{{ __('common.paid_amount') }}</th>
                                <td>
                                    <input type="number" step="1" id="paidAmount" name="paid_amount"
                                        class="form-control text-end"
                                        value="{{ old('paid_amount', $purchase->paid_amount) }}">
                                </td>
                            </tr>
                            <tr>
                                <th>{{ __('common.due_amount') }}</th>
                                <td>
                                    <input type="text" id="dueAmount" class="form-control text-end"
                                        value="{{ old('due_amount', format_number($purchase->due_amount, 2, '.', '')) }}"
                                        readonly>
                                </td>
                            </tr>
                        </table>

                        <div class="d-flex flex-wrap gap-3 mt-3">
                            <a href="{{ route('purchase.index') }}" class="btn btn-secondary w-100">
                                <i class="fa-solid fa-arrow-left me-2"></i>
                                {{ __('common.back') }}
                            </a>
                            <button type="submit" class="btn btn-success w-100">
                                <i class="fa fa-save me-2"></i>
                                {{ __('common.update_purchase') }}
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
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
    @include('BackEnd.Purchase.partials.edit-script')
@endpush
