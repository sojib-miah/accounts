<!doctype html>
<html lang="{{ app()->getLocale() }}">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>
            {{ __('common.purchase_details') }} - {{ document_number($purchase->po_no ?? $purchase->receipt_no, 'PO-') }}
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
                margin: {{ ($design ?? '') === 'pos' ? '3mm' : '0' }};
            }

            @page pos {
                size: 80mm auto;
                margin: 3mm;
            }

            * {
                box-sizing: border-box;
            }

            body {
                margin: 0;
                padding: 0;
                color: #263445;
                background: #fff;
                font: 10px "DejaVu Sans", sans-serif;
            }

            .toolbar {
                display: none !important;
            }

            .sheet {
                width: 190mm;
                margin: 0 auto;
                padding: 20px 0;
                background: #fff;
            }

            .company-header {
                width: 100%;
                margin: 0 0 12px;
                padding: 0 0 10px;
                border-bottom: 3px solid #24598b;
            }

            .company-header table {
                width: 100%;
                border-collapse: collapse;
                table-layout: fixed;
            }

            .company-header td {
                border: 0;
                padding: 0;
                vertical-align: middle;
            }

            .company-logo {
                width: auto;
                height: auto;
                max-width: 150px;
                max-height: 58px;
            }

            .company-header td.logo-cell {
                width: 70px;
            }

            .logo-placeholder {
                width: 58px;
                height: 58px;
                display: block;
            }

            .logo-placeholder {
                border: 2px solid #24598b;
                border-radius: 8px;
                color: #24598b;
                font-weight: bold;
                font-size: 15px;
                text-align: center;
                padding-top: 18px;
            }

            .company-info h1 {
                margin: 0 0 3px;
                font-size: 20px;
                color: #102f4d;
                font-weight: bold;
            }

            .company-info p {
                margin: 2px 0;
                font-size: 9px;
                color: #172334;
                font-weight: bold;
            }

            .document-title {
                text-align: center;
                font-size: 21px;
                font-weight: bold;
                color: #24598b;
                margin: 2px 0 8px;
                text-transform: uppercase;
            }

            #purchase-copy-label {
                text-align: center;
                font-size: 12px;
                font-weight: bold;
                margin: 0 0 12px;
            }

            .information-grid {
                width: 100%;
                border-collapse: separate;
                border-spacing: 10px 0;
                table-layout: fixed;
                margin: 0 -10px 15px;
            }

            .information-grid td {
                width: 50%;
                padding: 0;
                border: 0;
                vertical-align: top;
            }

            .information-card {
                border: 1px solid #24598b;
                border-radius: 5px;
                padding: 10px 12px;
                min-height: 45mm;
                height: auto;
            }

            .information-card h4 {
                margin: 0 0 9px;
                color: #24598b;
                font-size: 10px;
                font-weight: bold;
                text-transform: uppercase;
            }

            .information-row {
                display: table;
                table-layout: auto;
                width: 100%;
                margin: 0 0 5px;
                font-size: 9px;
                line-height: 1.5;
            }

            .information-row span:first-child {
                display: table-cell;
                width: 70px;
                min-width: 70px;
                vertical-align: top;
                white-space: normal;
            }

            .information-row span:nth-child(2) {
                display: table-cell;
                width: 8px;
                min-width: 8px;
                padding-right: 2px;
                vertical-align: top;
            }

            .information-row strong {
                display: table-cell;
                width: auto;
                vertical-align: top;
                font-weight: bold;
                overflow-wrap: break-word;
                word-wrap: break-word;
            }

            .items {
                width: 100%;
                table-layout: fixed;
                border-collapse: collapse;
                margin-top: 2px;
            }

            .items th,
            .items td {
                border: 1px solid #24598b;
                padding: 7px 4px;
                vertical-align: top;
                overflow-wrap: break-word;
            }

            .items th {
                background: #edf2fa;
                color: #30465f;
                font-size: 8px;
                font-weight: bold;
                text-transform: uppercase;
                white-space: normal;
            }

            .items td {
                font-size: 9px;
                font-weight: bold;
            }

            .items th:nth-child(1),
            .items td:nth-child(1) {
                width: 4%;
            }

            .items th:nth-child(2),
            .items td:nth-child(2) {
                width: 10%;
            }

            .items th:nth-child(3),
            .items td:nth-child(3) {
                width: 23%;
            }

            .items th:nth-child(4),
            .items td:nth-child(4) {
                width: 9%;
            }

            .items th:nth-child(5),
            .items td:nth-child(5) {
                width: 7%;
            }

            .items th:nth-child(6),
            .items td:nth-child(6) {
                width: 6%;
            }

            .items th:nth-child(7),
            .items td:nth-child(7) {
                width: 12%;
            }

            .items th:nth-child(8),
            .items td:nth-child(8) {
                width: 7%;
            }

            .items th:nth-child(9),
            .items td:nth-child(9) {
                width: 10%;
            }

            .items th:nth-child(10),
            .items td:nth-child(10) {
                width: 12%;
            }

            .items .product-name {
                font-weight: bold;
                font-size: 9px;
            }

            .items .product-details {
                color: #657386;
                font-size: 8px;
                margin-top: 4px;
                line-height: 1.5;
                font-weight: normal;
            }

            .number {
                text-align: right !important;
                white-space: nowrap;
            }

            .center {
                text-align: center !important;
            }

            .summary-section {
                width: 100%;
                margin-top: 15px;
                border-collapse: collapse;
                table-layout: fixed;
            }

            .summary-section>tbody>tr>td {
                border: 0;
                padding: 0;
                vertical-align: top;
            }

            .summary-section>tbody>tr>td:first-child {
                width: 52%;
                padding: 4px 14px 0 0;
            }

            .summary-section>tbody>tr>td:last-child {
                width: 48%;
            }

            .amount-words strong {
                display: block;
                color: #24598b;
                font-size: 10px;
                margin-bottom: 5px;
            }

            .amount-words p {
                font-size: 9px;
                margin: 0 0 12px;
                line-height: 1.6;
            }

            .payment-status {
                font-size: 9px;
                margin-top: 10px;
            }

            .totals {
                width: 100%;
                border-collapse: collapse;
                table-layout: fixed;
            }

            .totals td {
                padding: 6px 5px;
                border-bottom: 1px solid #24598b;
                font-size: 9px;
                font-weight: bold;
            }

            .totals .grand-total td {
                color: #24598b;
                font-size: 13px;
                border-bottom: 2px solid #24598b;
            }

            .totals .paid td {
                color: #16804a;
            }

            .totals .due td {
                color: #c0392b;
                font-weight: bold;
            }

            .payment-section {
                margin-top: 18px;
            }

            .section-title {
                color: #24598b;
                font-size: 10px;
            }

            .payment-table {
                width: 100%;
                table-layout: fixed;
                border-collapse: collapse;
                margin-top: 8px;
            }

            .payment-table th,
            .payment-table td {
                padding: 6px 4px;
                border: 1px solid #24598b;
                text-align: left;
                font-size: 8px;
                overflow-wrap: break-word;
            }

            .payment-table th {
                background: #edf2fa;
                color: #30465f;
                font-weight: bold;
                text-transform: uppercase;
            }

            .remarks-box {
                border: 1px solid #24598b;
                padding: 10px;
                margin-top: 20px;
                min-height: 48px;
                font-size: 9px;
                line-height: 1.6;
            }

            .remarks-box strong {
                color: #24598b;
            }

            .remarks-box span {
                font-size: 8px;
                font-weight: bold;
            }

            .signature-section {
                width: 100%;
                margin-top: 85px;
                border-collapse: separate;
                border-spacing: 55px 0;
                table-layout: fixed;
                page-break-inside: avoid;
            }

            .signature-section td {
                width: 50%;
                padding: 7px 4px 0;
                border-top: 1px solid #24598b;
                text-align: center;
                font-size: 9px;
                font-weight: bold;
            }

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
                margin-top: 35px;
            }

            .without-header .company-header {
                display: none;
            }

            .without-header.sheet {
                padding-top: 120px;
                padding-bottom: 70px;
            }

            .without-header .document-title {
                margin-top: 0;
            }

            .design-pos.sheet {
                page: pos;
                width: 74mm;
                margin: 0 auto;
                padding: 7mm 0;
                font-size: 8px;
                border-top: 3px solid #24598b;
            }

            .design-pos .company-header {
                text-align: center;
            }

            .design-pos .company-header table,
            .design-pos .company-header tbody,
            .design-pos .company-header tr,
            .design-pos .company-header td {
                display: block;
                width: 100%;
                text-align: center;
            }

            .design-pos .company-logo {
                display: block;
                margin: 0 auto;
                max-width: 100px;
                max-height: 38px;
            }

            .design-pos .logo-placeholder {
                margin: 0 auto 6px;
            }

            .design-pos .company-info h1 {
                font-size: 15px;
            }

            .design-pos .company-info p {
                font-size: 7px;
            }

            .design-pos .information-grid,
            .design-pos .information-grid tbody,
            .design-pos .information-grid tr,
            .design-pos .information-grid td {
                display: block;
                width: 100%;
            }

            .design-pos .information-grid {
                margin: 0 0 8px;
                border-spacing: 0;
            }

            .design-pos .information-card {
                min-height: 0;
                margin-bottom: 7px;
                padding: 7px;
            }

            .design-pos .information-row {
                display: block;
                font-size: 7px;
            }

            .design-pos .information-row span:first-child,
            .design-pos .information-row span:nth-child(2),
            .design-pos .information-row strong {
                display: inline;
                width: auto;
            }

            .design-pos .items th,
            .design-pos .items td {
                padding: 4px 2px;
                font-size: 7px;
                white-space: normal;
            }

            .design-pos .items th:nth-child(2),
            .design-pos .items td:nth-child(2),
            .design-pos .items th:nth-child(4),
            .design-pos .items td:nth-child(4),
            .design-pos .items th:nth-child(6),
            .design-pos .items td:nth-child(6),
            .design-pos .items th:nth-child(8),
            .design-pos .items td:nth-child(8),
            .design-pos .items th:nth-child(9),
            .design-pos .items td:nth-child(9) {
                display: none;
            }

            .design-pos .summary-section,
            .design-pos .summary-section>tbody,
            .design-pos .summary-section>tbody>tr,
            .design-pos .summary-section>tbody>tr>td,
            .design-pos .summary-section>tr,
            .design-pos .summary-section>tr>td {
                display: block;
                width: 100%;
            }

            .design-pos .items .number,
            .design-pos .payment-table .number {
                white-space: nowrap;
            }

            .design-pos .items .product-name,
            .design-pos .items .product-details {
                font-size: 7px;
            }

            .design-pos .summary-section>tbody>tr>td:first-child {
                padding: 0 0 7px;
            }

            .design-pos .payment-table th,
            .design-pos .payment-table td {
                font-size: 6.5px;
                padding: 3px 2px;
            }

            .design-pos .remarks-box {
                min-height: 0;
                margin-top: 10px;
                padding: 7px;
            }

            .design-pos .signature-section {
                margin-top: 18px;
            }

            .design-pos .signature-section td {
                display: block;
                width: 100%;
                margin-top: 15px;
            }

            .design-pos.without-header.sheet {
                padding-top: 120px;
                padding-bottom: 70px;
            }

            .items tr,
            .payment-table tr,
            .information-card,
            .remarks-box,
            .signature-section {
                page-break-inside: avoid;
            }
        </style>
    </head>

    @php
        $design = $design ?? request('design', 'modern');
        $header = $header ?? request('header', 'yes');

        $design = in_array($design, ['modern', 'classic', 'compact', 'pos'], true) ? $design : 'modern';

        $header = in_array($header, ['yes', 'no']) ? $header : 'yes';

        $logoPath = optional(setting())->logo ? public_path('uploads/settings/' . setting()->logo) : null;

        $logoData =
            $logoPath && is_file($logoPath)
                ? 'data:' .
                    (mime_content_type($logoPath) ?: 'image/png') .
                    ';base64,' .
                    base64_encode(file_get_contents($logoPath))
                : null;

        $company = $purchase->company;
        $branch = $purchase->branch;
        $supplier = $purchase->supplier;
        $supplierCompany = $purchase->customerCompany;

        $totalQty = (float) ($purchase->total_qty ?? $purchase->items->sum('qty'));

        $amountInWords = numberToWords($purchase->total_amount);
        $printedBy = data_get($purchase, 'creator.name', 'Admin');

        $currency = $purchase->currency ?? 'BDT';
        $money = fn($amount) => $currency . ' ' . format_number((float) $amount, 2);
        $payments = $purchase->payments ?? collect();
    @endphp

    <body>
        {{-- Document --}}
        <main class="sheet design-{{ $design }} {{ $header === 'no' ? 'without-header' : '' }}">
            {{-- Company Header --}}
            <header class="company-header">
                <table>
                    <tr>
                        <td class="logo-cell">
                            @if ($logoData)
                                <img class="company-logo" src="{{ $logoData }}" alt="Company Logo">
                            @else
                                <div class="logo-placeholder">BIMS</div>
                            @endif
                        </td>
                        <td class="company-info">
                            <h1>{{ $company->name ?? config('app.name') }}</h1>

                            <p>
                                {{ data_get($company, 'address', data_get($branch, 'address', '')) }}
                            </p>

                            <p>
                                Phone: {{ data_get($company, 'phone', data_get($branch, 'phone_one', '')) }}
                                · Email: {{ data_get($company, 'email', data_get($branch, 'email', '')) }}
                                {{ data_get($company, 'website') ? '· Web: ' . data_get($company, 'website') : '' }}
                            </p>

                            <p>
                                BIN: {{ data_get($company, 'bin', '—') }}
                                · Trade License: {{ data_get($company, 'trade_license', '—') }}
                            </p>
                        </td>
                    </tr>
                </table>
            </header>
            {{-- Document Title --}}
            <div>
                <h2 class="document-title">
                    PURCHASE
                </h2>

                <h3 id="purchase-copy-label" style="text-align: center;">
                    {{ strtoupper($copyType ?? request('copy', 'ORIGINAL')) }}
                </h3>
            </div>
            {{-- Supplier and Purchase Information --}}
            <table class="information-grid">
                <tr>
                    <td>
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
                    </td>
                    <td>
                        {{-- Purchase Information --}}
                        <div class="information-card">
                            <h4>Purchase Information</h4>

                            <div class="information-row">
                                <span>Receipt No</span>
                                <span>:</span>
                                <strong>{{ document_number($purchase->po_no ?? $purchase->receipt_no, 'PO-', '—') }}</strong>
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
                                <strong>{{ $purchase->document_status }}</strong>
                            </div>

                            <div class="information-row">
                                <span>Prepared By</span>
                                <span>:</span>
                                <strong>{{ $printedBy }}</strong>
                            </div>
                        </div>
                    </td>
                </tr>
            </table>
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
                        <th width="45" class="number">VAT %</th>
                        <th width="65" class="number">VAT Amount</th>
                        <th width="90" class="number">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($purchase->items as $item)
                        @php
                            $product = $item->product;
                            $serials = $item->purchasedSerials->pluck('serial_no')->implode(', ');
                            $model = data_get($product, 'model', data_get($product, 'model_no', ''));
                            $sku = data_get($product, 'sku', '');
                        @endphp
                        <tr>
                            <td class="center">{{ $loop->iteration }}</td>
                            <td>{{ $product->sku ?? '—' }}</td>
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
                                {{ format_number($item->qty, 2) }}
                            </td>
                            <td class="center">
                                {{ $product->unit ?? '—' }}
                            </td>
                            <td class="number">
                                {{ format_number($item->rate, 2) }}
                            </td>
                            <td class="number">{{ format_number($item->vat_percent, 2) }}%</td>
                            <td class="number">{{ format_number($item->vat_amount, 2) }}</td>
                            <td class="number">
                                {{ format_number($item->amount, 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="center">
                                No product found
                            </td>
                        </tr>
                    @endforelse
                    @if ($purchase->items->isNotEmpty())
                        @if ($design === 'pos')
                        <tr>
                            <td></td>
                            <td></td>
                            <td class="number"><strong>Total Qty</strong></td>
                            <td></td>
                            <td class="number"><strong>{{ format_number($purchase->items->sum('qty'), 2) }}</strong></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        @else
                        <tr>
                            <td colspan="3"></td>
                            <td colspan="2" align="right">Total Qty:
                                {{ format_number($purchase->items->sum('qty'), 2) }}</td>
                            <td colspan="5"></td>
                        </tr>
                        @endif
                    @endif
                </tbody>
            </table>
            {{-- Summary --}}
            <table class="summary-section">
                <tr>
                    <td>
                        <div class="amount-words">
                            <strong>Amount in Words:</strong>
                            <p style="font-weight: 600">
                                {{ $amountInWords }}
                            </p>
                            <div class="payment-status">
                                <strong style="display:inline;">Payment Status:</strong>
                                <span style="font-weight: 600">{{ $purchase->document_status }}</span>
                            </div>
                        </div>
                    </td>
                    <td>
                        <table class="totals">
                            <tr>
                                <td>Sub Total</td>
                                <td class="number">
                                    {{ format_number($purchase->sub_total, 2) }}
                                </td>
                            </tr>
                            <tr>
                                <td>Discount</td>
                                <td class="number">
                                    {{ format_number($purchase->discount, 2) }}
                                </td>
                            </tr>
                            <tr>
                                <td>Total VAT</td>
                                <td class="number">
                                    {{ format_number($purchase->vat_total, 2) }}
                                </td>
                            </tr>
                            <tr class="grand-total">
                                <td>Grand Total</td>
                                <td class="number">
                                    {{ format_number($purchase->total_amount, 2) }}
                                </td>
                            </tr>
                            <tr class="paid">
                                <td>Paid Amount</td>
                                <td class="number">
                                    {{ format_number($purchase->paid_amount, 2) }}
                                </td>
                            </tr>
                            @include('BackEnd.partials.return-totals', ['order' => $purchase])
                            <tr class="due">
                                <td>Due Amount</td>
                                <td class="number">
                                    {{ format_number($purchase->due_amount, 2) }}
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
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
                                    <td class="number">{{ $design === 'pos' ? format_number($payment->amount, 2) : $money($payment->amount) }}</td>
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
                    <td>Received By / Supplier Signature</td>
                    <td>Authorised Signature & Company Seal</td>
                </tr>
            </table>
        </main>
    </body>

</html>
