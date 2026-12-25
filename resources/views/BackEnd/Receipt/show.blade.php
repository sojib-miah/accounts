@extends('BackEnd.Layouts.layout')

@section('title', __('common.receipt_details'))

@section('content')
    <div class="p-5">
        <div class="row mt-3">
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
                                            <b>{{ __('common.expense_id') }}:</b>
                                        </div>
                                        <div class="col-8">
                                            <input type="text" class="form-control" readonly
                                                value="{{ document_number($receipt->receipt_no, 'RC-') }}">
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
                            <!-- customer company -->
                            <div class="col-md-3">
                                <label class="form-label fw-bold">
                                    {{ __('common.party_name') }}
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
                {{-- Expense Receipt List --}}
                <div class="card shadow-sm border-0">
                    <div class="card-header" style="padding: 8px !important;">
                        <h3 class="mb-0 fw-bold">
                            <i class="fa-solid fa-tag me-2"></i> {{ __('common.' . strtolower($receipt->type)) }}
                            {{ __('common.item_list') }}
                        </h3>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th width="60" class="text-center">{{ __('common.sn') }}</th>
                                        <th>{{ __('common.category') }}</th>
                                        <th>{{ __('common.' . strtolower($receipt->type)) }}</th>
                                        <th width="90" class="text-center">{{ __('common.qty') }}</th>
                                        <th width="120" class="text-end">{{ __('common.unit_price') }}</th>
                                        <th width="120" class="text-end">{{ __('common.amount') }}</th>
                                        <th class="text-center">{{ __('common.remarks') }}</th>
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
                                            <td>{{ $item->category->name ?? '-' }}</td>
                                            <td>{{ $item->accountHead->name ?? '-' }}</td>
                                            <td class="text-center">{{ format_number($item->qty) }}</td>
                                            <td class="text-end fw-bold">{{ format_number($item->rate, 2) }}</td>
                                            <td class="text-end fw-bold">{{ format_number($item->amount, 2) }}</td>
                                            <td>{{ $item->details }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center text-muted py-4">
                                                {{ __('common.no_item_found') }}</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- Total Section --}}
                <div class="row mt-4">
                    <div class="col-md-8">
                        <div>
                            <strong class="mb-1">{{ __('common.receipt_notes') }}</strong>
                            <textarea class="form-control" rows="6" readonly>{{ $receipt->remarks }}</textarea>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <table class="table">
                                    <tr>
                                        <th width="180">{{ __('common.total_qty') }}</th>
                                        <td class="text-end">{{ format_number($totalQty) }}</td>
                                    </tr>
                                    <tr>
                                        <th>{{ __('common.sub_total') }}</th>
                                        <td class="text-end">{{ format_number($receipt->sub_total, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <th>{{ __('common.discount') }}</th>
                                        <td class="text-end text-danger">{{ format_number($receipt->discount, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <th>{{ __('common.vat') }}</th>
                                        <td class="text-end">{{ format_number($receipt->vat, 2) }}</td>
                                    </tr>
                                    <tr class="table-primary">
                                        <th>{{ __('common.grand_total') }}</th>
                                        <td class="text-end fw-bold">{{ format_number($receipt->total_amount, 2) }}</td>
                                    </tr>
                                    <tr class="table-success">
                                        <th>{{ __('common.paid_amount') }}</th>
                                        <td class="text-end fw-bold">{{ format_number($receipt->paid_amount, 2) }}</td>
                                    </tr>
                                    <tr class="table-danger">
                                        <th>{{ __('common.due_amount') }}</th>
                                        <td class="text-end fw-bold">{{ format_number($receipt->due_amount, 2) }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3">
                {{-- Receipt Status --}}
                <div class="card shadow-sm border-0 mb-3">
                    <div class="card-header">
                        <i class="fa fa-chart-bar me-2"></i>
                        <strong>{{ __('common.payment_status') }}</strong>
                    </div>
                    <div class="card-body text-center">
                        @if ($receipt->payment_status == 'Paid')
                            <i class="fa fa-check-circle fa-3x text-success mb-3"></i>
                            <h3 class="text-success fw-bold">{{ __('common.paid') }}</h3>
                        @elseif($receipt->payment_status == 'Partial')
                            <i class="fa fa-clock fa-3x text-warning mb-3"></i>
                            <h3 class="text-warning fw-bold">{{ __('common.partial') }}</h3>
                        @else
                            <i class="fa fa-exclamation-circle fa-3x text-danger mb-3"></i>
                            <h3 class="text-danger fw-bold">{{ __('common.pending') }}</h3>
                        @endif
                    </div>
                </div>
                {{-- Action Buttons --}}
                <div class="d-grid gap-2">
                    @if ($receipt->status != 'Cancelled' && $receipt->payment_status != 'Paid')
                        <button class="btn btn-primary btn-lg" data-bs-toggle="modal"
                            data-bs-target="#expensePaymentModal">
                            <i class="fa fa-money-bill-wave me-2"></i>
                            {{ __('common.bill_pay') }}
                        </button>
                    @endif
                    @if ($receipt->status != 'Cancelled' && $receipt->payment_status == 'Pending')
                        @can('expense-receipt-edit')
                            <a href="{{ route('receipt.edit', $receipt->id) }}" class="btn btn-success btn-lg text-white">
                                <i class="fa fa-edit me-2"></i>
                                {{ __('common.modify') }}
                            </a>
                        @endcan
                    @endif
                    @if ($receipt->payment_status === 'Pending' || $receipt->status === 'Cancelled' || $receipt->status === 'Draft')
                        @can('expense-receipt-delete')
                            <form action="{{ route('purchase.delete', $receipt->id) }}" method="POST">
                                @csrf
                                @method('DELETE')

                                <button class="btn btn-danger btn-lg w-100" type="submit"
                                    onclick="return confirm(@json(__('messages.delete_receipt_confirm')))">
                                    <i class="fa fa-trash me-2"></i> {{ __('common.delete') }}
                                </button>
                            </form>
                        @endcan
                    @endif
                    <a href="{{ route('receipt.print', $receipt->id) }}" target="_blank" class="btn btn-info btn-lg">
                        <i class="fa fa-print me-2"></i>
                        {{ __('common.print') }}
                    </a>
                    <a href="{{ route('receipt.pdf', ['receipt' => $receipt->id, 'design' => 'classic']) }}"
                        target="_blank" class="btn btn-dark btn-lg">
                        <i class="fa fa-file-pdf me-2"></i> {{ __('dashboard.pdf') }}
                    </a>
                    {{-- <a href="{{ route('receipt.pdf', ['receipt' => $receipt->id, 'design' => 'modern']) }}"
                        target="_blank" class="btn btn-primary">
                        {{ __('common.modern_pdf') }}
                    </a>
                    <a href="{{ route('receipt.pdf', ['receipt' => $receipt->id, 'design' => 'compact']) }}"
                        target="_blank" class="btn btn-secondary">
                        {{ __('common.compact_pdf') }}
                    </a>
                    <a href="{{ route('receipt.pdf', ['receipt' => $receipt->id, 'design' => 'voucher']) }}"
                        target="_blank" class="btn btn-warning">
                        {{ __('common.payment_voucher') }}
                    </a> --}}
                    <a href="{{ route('receipt.expense.index') }}" class="btn d-block btn-lg btn-secondary">
                        <i class="fa-solid fa-arrow-left me-2"></i>
                        {{ __('common.back') }}
                    </a>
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
        </div>
    </div>

    <!-- expense payment Modal -->
    <div class="modal fade" id="expensePaymentModal" tabindex="-1" aria-labelledby="expensePaymentModalLabel"
        aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <form action="{{ route('expense.payment.store', $receipt->id) }}" method="POST"
                    id="expensePaymentForm">
                    @csrf
                    <!-- HEADER -->
                    <div class="modal-header text-white">
                        <div>
                            <h4 class="modal-title mb-1" id="expensePaymentModalLabel">
                                <i class="fa fa-money-bill-wave me-2"></i>
                                {{ __('common.expense_payment') }}
                            </h4>
                            <small class="opacity-75">
                                {{ __('common.payment_against_receipt') }}
                                <strong>
                                    {{ document_number($receipt->receipt_no, 'RC-') }}
                                </strong>
                            </small>
                        </div>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <!-- BODY -->
                    <div class="modal-body p-4">
                        <!-- PAYMENT SUMMARY -->
                        <div class="row g-3 mb-4">
                            <!-- TOTAL -->
                            <div class="col-md-4">
                                <div class="card border-0 h-100">
                                    <div class="card-body">
                                        <small class="text-muted">
                                            {{ __('common.total_expense') }}
                                        </small>
                                        <h4 class="fw-bold text-dark mb-0">
                                            {{ format_number($receipt->total_amount, 2) }}
                                            <small class="fs-6">
                                                {{ __('common.tk') }}
                                            </small>
                                        </h4>
                                    </div>
                                </div>
                            </div>
                            <!-- PAID -->
                            <div class="col-md-4">
                                <div class="card border-0 h-100">
                                    <div class="card-body">
                                        <small class="text-success">
                                            {{ __('common.already_paid') }}
                                        </small>
                                        <h4 class="fw-bold text-success mb-0">
                                            {{ format_number($receipt->paid_amount, 2) }}
                                            <small class="fs-6">
                                                {{ __('common.tk') }}
                                            </small>
                                        </h4>
                                    </div>
                                </div>
                            </div>
                            <!-- DUE -->
                            <div class="col-md-4">
                                <div class="card border-0 h-100">
                                    <div class="card-body">
                                        <small class="text-danger">
                                            {{ __('common.remaining_due') }}
                                        </small>
                                        <h4 class="fw-bold text-danger mb-0" id="expense_remaining_due">
                                            {{ format_number($receipt->due_amount, 2) }}
                                            <small class="fs-6">
                                                {{ __('common.tk') }}
                                            </small>
                                        </h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- PAYMENT TYPE -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                {{ __('common.payment_type') }}
                                <span class="text-danger">*</span>
                            </label>
                            <select id="expense_payment_type_id" name="payment_type_id" class="form-select select2"
                                required>
                                <option value="">
                                    {{ __('common.select_payment_type') }}
                                </option>
                                @foreach ($paymentTypes as $type)
                                    <option value="{{ $type->id }}">
                                        {{ $type->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <!-- ACCOUNT -->
                        <div class="mb-3" id="expense_account_wrapper">
                            <label class="form-label fw-semibold">
                                {{ __('common.payment_account') }}
                                <span class="text-danger">*</span>
                            </label>
                            <select id="expense_account_id" name="account_id" class="form-select select2" required
                                disabled>
                                <option value="">
                                    {{ __('common.select_payment_type_first') }}
                                </option>
                            </select>
                            <div id="expense_account_balance" class="mt-2">
                            </div>
                        </div>

                        <!-- AMOUNT -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                {{ __('common.payment_amount') }}
                                <span class="text-danger">
                                    *
                                </span>
                            </label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text">
                                    {{ __('common.tk') }}
                                </span>
                                <input type="number" name="amount" id="expense_paid_amount"
                                    class="form-control fw-bold" step="1" min="1"
                                    max="{{ $receipt->due_amount }}" value="{{ $receipt->due_amount }}" required>
                            </div>
                            <small class="text-muted">
                                {{ __('common.maximum_payment') }}
                                <strong>
                                    {{ format_number($receipt->due_amount, 2) }} TK
                                </strong>
                            </small>
                        </div>
                        <!-- DATE -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                {{ __('common.payment_date') }}
                                <span class="text-danger">
                                    *
                                </span>
                            </label>
                            <input type="date" name="payment_date" class="form-control" value="{{ date('Y-m-d') }}"
                                required>
                        </div>
                        <!-- NOTE -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                {{ __('common.payment_note') }}
                            </label>
                            <textarea name="note" rows="3" class="form-control" placeholder="{{ __('common.write_payment_note') }}"></textarea>
                        </div>
                        <!-- WARNING -->
                        <div id="expense_payment_warning" class="alert alert-warning d-none mb-0">
                            <i class="fa fa-exclamation-triangle me-2"></i>
                            <span></span>
                        </div>
                    </div>
                    <!-- FOOTER -->
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">
                            {{ __('common.cancel') }}
                        </button>
                        <button type="submit" id="expensePaymentSubmit" class="btn btn-primary px-4">
                            <i class="fa fa-check-circle me-2"></i>
                            {{ __('common.confirm_payment') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {

            $('#expense_payment_type_id').on('change', function() {

                let paymentTypeId = $(this).val();

                let accountSelect = $('#expense_account_id');

                let balanceBox = $('#expense_account_balance');

                accountSelect
                    .empty()
                    .append(
                        '<option value="">{{ __('common.select_account') }}</option>'
                    )
                    .val('')
                    .prop('disabled', true)
                    .prop('required', true);

                accountSelect.trigger('change.select2');

                balanceBox.html('');

                if (!paymentTypeId) {

                    accountSelect
                        .empty()
                        .append(
                            '<option value="">{{ __('common.select_payment_type_first') }}</option>'
                        )
                        .prop('disabled', true)
                        .prop('required', true);

                    accountSelect.trigger('change.select2');

                    return;
                }

                accountSelect
                    .empty()
                    .append(
                        '<option value="">{{ __('common.loading_accounts') }}</option>'
                    )
                    .prop('disabled', true);

                accountSelect.trigger('change.select2');


                $.ajax({

                    url: "{{ url('/admin/expense/payment/accounts') }}/" +
                        paymentTypeId,

                    type: "GET",

                    success: function(accounts) {

                        accountSelect.empty();


                        if (!accounts || accounts.length === 0) {

                            accountSelect.append(
                                '<option value="">{{ __('common.no_account_found') }}</option>'
                            );

                            accountSelect
                                .prop('disabled', true)
                                .prop('required', true);

                            accountSelect.trigger('change.select2');

                            balanceBox.html(`
                                <div class="alert alert-warning py-2 mb-0">
                                    <i class="fa fa-exclamation-triangle me-1"></i>
                                    {{ __('common.no_active_account_for_payment_type') }}
                                </div>
                            `);

                            return;
                        }


                        accountSelect.append(
                            '<option value="">{{ __('common.select_account') }}</option>'
                        );


                        $.each(accounts, function(index, account) {

                            let balance =
                                parseFloat(
                                    account.current_balance
                                ) || 0;


                            let formattedBalance =
                                balance.toLocaleString(
                                    'en-IN', {
                                        minimumFractionDigits: 2,
                                        maximumFractionDigits: 2
                                    }
                                );


                            let option = $('<option>', {

                                value: account.id,

                                text: account.account_name +
                                    ' - ' +
                                    account.account_number +
                                    ' (' +
                                    formattedBalance +
                                    ' TK)'

                            });


                            option.attr(
                                'data-balance',
                                balance
                            );


                            option.attr(
                                'data-payment-type',
                                account.payment_type_id
                            );


                            accountSelect.append(option);

                        });


                        accountSelect
                            .prop('disabled', false)
                            .prop('required', true);

                        accountSelect.trigger('change.select2');

                    },


                    error: function() {

                        accountSelect
                            .empty()
                            .append(
                                '<option value="">{{ __('common.unable_load_accounts') }}</option>'
                            )
                            .prop('disabled', true);

                        accountSelect.trigger('change.select2');


                        balanceBox.html(`
                            <div class="alert alert-danger py-2 mb-0">
                                <i class="fa fa-times-circle me-1"></i>
                                {{ __('common.failed_to_load_payment_accounts') }}
                            </div>
                        `);


                        Swal.fire({

                            icon: 'error',

                            title: @json(__('messages.account_loading_failed')),

                            text: @json(__('messages.unable_to_load_accounts_for_selected_payment_type'))

                        });

                    }

                });

            });


            // Show Account Balance
            $('#expense_account_id').on('change', function() {

                let option = $(this).find(':selected');

                let balance =
                    parseFloat(
                        option.attr('data-balance')
                    ) || 0;


                if (!$(this).val()) {

                    $('#expense_account_balance').html('');

                    return;
                }


                $('#expense_account_balance').html(`

                    <div class="alert alert-info py-2 mb-0">

                        <i class="fa fa-wallet me-1"></i>

                        {{ __('common.available_balance') }}:

                        <strong>
                            ${balance.toLocaleString('en-IN', {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            })} TK
                        </strong>

                    </div>

                `);

            });

        });
    </script>
@endpush
