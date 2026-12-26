@push('scripts')
    <script>
        let rowNo = 1;
        let currentSerialRow = null;
        let serialModalElement = document.getElementById('serialModal');
        let serialModal = new bootstrap.Modal(serialModalElement);

        function parseNumberValue(value) {
            const parsed = parseFloat(String(value ?? '').replace(/,/g, ''));
            return Number.isFinite(parsed) ? parsed : 0;
        }

        function formatNumberValue(value) {
            const number = String(value ?? '').replace(/,/g, '').trim();
            if (number === '' || !Number.isFinite(Number(number))) {
                return number;
            }

            const [rawIntegerPart, decimalPart] = number.split('.');
            const isNegative = rawIntegerPart.startsWith('-');
            const integerPart = isNegative ? rawIntegerPart.slice(1) : rawIntegerPart;
            const lastThreeDigits = integerPart.slice(-3);
            const remainingDigits = integerPart.slice(0, -3).replace(/\B(?=(\d{2})+$)/g, ',');
            const formattedInteger = `${isNegative ? '-' : ''}${remainingDigits ? `${remainingDigits},` : ''}${lastThreeDigits}`;
            return decimalPart === undefined ? formattedInteger : `${formattedInteger}.${decimalPart}`;
        }

        function formatSalesNumberInputs(container) {
            const $container = $(container);
            $container.find('.sales-number').add($container.filter('.sales-number')).each(function() {
                this.value = formatNumberValue(this.value);
            });
        }

        $(document).on('focus', '.sales-number', function() {
            this.value = this.value.replace(/,/g, '');
        });

        $(document).on('input', '.sales-number', function() {
            let value = this.value.replace(/,/g, '').replace(/[^\d.]/g, '');
            const decimalIndex = value.indexOf('.');
            if (decimalIndex !== -1) {
                value = value.slice(0, decimalIndex + 1) + value.slice(decimalIndex + 1).replace(/\./g, '');
            }
            this.value = value;
        });

        $(document).on('blur', '.sales-number', function() {
            this.value = formatNumberValue(this.value);
        });

        function addRow(data = null) {
            let html = $('#salesRowTemplate').html();

            $('#salesBody').append(html);

            let row = $('#salesBody tr:last');

            row.find('.product').select2({
                width: '100%'
            });

            row.find('.stock').val('');
            row.find('.qty').val(1);
            row.find('.po_value').val(0);
            row.find('.vat_percent').val(0);

            row.find('.base_price').val('0.00');
            row.find('.vat_amount').val('0.00');
            row.find('.unit_price').val('0.00');
            row.find('.total').val('0.00');

            row.find('.serial_json').val('[]');
            row.find('.serialBtn').prop('disabled', true);

            row.find('.serialCountText').html(
                '<small class="text-muted">{{ __('common.no_serial') }}</small>'
            );

            if (data) {
                row.find('.product').val(data.product_id).trigger('change');
                row.find('.qty').val(data.qty ?? 1);
                row.find('.po_value').val(data.po_value ?? 0);
                row.find('.vat_percent').val(data.vat_percent ?? 0);
                row.find('.details').val(data.details ?? '');
                row.find('.serial_json').val(JSON.stringify(data.serials ?? []));
                updateRowSerialDisplay(row, data.serials ?? []);
            }

            formatSalesNumberInputs(row);

            serial();
            calculate();

            rowNo++;
        }
        $(function() {
            const oldItems = @json($oldItems ?? []);
            if (oldItems.length > 0) {
                oldItems.forEach(function(item) {
                    addRow(item);
                });
            } else if ($('#salesBody tr').length === 0) {
                addRow();
            }

            const oldBranchId = @json(old('branch_id'));
            const oldCustomerCompanyId = @json(old('customer_company_id'));
            const oldPartyId = @json(old('party_id'));
            if ($('#company_id').val()) {
                $('#company_id').trigger('change', [{ oldBranchId: oldBranchId }]);
            }
            if (oldCustomerCompanyId) {
                $('#customer_company_id').trigger('change', [{ oldPartyId: oldPartyId }]);
            }
        });
        $(document).on('click', '#addRow', function() {
            addRow();
            setTimeout(function() {
                $('#salesBody tr:last').find('.product').select2('open');
            }, 200);
        });

        function serial() {
            let i = 1;
            $('#salesBody tr').each(
                function() {
                    $(this).find('.sl').text(i);
                    i++;
                }
            );
        }
        $(document).on('change', '.product', function() {
            let row = $(this).closest('tr');
            let option = $(this).find(':selected');
            let productId = $(this).val();
            if (!productId) {
                row.find('.stock').val('');
                row.find('.qty').val(1);
                row.find('.po_value').val(0);
                row.find('.vat_percent').val(0);
                row.find('.base_price').val('0.00');
                row.find('.vat_amount').val('0.00');
                row.find('.unit_price').val('0.00');
                row.find('.total').val('0.00');
                row.find('.description').val('');
                row.find('.serialBtn').prop('disabled', true);
                row.find('.serial_json').val('[]');
                row.find('.serialCountText').html('<small class="text-muted">{{ __('common.no_serial') }}</small>');
                calculate();
                return;
            }
            let duplicate = false;
            $('.product').not(this).each(function() {
                if ($(this).val() == productId && productId !== '') {
                    duplicate = true;
                }
            });
            if (duplicate) {
                Swal.fire({
                    icon: 'warning',
                    title: @json(__('messages.duplicate_product')),
                    text: @json(__('messages.product_already_added'))
                });
                $(this).val('').trigger('change');
                return;
            }
            let stock = parseNumberValue(option.data('stock'));
            row.find('.stock').val(formatNumberValue(stock));
            let price = parseNumberValue(option.data('price'));
            row.find('.po_value').val(formatNumberValue(price));
            row.find('.vat_percent').val(0);
            let description = option.data('description') || '';
            row.find('.description').val(description);
            row.find('.serial_json').val('[]');
            row.find('.serialCountText').html('<small class="text-muted">{{ __('common.loading') }}</small>');
            row.find('.serialBtn').prop('disabled', false);
            row.find('.qty').val(1);
            loadSerialCount(row, productId);
            calculate();
            row.find('.qty').focus();
        });

        function loadSerialCount(row, productId) {
            let branchId = $('#branch_id').val();
            if (!branchId) {
                row.find('.serialCountText').html('<small class="text-warning">{{ __('common.select_branch') }}</small>');
                return;
            }
            let url = "{{ route('ajax.product.availableSerials', ':product') }}";
            url = url.replace(':product', productId);
            $.ajax({
                url: url,
                type: 'GET',
                data: {
                    branch_id: branchId
                },
                success: function(res) {
                    let selected = getRowSerials(row);
                    if (selected.length > 0) {
                        updateRowSerialDisplay(row, selected);
                        return;
                    }
                    if (!res.success) {
                        row.find('.serialCountText').html('<small class="text-danger">' +
                            @json(__('common.error')) + '</small>');
                        return;
                    }
                    let count = parseInt(res.count) || 0;
                    if (count > 0) {
                        row.find('.serialCountText').html('<small class="text-success">' + count +
                            ' ' + @json(__('common.available')) + '</small>');
                    } else {
                        row.find('.serialCountText').html('<small class="text-muted">' +
                            @json(__('common.no_serial')) +
                            '</small>');
                    }
                },
                error: function(xhr) {
                    console.log(xhr.responseText);
                    row.find('.serialCountText').html('<small class="text-danger">' +
                        @json(__('common.unable_to_load')) +
                        '</small>');
                }
            });
        }

        $(document).on('click', '.serialBtn', function() {
            currentSerialRow = $(this).closest('tr');
            let productId = currentSerialRow.find('.product').val();
            if (!productId) {
                Swal.fire({
                    icon: 'warning',
                    title: @json(__('common.select_product')),
                    text: @json(__('messages.please_select_a_product_first'))
                });
                return;
            }
            let productName = currentSerialRow.find('.product option:selected').text().trim();
            let qty = parseNumberValue(currentSerialRow.find('.qty').val());
            $('#serialProductName').val(productName);
            $('#serialRequiredQty').val(qty);
            $('#serialSelectedQty').val(0);
            $('#serialList')
                .html(
                    '<div class="text-center py-4">' +
                    '<div class="spinner-border text-primary">' +
                    '</div>' +
                    '<div class="mt-2">' +
                    @json(__('common.loading_serial_numbers')) +
                    '</div>' +
                    '</div>'
                );
            $('#serialModalError').addClass('d-none').text('');
            $('#selectAllSerial')
                .prop(
                    'checked',
                    false
                );
            $('#serialSearch').val('');
            serialModal.show();
            loadSerials(
                productId
            );
        });

        function loadSerials(productId) {
            let branchId = $('#branch_id').val();
            let url = "{{ route('ajax.product.availableSerials', ':product') }}";
            url = url.replace(':product', productId);
            $.ajax({
                url: url,
                type: 'GET',
                data: {
                    branch_id: branchId
                },
                success: function(res) {
                    if (!res.success) {
                        showSerialError(res.message || @json(__('common.serials_unable_to_load')));
                        return;
                    }
                    let serials = res.serials || [];
                    let selected = getCurrentSelectedSerials();
                    $('#serialAvailableText')
                        .text(serials.length + ' ' + @json(__('common.available')));
                    if (serials.length === 0) {
                        $('#serialList')
                            .html(
                                '<div class="alert alert-warning mb-0">' +
                                '<i class="fa fa-info-circle me-1"></i>' +
                                @json(__('common.no_available_serial_for_product')) +
                                '</div>'
                            );
                        $('#selectAllSerial')
                            .prop('disabled', true);
                        updateSelectedCount();
                        return;
                    }
                    $('#selectAllSerial')
                        .prop('disabled', false);
                    let html = '';
                    $.each(serials, function(index, item) {
                        let checked =
                            selected.includes(
                                String(
                                    item.serial_no
                                )
                            );
                        html += `
                        <div
                            class="form-check border-bottom py-2 serial-item"
                            data-serial="${escapeHtml(item.serial_no)}">
                            <input
                                type="checkbox"
                                class="form-check-input serialCheckbox"
                                id="serial_${item.id}"
                                value="${escapeHtml(item.serial_no)}"
                                ${checked ? 'checked' : ''}>
                            <label
                                class="form-check-label w-100"
                                for="serial_${item.id}">
                                <strong>
                                    ${escapeHtml(item.serial_no)}
                                </strong>
                            </label>
                        </div>
                    `;
                    });
                    $('#serialList').html(html);
                    updateSelectedCount();
                    updateSelectAll();
                },
                error: function(xhr) {
                    let message = @json(__('common.serials_unable_to_load'));
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        message = xhr.responseJSON.message;
                    }
                    showSerialError(
                        message
                    );
                }
            });
        }

        function getCurrentSelectedSerials() {
            if (!currentSerialRow) {
                return [];
            }
            let value = currentSerialRow.find('.serial_json').val();
            if (!value) {
                return [];
            }
            try {
                let data = JSON.parse(value);
                if (!Array.isArray(data)) {
                    return [];
                }
                return data.map(
                    function(serial) {
                        return String(
                            serial
                        );
                    }
                );
            } catch (error) {
                return [];
            }
        }
        $(document).on('change', '.serialCheckbox', function() {
            let qty = parseInt($('#serialRequiredQty').val()) || 0;
            let selectedCount = $('.serialCheckbox:checked').length;
            if ($(this).is(':checked') && selectedCount > qty) {
                $(this)
                    .prop('checked', false);
                Swal.fire({
                    icon: 'warning',
                    title: @json(__('messages.quantity_limit')),
                    text: @json(__('messages.you_can_select_only')) + qty + ' ' + @json(__('common.serial_number_plural'))
                });
                updateSelectedCount();
                updateSelectAll();
                return;
            }
            updateSelectedCount();
            updateSelectAll();
        });
        $('#selectAllSerial').on('change', function() {
            let checked = $(this).is(':checked');
            let qty = parseInt($('#serialRequiredQty').val()) || 0;
            let checkboxes = $('.serialCheckbox');
            if (!checked) {
                checkboxes.prop('checked', false);
                updateSelectedCount();
                return;
            }
            checkboxes.prop('checked', false);
            checkboxes.slice(0, qty).prop('checked', true);
            updateSelectedCount();
            updateSelectAll();
        });

        function updateSelectedCount() {
            let count = $('.serialCheckbox:checked').length;
            $('#serialSelectedQty').val(count);
            let qty = parseInt($('#serialRequiredQty').val()) || 0;
            if (count === qty) {
                $('#serialSelectedQty')
                    .removeClass('is-invalid')
                    .addClass('is-valid');
            } else {
                $('#serialSelectedQty')
                    .removeClass('is-valid')
                    .addClass('is-invalid');
            }
        }

        function updateSelectAll() {
            let total = $('.serialCheckbox').length;
            let checked = $('.serialCheckbox:checked').length;
            $('#selectAllSerial').prop('checked', total > 0 && total === checked);
        }
        $('#serialSearch').on('keyup', function() {
            let search = $(this).val().toLowerCase().trim();
            $('.serial-item').each(function() {
                let serial =
                    String($(this).data('serial')).toLowerCase();
                if (serial.includes(search)) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        });
        $('#saveSerialSelection').on('click', function() {
            if (!currentSerialRow) {
                return;
            }
            let qty = parseNumberValue(currentSerialRow.find('.qty').val());
            let selected = [];
            $('.serialCheckbox:checked')
                .each(
                    function() {
                        selected.push(
                            $(this).val()
                        );
                    }
                );
            if (selected.length !== qty) {
                showSerialError(@json(__('messages.please_select_exactly')) + qty + ' ' + @json(__('common.serial_number_singular')) + ' ' +
                    @json(__('common.currently_selected')) + ' ' +
                    selected.length);
                return;
            }
            currentSerialRow
                .find('.serial_json')
                .val(
                    JSON.stringify(
                        selected
                    )
                );
            updateRowSerialDisplay(
                currentSerialRow,
                selected
            );
            serialModal.hide();

        });

        function updateRowSerialDisplay(row, serials) {
            let html = '';
            if (!serials || serials.length === 0) {
                html = '<small class="text-muted">' + @json(__('common.no_serial')) + '</small>';
            } else {
                html = '<span class="badge bg-success">' + serials.length + ' ' + @json(__('common.selected')) + '</span>';
            }
            row.find('.serialCountText').html(html);
        }

        function showSerialError(message) {
            $('#serialModalError').removeClass('d-none').text(message);
        }

        function escapeHtml(text) {
            return $('<div>').text(text).html();
        }
        $(document).on('input change', '.qty', function() {
            let row = $(this).closest('tr');
            let qty = parseNumberValue($(this).val());
            let stock = parseNumberValue(row.find('.stock').val());
            if (qty > stock) {
                Swal.fire({
                    icon: 'warning',
                    title: @json(__('messages.stock_not_available')),
                    text: @json(__('messages.available_stock')) + stock
                });
                qty = stock;
                $(this).val(stock);
            }
            let selected = getRowSerials(row);
            if (selected.length > qty) {
                selected = selected.slice(0, qty);
                row.find('.serial_json').val(JSON.stringify(selected));
                updateRowSerialDisplay(row, selected);
            }
            calculate();
        });

        function getRowSerials(row) {
            let value = row.find('.serial_json').val();
            if (!value) {
                return [];
            }
            try {
                let serials = JSON.parse(value);
                return Array.isArray(serials) ? serials : [];
            } catch (e) {
                return [];
            }
        }

        function calculate() {

            let totalQty = 0;
            let subTotal = 0;
            let totalVat = 0;
            let grandTotal = 0;

            $('#salesBody tr').each(function() {

                let row = $(this);

                let stock = parseNumberValue(row.find('.stock').val());
                let qty = parseNumberValue(row.find('.qty').val());

                let poValue = parseNumberValue(row.find('.po_value').val());
                let vatPercent = parseNumberValue(row.find('.vat_percent').val());

                let product = row.find('.product').val();

                if (product && qty > stock) {
                    qty = stock;
                    row.find('.qty').val(stock);
                }

                if (qty < 0) {
                    qty = 0;
                    row.find('.qty').val(0);
                }

                let basePrice = vatPercent > 0 ?
                    (poValue * 100) / (100 + vatPercent) :
                    poValue;

                let vatAmount = poValue - basePrice;

                let unitPrice = poValue;
                let totalPrice = qty * unitPrice;

                row.find('.base_price').val(formatNumberValue(basePrice.toFixed(2)));
                row.find('.vat_amount').val(formatNumberValue(vatAmount.toFixed(2)));
                row.find('.unit_price').val(formatNumberValue(unitPrice.toFixed(2)));
                row.find('.total').val(formatNumberValue(totalPrice.toFixed(2)));

                totalQty += qty;
                subTotal += basePrice * qty;
                totalVat += vatAmount * qty;
                grandTotal += totalPrice;

            });

            let discount = parseNumberValue($('#discount').val());

            if (discount > subTotal) {
                discount = subTotal;
            }

            grandTotal -= discount;

            $('#total_qty').val(formatNumberValue(totalQty));
            $('#sub_total').val(formatNumberValue(subTotal.toFixed(2)));
            $('#grand_total').val(formatNumberValue(Math.max(0, grandTotal).toFixed(2)));

            $('#total_vat').val(formatNumberValue(totalVat.toFixed(2)));
        }
        $(document).on(
            'input change',
            '#discount, .po_value, .vat_percent',
            function() {
                calculate();
            }
        );
        $(document).on('click', '.remove', function(e) {
            e.preventDefault();
            if ($('#salesBody tr').length <= 1) {
                Swal.fire({
                    icon: 'warning',
                    title: @json(__('messages.at_least_one_product_required'))
                });
                return;
            }
            let row = $(this).closest('tr');
            Swal.fire({
                title: @json(__('messages.remove_product')),
                text: @json(__('messages.this_product_will_be_removed')),
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: @json(__('messages.yes')),
                cancelButtonText: @json(__('messages.cancel_button'))
            }).then(
                function(result) {
                    if (result.isConfirmed) {
                        row.remove();
                        serial();
                        calculate();
                    }
                }
            );
        });
        $(document).on('keydown', '.qty', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                $(this).closest('tr').find('.po_value').focus();
            }
        });
        $(document).on('keydown', '.po_value', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                $(this).closest('tr').find('.vat_percent').focus();
            }
        });

        $(document).on('keydown', '.vat_percent', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                $(this).closest('tr').find('.details').focus();
            }
        });
        $(document).on('keydown', '.details', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                addRow();
                $('#salesBody tr:last').find('.product').focus();
            }
        });
        $(document).on('focus', '.qty,.po_value,.vat_percent,#discount', function() {
            $(this).on('wheel.disableScroll', function(e) {
                e.preventDefault();
            });
        });
        $(document).on('blur', '.qty,.po_value,.vat_percent,#discount', function() {
            $(this).off(
                'wheel.disableScroll'
            );
        });
        $('#receiptForm').on('submit', function(e) {
            let valid = true;
            $('#salesBody tr').each(function() {
                let row = $(this);
                row.removeClass(
                    'table-danger'
                );
                let product = row.find('.product').val();
                let qty = parseNumberValue(row.find('.qty').val());
                let poValue = row.find('.po_value').val();
                let vatPercent = row.find('.vat_percent').val();
                if (product === '' || qty <= 0 || poValue === '' || vatPercent === '') {
                    valid = false;
                    row.addClass(
                        'table-danger'
                    );
                    return;
                }
                let serials = getRowSerials(row);
                let stock = parseNumberValue(row.find('.stock').val());
                if (serials.length > 0 && serials.length !== qty) {
                    valid = false;
                    row.addClass('table-danger');
                }
            });
            if (!valid) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: @json(__('messages.incomplete_data')),
                    text: @json(__('messages.please_complete_product_and_serial_information'))
                });
                return false;
            }
            $(this).find('.sales-number').each(function() {
                this.value = this.value.replace(/,/g, '');
            });
        });
        $(document).on('keydown', function(e) {
            if (e.ctrlKey && e.key.toLowerCase() === 's') {
                e.preventDefault();
                $('#receiptForm button[name="status"][value="Draft"]').trigger('click');
            }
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
        calculate();
    </script>
@endpush
