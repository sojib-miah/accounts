<!doctype html>
<html lang="{{ app()->getLocale() }}">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>
            {{ __('common.purchase_details') }} - {{ $purchase->receipt_no }}
        </title>
        <!-- Favicon -->
        <link rel="icon" type="image/x-icon"
            href="{{ optional(setting())->favaicon ? asset('uploads/settings/' . setting()->favaicon) : asset('default-favicon.png') }}" />
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@400;500;600;700&display=swap"
            rel="stylesheet">

        <style>
            @page {
                size: A4 portrait;
                margin: 10px;
            }

            * {
                box-sizing: border-box;
            }

            body {
                margin: 0;
                padding: 15px;
                background: #eef1f6;
                color: #263445;
                font: 11px "Noto Sans Bengali", "Nirmala UI", Arial, sans-serif;
            }

            .toolbar {
                max-width: 1000px;
                margin: 0 auto 15px;
                display: flex;
                align-items: center;
                flex-wrap: wrap;
                gap: 10px;
                background: #fff;
                padding: 12px 15px;
                border-radius: 8px;
                box-shadow: 0 2px 8px rgba(0, 0, 0, .06);
            }

            .toolbar select,
            .toolbar button,
            .toolbar a {
                padding: 8px 12px;
                border: 1px solid #d6dce5;
                border-radius: 5px;
                background: #fff;
                color: #263445;
                font-size: 12px;
                text-decoration: none;
                cursor: pointer;
            }

            .payment-section {
                margin-top: 18px;
                page-break-inside: avoid;
            }

            .payment-table {
                width: 100%;
                table-layout: fixed;
                border-collapse: collapse;
                margin-top: 8px;
            }

            .payment-table th,
            .payment-table td {
                padding: 7px 6px;
                border: 1px solid #cbd4df;
                text-align: left;
                font-size: 9px;
                overflow-wrap: break-word;
            }

            .payment-table th {
                background: #edf2fa;
                color: #30465f;
                font-weight: 700;
                text-transform: uppercase;
            }

            .toolbar button {
                background: #24598b;
                color: #fff;
                border-color: #24598b;
            }

            .toolbar a.pdf-btn {
                background: #b42318;
                color: #fff;
                border-color: #b42318;
            }

            .sheet {
                width: 210mm;
                min-height: 297mm;
                margin: auto;
                padding: 10px 10mm;
                background: #fff;
                display: flex;
                flex-direction: column;
            }

            /* Company Header */

            .company-header {
                display: flex;
                align-items: center;
                gap: 12px;
                padding-bottom: 10px;
                border-bottom: 3px solid #24598b;
                margin-bottom: 12px;
            }

            .company-logo {
                width: 58px;
                height: 58px;
                object-fit: contain;
                flex-shrink: 0;
            }

            .logo-placeholder {
                width: 58px;
                height: 58px;
                border: 2px solid #24598b;
                border-radius: 10px;
                display: flex;
                align-items: center;
                justify-content: center;
                color: #24598b;
                font-weight: 700;
                font-size: 15px;
                flex-shrink: 0;
            }

            .company-info {
                flex: 1;
            }

            .company-info h1 {
                margin: 0 0 3px;
                font-size: 20px;
                color: #24598b;
                font-weight: 700;
            }

            .company-info p {
                margin: 2px 0;
                font-size: 9px;
                color: #465466;
            }

            /* Document Title */

            .document-title {
                text-align: center;
                font-size: 21px;
                font-weight: 700;
                color: #24598b;
                margin: 2px 0 12px;
                text-transform: uppercase;
            }

            .document-title span {
                font-weight: 400;
            }

            /* Supplier and Purchase Information */

            .information-grid {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 12px;
                margin-bottom: 15px;
            }

            .information-card {
                border: 1px solid #d8dee8;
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
                display: grid;
                grid-template-columns: 105px 10px 1fr;
                margin-bottom: 5px;
                font-size: 10px;
                line-height: 1.5;
            }

            .information-row strong {
                font-weight: 600;
            }

            /* Product Table */

            .items {
                width: 100%;
                border-collapse: collapse;
                margin-top: 2px;
            }

            .items th,
            .items td {
                border: 1px solid #cbd4df;
                padding: 8px 6px;
                vertical-align: top;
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
            }

            .number {
                text-align: right !important;
                white-space: nowrap;
            }

            .center {
                text-align: center !important;
            }

            /* Totals and Amount in Words */

            .summary-section {
                display: grid;
                grid-template-columns: 1fr 48%;
                gap: 15px;
                margin-top: 15px;
            }

            .amount-words {
                padding-top: 4px;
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
            }

            .payment-status {
                font-size: 10px;
                margin-top: 10px;
            }

            .totals {
                width: 100%;
                border-collapse: collapse;
            }

            .totals td {
                padding: 7px 5px;
                border-bottom: 1px solid #dce2e9;
                font-size: 10px;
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

            /* Remarks */

            .remarks-box {
                border: 1px solid #d8dee8;
                padding: 10px;
                margin-top: 20px;
                min-height: 48px;
                font-size: 10px;
                line-height: 1.6;
            }

            .remarks-box strong {
                color: #24598b;
            }

            /* Signature */

            .signature-section {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 60px;
                margin-top: auto;
                padding-top: 55px;
                page-break-inside: avoid;
            }

            .signature {
                text-align: center;
                border-top: 1px solid #263445;
                padding-top: 7px;
                font-size: 10px;
            }

            /* Footer */

            .document-footer {
                border-top: 1px solid #cbd4df;
                margin-top: 28px;
                padding-top: 8px;
                display: flex;
                justify-content: space-between;
                gap: 10px;
                font-size: 8px;
                color: #687586;
                line-height: 1.5;
            }

            .document-footer .footer-left {
                flex: 1;
            }

            .document-footer .footer-right {
                text-align: right;
            }

            /* Classic Design */

            .design-classic .company-header {
                border-bottom: 4px double #222;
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
                border-color: #999;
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
                padding-top: 35px;
            }

            /* Without Header */

            .without-header .company-header {
                display: none;
            }

            .without-header .document-title {
                margin-top: 0;
            }

            @media screen and (max-width: 800px) {
                body {
                    padding: 8px;
                }

                .sheet {
                    width: 100%;
                    min-height: 0;
                    padding: 15px;
                    overflow-x: auto;
                }

                .items {
                    min-width: 750px;
                }

                .information-grid {
                    grid-template-columns: 1fr;
                }

                .summary-section {
                    grid-template-columns: 1fr;
                }
            }

            @media print {
                @page {
                    size: A4 portrait;
                    margin: 10px;
                }

                body {
                    padding: 0;
                    margin: 0;
                    background: #fff;
                    -webkit-print-color-adjust: exact;
                    print-color-adjust: exact;
                }

                .toolbar {
                    display: none !important;
                }

                .sheet {
                    width: 100%;
                    min-height: 0;
                    margin: 0;
                    padding: 10px 10mm;
                    box-shadow: none;
                }

                thead {
                    display: table-header-group;
                }

                tr,
                .information-card,
                .summary-section,
                .signature-section {
                    break-inside: avoid;
                }

                .document-footer {
                    break-inside: avoid;
                }
            }
        </style>
    </head>

    @php
        $design = $design ?? request('design', 'modern');
        $header = request('header', 'yes');

        $design = in_array($design, ['modern', 'classic', 'compact']) ? $design : 'modern';

        $header = in_array($header, ['yes', 'no']) ? $header : 'yes';

        $company = $purchase->company;
        $branch = $purchase->branch;
        $supplier = $purchase->supplier;
        $supplierCompany = $purchase->customerCompany;

        $totalQty = (float) ($purchase->total_qty ?? $purchase->items->sum('qty'));

        $amountInWords = numberToWords($purchase->total_amount);
        $printedBy = data_get($purchase, 'creator.name', 'Admin');

        $currency = $receipt->currency ?? 'BDT';
        $money = fn($amount) => $currency . ' ' . number_format((float) $amount, 2);
        $payments = $purchase->payments ?? collect();
    @endphp

    <body>

        {{-- Toolbar --}}
        <div class="toolbar no-print">

            <label for="design"><strong>Print Design:</strong></label>

            <select id="design">
                <option value="modern" @selected($design === 'modern')>Modern</option>
                <option value="classic" @selected($design === 'classic')>Classic</option>
                <option value="compact" @selected($design === 'compact')>Compact</option>
            </select>

            <label for="header"><strong>Company Header:</strong></label>

            <select id="header">
                <option value="yes" @selected($header === 'yes')>With Header</option>
                <option value="no" @selected($header === 'no')>Without Header</option>
            </select>

            <button type="button" onclick="window.print()">
                <i class="fa fa-print"></i>
                {{ __('common.print_receipt') }}
            </button>

            <a href="{{ route('purchase.pdf', ['purchase' => $purchase->id, 'design' => $design, 'header' => $header]) }}"
                target="_blank">
                Download PDF
            </a>

        </div>

        {{-- Document --}}
        <main class="sheet design-{{ $design }} {{ $header === 'no' ? 'without-header' : '' }}">

            {{-- Company Header --}}
            <header class="company-header" style="margin-top: 50px;">

                @if (optional(setting())->logo)
                    <img class="company-logo" src="{{ asset('uploads/settings/' . setting()->logo) }}"
                        alt="Company Logo">
                @else
                    <div class="logo-placeholder">BIMS</div>
                @endif

                <div class="company-info">
                    <h1>{{ $company->name ?? config('app.name') }}</h1>

                    <p>
                        {{ data_get($company, 'address', data_get($branch, 'address', '')) }}
                    </p>

                    <p>
                        Phone: {{ data_get($company, 'phone', data_get($branch, 'phone_one', '')) }}
                        · Email: {{ data_get($company, 'email', data_get($branch, 'email', '')) }}
                        · Web: {{ data_get($company, 'website', '') }}
                    </p>

                    <p>
                        BIN: {{ data_get($company, 'bin', '—') }}
                        · Trade License: {{ data_get($company, 'trade_license', '—') }}
                    </p>
                </div>
            </header>

            {{-- Document Title --}}
            <div>
                <h2 class="document-title">
                    PURCHASE <span>/ RECEIPT</span>
                </h2>
                <h3 style="text-align: center">ORIGINAL</h3>
            </div>

            {{-- Supplier and Purchase Information --}}
            <section class="information-grid">

                {{-- Supplier --}}
                <div class="information-card">
                    <h4>Supplier Information</h4>

                    <div class="information-row">
                        <span>Supplier Company</span>
                        <span>:</span>
                        <strong>{{ $supplierCompany->name ?? '—' }}</strong>
                    </div>

                    <div class="information-row">
                        <span>Supplier</span>
                        <span>:</span>
                        <strong>{{ $supplier->name ?? '—' }}</strong>
                    </div>

                    <div class="information-row">
                        <span>Address</span>
                        <span>:</span>
                        <strong>{{ data_get($supplier, 'address', data_get($supplierCompany, 'address', '—')) }}</strong>
                    </div>

                    <div class="information-row">
                        <span>Phone</span>
                        <span>:</span>
                        <strong>{{ data_get($supplier, 'phone', data_get($supplierCompany, 'phone', '—')) }}</strong>
                    </div>

                    <div class="information-row">
                        <span>Email</span>
                        <span>:</span>
                        <strong>{{ data_get($supplier, 'email', data_get($supplierCompany, 'email', '—')) }}</strong>
                    </div>
                </div>

                {{-- Purchase Information --}}
                <div class="information-card">
                    <h4>Purchase Information</h4>

                    <div class="information-row">
                        <span>Receipt No</span>
                        <span>:</span>
                        <strong>{{ $purchase->receipt_no ?? '—' }}</strong>
                    </div>

                    <div class="information-row">
                        <span>Date</span>
                        <span>:</span>
                        <strong>
                            {{ $purchase->receipt_date ? \Carbon\Carbon::parse($purchase->receipt_date)->format('d-M-Y') : '—' }}
                        </strong>
                    </div>

                    <div class="information-row">
                        <span>Branch</span>
                        <span>:</span>
                        <strong>{{ $branch->name ?? '—' }}</strong>
                    </div>

                    <div class="information-row">
                        <span>Payment Status</span>
                        <span>:</span>
                        <strong>{{ $purchase->payment_status ?? '—' }}</strong>
                    </div>

                    <div class="information-row">
                        <span>Prepared By</span>
                        <span>:</span>
                        <strong>{{ $printedBy }}</strong>
                    </div>
                </div>

            </section>

            {{-- Product Table --}}
            <table class="items">

                <thead>
                    <tr>
                        <th width="30">SN</th>
                        <th width="75">Part No</th>
                        <th>Product Description</th>
                        <th width="65">Warranty</th>
                        <th width="40" class="number">Qty</th>
                        <th width="45">UOM</th>
                        <th width="85" class="number">Unit Price</th>
                        <th width="90" class="number">Amount</th>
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

                            <td>
                                {{ $product->sku ?? '—' }}
                            </td>

                            <td>
                                <div class="product-name">
                                    {{ $product->name ?? '—' }}
                                </div>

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

                            <td class="number">
                                {{ number_format($item->qty, 2) }}
                            </td>

                            <td class="center">
                                {{ $product->unit ?? '—' }}
                            </td>

                            <td class="number">
                                ৳ {{ number_format($item->rate, 2) }}
                            </td>

                            <td class="number">
                                ৳ {{ number_format($item->amount, 2) }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="center">
                                No product found
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

            {{-- Summary --}}
            <section class="summary-section">

                <div class="amount-words">

                    <strong>Amount in Words:</strong>

                    <p>
                        {{ $amountInWords }}
                    </p>

                    <div class="payment-status">
                        <strong style="display:inline;">Payment Status:</strong>
                        {{ $purchase->payment_status ?? 'Pending' }}
                    </div>

                </div>

                <table class="totals">

                    <tr>
                        <td>Sub Total</td>
                        <td class="number">
                            ৳ {{ number_format($purchase->sub_total, 2) }}
                        </td>
                    </tr>

                    <tr>
                        <td>Discount</td>
                        <td class="number">
                            ৳ {{ number_format($purchase->discount, 2) }}
                        </td>
                    </tr>

                    <tr>
                        <td>VAT</td>
                        <td class="number">
                            ৳ {{ number_format($purchase->vat, 2) }}
                        </td>
                    </tr>

                    <tr class="grand-total">
                        <td>Grand Total</td>
                        <td class="number">
                            ৳ {{ number_format($purchase->total_amount, 2) }}
                        </td>
                    </tr>

                    <tr class="paid">
                        <td>Paid Amount</td>
                        <td class="number">
                            ৳ {{ number_format($purchase->paid_amount, 2) }}
                        </td>
                    </tr>

                    <tr class="due">
                        <td>Due Amount</td>
                        <td class="number">
                            ৳ {{ number_format($purchase->due_amount, 2) }}
                        </td>
                    </tr>

                </table>

            </section>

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
                                    <td>{{ $payment->payment_date ? \Illuminate\Support\Carbon::parse($payment->payment_date)->format('d-M-Y') : '—' }}
                                    </td>
                                    <td>{{ $payment->paymentType->name ?? '—' }}</td>
                                    <td>
                                        {{ $payment->account->account_name ?? ($payment->account->name ?? '—') }}
                                        @if ($payment->account?->account_number)
                                            <br><small>{{ __('common.account_colon') }}
                                                {{ $payment->account->account_number }}</small>
                                        @endif
                                    </td>
                                    <td class="number">{{ $money($payment->amount) }}</td>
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
                {{ $purchase->remarks ?: '—' }}
            </div>

            {{-- Signatures --}}
            <section class="signature-section">

                <div class="signature">
                    Received By / Supplier Signature
                </div>

                <div class="signature">
                    Authorised Signature & Company Seal
                </div>

            </section>

            {{-- Footer --}}
            <footer class="document-footer" style="margin-bottom: 50px;">

                <div class="footer-left">
                    <strong>{{ $company->name ?? config('app.name') }}</strong>
                    · {{ data_get($company, 'address', data_get($branch, 'address', '')) }}
                    · {{ data_get($company, 'phone', data_get($branch, 'phone_one', '')) }}
                    <br>
                    {{ data_get($company, 'website', '') }}
                </div>

                <div class="footer-right">
                    Printed by: {{ $printedBy }}
                    · {{ now()->format('d-M-Y h:i A') }}
                    <br>
                    Page 1 of 1
                </div>

            </footer>

        </main>

        <script>
            const designSelect = document.getElementById('design');
            const headerSelect = document.getElementById('header');
            const sheet = document.querySelector('.sheet');
            const pdfLink = document.getElementById('purchase-pdf-link');

            const pdfBase = @json(route('purchase.pdf', ['purchase' => $purchase->id]));

            function updatePrintDesign() {
                const design = designSelect.value;
                const header = headerSelect.value;

                sheet.classList.remove(
                    'design-modern',
                    'design-classic',
                    'design-compact',
                    'without-header'
                );

                sheet.classList.add('design-' + design);

                if (header === 'no') {
                    sheet.classList.add('without-header');
                }

                pdfLink.href = pdfBase +
                    '?design=' + encodeURIComponent(design) +
                    '&header=' + encodeURIComponent(header);
            }

            designSelect.addEventListener('change', updatePrintDesign);
            headerSelect.addEventListener('change', updatePrintDesign);

            updatePrintDesign();
        </script>

    </body>

</html>
