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
                border: 1px solid #24598b;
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
                border: 1px solid #24598b;
                text-align: left;
                font-size: 9px;
                overflow-wrap: break-word;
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
                padding: 20px 10mm;
                background: #fff;
                display: flex;
                flex-direction: column;
                box-sizing: border-box;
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
                flex-shrink: 0;
                width: auto;
                height: auto;
                max-width: 150px;
                max-height: 58px;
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
                color: #102f4d;
                font-weight: 700;
            }

            .company-info p {
                margin: 2px 0;
                font-size: 10px;
                color: #172334;
                font-weight: 600;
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

            /* Supplier and Purchase Information */

            .information-grid {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 12px;
                margin-bottom: 15px;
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
                display: grid;
                grid-template-columns: 105px 10px 1fr;
                margin-bottom: 5px;
                font-size: 10px;
                line-height: 1.5;
            }

            .information-row strong {
                font-weight: 600;
            }

            .information-row span:first-child {
                font-weight: 500;
            }

            /* Product Table */

            .items {
                width: 100%;
                border-collapse: collapse;
                margin-top: 2px;
            }

            .items th,
            .items td {
                border: 1px solid #24598b;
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

            /* Remarks */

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

            /* Signature */

            .signature-section {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 60px;
                margin-top: auto;
                padding-top: 55px;
                page-break-inside: avoid;
                break-inside: avoid;
                flex-shrink: 0;
            }

            .signature {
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

            .without-header.sheet {
                padding-top: 120px;
                padding-bottom: 70px;
            }

            .without-header .document-title {
                margin-top: 0;
            }



            /* POS Receipt Design - 80mm thermal receipt */
            .design-pos.sheet {
                page: pos;
                width: 80mm;
                max-width: 80mm;
                min-height: 0;
                height: auto;
                margin: 0 auto;
                padding: 7mm 5mm;
                display: block;
                color: #202a35;
                font-size: 9px;
                border-top: 3px solid #24598b;
            }

            .design-pos .company-header {
                display: block;
                text-align: center;
                padding-bottom: 8px;
                margin-bottom: 10px;
                border-bottom: 1px dashed #8795a5;
            }

            .design-pos .company-logo {
                display: block;
                max-width: 100px;
                max-height: 42px;
                margin: 0 auto 6px;
            }

            .design-pos .logo-placeholder {
                margin: 0 auto 6px;
            }

            .design-pos .company-info h1 {
                color: #24598b;
                font-size: 15px;
                margin-bottom: 4px;
            }

            .design-pos .company-info p {
                font-size: 8px;
                line-height: 1.45;
                margin: 2px 0;
                overflow-wrap: anywhere;
            }

            .design-pos .document-title {
                font-size: 17px;
                margin: 8px 0 2px;
                letter-spacing: 1px;
            }

            .design-pos #purchase-copy-label {
                font-size: 9px;
                margin: 0 0 10px;
            }

            .design-pos .information-grid {
                display: block;
                margin-bottom: 10px;
            }

            .design-pos .information-card {
                min-height: 0;
                margin-bottom: 7px;
                padding: 7px;
                border: 1px solid #d6dee8;
                border-radius: 4px;
            }

            .design-pos .information-card h4 {
                font-size: 9px;
                margin-bottom: 5px;
            }

            .design-pos .information-row {
                display: block;
                margin-bottom: 3px;
                font-size: 8px;
                line-height: 1.4;
                overflow-wrap: anywhere;
            }

            .design-pos .information-row span:first-child {
                display: inline;
                width: auto;
                font-weight: 600;
            }

            .design-pos .information-row span:nth-child(2) {
                display: inline;
                width: auto;
                margin: 0 3px;
            }

            .design-pos .information-row strong {
                display: inline;
                overflow-wrap: anywhere;
            }

            .design-pos .items {
                table-layout: fixed;
                margin-top: 6px;
            }

            .design-pos .items th,
            .design-pos .items td {
                padding: 5px 3px;
                font-size: 7.5px;
                white-space: normal;
                overflow-wrap: anywhere;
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

            .design-pos .items .product-name,
            .design-pos .items .product-details {
                font-size: 7px;
            }

            .design-pos .items th:nth-child(1),
            .design-pos .items td:nth-child(1) {
                width: 8% !important;
            }

            .design-pos .items th:nth-child(3),
            .design-pos .items td:nth-child(3) {
                width: 40% !important;
            }

            .design-pos .items th:nth-child(5),
            .design-pos .items td:nth-child(5) {
                width: 14% !important;
            }

            .design-pos .items th:nth-child(7),
            .design-pos .items td:nth-child(7),
            .design-pos .items th:nth-child(10),
            .design-pos .items td:nth-child(10) {
                width: 19% !important;
            }

            .design-pos .product-details {
                font-size: 7px;
            }

            .design-pos .summary-section {
                display: block;
                margin-top: 10px;
            }

            .design-pos .amount-words {
                padding: 0 0 7px;
                border-bottom: 1px dashed #aab4c0;
                margin-bottom: 7px;
            }

            .design-pos .amount-words strong,
            .design-pos .amount-words p,
            .design-pos .payment-status {
                font-size: 8px;
            }

            .design-pos .totals {
                width: 100%;
            }

            .design-pos .totals td {
                padding: 5px 3px;
                font-size: 8px;
                border-bottom: 1px solid #dce3ec;
            }

            .design-pos .totals .grand-total td {
                background: #edf2fa;
                color: #173f65;
                font-size: 10px;
                border-bottom: 2px solid #24598b;
            }

            .design-pos .payment-section {
                margin-top: 10px;
            }

            .design-pos .section-title {
                font-size: 9px;
                margin-bottom: 5px;
            }

            .design-pos .payment-table th,
            .design-pos .payment-table td {
                padding: 4px 2px;
                font-size: 7px;
                overflow-wrap: anywhere;
            }

            .design-pos .remarks-box {
                min-height: 0;
                margin-top: 10px;
                padding: 7px;
                font-size: 8px;
            }

            .design-pos .signature-section {
                display: block;
                margin-top: 18px;
                padding-top: 0;
            }

            .design-pos .signature {
                width: 100%;
                margin: 16px 0 0;
                padding: 6px 0 0;
                border-top: 1px solid #687586;
                font-size: 8px;
            }

            .design-pos.without-header.sheet {
                padding-top: 120px;
                padding-bottom: 70px;
            }

            @page pos {
                size: 80mm auto;
                margin: 3mm;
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

                .design-pos.sheet {
                    width: 80mm;
                    max-width: 80mm;
                    min-height: 0;
                    padding: 7mm 5mm;
                    overflow: visible;
                }

                .design-pos .items {
                    min-width: 0;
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
                    margin: 0;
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
                    width: 210mm;
                    height: 297mm;
                    min-height: 297mm;
                    margin: 0;
                    padding: 20px 10mm;
                    box-sizing: border-box;
                    display: flex;
                    flex-direction: column;
                    box-shadow: none;
                }

                .without-header.sheet {
                    padding-top: 120px;
                    padding-bottom: 70px;
                }

                .design-pos.sheet {
                    page: pos;
                    width: 80mm;
                    max-width: 80mm;
                    height: auto;
                    min-height: 0;
                    margin: 0 auto;
                    padding: 7mm 5mm;
                    display: block;
                    overflow: visible;
                }

                .company-header {
                    margin-top: 0 !important;
                }

                .signature-section {
                    margin-top: auto;
                    margin-bottom: 0 !important;
                    flex-shrink: 0;
                    page-break-inside: avoid;
                    break-inside: avoid;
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
            }
        </style>
    </head>

    @php
        $design = $design ?? request('design', 'modern');
        $header = request('header', 'yes');

        $design = in_array($design, ['modern', 'classic', 'compact', 'pos'], true) ? $design : 'modern';

        $header = in_array($header, ['yes', 'no']) ? $header : 'yes';

        $company = $purchase->company;
        $branch = $purchase->branch;
        $supplier = $purchase->supplier;
        $supplierCompany = $purchase->customerCompany;

        $totalQty = (float) ($purchase->total_qty ?? $purchase->items->sum('qty'));

        $amountInWords = numberToWords($purchase->total_amount);
        $printedBy = data_get($purchase, 'creator.name', 'Admin');

        $currency = $receipt->currency ?? 'BDT';
        $money = fn($amount) => $currency . ' ' . format_number((float) $amount, 2);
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
                <option value="pos" @selected($design === 'pos')>POS Receipt (80mm)</option>
            </select>

            <label for="header"><strong>Company Header:</strong></label>

            <select id="header">
                <option value="yes" @selected($header === 'yes')>With Header</option>
                <option value="no" @selected($header === 'no')>Without Header</option>
            </select>

            <label for="copyType"><strong>Copy Type:</strong></label>

            <select id="copyType">
                <option value="ORIGINAL">Original</option>
                <option value="DUPLICATE">Duplicate</option>
            </select>

            <button type="button" onclick="window.print()">
                <i class="fa fa-print"></i>
                {{ __('common.print_receipt') }}
            </button>

            <a id="purchase-pdf-link"
                href="{{ route('purchase.pdf', ['purchase' => $purchase->id, 'design' => $design, 'header' => $header]) }}"
                target="_blank">
                Download PDF
            </a>

        </div>
        {{-- Document --}}
        <main class="sheet design-{{ $design }} {{ $header === 'no' ? 'without-header' : '' }}">
            {{-- Company Header --}}
            <header class="company-header">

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
                        {{ data_get($company, 'website') ? '· Web: ' . data_get($company, 'website') : '' }}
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
                    PURCHASE
                </h2>

                <h3 id="purchase-copy-label" style="text-align: center;">
                    ORIGINAL
                </h3>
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
            <section class="summary-section">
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
                <span>{{ $purchase->remarks ?: '—' }}</span>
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
        </main>
        <script>
            const designSelect = document.getElementById('design');
            const headerSelect = document.getElementById('header');
            const copyTypeSelect = document.getElementById('copyType');

            const sheet = document.querySelector('.sheet');

            const copyLabel = document.getElementById('purchase-copy-label');
            const pdfLink = document.getElementById('purchase-pdf-link');

            const pdfBase = @json(route('purchase.pdf', ['purchase' => $purchase->id]));

            function updatePrintDesign() {

                const design = designSelect.value;
                const header = headerSelect.value;
                const copyType = copyTypeSelect.value;

                // Update Design
                sheet.classList.remove(
                    'design-modern',
                    'design-classic',
                    'design-compact',
                    'design-pos',
                    'without-header'
                );

                sheet.classList.add('design-' + design);

                // Update Header
                if (header === 'no') {
                    sheet.classList.add('without-header');
                }

                // Update Original / Duplicate Text
                copyLabel.textContent = copyType;

                // Update PDF Link
                pdfLink.href = pdfBase +
                    '?design=' + encodeURIComponent(design) +
                    '&header=' + encodeURIComponent(header) +
                    '&copy=' + encodeURIComponent(copyType);
            }

            designSelect.addEventListener('change', updatePrintDesign);
            headerSelect.addEventListener('change', updatePrintDesign);
            copyTypeSelect.addEventListener('change', updatePrintDesign);

            updatePrintDesign();
        </script>
    </body>

</html>
