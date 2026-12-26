@extends('BackEnd.Layouts.layout')

@section('title', __('common.party_profile'))

@section('content')
    <div class="p-5">
        <div class="row mt-3">
            <div class="col-lg-3">
                <div class="card shadow-sm">
                    <div class="card-body p-0">
                        <div class="text-center py-4">
                            <img src="{{ asset('uploads/user.jpg') }}" class="rounded-circle border border-primary"
                                style="width:100px;height:100px;object-fit:cover;">
                            <h4 class="mt-3 mb-0">
                                {{ $party->customerCompany->name }}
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
                                        {{ __('common.company_name') }}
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
                                        {{ __('common.customer_name') }}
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
                                {{ __('common.expense_receipt_details') }}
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
                            <button class="btn btn-primary w-100 mt-2" data-bs-toggle="modal"
                                data-bs-target="#duePaymentModal">
                                <i class="fa fa-money-bill-wave me-2"></i>
                                {{ __('common.due_pay') }}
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
                    <div class="card-header">
                        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center">
                            <h3 class="fw-bold mb-0">
                                {{ __('common.expense_receipt_label') }}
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
                                <a href="{{ route('party.profile', $party->id) }}" class="btn btn-secondary ms-2">
                                    {{ __('common.reset') }}
                                </a>
                                <button class="btn btn-primary ms-2" data-bs-toggle="modal"
                                    data-bs-target="#duePaymentModal">
                                    {{ __('common.due_pay') }}
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th class="text-center">{{ __('common.sn') }}</th>
                                        <th class="text-center">
                                            {{ __('common.receipt_id') }}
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
                                            <td class="text-center">{{ $loop->iteration }}</td>
                                            <td class="text-center">
                                                <a href="{{ route('receipt.show', $receipt->id) }}"
                                                    class="text-decoration-none text-primary">
                                                    {{ $receipt->receipt_no }}
                                                </a>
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
                                                            <a href="{{ route('receipt.show', $receipt->id) }}"
                                                                class="dropdown-item">
                                                                <i class="fa fa-eye text-info me-2"></i>
                                                                {{ __('common.view') }}
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a href="{{ route('receipt.edit', $receipt->id) }}"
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
                    <div class="card-header">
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
                                <a href="{{ route('party.profile', $party->id) }}" class="btn btn-secondary">
                                    {{ __('common.reset') }}
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th class="text-center">{{ __('common.sn') }}</th>
                                        <th class="text-center" width="80">
                                            {{ __('common.payment_id') }}
                                        </th>
                                        <th class="text-center">
                                            {{ __('common.receipt_id') }}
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
                                            <td class="text-center">{{ $loop->iteration }}</td>
                                            <td class="text-center">
                                                <a href="{{ route('receipt.show', $payment->receipt_id) }}"
                                                    class="text-decoration-none text-primary">
                                                    {{ $payment->id }}
                                                </a>
                                            </td>
                                            <td class="text-center">
                                                {{ $payment->receipt->receipt_no ?? '' }}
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
                                                            <a href="{{ route('receipt.show', $payment->receipt_id) }}"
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

    <!-- PARTY DUE PAYMENT MODAL -->
    <div class="modal fade" id="duePaymentModal" tabindex="-1" aria-labelledby="duePaymentModalLabel"
        aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <form action="{{ route('party.due.payment', $party->id) }}" method="POST" id="partyDuePaymentForm">
                    @csrf
                    <!-- HEADER -->
                    <div class="modal-header text-white border-0">
                        <div>
                            <h4 class="modal-title fw-bold mb-1" id="duePaymentModalLabel">
                                <i class="fa fa-money-bill-wave me-2"></i>
                                {{ __('common.receive_due_payment') }}
                            </h4>
                            <small class="opacity-75">
                                {{ __('common.customer_label_colon') }}
                                <strong>{{ $party->name }}</strong>
                            </small>
                        </div>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <!-- BODY -->
                    <div class="modal-body p-4">
                        <!-- PARTY SUMMARY -->
                        <div class="card border-0 mb-4">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-md-6">
                                        <div class="d-flex flex-wrap gap-2 align-items-center">
                                            <div class="rounded-circle bg-primary text-white
                                            d-flex align-items-center justify-content-center
                                            me-3"
                                                style="width:50px;height:50px;">
                                                <i class="fa fa-user"></i>
                                            </div>
                                            <div>
                                                <div class="fw-bold fs-5">
                                                    {{ $party->customerCompany->name }}-{{ $party->name }}
                                                </div>
                                                @if ($party->phone)
                                                    <small class="text-muted">
                                                        <i class="fa fa-phone me-1"></i>
                                                        {{ $party->phone }}
                                                    </small>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 text-md-end mt-3 mt-md-0">
                                        <small class="text-muted d-block">
                                            {{ __('common.outstanding_due') }}
                                        </small>
                                        <h2 class="text-danger fw-bold mb-0">
                                            {{ format_number($summary['due'], 2) }}
                                            <small class="fs-6">{{ __('common.tk') }}</small>
                                        </h2>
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
                            <select id="party_payment_type_id" name="payment_type_id" class="form-select select2"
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
                        <div class="mb-3" id="party_account_wrapper" style="display:none;">
                            <label class="form-label fw-semibold">
                                {{ __('common.payment_account') }}
                                <span class="text-danger">
                                    *
                                </span>
                            </label>
                            <select id="party_account_id" name="account_id" class="form-select select2" disabled
                                required>
                                <option value="">
                                    {{ __('common.select_account') }}
                                </option>
                            </select>
                            <div id="party_account_balance" class="mt-2">
                                <span class="text-muted">
                                    {{ __('common.select_an_account_to_see_available_balance') }}
                                </span>
                            </div>
                        </div>
                        <!-- PAYMENT AMOUNT -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                {{ __('common.payment_amount') }}
                                <span class="text-danger">*</span>
                            </label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text">
                                    {{ __('common.tk') }}
                                </span>
                                <input type="number" name="amount" id="party_pay_amount" class="form-control fw-bold"
                                    step="0.01" min="0.01" max="{{ $summary['due'] }}"
                                    value="{{ $summary['due'] }}" required>
                            </div>
                            <small class="text-muted">
                                {{ __('common.maximum_payable') }}
                                <strong>
                                    {{ format_number($summary['due'], 2) }} TK
                                </strong>
                            </small>
                        </div>
                        <!-- REMAINING -->
                        <div class="card border-0 mb-3">
                            <div class="card-body py-3">
                                <div class="d-flex flex-wrap gap-2 justify-content-between">
                                    <span class="fw-semibold">
                                        {{ __('common.remaining_due') }}
                                    </span>
                                    <strong id="party_remaining_due" class="text-danger">
                                        {{ format_number($summary['due'], 2) }}
                                        TK
                                    </strong>
                                </div>
                            </div>
                        </div>
                        <!-- DATE -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                {{ __('common.payment_date') }}
                                <span class="text-danger">*</span>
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
                        <div id="party_payment_warning" class="alert alert-warning d-none mb-0">
                            <i class="fa fa-exclamation-triangle me-2"></i>
                            <span></span>
                        </div>
                    </div>
                    <!-- FOOTER -->
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">
                            {{ __('common.cancel') }}
                        </button>
                        <button type="submit" id="partyPaymentSubmit" class="btn btn-success px-4">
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
            const paymentType =
                $('#party_payment_type_id');

            const accountWrapper =
                $('#party_account_wrapper');

            const accountSelect =
                $('#party_account_id');

            const balanceBox =
                $('#party_account_balance');

            paymentType.on('change', function() {

                let paymentTypeId = $(this).val();
                accountSelect
                    .empty()
                    .append(
                        '<option value="">{{ __('common.select_account') }}</option>'
                    )
                    .val('')
                    .prop('disabled', true)
                    .prop('required', false)
                    .trigger('change');


                balanceBox.html(`
            <span class="text-muted">
                {{ __('common.select_an_account_to_see_available_balance') }}
            </span>
        `);
                if (!paymentTypeId) {
                    accountWrapper.hide();

                    return;
                }
                accountWrapper.show();
                accountSelect
                    .prop('disabled', false)
                    .prop('required', true);
                accountSelect
                    .empty()
                    .append(
                        '<option value="">{{ __('common.loading_accounts') }}</option>'
                    );

                $.ajax({

                    url: "{{ url('/admin/expense/payment/accounts') }}/" +
                        paymentTypeId,

                    type: "GET",
                    success: function(accounts) {

                        accountSelect.empty();

                        if (!accounts || accounts.length === 0) {

                            accountSelect.append(`
                        <option value="">
                            {{ __('common.no_account_available') }}
                        </option>
                    `);


                            balanceBox.html(`
                        <div class="alert alert-warning py-2 mb-0">

                            <i class="fa fa-exclamation-triangle me-1"></i>

                            {{ __('common.no_active_account_for_payment_type') }}

                        </div>
                    `);

                            return;
                        }

                        accountSelect.append(`
                    <option value="">
                        {{ __('common.select_account') }}
                    </option>
                `);

                        $.each(accounts, function(index, account) {


                            let balance =
                                parseFloat(
                                    account.current_balance
                                ) || 0;


                            accountSelect.append(

                                $('<option>', {

                                    value: account.id,

                                    text: account.account_name +
                                        ' (' +
                                        account.account_number +
                                        ')'
                                })

                                .attr(
                                    'data-balance',
                                    balance
                                )

                                .attr(
                                    'data-payment-type',
                                    account.payment_type_id
                                )

                            );

                        });

                        accountSelect.trigger('change.select2');

                    },


                    error: function() {


                        accountSelect
                            .empty()
                            .append(`
                        <option value="">
                            {{ __('common.failed_to_load_accounts') }}
                        </option>
                    `);


                        balanceBox.html(`
                    <div class="alert alert-danger py-2 mb-0">

                        <i class="fa fa-times-circle me-1"></i>

                        {{ __('common.failed_to_load_payment_accounts') }}

                    </div>
                `);

                    }

                });

            });

            accountSelect.on('change', function() {


                let option =
                    $(this).find(':selected');


                let balance =
                    parseFloat(
                        option.attr('data-balance') || 0
                    ) || 0;

                if (!$(this).val()) {

                    balanceBox.html(`
                <span class="text-muted">
                    {{ __('common.select_an_account_to_see_available_balance') }}
                </span>
            `);

                    return;
                }

                balanceBox.html(`

            <div class="alert alert-info py-2 mb-0">

                <i class="fa fa-wallet me-1"></i>

                {{ __('common.available_balance') }}:

                <strong>

                    ${balance.toLocaleString('en-IN', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    })}

                    TK

                </strong>

            </div>

        `);

            });

            $('#partyDuePaymentForm').on('submit', function(e) {


                let paymentTypeId =
                    paymentType.val();


                let accountId =
                    accountSelect.val();


                let amount =
                    parseFloat(
                        $('#party_pay_amount').val()
                    ) || 0;

                if (!paymentTypeId) {

                    e.preventDefault();

                    Swal.fire({

                        icon: 'warning',

                        title: @json(__('messages.payment_type_required')),

                        text: @json(__('messages.please_select_payment_type'))

                    });

                    return false;
                }

                if (!accountId) {

                    e.preventDefault();

                    Swal.fire({

                        icon: 'warning',

                        title: @json(__('messages.account_required')),

                        text: @json(__('messages.please_select_account'))

                    });

                    return false;
                }

                if (amount <= 0) {

                    e.preventDefault();

                    Swal.fire({

                        icon: 'warning',

                        title: @json(__('messages.invalid_amount')),

                        text: @json(__('messages.payment_amount_must_be_greater_than_zero'))

                    });

                    return false;
                }

            });

        });
    </script>
@endpush
