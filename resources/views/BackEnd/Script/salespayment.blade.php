<script>
    $(document).ready(function() {

        // Payment Type Change
        $(document).on('change', '#payment_type_id', function() {
            let paymentTypeId = $(this).val();
            let accountSelect = $('#account_id');
            let accountBalance = $('#account_balance');
            accountSelect.empty().append('<option value="">{{ __('common.loading_accounts') }}</option>').prop(
                'disabled', true).prop('required', true);
            accountBalance.html('');
            accountSelect.trigger('change.select2');
            if (!paymentTypeId) {
                accountSelect.empty().append('<option value="">{{ __('common.select_payment_type_first') }}</option>')
                    .prop('disabled', true).prop('required', true);
                accountBalance.html('');
                accountSelect.trigger('change.select2');
                return;
            }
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
                                let option = $('<option>', {
                                    value: account.id,
                                    text: account.account_name + ' - ' + account
                                        .account_number
                                });
                                // Keep payment type information
                                option.attr('data-payment-type', account
                                    .payment_type_id);
                                accountSelect.append(option);
                            }
                        );
                        accountSelect.prop('disabled', false).prop('required', true);
                        accountBalance.html('');
                    } else {
                        accountSelect.append('<option value="">{{ __('common.no_account_found') }}</option>');
                        accountSelect.prop('disabled', true).prop('required', true);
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
                    accountSelect.empty().append(
                        '<option value="">{{ __('common.unable_load_accounts') }}</option>').prop(
                        'disabled', true).prop('required', true);
                    accountBalance.html(`
                        <div class="alert alert-danger py-2 mb-0">
                            <i class="fa fa-times-circle me-1"></i>
                            {{ __('common.unable_to_load_payment_accounts') }}
                        </div>
                    `);
                    accountSelect.trigger('change.select2');
                    Swal.fire({
                        icon: 'error',
                        title: @json(__('messages.error')),
                        text: @json(__('messages.unable_to_load_accounts'))
                    });
                }
            });
        });
        // Account Change
        $(document).on('change', '#account_id', function() {
            let accountId = $(this).val();
            // No balance check/display
            $('#account_balance').html('');
            if (!accountId) {
                return;
            }
        });
        // Payment Amount Input
        $(document).on('input', '#payment_amount', function() {
            // No balance checking here
        });
        // Payment Form Submit
        $('#paymentForm').on('submit', function(e) {
            let paymentTypeId = $('#payment_type_id').val();
            let accountId = $('#account_id').val();
            let amount = parseFloat($('#payment_amount').val()) || 0;
            let due = parseFloat("{{ $receipt->due_amount }}") || 0;
            let paymentTypeName = $('#payment_type_id option:selected').text().trim();
            let account = $('#account_id option:selected');
            // Payment Type Validation
            if (!paymentTypeId) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: @json(__('messages.payment_type_required')),
                    text: @json(__('messages.please_select_payment_type'))
                });
                return false;
            }
            // Account Validation
            if (!accountId) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: @json(__('messages.account_required')),
                    text: @json(__('messages.please_select_account_for_payment_type', ['payment_type' => ':payment_type']))
                        .replace(':payment_type', paymentTypeName)
                });
                return false;
            }
            // Amount Validation
            if (amount <= 0) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: @json(__('messages.invalid_amount')),
                    text: @json(__('messages.payment_amount_must_be_greater_than_zero'))
                });
                return false;
            }
            // Due Amount Validation
            if (amount > due) {
                e.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: @json(__('messages.amount_exceeds_due')),
                    text: @json(__('messages.maximum_payment_allowed')) + due.toFixed(2)
                });
                return false;
            }
            // Confirmation
            e.preventDefault();
            Swal.fire({
                title: @json(__('common.confirm_payment')),
                html: @json(__('common.payment_type_colon')) + ' <strong>' + paymentTypeName + '</strong><br>' +
                    @json(__('common.account_colon')) + ' <strong>' + account.text().trim() + '</strong><br>' +
                    @json(__('common.payment_amount_colon')) + ' <strong>৳ ' + amount.toFixed(2) + '</strong><br><br>' +
                    @json(__('common.are_you_sure_receive_payment')),
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: @json(__('messages.yes_receive_payment')),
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
                    $('#paymentForm')[0].submit();
                }
            });
            return false;
        });
    });
</script>
