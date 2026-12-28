<!doctype html>
<html lang="{{ app()->getLocale() }}">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ __('common.delivery_challan_title', ['number' => document_number($receipt->dm_no, 'DM-')]) }}</title>
        <!-- Favicon -->
        <link rel="icon" type="image/x-icon"
            href="{{ optional(setting())->favaicon ? asset('uploads/settings/' . setting()->favaicon) : asset('default-favicon.png') }}" />
        <style>
            @page {
                margin: {{ ($design ?? '') === 'pos' ? '3mm' : '10mm' }};
            }

            * {
                box-sizing: border-box;
            }

            body {
                margin: 0;
                padding: 15px;
                background: #eef1f6;
                color: #263445;
                font: 11px "Noto Sans Bengali", "Nirmala UI", DejaVu Sans, sans-serif;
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
                min-height: 0;
                margin: auto;
                padding: 20px 10mm;
                background: #fff;
                display: flex;
                flex-direction: column;
                box-sizing: border-box;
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
                font-weight: 700;
                color: #24598b;
                margin: 2px 0 12px;
                text-transform: uppercase;
            }

            .information-grid {
                display: table;
                width: 100%;
                table-layout: fixed;
                border-spacing: 12px 0;
                margin: 0 0 15px;
            }

            .information-card {
                display: table-cell;
                width: 50%;
                vertical-align: top;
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
                display: table;
                width: 100%;
                table-layout: auto;
                margin-bottom: 5px;
                font-size: 10px;
                line-height: 1.5;
            }

            .information-row span,
            .information-row strong {
                display: table-cell;
                vertical-align: top;
            }

            /* Keep the value immediately after the colon in DomPDF. */
            .information-row span:first-child {
                width: 70px;
                min-width: 70px;
                white-space: normal;
            }

            .information-row span:nth-child(2) {
                width: 10px;
                min-width: 10px;
                padding-right: 2px;
                white-space: nowrap;
            }

            .information-row strong {
                width: auto;
                font-weight: 600;
                overflow-wrap: break-word;
                word-wrap: break-word;
            }

            .information-row span {
                font-weight: 600;
            }

            .section-title {
                margin: 3px 0 8px;
                color: #24598b;
                font-size: 11px;
                font-weight: 700;
                text-transform: uppercase;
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
                padding: 8px 6px;
                vertical-align: top;
                overflow-wrap: break-word;
            }

            .items th {
                background: #edf2fa;
                color: #30465f;
                font-size: 9px;
                font-weight: 700;
                text-transform: uppercase;
                text-align: left;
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
                white-space: normal;
            }

            .center {
                text-align: center !important;
            }

            .remarks-box {
                border: 1px solid #24598b;
                padding: 10px;
                margin-top: 18px;
                min-height: 48px;
                font-size: 10px;
                line-height: 1.6;
                overflow-wrap: break-word;
            }

            .remarks-box strong {
                color: #24598b;
            }

            .remarks-box span {
                font-weight: 600;

            }

            .signature-section {
                display: table;
                width: 100%;
                table-layout: fixed;
                margin-top: auto;
                padding-top: 55px;
                page-break-inside: avoid;
                break-inside: avoid;
                flex-shrink: 0;
            }

            .signature {
                display: table-cell;
                width: 33.33%;
                text-align: center;
                padding: 0 12px;
                border-top: 1px solid #24598b;
                padding-top: 7px;
                font-size: 10px;
            }

            .signature small {
                display: block;
                margin-top: 4px;
                color: #687586;
                font-size: 9px;
            }

            .design-classic .company-header {
                border-bottom: 4px double #24598b;
            }

            .design-classic .company-info h1,
            .design-classic .document-title,
            .design-classic .information-card h4,
            .design-classic .section-title,
            .design-classic .remarks-box strong {
                color: #222;
            }

            .design-classic .items th {
                background: #eee;
                color: #222;
            }

            .design-classic .information-card {
                border-color: #24598b;
                border-radius: 0;
            }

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


            /* POS Machine Receipt - 80mm thermal printer */
            .total-label {
                font-size: 14px;
            }

            .design-pos.sheet {
                page: pos;
                box-sizing: border-box !important;
                width: 74mm;
                min-width: 0;
                max-width: 74mm;
                height: auto;
                min-height: 0;
                margin: 0 auto;
                padding: 4mm 0 6mm;
                display: block;
                background: #fff;
                color: #202a35;
                font-size: 8px;
                border-top: 3px solid #24598b;
            }

            .design-pos .company-header {
                display: block;
                text-align: center;
                padding: 0 0 7px;
                margin: 0 0 8px;
                border-bottom: 1px dashed #8795a5;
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
                display: block;
                width: 38px;
                height: 38px;
                margin: 0 auto 5px;
            }

            .design-pos .logo-placeholder {
                display: flex;
                align-items: center;
                justify-content: center;
                border-radius: 50%;
                font-size: 12px;
            }

            .design-pos .company-info {
                width: 100%;
                text-align: center;
            }

            .design-pos .company-info h1 {
                font-size: 14px;
                line-height: 1.25;
                margin: 0 0 4px;
            }

            .design-pos .company-info p {
                margin: 2px 0;
                font-size: 7px;
                line-height: 1.4;
                color: #465466;
                overflow-wrap: anywhere;
            }

            .design-pos .document-title {
                margin: 8px 0 2px;
                font-size: 15px;
                line-height: 1.25;
            }

            .design-pos #challan-copy-label {
                margin: 0 0 8px;
                font-size: 8px;
            }

            .design-pos .information-grid {
                display: block;
                width: 100%;
                border-spacing: 0;
                margin: 0 0 8px;
            }

            .design-pos .information-card {
                display: block;
                width: auto;
                min-height: 0;
                margin: 0 0 6px;
                padding: 6px;
                border: 1px solid #d6dee8;
                border-radius: 3px;
            }

            .design-pos .information-card h4 {
                margin: 0 0 4px;
                padding-bottom: 3px;
                border-bottom: 1px solid #e2e8f0;
                font-size: 8px;
            }

            .design-pos .information-row {
                display: table;
                width: 100%;
                margin: 2px 0;
                font-size: 7px;
                line-height: 1.35;
                table-layout: fixed;
            }

            .design-pos .information-row span,
            .design-pos .information-row strong {
                display: table-cell;
            }

            .design-pos .information-row span:first-child {
                width: 27%;
            }

            .design-pos .information-row span:nth-child(2) {
                width: 5%;
            }

            .design-pos .information-row strong {
                width: 68%;
                overflow-wrap: anywhere;
            }

            .design-pos .section-title {
                margin: 8px 0 5px;
                padding-bottom: 3px;
                border-bottom: 1px solid #24598b;
                font-size: 8px;
            }

            .design-pos .items {
                width: 100%;
                min-width: 0;
                table-layout: fixed;
                margin-top: 3px;
            }

            .design-pos .items th,
            .design-pos .items td {
                padding: 4px 2px;
                font-size: 6.5px;
                line-height: 1.35;
                white-space: normal;
                overflow-wrap: anywhere;
            }

            .design-pos .items th:nth-child(2),
            .design-pos .items td:nth-child(2),
            .design-pos .items th:nth-child(4),
            .design-pos .items td:nth-child(4),
            .design-pos .items th:nth-child(6),
            .design-pos .items td:nth-child(6),
            .design-pos .items th:nth-child(7),
            .design-pos .items td:nth-child(7) {
                display: none;
            }

            .design-pos .items th:nth-child(1),
            .design-pos .items td:nth-child(1) {
                width: 10% !important;
            }

            .design-pos .items th:nth-child(3),
            .design-pos .items td:nth-child(3) {
                width: 70% !important;
            }

            .design-pos .items th:nth-child(5),
            .design-pos .items td:nth-child(5) {
                width: 20% !important;
            }

            .design-pos .product-name {
                font-size: 7px;
            }

            .design-pos .product-details {
                margin-top: 2px;
                font-size: 6px;
                line-height: 1.3;
            }

            .design-pos .remarks-box {
                min-height: 0;
                margin-top: 8px;
                padding: 6px;
                border: 1px dashed #9aa8b8;
                font-size: 7px;
                line-height: 1.4;
            }

            .design-pos .signature-section {
                display: table;
                width: 100%;
                margin-top: 18px;
                padding-top: 0;
                border-spacing: 5px 0;
            }

            .design-pos .signature {
                display: table-cell;
                width: 33.33%;
                padding: 5px 1px 0;
                border-top: 1px solid #687586;
                font-size: 6.5px;
                line-height: 1.3;
            }

            .design-pos .signature small {
                margin-top: 3px;
                font-size: 6px;
            }

            .design-pos.without-header.sheet {
                padding-top: 120px;
                padding-bottom: 70px;
            }

            @page pos {
                size: 80mm auto;
                margin: 3mm;
            }

            /* PDF rendering: retain the same visual design rules as the print view. */
            body {
                margin: 0;
                padding: 0;
                background: #fff;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .sheet {
                width: 190mm;
                min-height: 277mm;
                margin: 0 auto;
                padding: 20px 10mm;
                background: #fff;
                display: block;
                box-sizing: border-box;
            }

            .signature-section {
                margin-top: 55px;
            }

            .design-pos.sheet {
                page: pos;
                width: 74mm !important;
                min-width: 0 !important;
                max-width: 74mm !important;
                height: auto !important;
                min-height: 0 !important;
                margin: 0 auto !important;
                padding: 4mm 0 6mm !important;
                display: block !important;
                overflow: visible !important;
                box-shadow: none !important;
            }

            .design-pos .items {
                width: 100% !important;
                min-width: 0 !important;
                table-layout: fixed !important;
            }

            .design-pos .signature-section {
                margin-top: 18px;
            }

            @page {
                margin: {{ ($design ?? '') === 'pos' ? '3mm' : '0' }};
            }

            @page pos {
                size: 80mm auto;
                margin: 3mm;
            }

            @include('BackEnd.partials.pdf-tight-styles', [
                'narrow' => ($design ?? '') === 'pos',
                'cardHeight' => 118,
            ])
        </style>
    </head>

    @php
        $design = $design ?? request('design', 'modern');
        $header = $header ?? request('header', 'yes');
        $copyType = strtoupper($copyType ?? request('copy', 'ORIGINAL'));

        $design = in_array($design, ['modern', 'classic', 'compact', 'pos'], true) ? $design : 'modern';

        $header = in_array($header, ['yes', 'no'], true) ? $header : 'yes';

        $copyType = in_array($copyType, ['ORIGINAL', 'DUPLICATE'], true) ? $copyType : 'ORIGINAL';

        $company = $receipt->company;
        $branch = $receipt->branch;
        $party = $receipt->party;
        $items = $receipt->items ?? collect();

        $companyName = $company->name ?? ($company->company_name ?? config('app.name'));
        $partyName = $party->name ?? ($party->company_name ?? 'Customer');
        $challanNo = document_number(
            $receipt->dm_no,
            'DM-',
            document_number($receipt->receipt_no, 'RC-', 'CH-' . $receipt->id),
        );
        $challanDate = $receipt->receipt_date
            ? \Illuminate\Support\Carbon::parse($receipt->receipt_date)->format('d-M-Y')
            : '—';
        $totalQty = (float) ($receipt->total_qty ?? $items->sum('qty'));
        $status = $receipt->status ?? 'Completed';
        $printedBy = data_get($receipt, 'creator.name', 'Admin');
        $branchAddress = data_get($branch, 'address', '');
        $partyPhone = data_get($party, 'phone', data_get($party, 'phone_one', ''));
        $formatQty = fn($qty) => rtrim(rtrim(format_number((float) $qty, 2), '0'), '.');

        // Embed the local logo for DomPDF; remote/asset URLs may not load in PDF.
        $companyLogoData = null;
        $companyLogoFile = optional(setting())->logo;
        if ($companyLogoFile) {
            $companyLogoPath = public_path('uploads/settings/' . $companyLogoFile);
            if (is_file($companyLogoPath) && is_readable($companyLogoPath)) {
                $companyLogoMime = mime_content_type($companyLogoPath) ?: 'image/png';
                $companyLogoData =
                    'data:' . $companyLogoMime . ';base64,' . base64_encode(file_get_contents($companyLogoPath));
            }
        }
    @endphp

    <body>
        <main class="sheet design-{{ $design }} {{ $header === 'no' ? 'without-header' : '' }}">
            <header class="company-header">
                <table>
                    <tr>
                        <td class="logo-cell">
                            @if (optional(setting())->logo)
                                <img class="company-logo"
                                    src="{{ $companyLogoData ?: asset('uploads/settings/' . setting()->logo) }}"
                                    alt="Company Logo">
                            @else
                                <div class="logo-placeholder">BIMS</div>
                            @endif

                        </td>
                        <td class="company-info">
                            <h1>{{ $companyName }}</h1>
                            <p>{{ data_get($company, 'address', $branchAddress) }}</p>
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

            <div>
                <h2 class="document-title">DELIVERY CHALLAN</h2>
                <h3 id="challan-copy-label" style="text-align: center">{{ $copyType }}</h3>
            </div>

            <section class="information-grid">
                <div class="information-card">
                    <h4>Receiver Information</h4>
                    <div class="information-row">
                        <span>Receiver</span><span>:</span><strong>{{ $partyName }}</strong>
                    </div>
                    <div class="information-row">
                        <span>Address</span><span>:</span><strong>{{ data_get($party, 'address', '—') }}</strong>
                    </div>
                    <div class="information-row">
                        <span>Phone</span><span>:</span><strong>{{ $partyPhone ?: '—' }}</strong>
                    </div>
                    <div class="information-row">
                        <span>Email</span><span>:</span><strong>{{ data_get($party, 'email', '—') }}</strong>
                    </div>
                </div>

                <div class="information-card">
                    <h4>Challan Information</h4>
                    <div class="information-row"><span>Challan
                            No</span><span>:</span><strong>{{ $challanNo }}</strong></div>
                    <div class="information-row"><span>Date</span><span>:</span><strong>{{ $challanDate }}</strong>
                    </div>
                    <div class="information-row">
                        <span>Branch</span><span>:</span><strong>{{ data_get($branch, 'name', '—') }}</strong>
                    </div>
                    <div class="information-row"><span>Reference
                            No</span><span>:</span><strong>{{ document_number($receipt->so_no, 'SO-', document_number($receipt->receipt_no, 'RC-', '—')) }}</strong>
                    </div>
                    <div class="information-row"><span>Prepared
                            By</span><span>:</span><strong>{{ $printedBy }}</strong></div>
                </div>
            </section>
            <section>
                <h3 class="section-title">Goods / Product Details</h3>
                <table class="items">
                    <thead>
                        <tr>
                            <th style="width: 5%;" class="center">SN</th>
                            <th style="width: 16%;">Reference / Part No</th>
                            <th style="width: 38%;">Product Description</th>
                            <th style="width: 10%;">Warranty</th>
                            <th style="width: 5%;" class="number">Qty</th>
                            <th style="width: 6%;">UOM</th>
                            <th style="width: 20%;">Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($items as $item)
                            @php
                                $product = $item->product;
                                $itemName = data_get(
                                    $product,
                                    'name',
                                    data_get($item, 'category.name', data_get($item, 'accountHead.name', 'Item')),
                                );
                                $itemReference = data_get($product, 'sku', data_get($product, 'product_code', '—'));
                            @endphp
                            <tr>
                                <td class="center">{{ $loop->iteration }}</td>
                                <td>{{ $itemReference }}</td>
                                <td>
                                    <div class="product-name">{{ $itemName }}</div>
                                    @if (!empty($item->details))
                                        <div class="product-details">{{ $item->details }}</div>
                                    @elseif (!empty($product->description))
                                        <div class="product-details">{{ $product->description }}</div>
                                    @endif
                                </td>
                                <td>{{ $product->warranty_days ?? '—' }} Days</td>
                                <td class="number">{{ $formatQty($item->qty) }}</td>
                                <td class="center">
                                    {{ $product->unit ?? '—' }}
                                </td>
                                <td></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="center">No challan items found</td>
                            </tr>
                        @endforelse
                        @if ($items->isNotEmpty())
                            @if ($design === 'pos')
                                <tr>
                                    <td></td>
                                    <td></td>
                                    <td class="number"><strong>Total Qty</strong></td>
                                    <td></td>
                                    <td class="number"><strong>{{ $formatQty($totalQty) }}</strong></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                            @else
                                @include('BackEnd.partials.items-total-row', [
                                    'qtySpan' => 5,
                                    'amountSpan' => 2,
                                    'qty' => $formatQty($totalQty),
                                ])
                            @endif
                        @endif
                    </tbody>
                </table>
            </section>

            <div class="remarks-box">
                <strong>Remarks / Delivery Notes:</strong>
                <span>{{ $receipt->remarks ?? '—' }}</span>
            </div>

            <div class="signature-area">
                <div class="signature-holder">
                    <section class="signature-section">
                        <div class="signature">
                            Prepared By
                            <small>Name, Signature & Seal</small>
                        </div>
                        <div></div>
                        <div class="signature">
                            Received By
                            <small>Name, Signature & Seal</small>
                        </div>
                    </section>
                </div>
            </div>
        </main>
    </body>

</html>
