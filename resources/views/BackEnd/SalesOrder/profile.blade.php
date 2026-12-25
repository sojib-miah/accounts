@extends('BackEnd.Layouts.layout')

@section('title', __('common.sales_order_profile'))

@section('content')
    <div class="p-5">
        <div class="row mt-3">
            <div class="col-lg-3">
                <div class="card shadow-sm">
                    <div class="card-body p-0">
                        <div class="text-center py-4">
                            <img src="{{ asset('uploads/user.jpg') }}" class="rounded-circle border-3 border-primary"
                                style="width:100px;height:100px;object-fit:cover;">
                            <h4 class="mt-3 mb-0">
                                {{ $party->customerCompany->name ?? '' }}
                            </h4>
                            <small class="text-muted">
                                {{ $party->type }}
                            </small>
                        </div>
                        <hr class="m-0">
                        <div class="p-4">
                            <h5 class="fw-bold mb-1">
                                {{ __('common.details') }}
                            </h5>
                            <table class="table table-borderless table-sm mb-0">
                                <tr>
                                    <th width="90" class="mb-0 pb-0">
                                        {{ __('common.id') }}
                                    </th>
                                    <td width="20" class="mb-0 pb-0">
                                        :
                                    </td>
                                    <td class="mb-0 pb-0">
                                        {{ $party->id }}
                                    </td>
                                </tr>
                                <tr>
                                    <th class="mb-0 pb-0">
                                        {{ __('common.company') }}
                                    </th>
                                    <td class="mb-0 pb-0">
                                        :
                                    </td>
                                    <td class="mb-0 pb-0">
                                        {{ $party->customerCompany->name }}
                                    </td>
                                </tr>
                                <tr>
                                    <th class="mb-0 pb-0">
                                        {{ __('common.name') }}
                                    </th>
                                    <td class="mb-0 pb-0">
                                        :
                                    </td>
                                    <td class="mb-0 pb-0">
                                        {{ $party->name }}
                                    </td>
                                </tr>
                                <tr>
                                    <th class="mb-0 pb-0">
                                        {{ __('common.phone') }}
                                    </th>
                                    <td class="mb-0 pb-0">
                                        :
                                    </td>
                                    <td class="mb-0 pb-0">
                                        {{ $party->phone }}
                                    </td>
                                </tr>
                                <tr>
                                    <th class="mb-0 pb-0">
                                        {{ __('common.email') }}
                                    </th>
                                    <td class="mb-0 pb-0">
                                        :
                                    </td>
                                    <td class="mb-0 pb-0">
                                        {{ $party->email ?? '-' }}
                                    </td>
                                </tr>
                                <tr>
                                    <th class="mb-0 pb-0">
                                        {{ __('common.address') }}
                                    </th>
                                    <td class="mb-0 pb-0">
                                        :
                                    </td>
                                    <td class="mb-0 pb-0">
                                        {{ $party->address }}
                                    </td>
                                </tr>
                                <tr>
                                    <th class="mb-0 pb-0">
                                        {{ __('common.status_label') }}
                                    </th>
                                    <td class="mb-0 pb-0">
                                        :
                                    </td>
                                    <td class="mb-0 pb-0">
                                        @if ($party->status == 'Active')
                                            <span class="badge bg-success">
                                                {{ __('common.active') }}
                                            </span>
                                        @else
                                            <span class="badge bg-danger">
                                                {{ __('common.inactive') }}
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="card shadow-sm mt-5">
                    <div class="card-header" style="padding: 8px !important;">
                        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center">
                            <h5 class="mb-0">
                                {{ __('common.income_receipt_details') }}
                            </h5>
                            <h5 class="text-danger fw-bold mb-0">
                                {{ format_number($summary['due'], 2) }} TK
                            </h5>
                        </div>
                    </div>
                    <div class="">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex flex-wrap gap-2 justify-content-between">
                                <span>
                                    <i class="fa fa-circle text-secondary me-2"></i>
                                    {{ __('common.total_receipts') }}
                                </span>
                                <strong>
                                    {{ $summary['receipt_count'] }}
                                    (Qty)
                                </strong>
                            </li>
                            <li class="list-group-item d-flex flex-wrap gap-2 justify-content-between">
                                <span>
                                    <i class="fa fa-circle text-secondary me-2"></i>
                                    {{ __('common.net_amount') }}
                                </span>
                                <strong>
                                    {{ format_number($summary['net'], 2) }}
                                    TK
                                </strong>
                            </li>
                            <li class="list-group-item d-flex flex-wrap gap-2 justify-content-between">
                                <span>
                                    <i class="fa fa-circle text-secondary me-2"></i>
                                    {{ __('common.paid_amount') }}
                                </span>
                                <strong class="text-success">
                                    {{ format_number($summary['paid'], 2) }}
                                    TK
                                </strong>
                            </li>
                            <li class="list-group-item d-flex flex-wrap gap-2 justify-content-between">
                                <span>
                                    <i class="fa fa-circle text-secondary me-2"></i>
                                    {{ __('common.due_amount') }}
                                </span>
                                <strong class="text-danger">
                                    {{ format_number($summary['due'], 2) }}
                                    TK
                                </strong>
                            </li>
                        </ul>
                    </div>
                    <div class="card-footer">
                        @if ($summary['due'] > 0)
                            <button type="button" class="btn btn-primary btn-lg shadow-sm" data-bs-toggle="modal"
                                data-bs-target="#duePaymentModal">

                                <i class="fa fa-money-bill-wave me-2"></i>
                                {{ __('common.receive_due_payment') }}

                                <span class="badge bg-light text-primary ms-2">
                                    {{ format_number($summary['due'], 2) }} TK
                                </span>

                            </button>
                        @else
                            <button class="btn btn-success w-100" disabled>
                                <i class="fa fa-check-circle me-2"></i>
                                {{ __('common.no_due') }}
                            </button>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right Side -->
            <div class="col-lg-9">
                <div class="card shadow-sm">
                    <div class="card-header" style="padding: 8px !important;">
                        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center">
                            <h3 class="fw-bold mb-0">
                                {{ __('common.income_receipt') }}
                            </h3>
                            <div class="d-flex flex-wrap gap-2">
                                <form method="GET">
                                    <div class="input-group">
                                        <input type="hidden" name="payment_search"
                                            value="{{ request('payment_search') }}">
                                        <input type="text" name="search" value="{{ request('search') }}"
                                            class="form-control" placeholder="{{ __('common.search_receipt') }}">
                                        <button class="btn btn-primary">
                                            {{ __('common.search') }}
                                        </button>
                                    </div>
                                </form>
                                <form method="GET" class="ms-2">
                                    <input type="hidden" name="search" value="{{ request('search') }}">
                                    <input type="hidden" name="payment_search" value="{{ request('payment_search') }}">
                                    <select name="status" onchange="this.form.submit()" class="form-select">
                                        <option value="">{{ __('common.all') }}</option>
                                        <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>
                                            {{ __('common.pending') }}
                                        </option>
                                        <option value="Partial" {{ request('status') == 'Partial' ? 'selected' : '' }}>
                                            {{ __('common.partial') }}
                                        </option>
                                        <option value="Paid" {{ request('status') == 'Paid' ? 'selected' : '' }}>
                                            {{ __('common.paid') }}
                                        </option>
                                    </select>
                                </form>
                                <a href="{{ route('income.party.profile', $party->id) }}" class="btn btn-secondary ms-2">
                                    {{ __('common.reset') }}
                                </a>
                                <button class="btn btn-primary ms-2" data-bs-toggle="modal"
                                    data-bs-target="#duePaymentModal">
                                    {{ __('common.due_pay') }}
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>{{ __('common.sn') }}</th>
                                        <th class="text-center">
                                            {{ __('common.sales_order_no_label') }}
                                        </th>
                                        <th class="text-center">
                                            {{ __('common.quantity_upper') }}
                                        </th>
                                        <th class="text-center">
                                            {{ __('common.net_upper') }}
                                        </th>
                                        <th class="text-center">
                                            {{ __('common.paid_upper') }}
                                        </th>
                                        <th class="text-center">
                                            {{ __('common.due_upper') }}
                                        </th>
                                        <th class="text-center">
                                            {{ __('common.status_upper') }}
                                        </th>
                                        <th class="text-center">
                                            {{ __('common.created_upper') }}
                                        </th>
                                        <th class="text-center">
                                            {{ __('common.action_upper') }}
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($receipts as $receipt)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td class="text-center">
                                                {{ document_number($receipt->so_no, 'SO-', document_number($receipt->receipt_no, 'RC-')) }}
                                            </td>
                                            <td class="text-center">
                                                {{ $receipt->total_qty }}
                                            </td>
                                            <td class="text-center">
                                                {{ format_number($receipt->total_amount, 2) }}
                                            </td>
                                            <td class="text-center">
                                                {{ format_number($receipt->paid_amount, 2) }}
                                            </td>
                                            <td class="text-center text-danger fw-bold">
                                                {{ format_number($receipt->due_amount, 2) }}
                                            </td>
                                            <td class="text-center">
                                                @if ($receipt->payment_status == 'Paid')
                                                    <span class="badge bg-success">
                                                        {{ __('common.paid') }}
                                                    </span>
                                                @elseif($receipt->payment_status == 'Partial')
                                                    <span class="badge bg-warning text-dark">
                                                        {{ __('common.partial') }}
                                                    </span>
                                                @else
                                                    <span class="badge bg-danger">
                                                        {{ __('common.unpaid') }}
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                {{ $receipt->created_at->format('d-m-Y h:i A') }}
                                            </td>
                                            <td class="text-center">
                                                <div class="dropdown">
                                                    <button class="btn btn-sm btn-light" data-bs-toggle="dropdown">
                                                        <i class="fa fa-ellipsis-v"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end">
                                                        <li>
                                                            <a href="{{ route('income.receipt.show', $receipt->id) }}"
                                                                class="dropdown-item">
                                                                <i class="fa fa-eye text-info me-2"></i>
                                                                {{ __('common.view') }}
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a href="{{ route('income.receipt.edit', $receipt->id) }}"
                                                                class="dropdown-item">
                                                                <i class="fa fa-edit text-warning me-2"></i>
                                                                {{ __('common.modify') }}
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a href="{{ route('receipt.print', $receipt->id) }}"
                                                                target="_blank" class="dropdown-item">
                                                                <i class="fa fa-print text-primary me-2"></i>
                                                                {{ __('common.print') }}
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center py-5">
                                                {{ __('common.no_receipt_found') }}
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm mt-5">
                    <div class="card-header" style="padding: 8px !important;">
                        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center">
                            <h3 class="fw-bold mb-0">
                                {{ __('common.receipt_due_payment') }}
                            </h3>
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <form method="GET">
                                    <div class="input-group">
                                        <input type="hidden" name="search" value="{{ request('search') }}">
                                        <input type="hidden" name="status" value="{{ request('status') }}">
                                        <input type="text" name="payment_search"
                                            value="{{ request('payment_search') }}" class="form-control"
                                            placeholder="{{ __('common.search_payment') }}">
                                        <button class="btn btn-primary">
                                            {{ __('common.search') }}
                                        </button>
                                    </div>
                                </form>
                                <a href="{{ route('income.party.profile', $party->id) }}" class="btn btn-secondary">
                                    {{ __('common.reset') }}
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>{{ __('common.sn') }}</th>
                                        <th class="text-center">
                                            {{ __('common.sales_order_no_label') }}
                                        </th>
                                        <th class="text-center">
                                            {{ __('common.paid_amount_upper') }}
                                        </th>
                                        <th class="text-center">
                                            {{ __('common.payment_method_upper') }}
                                        </th>
                                        <th class="text-center">
                                            {{ __('common.account_upper') }}
                                        </th>
                                        <th class="text-center">
                                            {{ __('common.created_upper') }}
                                        </th>
                                        <th class="text-center" width="80">
                                            {{ __('common.action_upper') }}
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($payments as $payment)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td class="text-center">
                                                {{ document_number($payment->receipt->so_no, 'SO-', document_number($payment->receipt->receipt_no, 'RC-')) }}
                                            </td>
                                            <td class="text-center fw-bold text-success">
                                                {{ format_number($payment->amount, 2) }} TK
                                            </td>
                                            <td class="text-center">
                                                {{ $payment->paymentType->name ?? '-' }}
                                            </td>
                                            <td class="text-center">
                                                {{ $payment->account->account_name ?? '-' }}
                                            </td>
                                            <td class="text-center">
                                                {{ $payment->created_at->format('d-m-Y h:i A') }}
                                            </td>
                                            <td class="text-center">
                                                <div class="dropdown">
                                                    <button class="btn btn-light btn-sm" data-bs-toggle="dropdown">
                                                        <i class="fa fa-ellipsis-v"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end">
                                                        <li>
                                                            <a href="{{ route('income.receipt.show', $payment->receipt_id) }}"
                                                                class="dropdown-item">
                                                                <i class="fa fa-eye text-info me-2"></i>
                                                                {{ __('common.view_receipt') }}
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a href="{{ route('receipt.print', $payment->receipt_id) }}"
                                                                target="_blank" class="dropdown-item">
                                                                <i class="fa fa-print text-primary me-2"></i>
                                                                {{ __('common.print') }}
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a href="{{ route('receipt.pdf', $payment->receipt_id) }}"
                                                                target="_blank" class="dropdown-item">
                                                                <i class="fa fa-file-pdf text-danger me-2"></i>
                                                                {{ __('dashboard.pdf') }}
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center py-5">
                                                {{ __('common.no_payment_history_found') }}
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer">
                        {{ $payments->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- DUE PAYMENT MODAL -->
    <div class="modal fade" id="duePaymentModal" tabindex="-1" aria-labelledby="duePaymentModalLabel"
        aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <!-- HEADER -->
                <div class="modal-header text-white">
                    <div>
                        <h5 class="modal-title mb-1" id="duePaymentModalLabel">
                            <i class="fa fa-money-bill-wave me-2"></i>
                            {{ __('common.receive_due_payment') }}
                        </h5>
                        <small class="opacity-75">
                            {{ __('common.customer_label_colon') }}
                            <strong>{{ $party->name }}</strong>
                        </small>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal">
                    </button>
                </div>
                <form action="{{ route('sales.order.due.payment', $party->id) }}" method="POST" id="duePaymentForm">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="row g-3 mb-4">
                            <div class="col-md-4">
                                <div class="border rounded p-3">
                                    <small class="text-muted">
                                        {{ __('common.total_invoice') }}
                                    </small>
                                    <h5 class="mb-0 mt-1">
                                        {{ format_number($summary['net'], 2) }}
                                        TK
                                    </h5>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="border rounded p-3">
                                    <small class="text-muted">
                                        {{ __('common.total_paid') }}
                                    </small>
                                    <h5 class="mb-0 mt-1 text-success">
                                        {{ format_number($summary['paid'], 2) }}
                                        TK
                                    </h5>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="border rounded p-3">
                                    <small class="text-danger">
                                        {{ __('common.total_due') }}
                                    </small>
                                    <h5 class="mb-0 mt-1 text-danger">
                                        {{ format_number($summary['due'], 2) }}
                                        TK
                                    </h5>
                                </div>
                            </div>
                        </div>
                        <!-- Payment Type -->
                        <div class="mb-3">

                            <label class="form-label fw-semibold">
                                {{ __('common.payment_type_label') }}
                                <span class="text-danger">*</span>
                            </label>

                            <select name="payment_type_id" id="due_payment_type_id" class="form-select select2" required>

                                <option value="">
                                    {{ __('common.select_payment_type') }}
                                </option>

                                @foreach ($paymentTypes as $type)
                                    <option value="{{ $type->id }}"
                                        data-name="{{ strtolower(trim($type->name)) }}">
                                        {{ $type->name }}
                                    </option>
                                @endforeach

                            </select>

                        </div>


                        <!-- Account -->
                        <div class="mb-3">

                            <label class="form-label fw-semibold">

                                {{ __('common.receive_account') }}

                                <span class="text-danger">*</span>

                            </label>

                            <select name="account_id" id="due_account_id" class="form-select select2" required>

                                <option value="">
                                    {{ __('common.select_payment_type_first') }}
                                </option>

                            </select>

                            <div id="due_account_balance" class="mt-2"></div>

                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                {{ __('common.payment_amount') }}
                                <span class="text-danger">*</span>
                            </label>
                            <div class="input-group input-group-lg">
                                <input type="number" name="amount" id="due_payment_amount" class="form-control"
                                    min="1" max="{{ $summary['due'] }}" value="{{ $summary['due'] }}"
                                    required>
                                <span class="input-group-text">
                                    {{ __('common.tk') }}
                                </span>
                            </div>
                            <small class="text-muted">
                                {{ __('common.maximum_payable') }}
                                <strong>
                                    {{ format_number($summary['due'], 2) }}
                                    TK
                                </strong>
                            </small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                {{ __('common.payment_date') }}
                                <span class="text-danger">*</span>
                            </label>
                            <input type="date" name="payment_date" class="form-control" value="{{ date('Y-m-d') }}"
                                required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                {{ __('common.payment_note') }}
                            </label>
                            <textarea name="note" class="form-control" rows="3" placeholder="{{ __('common.write_payment_note') }}"></textarea>
                        </div>
                        <div id="due_payment_warning" class="alert alert-warning d-none mb-0">
                            <i class="fa fa-triangle-exclamation me-2"></i>
                            <span></span>
                        </div>
                    </div>
                    <!-- FOOTER -->
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                            {{ __('common.cancel') }}
                        </button>
                        <button type="submit" id="due_payment_submit" class="btn btn-primary">
                            <i class="fa fa-check-circle me-2"></i>
                            {{ __('common.receive_payment') }}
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

            $(document).on(
                'change',
                '#due_payment_type_id',
                function() {

                    let paymentTypeId = $(this).val();

                    let accountSelect =
                        $('#due_account_id');

                    let balanceBox =
                        $('#due_account_balance');

                    accountSelect
                        .empty()
                        .append(
                            '<option value="">{{ __('common.loading_accounts') }}</option>'
                        );

                    balanceBox.html('');
                    if (!paymentTypeId) {

                        accountSelect
                            .empty()
                            .append(
                                '<option value="">{{ __('common.select_payment_type_first') }}</option>'
                            );

                        return;
                    }

                    $.ajax({

                        url: "{{ url('/admin/ajax/payment-type') }}/" +
                            paymentTypeId +
                            "/accounts",

                        type: "GET",

                        success: function(response) {

                            accountSelect.empty();
                            accountSelect.append(
                                '<option value="">{{ __('common.select_account') }}</option>'
                            );
                            if (
                                response.success &&
                                response.accounts &&
                                response.accounts.length > 0
                            ) {

                                $.each(
                                    response.accounts,
                                    function(index, account) {

                                        let balance =
                                            parseFloat(
                                                account.current_balance
                                            ) || 0;


                                        let option =
                                            $('<option>', {

                                                value: account.id,

                                                text: account.account_name +
                                                    ' - ' +
                                                    account.account_number +
                                                    ' (' +
                                                    balance.toLocaleString(
                                                        'en-IN', {
                                                            minimumFractionDigits: 2,
                                                            maximumFractionDigits: 2
                                                        }
                                                    ) +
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


                                        accountSelect.append(
                                            option
                                        );

                                    }
                                );

                            } else {

                                accountSelect.append(
                                    '<option value="">{{ __('common.no_account_found') }}</option>'
                                );

                            }

                            accountSelect.trigger('change');

                        },
                        error: function() {

                            accountSelect
                                .empty()
                                .append(
                                    '<option value="">{{ __('common.unable_load_accounts') }}</option>'
                                )
                                .trigger('change');


                            Swal.fire({

                                icon: 'error',

                                title: @json(__('messages.account_loading_failed')),

                                text: @json(__('messages.unable_to_load_accounts_for_selected_payment_type'))

                            });

                        }

                    });

                }
            );

            $(document).on(
                'change',
                '#due_account_id',
                function() {

                    let option =
                        $(this).find(':selected');


                    let balance =
                        parseFloat(
                            option.attr('data-balance')
                        ) || 0;

                    if (!$(this).val()) {

                        $('#due_account_balance').html('');

                        return;
                    }

                    $('#due_account_balance').html(`

                <div class="alert alert-info py-2 mb-0">

                    <i class="fa fa-wallet me-2"></i>

                    {{ __('common.available_balance') }}:

                    <strong>
                        ${balance.toLocaleString('en-IN', {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                        })} TK
                    </strong>

                </div>

            `);

                }
            );

        });
    </script>
@endpush
