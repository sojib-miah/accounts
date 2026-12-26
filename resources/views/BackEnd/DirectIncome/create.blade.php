@extends('BackEnd.Layouts.layout')

@section('title', __('common.create_direct_sales'))

@section('content')
    <div class="p-5">
        <div class="mt-3">
            <form action="{{ route('direct.income.store') }}" method="POST" id="receiptForm">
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
                                            <img src="{{ optional(setting())->logo ? asset('uploads/settings/' . setting()->logo) : asset('default-favicon.ico') }}"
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
                                            <div class="mb-2">
                                                <label class="form-label">{{ __('common.customer_name') }}</label>
                                                <input type="text" class="form-control" name="customer_name"
                                                    placeholder="{{ __('common.customer_name_placeholder') }}"
                                                    value="{{ old('customer_name') }}">
                                            </div>

                                            <div>
                                                <label class="form-label">
                                                    {{ __('common.customer_name') }}
                                                </label>
                                                <select name="customer_company_id" id="customer_company_id"
                                                    class="form-select select2">
                                                    <option value="">{{ __('common.select_customer') }}</option>
                                                    @foreach ($customerCompanies as $company)
                                                        <option value="{{ $company->id }}" @selected(old('customer_company_id') == $company->id)>
                                                            {{ $company->name }}</option>
                                                    @endforeach
                                                </select>
                                                <div class="mt-3">
                                                    <p class="mb-1"><b>{{ __('common.name_space_colon') }}</b> <span
                                                            id="customer_company_name"></span>
                                                    </p>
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
                                        </div>
                                        <!-- customer  -->
                                        <div class="col-md-3">
                                            <div class="mb-2">
                                                <label class="form-label">{{ __('common.customer_phone') }}</label>
                                                <input type="text" class="form-control" name="customer_phone"
                                                    placeholder="{{ __('common.customer_phone_placeholder') }}"
                                                    value="{{ old('customer_phone') }}">
                                            </div>

                                            <div>
                                                <label class="form-label">
                                                    {{ __('common.contact_name') }}
                                                </label>
                                                <select name="party_id" id="party_id" class="form-select select2">
                                                    <option value="">{{ __('common.select_customer') }}</option>
                                                </select>
                                                <div class="mt-3">
                                                    <p class="mb-1"><b>{{ __('common.name_space_colon') }}</b> <span
                                                            id="party_name"></span></p>
                                                    <p class="mb-1"><b>{{ __('common.designation_space_colon') }}</b>
                                                        <span id="party_designation"></span>
                                                    </p>
                                                    <p class="mb-1"><b>{{ __('common.mobile_space_colon') }}</b> <span
                                                            id="party_phone"></span></p>
                                                    <p class="mb-1"><b>{{ __('common.email_space_colon') }}</b> <span
                                                            id="party_email"></span></p>
                                                    <p class="mb-1"><b>{{ __('common.address_space_colon') }}</b> <span
                                                            id="party_address"></span>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{-- Income Item List --}}
                            <div class="card mt-3">
                                <div class="card-header d-flex flex-wrap gap-2 justify-content-between align-items-center">
                                    <h4 class="mb-0"><i class="fa-solid fa-tag me-2"></i>
                                        {{ __('common.direct_income_items') }}</h4>
                                    <button type="button" class="btn btn-primary btn-sm" id="addRow">
                                        <i class="fa fa-plus"></i>
                                        {{ __('product.add_product') }}
                                    </button>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered align-middle">
                                            <thead>
                                                <tr>
                                                    <th width="60" class="text-center">
                                                        {{ __('common.sn') }}
                                                    </th>
                                                    <th>
                                                        {{ __('common.details') }}
                                                    </th>
                                                    <th width="140" class="text-center">
                                                        {{ __('common.qty') }}
                                                    </th>
                                                    <th width="180" class="text-center">
                                                        {{ __('common.unit_price') }}
                                                    </th>
                                                    <th width="180" class="text-center">
                                                        {{ __('common.total_price') }}
                                                    </th>
                                                    <th width="70" class="text-center">
                                                        {{ __('common.action') }}
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody id="productBody">
                                                {{-- Rows will be added here --}}
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <th colspan="2" class="text-end">
                                                        {{ __('common.total') }}
                                                    </th>
                                                    <th>
                                                        <input type="text" id="totalQty"
                                                            class="form-control text-end" value="0" readonly>
                                                    </th>
                                                    <th></th>
                                                    <th>
                                                        <input type="text" id="subTotal"
                                                            class="form-control text-end" value="0.00" readonly>
                                                    </th>
                                                    <th></th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            {{-- Total --}}
                            <div class="row mt-4">
                                <div class="col-md-8">
                                    <label>{{ __('common.remarks') }}</label>
                                    <textarea name="remarks" rows="5" class="form-control" placeholder="{{ __('common.enter_item_remarks') }}">{{ old('remarks') }}</textarea>
                                </div>
                                <div class="col-md-4">
                                    <table class="table table-bordered border">
                                        <tr>
                                            <th>{{ __('common.discount') }}</th>
                                            <td><input type="number" name="discount" id="discount"
                                                    class="form-control text-end" min="0" step="0.01"
                                                    value="{{ old('discount', 0) }}"></td>
                                        </tr>
                                        <tr>
                                            <th>{{ __('common.vat_percent') }}</th>
                                            <td><input type="number" name="vat" id="vat"
                                                    class="form-control text-end" min="0" step="0.01"
                                                    value="{{ old('vat', 0) }}"></td>
                                        </tr>
                                        <tr>
                                            <th>{{ __('common.vat_amount') }}</th>
                                            <td><input type="text" id="vatAmount" class="form-control text-end"
                                                    value="0.00" readonly></td>
                                        </tr>
                                        <tr>
                                            <th>{{ __('common.total_amount') }}</th>
                                            <td><input type="text" id="totalAmount"
                                                    class="form-control text-end fw-bold" value="0.00" readonly></td>
                                        </tr>
                                        <tr>
                                            <th>{{ __('common.paid_amount_cash') }}</th>
                                            <td><input type="number" name="paid_amount" id="paid_amount"
                                                    class="form-control text-end" min="0" step="0.01"
                                                    value="{{ old('paid_amount', 0) }}"></td>
                                        </tr>
                                        <tr>
                                            <th>{{ __('common.due_amount') }}</th>
                                            <td><input type="text" id="dueAmount"
                                                    class="form-control text-end fw-bold" value="0.00" readonly></td>
                                        </tr>
                                    </table>

                                    <div class="row g-2 mt-2">
                                        {{-- Back Button --}}
                                        <div class="col-12 col-md-4">
                                            <a href="{{ route('direct.income.index') }}" class="btn btn-secondary w-100">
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

                                        {{-- Confirm --}}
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

    <script type="text/template" id="rowTemplate">
        <tr class="product-row">
            <td class="sl text-center">
                1
            </td>
            <td>
                <textarea
                    name="details[]"
                    class="form-control details"
                    rows="1"
                    placeholder="{{ __('common.write_item_details') }}"
                    required></textarea>

            </td>
            <td>
                <input
                    type="number"
                    name="qty[]"
                    class="form-control qty text-end"
                    min="1"
                    step="1"
                    value="1"
                    required>
            </td>
            <td>
                <input
                    type="number"
                    name="rate[]"
                    class="form-control rate text-end"
                    min="0"
                    step="1"
                    value="0"
                    required>
            </td>
            <td>
                <input
                    type="text"
                    class="form-control total text-end"
                    value="0.00"
                    readonly>
            </td>
            <td class="text-center">
                <button
                    type="button"
                    class="btn btn-danger btn-sm removeRow"
                    title="{{ __('common.delete') }}">
                    <i class="fa fa-trash"></i>
                </button>
            </td>
        </tr>
    </script>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            function reindexRows() {
                $('#productBody tr.product-row').each(function(index) {
                    $(this).find('.sl').text(index + 1);
                });
            }

            function calculateRow(row) {
                let qty = parseFloat(row.find('.qty').val()) || 0;
                let rate = parseFloat(row.find('.rate').val()) || 0;
                let amount = qty * rate;
                row.find('.total').val(amount.toFixed(2));
            }

            function calculateTotals() {
                let totalQty = 0;
                let subTotal = 0;
                $('#productBody tr.product-row').each(function() {
                    let row = $(this);
                    let qty = parseFloat(row.find('.qty').val()) || 0;
                    let rate = parseFloat(row.find('.rate').val()) || 0;
                    let amount = qty * rate;
                    totalQty += qty;
                    subTotal += amount;
                    row.find('.total').val(amount.toFixed(2));
                });
                $('#totalQty').val(totalQty.toFixed(2));
                $('#subTotal').val(subTotal.toFixed(2));
                calculateGrandTotal();
            }

            function calculateGrandTotal() {
                let subTotal = parseFloat($('#subTotal').val()) || 0;
                let discount = parseFloat($('#discount').val()) || 0;
                let vatPercent = parseFloat($('#vat').val()) || 0;
                if (discount > subTotal) {
                    discount = subTotal;
                    $('#discount').val(discount.toFixed(2));
                }
                let afterDiscount = subTotal - discount;
                let vatAmount =
                    (afterDiscount * vatPercent) / 100;
                let grandTotal =
                    afterDiscount + vatAmount;
                $('#vatAmount').val(vatAmount.toFixed(2));
                $('#totalAmount').val(grandTotal.toFixed(2));
                calculateDue();
            }

            function calculateDue() {
                let totalAmount =
                    parseFloat($('#totalAmount').val()) || 0;
                let paidAmount =
                    parseFloat($('#paid_amount').val()) || 0;
                if (paidAmount > totalAmount) {
                    paidAmount = totalAmount;
                    $('#paid_amount').val(
                        paidAmount.toFixed(2)
                    );
                }
                let dueAmount =
                    totalAmount - paidAmount;
                $('#dueAmount').val(
                    dueAmount.toFixed(2)
                );
            }
            $('#addRow').on('click', function() {

                // Remove empty message if exists
                $('#productBody .empty-row').remove();

                let template =
                    $('#rowTemplate').html();

                $('#productBody').append(template);

                reindexRows();

                calculateTotals();

                // Focus newly added details field
                $('#productBody tr.product-row:last')
                    .find('.details')
                    .focus();
            });
            $(document).on(
                'click',
                '.removeRow',
                function() {
                    let row =
                        $(this).closest('tr.product-row');
                    Swal.fire({
                        title: @json(__('messages.remove_item')),
                        text: @json(__('messages.are_you_sure_remove_item')),
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: @json(__('messages.yes_remove')),
                        cancelButtonText: @json(__('messages.cancel_button'))
                    }).then(function(result) {
                        if (result.isConfirmed) {
                            row.remove();
                            reindexRows();
                            calculateTotals();
                            if (
                                $('#productBody tr.product-row').length === 0
                            ) {
                                let template =
                                    $('#rowTemplate').html();
                                $('#productBody').html(template);
                                reindexRows();
                                calculateTotals();
                                $('#productBody tr.product-row:first')
                                    .find('.details')
                                    .focus();
                            }
                        }
                    });
                }
            );
            $(document).on(
                'input',
                '.qty, .rate',
                function() {
                    let row =
                        $(this).closest('tr.product-row');
                    calculateRow(row);
                    calculateTotals();
                }
            );
            $(document).on(
                'input',
                '#discount, #vat',
                function() {
                    calculateGrandTotal();
                }
            );
            $(document).on(
                'input',
                '#paid_amount',
                function() {
                    calculateDue();
                }
            );
            const oldDetails = @json(old('details', []));
            const oldQuantities = @json(old('qty', []));
            const oldRates = @json(old('rate', []));
            if (oldDetails.length > 0) {
                const template = $('#rowTemplate').html();
                $('#productBody').empty();
                oldDetails.forEach(function(details, index) {
                    const row = $(template);
                    row.find('.details').val(details);
                    row.find('.qty').val(oldQuantities[index] ?? 1);
                    row.find('.rate').val(oldRates[index] ?? 0);
                    $('#productBody').append(row);
                });
            } else if ($('#productBody tr.product-row').length === 0) {
                const template = $('#rowTemplate').html();
                $('#productBody').html(template);
            }
            reindexRows();
            calculateTotals();
            $('#productBody tr.product-row:first')
                .find('.details')
                .focus();
        });

        $('#company_id').on('change', function(event, restore) {
            let company = $(this).val();
            if (company === '') {
                $('#branch_id')
                    .html('<option value="">{{ __('common.select_branch') }}</option>');
                $('#name').text('');
                return;
            }
            $.get(
                '/admin/ajax/company/' + company + '/branches',
                function(res) {
                    $('#name')
                        .text(res.company.name ?? '');
                    let html = '<option value="">{{ __('common.select_branch') }}</option>';
                    $.each(
                        res.branches,
                        function(i, item) {
                            html += '<option value="' + item.id + '">' + item.name + '</option>';
                        }
                    );
                    $('#branch_id').html(html);
                    if (restore?.oldBranchId) {
                        $('#branch_id').val(String(restore.oldBranchId));
                    }
                    $('#branch_id').trigger('change');
                }
            );
        });
        $('#branch_id').change(function() {
            let id = $(this).val();
            if (id === '') {
                $('#company_name').text('');
                $('#branch_name').text('');
                $('#branch_phone').text('');
                $('#branch_email').text('');
                $('#branch_address').text('');
                return;
            }
            $.get('/admin/ajax/branch/' + id,
                function(res) {
                    $('#company_name').text(res.data.company_name ?? '');
                    $('#branch_name').text(res.data.name);
                    $('#branch_phone').text(res.data.phone);
                    $('#branch_email').text(res.data.email);
                    $('#branch_address').text(res.data.address);
                    $('#salesBody tr').each(function() {
                        let row = $(this);
                        let productId = row.find('.product').val();
                        if (productId) {
                            loadSerialCount(row, productId);
                        }
                    });
                }
            );
        });
        $('#customer_company_id').on('change', function(event, restore) {

            let companyId = $(this).val();

            $('#party_id')
                .html('<option value="">{{ __('common.select_customer') }}</option>')
                .val('')
                .trigger('change');

            $('#customer_company_name').text('');
            $('#customer_company_phone').text('');
            $('#customer_company_email').text('');
            $('#customer_company_address').text('');

            if (companyId === '') {
                return;
            }

            $.get(
                '/admin/ajax/customer-company/' + companyId,
                function(res) {

                    if (res.success) {

                        $('#customer_company_name')
                            .text(res.data.name ?? '');

                        $('#customer_company_phone')
                            .text(res.data.phone ?? '');

                        $('#customer_company_email')
                            .text(res.data.email ?? '');

                        $('#customer_company_address')
                            .text(res.data.address ?? '');
                    }
                }
            );

            $.get(
                '/admin/ajax/customer-company/' + companyId + '/parties',
                function(res) {

                    if (!res.success) {

                        Swal.fire({
                            icon: 'error',
                            title: @json(__('messages.error')),
                            text: res.message ?? @json(__('messages.unable_to_load_customers'))
                        });

                        return;
                    }

                    let html =
                        '<option value="">{{ __('common.select_customer') }}</option>';

                    if (res.parties.length === 0) {

                        html =
                            '<option value="">{{ __('common.no_customer_found') }}</option>';

                    } else {

                        $.each(res.parties, function(i, party) {

                            html += `
                        <option value="${party.id}">
                            ${party.name}
                            ${party.party_id
                                ? ' (' + party.party_id + ')'
                                : ''}
                        </option>
                    `;
                        });
                    }

                    $('#party_id').html(html);
                    if (restore?.oldPartyId) {
                        $('#party_id').val(String(restore.oldPartyId));
                    }
                    $('#party_id').trigger('change');

                }
            ).fail(function(xhr) {

                console.log(xhr);

                Swal.fire({
                    icon: 'error',
                    title: @json(__('messages.error')),
                    text: @json(__('messages.unable_to_load_customers'))
                });

            });

        });
        $('#party_id').change(function() {
            let id = $(this).val();
            if (id === '') {
                $('#party_id_text').text('');
                $('#party_name').text('');
                $('#party_phone').text('');
                $('#party_address').text('');
                $('#party_email').text('');
                $('#party_designation').text('');
                return;
            }
            $.get('/admin/ajax/party/' + id,
                function(res) {
                    $('#party_id_text').text(res.data.id);
                    $('#party_name').text(res.data.name);
                    $('#party_email').text(res.data.email);
                    $('#party_designation').text(res.data.designation);
                    $('#party_phone').text(res.data.phone);
                    $('#party_address').text(res.data.address);
                }
            );
        });
        const oldBranchId = @json(old('branch_id'));
        const oldCustomerCompanyId = @json(old('customer_company_id'));
        const oldPartyId = @json(old('party_id'));
        if ($('#company_id').val()) {
            $('#company_id').trigger('change', [{
                oldBranchId: oldBranchId
            }]);
        }
        if (oldCustomerCompanyId) {
            $('#customer_company_id').trigger('change', [{
                oldPartyId: oldPartyId
            }]);
        }
    </script>
@endpush
