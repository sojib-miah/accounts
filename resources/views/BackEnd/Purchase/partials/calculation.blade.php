        // PO Value is VAT-inclusive: every row splits it into base price and VAT, like the sales order.
        function readNumber(input) {
            return parseFloat(input.val()) || 0;
        }

        function rowPrices(row) {
            let poValue = readNumber(row.find('.po_value'));
            let vatPercent = readNumber(row.find('.vat_percent'));
            let basePrice = vatPercent > 0 ? (poValue * 100) / (100 + vatPercent) : poValue;

            return {
                qty: readNumber(row.find('.qty')),
                poValue: poValue,
                basePrice: basePrice,
                vatAmount: poValue - basePrice
            };
        }

        function calculateSummary() {
            let totalQty = 0;
            let subTotal = 0;
            let totalVat = 0;

            $('#purchaseBody tr').each(function(index) {
                let prices = rowPrices($(this));
                $(this).find('.sl').text(index + 1);
                totalQty += prices.qty;
                subTotal += prices.basePrice * prices.qty;
                totalVat += prices.vatAmount * prices.qty;
            });

            let discount = Math.min(readNumber($('#discount')), subTotal);
            let grandTotal = Math.max(0, subTotal + totalVat - discount);

            $('#totalQty').val(totalQty);
            $('#subTotal').val(subTotal.toFixed(2));
            $('#total_vat').val(totalVat.toFixed(2));
            $('#grandTotal').val(grandTotal.toFixed(2));
            $('#dueAmount').val(Math.max(0, grandTotal - readNumber($('#paidAmount'))).toFixed(2));
        }

        function calculateRow(row) {
            if (!row || row.length === 0) {
                return;
            }

            let prices = rowPrices(row);
            row.find('.base_price').val(prices.basePrice.toFixed(2));
            row.find('.vat_amount').val(prices.vatAmount.toFixed(2));
            row.find('.unit_price').val(prices.poValue.toFixed(2));
            row.find('.total').val((prices.qty * prices.poValue).toFixed(2));
            calculateSummary();
        }
