<!doctype html>
<html lang="{{ app()->getLocale() }}">

    <head>
        <meta charset="utf-8">
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
        <title>{{ __('common.delivery_challan_title', ['number' => $receipt->dm_no]) }}</title>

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
                font-family: "Noto Sans Bengali", "Nirmala UI", "DejaVu Sans", sans-serif;
                font-size: 11px;
            }

            /*
         * A4 width is 210mm. Keep the content area at 190mm so the
         * 10mm left and right margins are always respected in Dompdf.
         */
            .sheet {
                position: relative;
                width: 190mm;
                min-height: 297mm;
                margin: 0 10mm;
                padding: 120px 0 70px;
                background: #fff;
                overflow: hidden;
            }

            /* Company Header */
            .company-header {
                display: table;
                width: 100%;
                table-layout: fixed;
                border-collapse: collapse;
                padding-bottom: 10px;
                border-bottom: 3px solid #24598b;
                margin: 0 0 12px;
            }

            .company-header td {
                vertical-align: middle;
                padding-bottom: 10px;
            }

            .company-logo-cell {
                width: 70px;
                padding-right: 12px;
            }

            .company-logo {
                width: 58px;
                height: 58px;
            }

            .logo-placeholder {
                width: 58px;
                height: 58px;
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
                color: #24598b;
                font-weight: 700;
            }

            .company-info p {
                margin: 2px 0;
                font-size: 9px;
                color: #465466;
                line-height: 1.45;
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

            .copy-label {
                text-align: center;
                font-size: 13px;
                font-weight: 700;
                margin: 0 0 12px;
            }

            /* Receiver and Challan Information */
            .information-grid {
                display: table;
                width: 100%;
                table-layout: fixed;
                border-collapse: separate;
                border-spacing: 12px 0;
                margin: 0 0 15px;
            }

            .information-grid td {
                width: 50%;
                vertical-align: top;
                padding: 0;
            }

            .information-card {
                width: 90%;
                border: 1px solid #24598b;
                border-radius: 5px;
                padding: 10px 12px;
                min-height: 160px;
                vertical-align: top;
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
                font-weight: 600;
            }

            .information-row span:nth-child(2) {
                width: 10px;
                font-weight: 600;
            }

            .information-row strong {
                font-weight: 600;
                overflow-wrap: break-word;
                word-wrap: break-word;
            }

            .section-title {
                margin: 3px 0 8px;
                color: #24598b;
                font-size: 11px;
                font-weight: 700;
                text-transform: uppercase;
            }

            /* Product Table */
            .items {
                width: 100%;
                max-width: 190mm;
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
                word-wrap: break-word;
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
                font-weight: 400;
            }

            .number {
                text-align: right;
                white-space: normal;
            }

            .center {
                text-align: center;
            }

            /* Quantity Summary */
            .quantity-summary {
                text-align: right;
                margin-top: 13px;
            }

            .quantity-box {
                display: table;
                width: 220px;
                margin-left: auto;
                padding: 9px 12px;
                background: #edf2fa;
                border: 1px solid #24598b;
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

            /* Remarks */
            .remarks-box {
                border: 1px solid #24598b;
                padding: 10px;
                margin-top: 18px;
                min-height: 48px;
                font-size: 10px;
                line-height: 1.6;
                overflow-wrap: break-word;
                word-wrap: break-word;
            }

            .remarks-box strong {
                color: #24598b;
            }

            .remarks-box span {
                font-weight: 600;
            }

            /* Signatures - fixed at the bottom of the A4 page */
            .signature-section {
                position: absolute;
                left: 0;
                bottom: 70px;
                width: 190mm;
                table-layout: fixed;
                border-collapse: collapse;
                page-break-inside: avoid;
            }

            .signature-section td {
                width: 33.333%;
                padding: 0 12px;
                vertical-align: top;
            }

            .signature {
                width: 100%;
                text-align: center;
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

            /* Classic Design */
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

            .design-classic .quantity-box {
                background: #fff;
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

        $design = in_array($design, ['modern', 'classic', 'compact'], true) ? $design : 'modern';
        $header = in_array($header, ['yes', 'no'], true) ? $header : 'yes';
        $copyType = in_array($copyType, ['ORIGINAL', 'DUPLICATE'], true) ? $copyType : 'ORIGINAL';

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
        $printedBy = data_get($receipt, 'creator.name', 'Admin');
        $branchAddress = data_get($branch, 'address', '');
        $partyPhone = data_get($party, 'phone', data_get($party, 'phone_one', ''));
        $formatQty = fn($qty) => rtrim(rtrim(number_format((float) $qty, 2, '.', ''), '0'), '.');
    @endphp

    <body>
        <main class="sheet design-{{ $design }} {{ $header === 'no' ? 'without-header' : '' }}">

            {{-- Company Header --}}
            <table class="company-header">
                <tr>
                    <td class="company-logo-cell">
                        @if (optional(setting())->logo)
                            <img class="company-logo" src="{{ public_path('uploads/settings/' . setting()->logo) }}"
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
                <h2 class="document-title">DELIVERY CHALLAN</h2>
                <h3 class="copy-label">{{ $copyType }}</h3>
            </div>

            {{-- Receiver and Challan Information --}}
            <table class="information-grid">
                <tr>
                    <td>
                        <div class="information-card">
                            <h4>Delivery To / Receiver Information</h4>

                            <div class="information-row">
                                <span>Receiver</span>
                                <span>:</span>
                                <strong>{{ $partyName }}</strong>
                            </div>

                            <div class="information-row">
                                <span>Address</span>
                                <span>:</span>
                                <strong>{{ data_get($party, 'address', '—') }}</strong>
                            </div>

                            <div class="information-row">
                                <span>Phone</span>
                                <span>:</span>
                                <strong>{{ $partyPhone ?: '—' }}</strong>
                            </div>

                            <div class="information-row">
                                <span>Email</span>
                                <span>:</span>
                                <strong>{{ data_get($party, 'email', '—') }}</strong>
                            </div>
                        </div>
                    </td>

                    <td>
                        <div class="information-card">
                            <h4>Challan Information</h4>

                            <div class="information-row">
                                <span>Challan No</span>
                                <span>:</span>
                                <strong>{{ $challanNo }}</strong>
                            </div>

                            <div class="information-row">
                                <span>Date</span>
                                <span>:</span>
                                <strong>{{ $challanDate }}</strong>
                            </div>

                            <div class="information-row">
                                <span>Branch</span>
                                <span>:</span>
                                <strong>{{ data_get($branch, 'name', '—') }}</strong>
                            </div>

                            <div class="information-row">
                                <span>Reference No</span>
                                <span>:</span>
                                <strong>{{ $receipt->so_no ?? ($receipt->receipt_no ?? '—') }}</strong>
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

            {{-- Goods / Product Details --}}
            <section>
                <h3 class="section-title">Goods / Product Details</h3>

                <table class="items">
                    <colgroup>
                        <col style="width: 5%;">
                        <col style="width: 16%;">
                        <col style="width: 38%;">
                        <col style="width: 10%;">
                        <col style="width: 5%;">
                        <col style="width: 6%;">
                        <col style="width: 20%;">
                    </colgroup>

                    <thead>
                        <tr>
                            <th class="center">SN</th>
                            <th>Reference / Part No</th>
                            <th>Product Description</th>
                            <th>Warranty</th>
                            <th class="number">Qty</th>
                            <th>UOM</th>
                            <th>Remarks</th>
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
                                <td class="center">{{ $product->unit ?? '—' }}</td>
                                <td></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="center">No challan items found</td>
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

            {{-- Remarks --}}
            <div class="remarks-box">
                <strong>Remarks / Delivery Notes:</strong>
                <span>{{ $receipt->remarks ?? '—' }}</span>
            </div>

            {{-- Signatures --}}
            <table class="signature-section">
                <tr>
                    <td>
                        <div class="signature">
                            Prepared By
                            <small>Name, Signature &amp; Seal</small>
                        </div>
                    </td>

                    <td>
                        <div class="signature">
                            Delivered By
                            <small>Name, Signature &amp; Seal</small>
                        </div>
                    </td>

                    <td>
                        <div class="signature">
                            Received By
                            <small>Name, Signature &amp; Seal</small>
                        </div>
                    </td>
                </tr>
            </table>

        </main>
    </body>

</html>
