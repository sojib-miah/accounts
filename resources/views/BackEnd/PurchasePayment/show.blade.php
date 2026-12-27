@extends('BackEnd.Layouts.layout')

@section('title', __('common.purchase_payment_title'))

@section('content')
    <div class="p-5">
        <div class="mt-3">
            {{-- Header --}}
            <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-4">
                <h4><i class="fa-regular fa-credit-card me-2"></i> {{ __('common.purchase_payment_title') }}</h4>
                <a href="{{ route('purchase.payment.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fa fa-arrow-left me-2"></i>
                    {{ __('common.back') }}
                </a>
            </div>
            {{-- Purchase Summary --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fa-solid fa-circle-info me-2"></i> {{ __('common.purchase_information') }}
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <strong>{{ __('common.po_no') }}</strong>
                            <div>{{ document_number($receipt->po_no ?? $receipt->receipt_no, 'PO-') }}</div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <strong>{{ __('common.purchase_date') }}</strong>
                            <div>{{ \Carbon\Carbon::parse($receipt->receipt_date)->format('d-m-Y') }}</div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <strong>{{ __('common.supplier_company') }}</strong>
                            <div>{{ $receipt->party->customerCompany->name ?? '-' }}</div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <strong>{{ __('common.supplier') }}</strong>
                            <div>{{ $receipt->party->name ?? '-' }}</div>
                        </div>
                    </div>
                    <hr>
                    <div class="row text-center">
                        <div class="col-md-4">
                            <div class="border rounded p-3">
                                <small>{{ __('common.total_amount') }}</small>
                                <h4 class="mb-0">
                                    ৳
                                    {{ format_number($receipt->total_amount, 2) }}
                                </h4>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="border rounded p-3">
                                <small>{{ __('common.total_paid') }}</small>
                                <h4 class="text-success mb-0">
                                    ৳
                                    {{ format_number($receipt->paid_amount, 2) }}
                                </h4>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="border border-danger rounded p-3">
                                <small>{{ __('common.outstanding_due') }}</small>
                                <h4 class="text-danger mb-0">
                                    ৳
                                    {{ format_number($receipt->due_amount, 2) }}
                                </h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            {{-- Products --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <h5 class="mb-0"><i class="fa-solid fa-tag me-2"></i> {{ __('common.purchase_items') }}</h5>
                    <div class="d-flex flex-wrap gap-2">
                        <a class="btn btn-sm btn-outline-success"
                            href="{{ route('purchase.payment.show', array_merge(['receipt' => $receipt->id], request()->query(), ['export' => 'xlsx', 'dataset' => 'items'])) }}">{{ __('common.export_excel') }}</a>
                        <a class="btn btn-sm btn-outline-secondary"
                            href="{{ route('purchase.payment.show', array_merge(['receipt' => $receipt->id], request()->query(), ['export' => 'csv', 'dataset' => 'items'])) }}">{{ __('common.export_csv') }}</a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>{{ __('common.sn') }}</th>
                                    <th>{{ __('common.product') }}</th>
                                    <th>{{ __('common.qty') }}</th>
                                    <th>{{ __('common.rate') }}</th>
                                    <th>{{ __('common.amount') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($receipt->items as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->product->name ?? '-' }}</td>
                                        <td>{{ format_number($item->qty) }}</td>
                                        <td>{{ format_number($item->rate, 2) }}</td>
                                        <td>{{ format_number($item->amount, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            {{-- Make Payment --}}
            @if ($receipt->due_amount > 0)
                <div class="card shadow-sm mb-4">
                    <div class="card-header d-flex flex-wrap gap-2 justify-content-between">
                        <h5 class="mb-0"><i class="fa-regular fa-credit-card me-2"></i> {{ __('common.make_payment') }}
                        </h5>
                        <span class="badge bg-danger fs-6">Due: ৳ {{ format_number($receipt->due_amount, 2) }}</span>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('purchase.payment.store', $receipt->id) }}" method="POST" id="paymentForm">
                            @csrf
                            <div class="row">
                                {{-- Payment Type --}}
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">{{ __('common.payment_type') }} <span
                                            class="text-danger">*</span></label>
                                    <select name="payment_type_id" id="payment_type_id"
                                        class="form-select select2 @error('payment_type_id') is-invalid @enderror" required>
                                        <option value="">{{ __('common.select_payment_type') }}</option>
                                        @foreach ($paymentTypes as $type)
                                            <option value="{{ $type->id }}">{{ $type->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('payment_type_id')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                {{-- Account --}}
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">{{ __('common.account') }} <span
                                            class="text-danger">*</span></label>
                                    <select name="account_id" id="account_id"
                                        class="form-select select2 @error('account_id') is-invalid @enderror" required>
                                        <option value="">{{ __('common.select_account') }}</option>
                                    </select>
                                    @error('account_id')
                                        <small class="invalid-feedback">{{ $message }}</small>
                                    @enderror
                                    <div id="accountBalance" class="mt-2"></div>
                                </div>
                                {{-- Payment Date --}}
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">{{ __('common.payment_date') }} <span
                                            class="text-danger">*</span></label>
                                    <input type="date" name="payment_date"
                                        class="form-control @error('payment_date') is-invalid @enderror"
                                        value="{{ date('Y-m-d') }}" required>
                                    @error('payment_date')
                                        <small class="invalid-feedback">{{ $message }}</small>
                                    @enderror
                                </div>
                                {{-- Amount --}}
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">{{ __('common.payment_amount') }} <span
                                            class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text">৳</span>
                                        <input type="number" name="amount" id="payment_amount"
                                            class="form-control @error('amount') is-invalid @enderror" min="1"
                                            max="{{ $receipt->due_amount }}" step="any"
                                            value="{{ $receipt->due_amount }}" required>
                                        @error('amount')
                                            <small class="invalid-feedback">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <small class="text-muted">Maximum: ৳
                                        {{ format_number($receipt->due_amount, 2) }}</small>
                                </div>
                                {{-- Note --}}
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">{{ __('common.note') }}</label>
                                    <textarea name="note" class="form-control @error('note') is-invalid @enderror" rows="1"
                                        placeholder="{{ __('common.payment_note_placeholder') }}">{{ old('note') }}</textarea>
                                    @error('note')
                                        <small class="invalid-feedback">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="text-end">
                                <button type="submit" class="btn btn-success" id="payButton">
                                    <i class="fa fa-money-bill-wave me-1"></i>
                                    {{ __('common.make_payment') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif
            {{-- Payment History --}}
            <div class="card shadow-sm">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <h5 class="mb-0"><i class="fa-solid fa-clock-rotate-left me-2"></i>
                        {{ __('common.payment_history') }}</h5>
                    <div class="d-flex flex-wrap gap-2">
                        <a class="btn btn-sm btn-outline-success"
                            href="{{ route('purchase.payment.show', array_merge(['receipt' => $receipt->id], request()->query(), ['export' => 'xlsx', 'dataset' => 'payments'])) }}">{{ __('common.export_excel') }}</a>
                        <a class="btn btn-sm btn-outline-secondary"
                            href="{{ route('purchase.payment.show', array_merge(['receipt' => $receipt->id], request()->query(), ['export' => 'csv', 'dataset' => 'payments'])) }}">{{ __('common.export_csv') }}</a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>{{ __('common.sn') }}</th>
                                    <th>{{ __('common.date') }}</th>
                                    <th>{{ __('common.payment_type') }}</th>
                                    <th>{{ __('common.account') }}</th>
                                    <th>{{ __('common.amount') }}</th>
                                    <th>{{ __('common.note') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($receipt->payments as $payment)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $payment->payment_date->format('d-m-Y') }}</td>
                                        <td>{{ $payment->paymentType->name ?? '-' }}</td>
                                        <td>{{ $payment->account->account_name ?? '-' }}</td>
                                        <td class="text-danger fw-bold">৳ {{ format_number($payment->amount, 2) }}</td>
                                        <td>{{ $payment->note ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">
                                            {{ __('common.no_payment_history_found') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            $('#payment_type_id').on('change', function() {
                let paymentTypeId = $(this).val();
                let accountSelect = $('#account_id');
                let accountBalance = $('#accountBalance');
                accountSelect.empty().prop('disabled', true).prop('required', true);
                accountBalance.html('');
                if (!paymentTypeId) {
                    accountSelect
                        .append('<option value="">{{ __('common.select_payment_type_first') }}</option>')
                        .trigger('change.select2');
                    return;
                }
                accountSelect
                    .append('<option value="">' + @json(__('common.loading_accounts_upper')) + '</option>')
                    .trigger('change.select2');
                $.ajax({
                    url: "{{ url('/admin/ajax/payment-type') }}/" + paymentTypeId + "/accounts",
                    type: "GET",
                    success: function(response) {
                        accountSelect.empty();
                        if (response.success && response.accounts && response.accounts.length >
                            0) {
                            accountSelect.append(
                                '<option value="">{{ __('common.select_account') }}</option>'
                            );
                            $.each(
                                response.accounts,
                                function(index, account) {
                                    let balance = parseFloat(account.current_balance) || 0;
                                    accountSelect.append(`
                                        <option value="${account.id}" data-balance="${balance}">
                                            ${account.account_name}
                                            -
                                            ${account.account_number}
                                            | Balance: ${balance.toFixed(2)}
                                        </option>`);
                                }
                            );
                            accountSelect.prop('disabled', false).prop('required', true);
                        } else {
                            accountSelect.append(
                                `<option value="">{{ __('common.no_account_found') }}</option>`
                                );
                            accountBalance.html(`
                                <div class="alert alert-warning py-2 mb-0">
                                    <i class="fa fa-exclamation-triangle me-1"></i>
                                    {{ __('common.no_active_account_for_payment_type') }}
                                </div>
                            `);
                        }
                        accountSelect.trigger('change.select2');
                    },
                    error: function() {
                        accountSelect
                            .html(
                                `<option value="">{{ __('common.unable_to_load_account') }}</option>`
                                )
                            .prop('disabled', true)
                            .trigger('change.select2');
                        accountBalance.html(`
                            <div class="alert alert-danger py-2 mb-0">
                                <i class="fa fa-times-circle me-1"></i>
                                {{ __('common.unable_to_load_payment_accounts') }}
                            </div>
                        `);
                    }
                });
            });

            $('#account_id').on('change', function() {
                let accountId = $(this).val();
                let option = $(this).find(':selected');
                let balance = parseFloat(option.attr('data-balance')) || 0;
                let paymentAmount = parseFloat($('#payment_amount').val()) || 0;
                if (!accountId) {
                    $('#accountBalance').html('');
                    return;
                }
                if (balance >= paymentAmount) {
                    $('#accountBalance').html(`
                    <div class="alert alert-success py-2 mb-0">
                        <i class="fa fa-check-circle me-1"></i>
                        {{ __('common.available_balance') }}:
                        <strong>
                            ৳ ${balance.toFixed(2)}
                        </strong>
                    </div>`);
                } else {
                    $('#accountBalance').html(`
                    <div class="alert alert-danger py-2 mb-0">
                        <i class="fa fa-exclamation-triangle me-1"></i>
                        {{ __('common.insufficient_balance') }}
                        {{ __('common.available') }}:
                        <strong>
                            ৳ ${balance.toFixed(2)}
                        </strong>
                    </div>`);
                }
            });
            $('#payment_amount').on(
                'input change',
                function() {
                    $('#account_id').trigger('change');
                }
            );
            $('#paymentForm').on('submit', function(e) {
                e.preventDefault();
                let form = this;
                let paymentType = $('#payment_type_id');
                let paymentTypeId = paymentType.val();
                let account = $('#account_id option:selected');
                let accountId = $('#account_id').val();
                let balance = parseFloat(account.data('balance')) || 0;
                let amount = parseFloat($('#payment_amount').val()) || 0;
                let due = parseFloat("{{ $receipt->due_amount }}") || 0;
                if (!paymentTypeId) {
                    Swal.fire({
                        icon: 'warning',
                        title: @json(__('messages.payment_type_required')),
                        text: @json(__('messages.please_select_payment_type')),
                        confirmButtonText: @json(__('messages.ok'))
                    });
                    return false;
                }
                if (!accountId) {
                    Swal.fire({
                        icon: 'warning',
                        title: @json(__('messages.account_required')),
                        text: @json(__('messages.please_select_account')),
                        confirmButtonText: @json(__('messages.ok'))
                    });
                    return false;
                }
                if (amount <= 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: @json(__('messages.invalid_amount')),
                        text: @json(__('messages.payment_amount_must_be_greater_than_zero')),
                        confirmButtonText: @json(__('messages.ok'))
                    });
                    return false;
                }
                if (amount > due) {
                    Swal.fire({
                        icon: 'error',
                        title: @json(__('messages.amount_exceeds_due')),
                        html: @json(__('messages.maximum_payment_allowed_prefix')) + '<strong>৳ ' + due.toFixed(2) +
                            '</strong>',
                        confirmButtonText: @json(__('messages.ok'))
                    });
                    return false;
                }
                if (balance < amount) {
                    Swal.fire({
                        icon: 'error',
                        title: @json(__('messages.insufficient_balance')),
                        html: @json(__('common.account_balance_colon')) + ' ' + '<strong>৳ ' + balance.toFixed(
                                2) +
                            '</strong><br>' +
                            @json(__('common.payment_amount_colon')) + ' ' + '<strong>৳ ' + amount.toFixed(2) +
                            '</strong>',
                        confirmButtonText: @json(__('messages.ok'))
                    });
                    return false;
                }
                Swal.fire({
                    title: @json(__('common.confirm_payment')),
                    html: @json(__('common.payment_type_colon')) + ' ' + '<strong>' + paymentType.find(
                            ':selected').text()
                        .trim() + '</strong><br>' +
                        @json(__('common.account_colon')) + ' ' + '<strong>' + account.text().trim() +
                        '</strong><br>' +
                        @json(__('common.payment_amount_colon')) + ' ' + '<strong>৳ ' + amount.toFixed(2) +
                        '</strong><br><br>' +
                        @json(__('common.are_you_sure_make_payment')),
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: '<i class="fa fa-check me-1"></i> ' +
                        @json(__('common.yes_make_payment_label')) + '',
                    cancelButtonText: @json(__('messages.cancel_button')),
                    reverseButtons: true
                }).then(function(result) {
                    if (result.isConfirmed) {
                        $('#payButton')
                            .prop('disabled', true)
                            .html(
                                '<i class="fa fa-spinner fa-spin me-1"></i>' +
                                ' ' + @json(__('common.processing'))
                            );
                        form.submit();
                    }
                });
            });
        });
    </script>
@endpush
