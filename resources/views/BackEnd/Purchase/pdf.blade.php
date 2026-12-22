<!doctype html>
<html lang="{{ app()->getLocale() }}">

    <head>
        <meta charset="utf-8">
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <title>{{ __('common.purchase_details') }} - {{ $purchase->receipt_no }}</title>

        <style>
            @page {
                size: A4 portrait;
                margin: 0;
            }

            * {
                box-sizing: border-box;
            }

            html,
            body {
                margin: 0;
                padding: 0;
                background: #fff;
                color: #263445;
                font-family: "Noto Sans Bengali", "DejaVu Sans", sans-serif;
                font-size: 11px;
            }

            /*
         * Dompdf does not reliably support CSS flex/grid.
         * Tables are used for the same two-column layout as the browser print view.
         */
            .sheet {
                position: relative;
                /*
             * Dompdf may calculate width + padding even when box-sizing:border-box
             * is declared. Keep the sheet's actual width at A4 printable width:
             * 210mm - 10mm left - 10mm right = 190mm.
             */
                width: 190mm;
                min-height: 297mm;
                margin: 0 10mm;
                padding: 120px 0 70px;
                background: #fff;
                overflow: hidden;
            }

            .company-header {
                width: 100%;
                border-collapse: collapse;
                border-bottom: 3px solid #24598b;
                margin: 0 0 12px;
            }

            .company-header td {
                vertical-align: middle;
                padding: 0 0 10px;
            }

            .company-header .logo-cell {
                width: 70px;
                padding-right: 12px;
            }

            .company-logo,
            .logo-placeholder {
                width: 58px;
                height: 58px;
            }

            .company-logo {
                object-fit: contain;
            }

            .logo-placeholder {
                border: 2px solid #24598b;
                border-radius: 10px;
                text-align: center;
                line-height: 54px;
                color: #24598b;
                font-weight: 700;
                font-size: 15px;
            }

            .company-info h1 {
                margin: 0 0 3px;
                font-size: 20px;
                color: #102f4d;
                font-weight: 700;
            }

            .company-info p {
                margin: 2px 0;
                font-size: 10px;
                color: #172334;
                font-weight: 600;
                line-height: 1.45;
            }

            .document-title {
                text-align: center;
                font-size: 21px;
                font-weight: 700;
                color: #24598b;
                margin: 2px 0 12px;
                text-transform: uppercase;
            }

            .copy-label {
                text-align: center;
                font-size: 13px;
                font-weight: 700;
                margin: 0 0 12px;
            }

            .information-grid {
                width: 100%;
                border-collapse: separate;
                border-spacing: 6px 0;
                table-layout: fixed;
                margin: 0 0 15px;
            }

            .information-grid td {
                width: 50%;
                vertical-align: top;
            }

            .information-card {
                border: 1px solid #24598b;
                border-radius: 5px;
                padding: 10px 12px;
                min-height: 160px;
            }

            .information-card h4 {
                margin: 0 0 9px;
                color: #24598b;
                font-size: 11px;
                font-weight: 700;
                text-transform: uppercase;
            }

            .information-row {
                width: 100%;
                margin-bottom: 5px;
                font-size: 10px;
                line-height: 1.5;
            }

            .information-row .field-label {
                display: inline-block;
                width: 105px;
                vertical-align: top;
                font-weight: 500;
            }

            .information-row .separator {
                display: inline-block;
                width: 10px;
                vertical-align: top;
            }

            .information-row strong {
                font-weight: 600;
            }

            .items {
                width: 100%;
                max-width: 190mm;
                table-layout: fixed;
                border-collapse: collapse;
                margin: 2px 0 0;
            }

            .items th,
            .items td {
                border: 1px solid #24598b;
                padding: 8px 6px;
                vertical-align: top;
                overflow-wrap: break-word;
                word-wrap: break-word;
            }

            .items th {
                background: #edf2fa;
                color: #30465f;
                font-size: 9px;
                font-weight: 700;
                text-transform: uppercase;
                white-space: nowrap;
            }

            .items td {
                font-size: 10px;
                font-weight: 600;
            }

            .items .product-name {
                font-weight: 700;
                font-size: 10px;
            }

            .items .product-details {
                color: #657386;
                font-size: 9px;
                margin-top: 4px;
                line-height: 1.5;
                font-weight: 400;
            }

            .number {
                text-align: right;
                white-space: nowrap;
            }

            .center {
                text-align: center;
            }

            .total-qty-row td {
                padding-top: 7px;
                padding-bottom: 7px;
            }

            .summary-section {
                width: 100%;
                table-layout: fixed;
                border-collapse: collapse;
                margin-top: 15px;
            }

            .summary-section .amount-words {
                width: 52%;
                vertical-align: top;
                padding: 4px 12px 0 0;
            }

            .summary-section .totals-cell {
                width: 48%;
                vertical-align: top;
            }

            .amount-words strong {
                display: block;
                color: #24598b;
                font-size: 10px;
                margin-bottom: 5px;
            }

            .amount-words p {
                font-size: 10px;
                margin: 0 0 12px;
                line-height: 1.6;
                font-weight: 600;
            }

            .payment-status {
                font-size: 10px;
                margin-top: 10px;
                font-weight: 600;
            }

            .totals {
                width: 100%;
                border-collapse: collapse;
            }

            .totals td {
                padding: 7px 5px;
                border-bottom: 1px solid #24598b;
                font-size: 10px;
                font-weight: 600;
            }

            .totals .grand-total td {
                color: #24598b;
                font-size: 14px;
                font-weight: 700;
                border-bottom: 2px solid #24598b;
            }

            .totals .paid td {
                color: #16804a;
            }

            .totals .due td {
                color: #c0392b;
                font-weight: 700;
            }

            .payment-section {
                margin-top: 18px;
                page-break-inside: avoid;
            }

            .section-title {
                margin: 0 0 7px;
                color: #24598b;
                font-size: 12px;
                font-weight: 700;
            }

            .payment-table {
                width: 100%;
                max-width: 190mm;
                table-layout: fixed;
                border-collapse: collapse;
                margin-top: 8px;
            }

            .payment-table th,
            .payment-table td {
                padding: 7px 6px;
                border: 1px solid #24598b;
                text-align: left;
                font-size: 9px;
                overflow-wrap: break-word;
                word-wrap: break-word;
            }

            .payment-table td {
                font-weight: 600;
            }

            .payment-table th {
                background: #edf2fa;
                color: #30465f;
                font-weight: 700;
                text-transform: uppercase;
            }

            .remarks-box {
                border: 1px solid #24598b;
                padding: 10px;
                margin-top: 20px;
                min-height: 48px;
                font-size: 10px;
                line-height: 1.6;
            }

            .remarks-box strong {
                color: #24598b;
            }

            .remarks-box span {
                font-size: 9px;
                font-weight: 600;
            }

            /*
         * Fixed bottom placement mirrors the browser print layout's
         * margin-top:auto signature position on a single A4 page.
         */
            .signature-section {
                position: absolute;
                left: 0;
                right: 0;
                bottom: 70px;
                width: 190mm;
                table-layout: fixed;
                border-collapse: collapse;
                page-break-inside: avoid;
            }

            .signature-section td {
                width: 50%;
                padding: 0 30px;
                vertical-align: top;
            }

            .signature {
                width: 100%;
                text-align: center;
                border-top: 1px solid #24598b;
                padding-top: 7px;
                font-size: 10px;
                font-weight: 600;
            }

            /* Classic Design */
            .design-classic .company-header {
                border-bottom: 4px double #24598b;
            }

            .design-classic .company-info h1,
            .design-classic .document-title,
            .design-classic .information-card h4,
            .design-classic .amount-words strong {
                color: #222;
            }

            .design-classic .items th {
                background: #eee;
                color: #222;
            }

            .design-classic .information-card {
                border-color: #24598b;
            }

            .design-classic .items th,
            .design-classic .items td {
                border-color: #24598b;
            }

            /* Compact Design */
            .design-compact {
                font-size: 9px;
            }

            .design-compact .items th,
            .design-compact .items td {
                padding: 4px;
            }

            .design-compact .information-card {
                min-height: 95px;
                padding: 7px;
            }

            .design-compact .document-title {
                font-size: 17px;
            }

            .design-compact .signature-section {
                bottom: 70px;
            }

            /* Without Header */
            .without-header .company-header {
                display: none;
            }

            .without-header .document-title {
                margin-top: 0;
            }

            @media print {
                * {
                    -webkit-print-color-adjust: exact;
                    print-color-adjust: exact;
                }
            }
        </style>
    </head>

    @php
        $design = $design ?? request('design', 'modern');
        $header = $header ?? request('header', 'yes');
        $copyType = strtoupper($copyType ?? request('copy', 'ORIGINAL'));

        $design = in_array($design, ['modern', 'classic', 'compact']) ? $design : 'modern';
        $header = in_array($header, ['yes', 'no']) ? $header : 'yes';
        $copyType = in_array($copyType, ['ORIGINAL', 'DUPLICATE']) ? $copyType : 'ORIGINAL';

        $company = $purchase->company;
        $branch = $purchase->branch;
        $supplier = $purchase->supplier;
        $supplierCompany = $purchase->customerCompany;

        $amountInWords = numberToWords($purchase->total_amount);
        $printedBy = data_get($purchase, 'creator.name', 'Admin');
        $payments = $purchase->payments ?? collect();
        $currency = '৳';
    @endphp

    <body>
        <main class="sheet design-{{ $design }} {{ $header === 'no' ? 'without-header' : '' }}">

            {{-- Company Header --}}
            <table class="company-header">
                <tr>
                    <td class="logo-cell">
                        @if (optional(setting())->logo)
                            <img class="company-logo" src="{{ public_path('uploads/settings/' . setting()->logo) }}"
                                alt="Company Logo">
                        @else
                            <div class="logo-placeholder">BIMS</div>
                        @endif
                    </td>
                    <td class="company-info">
                        <h1>{{ $company->name ?? config('app.name') }}</h1>

                        <p>{{ data_get($company, 'address', data_get($branch, 'address', '')) }}</p>

                        <p>
                            Phone: {{ data_get($company, 'phone', data_get($branch, 'phone_one', '')) }}
                            · Email: {{ data_get($company, 'email', data_get($branch, 'email', '')) }}
                            · Web: {{ data_get($company, 'website', '') }}
                        </p>

                        <p>
                            BIN: {{ data_get($company, 'bin', '—') }}
                            · Trade License: {{ data_get($company, 'trade_license', '—') }}
                        </p>
                    </td>
                </tr>
            </table>

            {{-- Document Title --}}
            <div>
                <h2 class="document-title">PURCHASE</h2>
                <h3 class="copy-label">{{ $copyType }}</h3>
            </div>

            {{-- Supplier and Purchase Information --}}
            <table class="information-grid">
                <tr>
                    <td>
                        <div class="information-card">
                            <h4>Supplier Information</h4>

                            <div class="information-row">
                                <span class="field-label">Supplier Company</span>
                                <span class="separator">:</span>
                                <strong>{{ $supplierCompany->name ?? '—' }}</strong>
                            </div>

                            <div class="information-row">
                                <span class="field-label">Supplier</span>
                                <span class="separator">:</span>
                                <strong>{{ $supplier->name ?? '—' }}</strong>
                            </div>

                            <div class="information-row">
                                <span class="field-label">Address</span>
                                <span class="separator">:</span>
                                <strong>{{ data_get($supplier, 'address', data_get($supplierCompany, 'address', '—')) }}</strong>
                            </div>

                            <div class="information-row">
                                <span class="field-label">Phone</span>
                                <span class="separator">:</span>
                                <strong>{{ data_get($supplier, 'phone', data_get($supplierCompany, 'phone', '—')) }}</strong>
                            </div>

                            <div class="information-row">
                                <span class="field-label">Email</span>
                                <span class="separator">:</span>
                                <strong>{{ data_get($supplier, 'email', data_get($supplierCompany, 'email', '—')) }}</strong>
                            </div>
                        </div>
                    </td>

                    <td>
                        <div class="information-card">
                            <h4>Purchase Information</h4>

                            <div class="information-row">
                                <span class="field-label">Receipt No</span>
                                <span class="separator">:</span>
                                <strong>{{ $purchase->receipt_no ?? '—' }}</strong>
                            </div>

                            <div class="information-row">
                                <span class="field-label">Date</span>
                                <span class="separator">:</span>
                                <strong>
                                    {{ $purchase->receipt_date ? \Carbon\Carbon::parse($purchase->receipt_date)->format('d-M-Y') : '—' }}
                                </strong>
                            </div>

                            <div class="information-row">
                                <span class="field-label">Branch</span>
                                <span class="separator">:</span>
                                <strong>{{ $branch->name ?? '—' }}</strong>
                            </div>

                            <div class="information-row">
                                <span class="field-label">Payment Status</span>
                                <span class="separator">:</span>
                                <strong>{{ $purchase->payment_status ?? '—' }}</strong>
                            </div>

                            <div class="information-row">
                                <span class="field-label">Prepared By</span>
                                <span class="separator">:</span>
                                <strong>{{ $printedBy }}</strong>
                            </div>
                        </div>
                    </td>
                </tr>
            </table>

            {{-- Product Table --}}
            <table class="items">
                <colgroup>
                    <col style="width: 30px">
                    <col style="width: 75px">
                    <col>
                    <col style="width: 65px">
                    <col style="width: 40px">
                    <col style="width: 45px">
                    <col style="width: 85px">
                    <col style="width: 90px">
                </colgroup>

                <thead>
                    <tr>
                        <th>SN</th>
                        <th>Part No</th>
                        <th>Product Description</th>
                        <th>Warranty</th>
                        <th class="number">Qty</th>
                        <th>UOM</th>
                        <th class="number">Unit Price</th>
                        <th class="number">Amount</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($purchase->items as $item)
                        @php
                            $product = $item->product;
                            $serials = $item->serialNumbers->pluck('serial_no')->implode(', ');
                            $model = data_get($product, 'model', data_get($product, 'model_no', ''));
                            $sku = data_get($product, 'sku', '');
                        @endphp

                        <tr>
                            <td class="center">{{ $loop->iteration }}</td>
                            <td>{{ $product->sku ?? '—' }}</td>

                            <td>
                                <div class="product-name">{{ $product->name ?? '—' }}</div>

                                <div class="product-details">
                                    @if ($model)
                                        Model: {{ $model }}
                                    @endif

                                    @if ($sku)
                                        {{ $model ? ' | ' : '' }}SKU: {{ $sku }}
                                    @endif

                                    @if ($serials)
                                        <br>S/N: {{ $serials }}
                                    @endif

                                    @if (!$model && !$sku && !$serials && $product->description)
                                        {{ $product->description }}
                                    @endif
                                </div>
                            </td>

                            <td>{{ $product->warranty_days ?? '—' }} Days</td>
                            <td class="number">{{ number_format($item->qty, 2) }}</td>
                            <td class="center">{{ $product->unit ?? '—' }}</td>
                            <td class="number">{{ $currency }} {{ number_format($item->rate, 2) }}</td>
                            <td class="number">{{ $currency }} {{ number_format($item->amount, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="center">No product found</td>
                        </tr>
                    @endforelse

                    @if ($purchase->items->isNotEmpty())
                        <tr class="total-qty-row">
                            <td colspan="3"></td>
                            <td colspan="2" class="number">
                                <strong>Total Qty: {{ number_format($purchase->items->sum('qty'), 2) }}</strong>
                            </td>
                            <td colspan="3"></td>
                        </tr>
                    @endif
                </tbody>
            </table>

            {{-- Summary --}}
            <table class="summary-section">
                <tr>
                    <td class="amount-words">
                        <strong>Amount in Words:</strong>
                        <p>{{ $amountInWords }}</p>

                        <div class="payment-status">
                            <strong style="display:inline;">Payment Status:</strong>
                            {{ $purchase->payment_status ?? 'Pending' }}
                        </div>
                    </td>

                    <td class="totals-cell">
                        <table class="totals">
                            <tr>
                                <td>Sub Total</td>
                                <td class="number">{{ $currency }} {{ number_format($purchase->sub_total, 2) }}
                                </td>
                            </tr>
                            <tr>
                                <td>Discount</td>
                                <td class="number">{{ $currency }} {{ number_format($purchase->discount, 2) }}
                                </td>
                            </tr>
                            <tr>
                                <td>VAT</td>
                                <td class="number">{{ $currency }} {{ number_format($purchase->vat, 2) }}</td>
                            </tr>
                            <tr class="grand-total">
                                <td>Grand Total</td>
                                <td class="number">{{ $currency }} {{ number_format($purchase->total_amount, 2) }}
                                </td>
                            </tr>
                            <tr class="paid">
                                <td>Paid Amount</td>
                                <td class="number">{{ $currency }} {{ number_format($purchase->paid_amount, 2) }}
                                </td>
                            </tr>
                            <tr class="due">
                                <td>Due Amount</td>
                                <td class="number">{{ $currency }} {{ number_format($purchase->due_amount, 2) }}
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>

            {{-- Payment History --}}
            @if ($payments->isNotEmpty())
                <section class="payment-section">
                    <h3 class="section-title">{{ __('common.payment_history') }}</h3>

                    <table class="payment-table">
                        <thead>
                            <tr>
                                <th style="width: 7%;">SL</th>
                                <th style="width: 16%;">{{ __('common.date') }}</th>
                                <th style="width: 18%;">{{ __('common.payment_type') }}</th>
                                <th style="width: 24%;">{{ __('common.account') }}</th>
                                <th style="width: 15%;" class="number">{{ __('common.amount') }}</th>
                                <th style="width: 20%;">{{ __('common.note') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($payments as $payment)
                                <tr>
                                    <td class="center">{{ $loop->iteration }}</td>
                                    <td>
                                        {{ $payment->payment_date ? \Illuminate\Support\Carbon::parse($payment->payment_date)->format('d-M-Y') : '—' }}
                                    </td>
                                    <td>{{ $payment->paymentType->name ?? '—' }}</td>
                                    <td>
                                        {{ $payment->account->account_name ?? ($payment->account->name ?? '—') }}
                                        @if ($payment->account?->account_number)
                                            <br>
                                            <small>
                                                {{ __('common.account_colon') }}
                                                {{ $payment->account->account_number }}
                                            </small>
                                        @endif
                                    </td>
                                    <td class="number">{{ $currency }} {{ number_format($payment->amount, 2) }}
                                    </td>
                                    <td>{{ $payment->note ?? '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </section>
            @endif

            {{-- Remarks --}}
            <div class="remarks-box">
                <strong>Remarks / Delivery Notes:</strong>
                <span>{{ $purchase->remarks ?: '—' }}</span>
            </div>

            {{-- Signatures --}}
            <table class="signature-section">
                <tr>
                    <td>
                        <div class="signature">Received By / Supplier Signature</div>
                    </td>
                    <td>
                        <div class="signature">Authorised Signature &amp; Company Seal</div>
                    </td>
                </tr>
            </table>

        </main>
    </body>

</html>
