<!doctype html>
<html lang="{{ app()->getLocale() }}">

    <head>
        <meta charset="utf-8">
        <title>
            {{ __('common.purchase_details') }} - {{ $purchase->receipt_no }}
        </title>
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
                padding: 0;
                background: #fff;
                color: #263445;
                font: 11px "DejaVu Sans", sans-serif;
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
                width: auto;
                max-width: 100%;
                min-height: 0;
                margin: 0;
                padding: 0;
                background: #fff;
            }

            /* Company Header */

            .company-header {
                display: table;
                table-layout: fixed;
                width: 100%;
                border-collapse: collapse;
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
                text-align: center;
                line-height: 54px;
                color: #24598b;
                font-weight: 700;
                font-size: 15px;
                flex-shrink: 0;
            }

            .company-header td {
                vertical-align: middle;
                padding-bottom: 10px;
            }

            .company-header .logo-cell {
                width: 68px;
            }

            .company-info {
                width: auto;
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
                display: table;
                table-layout: fixed;
                width: 100%;
                border-collapse: collapse;
                margin: 0 0 15px;
            }

            .information-cell {
                width: 50%;
                vertical-align: top;
                padding: 0 5px;
            }

            .information-card {
                width: 90%;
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
                display: block;
                width: 100%;
                margin-bottom: 5px;
                font-size: 10px;
                line-height: 1.5;
            }

            .information-row span,
            .information-row strong {
                vertical-align: top;
            }

            .information-row span:first-child {
                display: inline-block;
                width: 105px;
            }

            .information-row span:nth-child(2) {
                display: inline-block;
                width: 10px;
            }

            .information-row strong {
                font-weight: 600;
            }

            /* Product Table */

            .items {
                width: 100%;
                max-width: 100%;
                table-layout: fixed;
                border-collapse: collapse;
                margin: 2px 0 0;
            }

            .items th,
            .items td {
                overflow-wrap: break-word;
                word-wrap: break-word;
            }

            .items th,
            .items td {
                border: 1px solid #cbd4df;
                padding: 6px 4px;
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
                white-space: normal;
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
                overflow-wrap: break-word;
            }

            .center {
                text-align: center !important;
            }

            /* Totals and Amount in Words */

            .summary-section {
                display: table;
                table-layout: fixed;
                width: 100%;
                border-collapse: collapse;
                margin-top: 15px;
            }

            .amount-words {
                width: 52%;
                vertical-align: top;
                padding-top: 4px;
            }

            .summary-section .totals-cell {
                width: 48%;
                vertical-align: top;
                padding-left: 12px;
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
                display: table;
                table-layout: fixed;
                width: 100%;
                border-collapse: collapse;
                margin: 55px 0 0;
                page-break-inside: avoid;
            }

            .signature-section td {
                width: 50%;
                padding: 0 35px;
                vertical-align: top;
            }

            .signature {
                width: 100%;
                text-align: center;
                border-top: 1px solid #263445;
                padding-top: 7px;
                font-size: 10px;
            }

            /* Footer */

            .document-footer {
                display: table;
                table-layout: fixed;
                width: 100%;
                border-collapse: collapse;
                border-top: 1px solid #cbd4df;
                margin-top: 28px;
                padding-top: 8px;
                overflow: hidden;
                font-size: 8px;
                color: #687586;
                line-height: 1.5;
            }

            .document-footer td {
                vertical-align: top;
                padding-top: 8px;
            }

            .document-footer .footer-left {
                width: 65%;
            }

            .document-footer .footer-right {
                width: 35%;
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
        $header = $header ?? 'yes';

        $design = in_array($design, ['modern', 'classic', 'compact']) ? $design : 'modern';

        $header = in_array($header, ['yes', 'no']) ? $header : 'yes';

        $company = $purchase->company;
        $branch = $purchase->branch;
        $supplier = $purchase->supplier;
        $supplierCompany = $purchase->customerCompany;

        $totalQty = (float) ($purchase->total_qty ?? $purchase->items->sum('qty'));

        $amountInWords = numberToWords($purchase->total_amount);
        $printedBy = data_get($purchase, 'creator.name', 'Admin');
    @endphp

    <body>
        {{-- Document --}}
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
                <h2 class="document-title">
                    PURCHASE <span>/ RECEIPT</span>
                </h2>
                <h3 style="text-align: center">ORIGINAL</h3>
            </div>
            {{-- Supplier and Purchase Information --}}
            <table class="information-grid">
                <tr>
                    <td class="information-cell">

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
                    <td class="information-cell">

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
                    </td>
                </tr>
            </table>

            {{-- Product Table --}}
            <table class="items">

                <colgroup>
                    <col style="width:4%">
                    <col style="width:12%">
                    <col style="width:25%">
                    <col style="width:12%">
                    <col style="width:8%">
                    <col style="width:8%">
                    <col style="width:15%">
                    <col style="width:16%">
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
                                BDT {{ number_format($item->rate, 2) }}
                            </td>

                            <td class="number">
                                BDT {{ number_format($item->amount, 2) }}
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
            <table class="summary-section">
                <tr>
                    <td class="amount-words">

                        <strong>Amount in Words:</strong>

                        <p>
                            {{ $amountInWords }}
                        </p>

                        <div class="payment-status">
                            <strong style="display:inline;">Payment Status:</strong>
                            {{ $purchase->payment_status ?? 'Pending' }}
                    </td>
                    <td class="totals-cell">

                        <table class="totals">

                            <tr>
                                <td>Sub Total</td>
                                <td class="number">
                                    BDT {{ number_format($purchase->sub_total, 2) }}
                                </td>
                            </tr>

                            <tr>
                                <td>Discount</td>
                                <td class="number">
                                    BDT {{ number_format($purchase->discount, 2) }}
                                </td>
                            </tr>

                            <tr>
                                <td>VAT</td>
                                <td class="number">
                                    BDT {{ number_format($purchase->vat, 2) }}
                                </td>
                            </tr>

                            <tr class="grand-total">
                                <td>Grand Total</td>
                                <td class="number">
                                    BDT {{ number_format($purchase->total_amount, 2) }}
                                </td>
                            </tr>

                            <tr class="paid">
                                <td>Paid Amount</td>
                                <td class="number">
                                    BDT {{ number_format($purchase->paid_amount, 2) }}
                                </td>
                            </tr>

                            <tr class="due">
                                <td>Due Amount</td>
                                <td class="number">
                                    BDT {{ number_format($purchase->due_amount, 2) }}
                                </td>
                            </tr>

                        </table>
                    </td>
                </tr>
            </table>

            {{-- Remarks --}}
            <div class="remarks-box">
                <strong>Remarks / Delivery Notes:</strong>
                {{ $purchase->remarks ?: '—' }}
            </div>

            {{-- Signatures --}}
            <table class="signature-section">
                <tr>
                    <td>
                        <div class="signature">Received By / Supplier Signature</div>
                    </td>
                    <td>
                        <div class="signature">Authorised Signature & Company Seal</div>
                    </td>
                </tr>
            </table>

            {{-- Footer --}}
            <table class="document-footer" style="margin-bottom: 0;">
                <tr>
                    <td class="footer-left">
                        <strong>{{ $company->name ?? config('app.name') }}</strong>
                        · {{ data_get($company, 'address', data_get($branch, 'address', '')) }}
                        · {{ data_get($company, 'phone', data_get($branch, 'phone_one', '')) }}
                        <br>
                        {{ data_get($company, 'website', '') }}
                    </td>

                    <td class="footer-right">
                        Printed by: {{ $printedBy }}
                        · {{ now()->format('d-M-Y h:i A') }}
                        <br>
                        Page 1 of 1
                    </td>
                </tr>
            </table>

        </main>
    </body>

</html>
