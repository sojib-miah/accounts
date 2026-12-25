@extends('BackEnd.Layouts.layout')

@section('title', __('common.modify_income_receipt'))

@section('content')
    <div class="py-4">
        <div class="mx-5">
            <form action="{{ route('challan.update', $receipt->id) }}" method="POST" id="receiptForm">
                @csrf
                @method('PUT')
                <input type="hidden" name="type" value="{{ $receipt->type }}">
                <input type="hidden" name="company_id" value="{{ $receipt->company_id }}">
                <input type="hidden" name="items" id="items_json">
                <div class="row">
                    <!-- LEFT -->
                    <div class="col-lg-9">
                        <div class="card shadow-sm">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <img src="{{ optional(setting())->logo ? asset('uploads/settings/' . setting()->logo) : asset('default-favicon.ico') }}"
                                            height="55">
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="d-flex flex-wrap justify-content-center align-items-center gap-2">
                                                <div class="col-4 text-end">
                                                    <b>{{ __('common.challan_no_space_colon') }}</b>
                                                </div>
                                                <div class="col-8">
                                                    <input type="text" class="form-control" readonly
                                                        value="{{ document_number($receipt->receipt_no, 'RC-') }}">
                                                </div>
                                            </div>
                                            <div class="d-flex flex-wrap justify-content-center align-items-center gap-2">
                                                <div class="col-4 text-end mt-2">
                                                    <b>{{ __('common.date_space_colon') }}</b>
                                                </div>
                                                <div class="col-8 mt-2">
                                                    <input type="date" name="receipt_date" class="form-control"
                                                        value="{{ old('receipt_date', $receipt->receipt_date) }}">
                                                </div>
                                            </div>
                                            <div class="d-flex flex-wrap justify-content-center align-items-center gap-2">
                                                <div class="col-4 text-end mt-2">
                                                    <b>{{ __('common.by_colon') }}</b>
                                                </div>
                                                <div class="col-8 mt-2">
                                                    <input type="text" class="form-control" readonly
                                                        value="{{ $receipt->creator->name ?? auth()->user()->name }}">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    {{-- company --}}
                                    <div class="col-md-4">
                                        <label class="form-label">
                                            {{ __('common.company_name') }} <span class="text-danger">*</span>
                                        </label>
                                        <select name="company_id" id="company_id" class="form-select select2" required>
                                            <option value="">{{ __('common.select_company') }}</option>

                                            @foreach ($companies as $company)
                                                <option value="{{ $company->id }}"
                                                    {{ $receipt->company_id == $company->id ? 'selected' : '' }}>
                                                    {{ $company->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="mt-3">
                                            <p><b>{{ __('common.company_name_space_colon') }}</b> <span
                                                    id="name">{{ $receipt->company->name ?? '' }}</span></p>
                                        </div>
                                    </div>
                                    <!-- Branch -->
                                    <div class="col-md-4">
                                        <label class="form-label">
                                            {{ __('common.branch_name') }}
                                            <span class="text-danger">*</span>
                                        </label>
                                        <select name="branch_id" id="branch_id" class="form-select select2" required>
                                            @foreach ($branches as $branch)
                                                <option value="{{ $branch->id }}"
                                                    {{ $receipt->branch_id == $branch->id ? 'selected' : '' }}>
                                                    {{ $branch->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="mt-3">
                                            <p class="mb-1"><b>{{ __('common.company_name_space_colon') }}</b>
                                                <span id="company_name">
                                                    {{ $receipt->branch->company->name ?? '' }}
                                                </span>
                                            </p>
                                            <p class="mb-1">
                                                <b>{{ __('common.branch_name_space_colon') }}</b>
                                                <span id="branch_name">
                                                    {{ $receipt->branch->name ?? '' }}
                                                </span>
                                            </p>
                                            <p class="mb-1">
                                                <b>{{ __('common.mobile_space_colon') }}</b>
                                                <span id="branch_phone">
                                                    {{ $receipt->branch->phone_one ?? '' }}
                                                </span>
                                            </p>
                                            <p class="mb-1">
                                                <b>{{ __('common.email_space_colon') }}</b>
                                                <span id="branch_email">
                                                    {{ $receipt->branch->email ?? '' }}
                                                </span>
                                            </p>
                                            <p class="mb-1">
                                                <b>{{ __('common.address_space_colon') }}</b>
                                                <span id="branch_address">
                                                    {{ $receipt->branch->address ?? '' }}
                                                </span>
                                            </p>
                                        </div>
                                    </div>
                                    <!-- Party -->
                                    <div class="col-md-4">
                                        <label class="form-label">
                                            {{ __('common.customer_name') }}
                                            <span class="text-danger">*</span>
                                        </label>
                                        <select name="party_id" id="party_id" class="form-select select2" required>
                                            @foreach ($parties as $party)
                                                <option value="{{ $party->id }}"
                                                    {{ $receipt->party_id == $party->id ? 'selected' : '' }}>
                                                    {{ $party->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="mt-3">
                                            <p class="mb-1">
                                                <b>{{ __('common.name_space_colon') }}</b>
                                                <span id="party_name">
                                                    {{ $receipt->party->name ?? '' }}
                                                </span>
                                            </p>
                                            <p class="mb-1">
                                                <b>{{ __('common.designation_space_colon') }}</b>
                                                <span id="party_designation">
                                                    {{ $receipt->party->designation ?? '' }}
                                                </span>
                                            </p>
                                            <p class="mb-1"><b>{{ __('common.email_space_colon') }}</b> <span
                                                    id="party_email">{{ $receipt->party->email ?? '' }}</span></p>
                                            <p class="mb-1">
                                                <b>{{ __('common.mobile_space_colon') }}</b>
                                                <span id="party_phone">
                                                    {{ $receipt->party->phone ?? '' }}
                                                </span>
                                            </p>
                                            <p class="mb-1">
                                                <b>{{ __('common.address_space_colon') }}</b>
                                                <span id="party_address">
                                                    {{ $receipt->party->address ?? '' }}
                                                </span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- ========================================= --}}
                        {{-- Income Item List --}}
                        {{-- ========================================= --}}
                        <div class="card shadow-sm mt-3">
                            <div class="card-header d-flex flex-wrap gap-2 justify-content-between align-items-center">
                                <h4 class="mb-0">
                                    {{ __('common.delivery_items') }}
                                </h4>
                                <button type="button" id="addRow" class="btn btn-primary btn-sm">
                                    <i class="fa fa-plus"></i>
                                    {{ __('common.add_row') }}
                                </button>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-bordered align-middle mb-0">
                                        <thead>
                                            <tr>
                                                <th width="40">
                                                    {{ __('common.sn') }}
                                                </th>
                                                <th width="180">
                                                    {{ __('common.category') }}
                                                </th>
                                                <th width="220">
                                                    {{ __('common.item_description') }}
                                                </th>
                                                <th width="120">
                                                    {{ __('common.qty') }}
                                                </th>
                                                <th width="120" class="d-none">
                                                    {{ __('common.unit_price') }}
                                                </th>
                                                <th width="130" class="d-none">
                                                    {{ __('common.total') }}
                                                </th>
                                                <th>
                                                    {{ __('common.remarks') }}
                                                </th>
                                                <th width="70">
                                                    {{ __('common.action') }}
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody id="expenseBody">
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        {{-- ========================================= --}}
                        {{-- Total --}}
                        {{-- ========================================= --}}
                        <div class="row mt-4 d-none">
                            <div class="col-md-8">
                            </div>
                            <div class="col-md-4">
                                <table class="table table-bordered">
                                    <tr>
                                        <th width="180">
                                            {{ __('common.total_qty') }}
                                        </th>
                                        <td>
                                            <input type="text" id="total_qty" class="form-control text-end" readonly
                                                value="0">
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>
                                            {{ __('common.sub_total') }}
                                        </th>
                                        <td>
                                            <input type="text" id="sub_total" class="form-control text-end" readonly
                                                value="0.00">
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>
                                            {{ __('common.discount') }}
                                        </th>
                                        <td>
                                            <input type="number" name="discount" id="discount"
                                                value="{{ old('discount', $receipt->discount ?? 0) }}"
                                                class="form-control text-end" min="0">
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="d-flex align-items-center gap-2">
                                            <span>{{ __('common.vat') }}</span>
                                            <i class="fa-solid fa-circle-info mt-1"
                                                title="{{ __('common.vat_count_percentage') }}"></i>
                                        </th>
                                        <td>
                                            <input type="number" name="vat" id="vat"
                                                value="{{ old('vat', $receipt->vat ?? 0) }}"
                                                class="form-control text-end" min="0">
                                        </td>
                                    </tr>
                                    <tr class="table-primary">
                                        <th>
                                            {{ __('common.grand_total') }}
                                        </th>
                                        <td>
                                            <input type="text" id="grand_total" class="form-control text-end fw-bold"
                                                readonly value="0.00">
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    {{-- ========================================= --}}
                    {{-- Right Sidebar --}}
                    {{-- ========================================= --}}
                    <div class="col-lg-3">
                        <div class="card shadow-sm">
                            <div class="card-header">
                                <strong>
                                    {{ __('common.delivery_notes') }}
                                </strong>
                            </div>
                            <div class="card-body">
                                <textarea name="remarks" rows="6" class="form-control">{{ $receipt->remarks }}</textarea>
                                <button type="submit" class="btn btn-success w-100 mt-3">
                                    <i class="fa fa-save me-2"></i>
                                    {{ __('common.update_challan') }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        let rowNo = 1;
        let categories = @json($categories);
        let receiptItems = @json($receiptItems);

        function addRow(item = null) {
            let options = '<option value="">{{ __('common.select_category') }}</option>';
            categories.forEach(function(category) {
                options += `<option value="${category.id}">${category.name}</option>`;
            });
            let html = `
                    <tr>
                    <td class="sl">${rowNo}</td>
                    <td class="custome"><select class="form-select category select2">${options}</select></td>
                    <td class="custome">
                    <select class="form-select account select2"><option value="">{{ __('common.select_expense') }}</option></select>
                    </td>
                    <td><input type="number" class="form-control qty" value="1" min="1"></td>
                    <td class="d-none"><input type="number" class="form-control rate" value="0" min="0"></td>
                    <td class="d-none"><input type="number" class="form-control total" readonly min="1"></td>
                    <td><input type="text" class="form-control details"></td>
                    <td><button type="button" class="btn btn-danger remove"><i class='fa fa-trash'></i></button></td>
                    </tr>
                    `;
            $('#expenseBody').append(html);
            calculate();
            let row = $('#expenseBody tr:last');
            row.find('.category').select2({
                width: '100%'
            });
            row.find('.account').select2({
                width: '100%'
            });
            rowNo++;
            // let lastRow = $('#expenseBody tr:last');
            // lastRow.find('.category').select2('open');
            if (item) {
                row.find('.qty').val(parseFloat(item.qty));
                row.find('.rate').val(item.rate);
                row.find('.details').val(item.details);
                row.find('.category')
                    .val(item.category_id)
                    .trigger('change', [item]);
            }
        }
        $(function() {
            if (receiptItems.length) {
                receiptItems.forEach(function(item) {
                    addRow(item);
                });
            } else {
                addRow();
            }
            $('#discount').val("{{ $receipt->discount }}");
            $('#vat').val("{{ $receipt->vat }}");
            calculate();
        });
        $('#addRow').click(function() {
            addRow();
        });

        function serial() {
            let i = 1;
            $('#expenseBody tr').each(function() {
                $(this).find('.sl').text(i);
                i++;
            });
        }
        $(document).on('change', '.category', function(e, item = null) {
            let row = $(this).closest('tr');
            let categoryId = $(this).val();
            let account = row.find('.account');
            account.empty();
            account.append('<option value="">{{ __('common.loading') }}</option>');
            if (categoryId == '') {
                account.html('<option value="">{{ __('common.select_expense') }}</option>');
                return;
            }
            $.ajax({
                url: "{{ route('ajax.account-head', ':id') }}".replace(':id', categoryId),
                type: 'GET',
                success: function(response) {
                    let option = '<option value="">{{ __('common.select_expense') }}</option>';
                    $.each(response.data, function(i, expense) {
                        option += `<option value="${expense.id}">${expense.name}</option>`;
                    });
                    account.html(option);
                    if (item) {
                        account
                            .val(item.account_head_id)
                            .trigger('change');

                    }
                },
                error: function() {
                    alert(@json(__('messages.failed_to_load_expense_head')));
                }
            });
        });

        function calculate() {
            let qtyTotal = 0;
            let subTotal = 0;
            let items = [];

            $('#expenseBody tr').each(function() {

                let row = $(this);

                let qty = parseFloat(row.find('.qty').val()) || 0;
                let rate = parseFloat(row.find('.rate').val()) || 0;

                let amount = qty * rate;

                row.find('.total').val(amount.toFixed(2));

                qtyTotal += qty;
                subTotal += amount;

                items.push({
                    category_id: row.find('.category').val(),
                    category_name: row.find('.category option:selected').text(),
                    account_head_id: row.find('.account').val(),
                    account_head_name: row.find('.account option:selected').text(),
                    qty: qty,
                    rate: rate,
                    amount: amount,
                    details: row.find('.details').val()
                });
            });

            let discount = parseFloat($('#discount').val()) || 0;
            let vatPercent = parseFloat($('#vat').val()) || 0;

            if (discount > subTotal) {
                discount = subTotal;
                $('#discount').val(discount.toFixed(2));
            }

            let afterDiscount = subTotal - discount;
            let vatAmount = (afterDiscount * vatPercent) / 100;
            let grandTotal = afterDiscount + vatAmount;

            $('#total_qty').val(qtyTotal);
            $('#sub_total').val(subTotal.toFixed(2));
            $('#grand_total').val(grandTotal.toFixed(2));
            $('#items_json').val(JSON.stringify(items));
        }
        $(document).on('keyup change', '.qty', function() {
            calculate();
        });
        $(document).on('keyup change', '.rate', function() {
            calculate();
        });
        $(document).on('keyup change', '#discount', function() {
            calculate();
        });
        $(document).on('keyup change', '#vat', function() {
            calculate();
        });
        $(document).on('keyup', '.details', function() {
            calculate();
        });
        $(document).on('change', '.account', function() {
            calculate();
        });
        $(document).on('change', '.account', function() {
            $(this)
                .closest('tr')
                .find('.qty')
                .focus();

            calculate();
        });
        $(document).on('keydown', '.qty', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                $(this)
                    .closest('tr')
                    .find('.rate')
                    .focus();
            }
        });
        $(document).on('keydown', '.rate', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                $(this)
                    .closest('tr')
                    .find('.details')
                    .focus();
            }
        });
        $(document).on('keydown', '.details', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                addRow();
            }
        });
        $('form').submit(function(e) {
            let valid = true;
            $('#expenseBody tr').each(function() {
                let row = $(this);
                row.removeClass('table-danger');
                if (
                    row.find('.category').val() == '' ||
                    row.find('.account').val() == '' ||
                    row.find('.qty').val() == '' ||
                    row.find('.rate').val() == ''
                ) {
                    valid = false;
                    row.addClass('table-danger');
                }
            });
            if (!valid) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: @json(__('messages.incomplete_data')),
                    text: @json(__('messages.please_complete_all_rows_before_saving'))
                });
            }
        });
        $(document).keydown(function(e) {
            if (e.ctrlKey && e.key === 's') {
                e.preventDefault();
                $('form').submit();
            }
        });
        $(document).on('focus', '.qty,.rate', function() {
            $(this).on('wheel.disableScroll', function(e) {
                e.preventDefault();
            });
        });
        $(document).on('blur', '.qty,.rate', function() {
            $(this).off('wheel.disableScroll');
        });
        $(document).on('click', '.remove', function(e) {
            e.preventDefault();
            // Check BEFORE showing delete confirmation
            if ($('#expenseBody tr').length <= 1) {
                Swal.fire({
                    icon: 'warning',
                    title: @json(__('messages.at_least_one_item_is_required'))
                });
                return;
            }

            let row = $(this).closest('tr');
            Swal.fire({
                title: @json(__('messages.delete_item')),
                text: @json(__('messages.this_row_will_be_removed')),
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: @json(__('messages.delete_button')),
                cancelButtonText: @json(__('messages.cancel_button'))
            }).then((result) => {
                if (result.isConfirmed) {
                    row.remove();
                    serial();
                    calculate();
                }
            });
        });

        $('#branch_id').change(function() {
            let id = $(this).val();
            if (id == '') {
                $('#company_name').text('');
                $('#branch_name').text('');
                $('#branch_phone').text('');
                $('#branch_email').text('');
                $('#branch_address').text('');
                return;
            }
            $.get('/admin/ajax/branch/' + id, function(res) {
                $('#company_name').text(res.data.company_name ?? '');
                $('#branch_name').text(res.data.name);
                $('#branch_phone').text(res.data.phone);
                $('#branch_email').text(res.data.email);
                $('#branch_address').text(res.data.address);
            });
        });

        $('#company_id').change(function() {
            let company = $(this).val();
            if (company == '') {
                $('#branch_id').html('<option value="">{{ __('common.select_branch') }}</option>');
                $('#name').text('');
                return;
            }
            $.get('/admin/ajax/company/' + company + '/branches', function(res) {
                // Company Information
                $('#name').text(res.company.name ?? '');
                // Branch List
                let html = '<option value="">{{ __('common.select_branch') }}</option>';
                $.each(res.branches, function(i, item) {
                    html += '<option value="' + item.id + '">' + item.name + '</option>';
                });
                $('#branch_id').html(html).trigger('change');
            });
        });

        $('#party_id').change(function() {
            let id = $(this).val();
            if (id == '') {
                $('#party_id_text').text('');
                $('#party_name').text('');
                $('#party_phone').text('');
                $('#party_address').text('');
                $('#party_email').text('');
                $('#party_designation').text('');
                return;
            }
            $.get('/admin/ajax/party/' + id, function(res) {
                $('#party_id_text').text(res.data.id);
                $('#party_name').text(res.data.name);
                $('#party_email').text(res.data.email);
                $('#party_designation').text(res.data.designation);
                $('#party_phone').text(res.data.phone);
                $('#party_address').text(res.data.address);
            });
        });
    </script>
@endpush
