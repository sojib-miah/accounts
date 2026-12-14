<!doctype html>
<html lang="{{ app()->getLocale() }}">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ __('common.delivery_challan_title', ['number' => $receipt->dm_no]) }}</title>
        <!-- Favicon -->
        <link rel="icon" type="image/x-icon"
            href="{{ optional(setting())->favaicon ? asset('uploads/settings/' . setting()->favaicon) : asset('default-favicon.png') }}" />
        <style>
            @page {
                size: A4 portrait;
                margin: 10mm;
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
                border: 1px solid #d6dce5;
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
                min-height: 297mm;
                margin: auto;
                padding: 10px 10mm;
                background: #fff;
                display: flex;
                flex-direction: column;
            }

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
                min-width: 0;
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

            .information-grid {
                display: table;
                width: 100%;
                table-layout: fixed;
                border-spacing: 12px 0;
                margin: 0 -12px 15px;
            }

            .information-card {
                display: table-cell;
                width: 50%;
                vertical-align: top;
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
                display: table;
                width: 100%;
                table-layout: fixed;
                margin-bottom: 5px;
                font-size: 10px;
                line-height: 1.5;
            }

            .information-row span,
            .information-row strong {
                display: table-cell;
                vertical-align: top;
            }

            .information-row span:first-child {
                width: 105px;
            }

            .information-row span:nth-child(2) {
                width: 10px;
            }

            .information-row strong {
                font-weight: 600;
                overflow-wrap: break-word;
            }

            .meta-grid {
                display: table;
                width: 100%;
                table-layout: fixed;
                margin: 0 0 13px;
            }

            .meta-item {
                display: table-cell;
                width: 33.33%;
                padding: 8px 10px;
                background: #f5f7fb;
                border: 1px solid #e1e6ee;
                vertical-align: top;
            }

            .meta-label {
                display: block;
                margin-bottom: 4px;
                color: #687586;
                font-size: 9px;
                font-weight: 700;
                text-transform: uppercase;
            }

            .meta-value {
                font-weight: 700;
                font-size: 10px;
                overflow-wrap: break-word;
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
                border: 1px solid #cbd4df;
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

            .quantity-summary {
                text-align: right;
                margin-top: 13px;
            }

            .quantity-box {
                display: inline-table;
                min-width: 220px;
                padding: 9px 12px;
                background: #edf2fa;
                border: 1px solid #d7e4ff;
            }

            .quantity-box span,
            .quantity-box strong {
                display: table-cell;
            }

            .quantity-box strong {
                padding-left: 25px;
                text-align: right;
                color: #24598b;
            }

            .remarks-box {
                border: 1px solid #d8dee8;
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

            .declaration {
                border: 1px dashed #cbd4df;
                padding: 10px 12px;
                margin-top: 15px;
                font-size: 10px;
                line-height: 1.6;
                color: #465466;
            }

            .declaration strong {
                color: #24598b;
            }

            .signature-section {
                display: table;
                width: 100%;
                table-layout: fixed;
                margin-top: auto;
                padding-top: 55px;
                page-break-inside: avoid;
            }

            .signature {
                display: table-cell;
                width: 33.33%;
                text-align: center;
                padding: 0 12px;
                border-top: 1px solid #263445;
                padding-top: 7px;
                font-size: 10px;
            }

            .signature small {
                display: block;
                margin-top: 4px;
                color: #687586;
                font-size: 9px;
            }

            .document-footer {
                border-top: 1px solid #cbd4df;
                margin-top: 25px;
                padding-top: 8px;
                display: table;
                width: 100%;
                table-layout: fixed;
                font-size: 8px;
                color: #687586;
                line-height: 1.5;
            }

            .document-footer .footer-left,
            .document-footer .footer-right {
                display: table-cell;
                vertical-align: top;
            }

            .document-footer .footer-left {
                width: 65%;
            }

            .document-footer .footer-right {
                width: 35%;
                text-align: right;
            }

            .status {
                display: inline-block;
                padding: 2px 7px;
                border-radius: 10px;
                background: #e7f7ee;
                color: #16804a;
                font-size: 9px;
                font-weight: 700;
                text-transform: uppercase;
            }

            .status.draft {
                background: #fff0cf;
                color: #946200;
            }

            .status.cancelled {
                background: #fde8e7;
                color: #b42318;
            }

            .design-classic .company-header {
                border-bottom: 4px double #222;
            }

            .design-classic .company-info h1,
            .design-classic .document-title,
            .design-classic .information-card h4,
            .design-classic .section-title,
            .design-classic .remarks-box strong,
            .design-classic .declaration strong {
                color: #222;
            }

            .design-classic .items th {
                background: #eee;
                color: #222;
            }

            .design-classic .information-card {
                border-color: #999;
                border-radius: 0;
            }

            .design-classic .meta-item,
            .design-classic .quantity-box {
                background: #fff;
                border-color: #bbb;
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
                    min-width: 650px;
                }

                .information-grid {
                    display: block;
                    margin: 0 0 15px;
                }

                .information-card {
                    display: block;
                    width: 100%;
                    margin-bottom: 8px;
                }

                .meta-grid,
                .meta-item {
                    display: block;
                    width: 100%;
                }

                .signature-section,
                .signature {
                    display: block;
                    width: 100%;
                }

                .signature {
                    margin-top: 35px;
                }
            }

            @media print {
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
                .meta-item,
                .remarks-box,
                .declaration,
                .signature-section {
                    break-inside: avoid;
                    page-break-inside: avoid;
                }

                .document-footer {
                    break-inside: avoid;
                }
            }
        </style>
    </head>

    @php
        $design = $design ?? request('design', 'modern');
        $header = $header ?? request('header', 'yes');

        $design = in_array($design, ['modern', 'classic', 'compact'], true) ? $design : 'modern';
        $header = in_array($header, ['yes', 'no'], true) ? $header : 'yes';

        $company = $receipt->company;
        $branch = $receipt->branch;
        $party = $receipt->party;
        $items = $receipt->items ?? collect();

        $companyName = $company->name ?? ($company->company_name ?? config('app.name'));
        $partyName = $party->name ?? ($party->company_name ?? 'Customer');
        $challanNo = $receipt->dm_no ?? ($receipt->receipt_no ?? 'CH-' . $receipt->id);
        $challanDate = $receipt->receipt_date
            ? \Illuminate\Support\Carbon::parse($receipt->receipt_date)->format('d-M-Y')
            : '—';
        $totalQty = (float) ($receipt->total_qty ?? $items->sum('qty'));
        $status = $receipt->status ?? 'Completed';
        $printedBy = data_get($receipt, 'creator.name', 'Admin');
        $branchAddress = data_get($branch, 'address', '');
        $partyPhone = data_get($party, 'phone', data_get($party, 'phone_one', ''));
        $formatQty = fn($qty) => rtrim(rtrim(number_format((float) $qty, 2, '.', ''), '0'), '.');
    @endphp

    <body>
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

            <button type="button" onclick="window.print()">{{ __('common.print_challan') }}</button>
            <a class="pdf-btn"
                href="{{ route('challan.pdf', ['receipt' => $receipt->id, 'design' => $design, 'header' => $header]) }}"
                target="_blank">
                {{ __('common.download_pdf') }}
            </a>
        </div>

        <main class="sheet design-{{ $design }} {{ $header === 'no' ? 'without-header' : '' }}">
            <header class="company-header" style="margin-top: 50px;">
                @if (optional(setting())->logo)
                    <img class="company-logo" src="{{ asset('uploads/settings/' . setting()->logo) }}"
                        alt="Company Logo">
                @else
                    <div class="logo-placeholder">BIMS</div>
                @endif

                <div class="company-info">
                    <h1>{{ $companyName }}</h1>
                    <p>{{ data_get($company, 'address', $branchAddress) }}</p>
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

            <div>
                <h2 class="document-title">DELIVERY CHALLAN <span>/ GOODS RECEIPT</span></h2>
                <h3 style="text-align: center">ORIGINAL</h3>
            </div>

            <section class="information-grid">
                <div class="information-card">
                    <h4>Delivery To / Receiver Information</h4>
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
                            No</span><span>:</span><strong>{{ $receipt->so_no ?? ($receipt->receipt_no ?? '—') }}</strong>
                    </div>
                    <div class="information-row"><span>Prepared
                            By</span><span>:</span><strong>{{ $printedBy }}</strong></div>
                    <div class="information-row"><span>Status</span><span>:</span><strong><span
                                class="status {{ strtolower($status) === 'draft' ? 'draft' : (strtolower($status) === 'cancelled' ? 'cancelled' : '') }}">{{ $status }}</span></strong>
                    </div>
                </div>
            </section>

            <section>
                <div class="meta-grid">
                    <div class="meta-item">
                        <span class="meta-label">Reference / Sales Order</span>
                        <div class="meta-value">{{ $receipt->so_no ?? ($receipt->receipt_no ?? '—') }}</div>
                    </div>
                    <div class="meta-item">
                        <span class="meta-label">Delivery Date</span>
                        <div class="meta-value">{{ $challanDate }}</div>
                    </div>
                    <div class="meta-item">
                        <span class="meta-label">Total Items</span>
                        <div class="meta-value">{{ $items->count() }}</div>
                    </div>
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
                    </tbody>
                </table>

                <div class="quantity-summary">
                    <div class="quantity-box">
                        <span>Total Quantity</span>
                        <strong>{{ $formatQty($totalQty) }}</strong>
                    </div>
                </div>
            </section>

            @if (!empty($receipt->remarks))
                <div class="remarks-box">
                    <strong>Remarks / Delivery Notes:</strong>
                    {{ $receipt->remarks }}
                </div>
            @else
                <div class="remarks-box">
                    <strong>Remarks / Delivery Notes:</strong>
                    —
                </div>
            @endif

            <section class="declaration">
                <strong>Receiver Declaration:</strong>
                <p style="margin: 5px 0 0;">
                    I/We acknowledge receipt of the above-mentioned goods in the stated quantities and condition.
                </p>
            </section>

            <section class="signature-section">
                <div class="signature">
                    Prepared By
                    <small>{{ $printedBy }}</small>
                </div>
                <div class="signature">
                    Delivered By
                    <small>Name, Signature & Seal</small>
                </div>
                <div class="signature">
                    Received By
                    <small>Name, Signature & Seal</small>
                </div>
            </section>

            <footer class="document-footer" style="margin-bottom: 50px;">
                <div class="footer-left">
                    <strong>{{ $companyName }}</strong>
                    · {{ data_get($company, 'address', $branchAddress) }}
                    · {{ data_get($company, 'phone', data_get($branch, 'phone_one', '')) }}
                    <br>{{ data_get($company, 'website', '') }}
                </div>
                <div class="footer-right">
                    Printed by: {{ $printedBy }}
                    · {{ now()->format('d-M-Y h:i A') }}
                </div>
            </footer>
        </main>

        <script>
            const designSelect = document.getElementById('design');
            const headerSelect = document.getElementById('header');

            function updateChallanView() {
                const url = new URL(window.location.href);
                url.searchParams.set('design', designSelect.value);
                url.searchParams.set('header', headerSelect.value);
                window.location.href = url.toString();
            }

            designSelect.addEventListener('change', updateChallanView);
            headerSelect.addEventListener('change', updateChallanView);
        </script>
    </body>

</html>
