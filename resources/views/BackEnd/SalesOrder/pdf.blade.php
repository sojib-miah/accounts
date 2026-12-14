<!doctype html>
<html lang="{{ app()->getLocale() }}">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ __('common.sales_invoice_title', ['number' => $receipt->inv_no ?? $receipt->so_no]) }}</title>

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
                font: 10px "DejaVu Sans", sans-serif;
            }

            .company-header {
                display: table;
                width: 100%;
                table-layout: fixed;
                padding-bottom: 10px;
                border-bottom: 3px solid #24598b;
                margin-bottom: 12px;
            }

            .company-logo-cell {
                display: table-cell;
                width: 70px;
                vertical-align: middle;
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

            .company-info {
                display: table-cell;
                vertical-align: middle;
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
                line-height: 1.5;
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
                border-collapse: collapse;
                margin: 0 0 15px;
            }

            .information-cell {
                display: table-cell;
                width: 50%;
                vertical-align: top;
                padding: 0 4px;
            }

            .information-card {
                width: 90%;
                border: 1px solid #d8dee8;
                padding: 9px 8px;
                height: 160px;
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
                font-size: 9px;
                line-height: 1.45;
            }

            .information-row span,
            .information-row strong {
                vertical-align: top;
            }

            .information-row span:first-child {
                display: inline-block;
                width: 82px;
            }

            .information-row span:nth-child(2) {
                display: inline-block;
                width: 8px;
            }

            .information-row strong {
                font-weight: 600;
                word-wrap: break-word;
            }

            .meta-grid {
                display: table;
                width: 100%;
                table-layout: fixed;
                border-collapse: collapse;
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

            table {
                width: 100%;
                border-collapse: collapse;
            }

            .items {
                width: 100%;
                max-width: 100%;
                table-layout: fixed;
                border-collapse: collapse;
                margin: 2px 0 0;
            }

            .items th,
            .items td {
                border: 1px solid #cbd4df;
                padding: 7px 5px;
                vertical-align: top;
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

            .summary-grid {
                display: table;
                width: 100%;
                table-layout: fixed;
                margin-top: 14px;
            }

            .summary-left,
            .summary-right {
                display: table-cell;
                vertical-align: top;
            }

            .summary-left {
                width: 48%;
                padding-right: 12px;
            }

            .summary-right {
                width: 52%;
            }

            .amount-words {
                color: #24598b;
                font-weight: 700;
                margin-bottom: 13px;
            }

            .amount-words-value {
                color: #465466;
                font-weight: 400;
                margin-top: 5px;
                line-height: 1.6;
            }

            .payment-status {
                margin-top: 12px;
                font-size: 10px;
            }

            .totals {
                width: 100%;
                border-collapse: collapse;
            }

            .totals td {
                padding: 7px 6px;
                border-bottom: 1px solid #e1e6ee;
                font-size: 10px;
            }

            .totals .grand td {
                color: #24598b;
                font-size: 13px;
                font-weight: 800;
                border-bottom: 2px solid #24598b;
                padding-top: 9px;
                padding-bottom: 9px;
            }

            .totals .paid td {
                color: #16804a;
            }

            .totals .due td {
                color: #b42318;
                font-weight: 700;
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
                padding: 6px 5px;
                border: 1px solid #cbd4df;
                text-align: left;
                font-size: 8px;
                word-wrap: break-word;
            }

            .payment-table th {
                background: #edf2fa;
                color: #30465f;
                font-weight: 700;
                text-transform: uppercase;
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

            .terms {
                border: 1px dashed #cbd4df;
                padding: 10px 12px;
                margin-top: 14px;
                font-size: 9px;
                line-height: 1.6;
                color: #465466;
            }

            .signature-section {
                display: table;
                width: 100%;
                table-layout: fixed;
                margin-top: 42px;
                page-break-inside: avoid;
            }

            .signature {
                display: table-cell;
                width: 50%;
                text-align: center;
                padding: 7px 25px 0;
                border-top: 1px solid #687586;
                font-size: 10px;
            }

            .document-footer {
                border-top: 1px solid #cbd4df;
                margin-top: 20px;
                padding-top: 8px;
                display: table;
                width: 100%;
                table-layout: fixed;
                font-size: 8px;
                color: #687586;
                line-height: 1.5;
            }

            .footer-left,
            .footer-right {
                display: table-cell;
                vertical-align: top;
            }

            .footer-left {
                width: 65%;
            }

            .footer-right {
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
            .design-classic .remarks-box strong {
                color: #222;
            }

            .design-classic .items th {
                background: #eee;
                color: #111;
            }

            .design-classic .information-card {
                border-color: #999;
                border-radius: 0;
            }

            .design-classic .meta-item {
                background: #fff;
                border-color: #bbb;
            }

            .design-classic .totals .grand td {
                color: #222;
                border-color: #222;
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
                margin-top: 35px;
            }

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

                thead {
                    display: table-header-group;
                }

                tr,
                .information-card,
                .meta-item,
                .remarks-box,
                .terms,
                .signature-section {
                    page-break-inside: avoid;
                }
            }
        </style>
    </head>

    @php
        $design = $design ?? 'modern';
        $header = $header ?? 'yes';
        $design = in_array($design, ['modern', 'classic', 'compact'], true) ? $design : 'modern';
        $header = in_array($header, ['yes', 'no'], true) ? $header : 'yes';

        $company = $receipt->company;
        $branch = $receipt->branch;
        $party = $receipt->party;
        $items = $receipt->items ?? collect();
        $payments = $receipt->payments ?? collect();

        $companyName = $company->name ?? ($company->company_name ?? config('app.name'));
        $branchName = $branch->name ?? '—';
        $customerName = $party->name ?? ($party->company_name ?? 'Customer');
        $orderNumber = $receipt->inv_no ?? ($receipt->so_no ?? 'SO-' . $receipt->id);
        $invoiceDate = $receipt->receipt_date
            ? \Illuminate\Support\Carbon::parse($receipt->receipt_date)->format('d-M-Y')
            : '—';

        $subtotal = (float) ($receipt->sub_total ?? $items->sum('amount'));
        $discount = (float) ($receipt->discount ?? 0);
        $vatPercent = (float) ($receipt->vat ?? 0);
        $vatAmount = (float) ($receipt->vat_amount ?? (($subtotal - $discount) * $vatPercent) / 100);
        $grandTotal = (float) ($receipt->total_amount ?? 0);
        $paidAmount = (float) ($receipt->paid_amount ?? $payments->sum('amount'));
        $dueAmount = (float) ($receipt->due_amount ?? max(0, $grandTotal - $paidAmount));
        $currency = $receipt->currency ?? 'BDT';
        $money = fn($amount) => $currency . ' ' . number_format((float) $amount, 2);
        $customerAddress = $party->address ?? '—';
        $customerPhone = $party->phone ?? ($party->phone_one ?? '—');
        $customerEmail = $party->email ?? '—';
        $companyAddress = $company->address ?? ($branch->address ?? '');
        $companyPhone = $company->phone ?? ($branch->phone_one ?? '');
        $companyEmail = $company->email ?? ($branch->email ?? '');
        $companyWebsite = $company->website ?? '';
        $status = $receipt->status ?? 'Completed';
        $paymentStatus = $receipt->payment_status ?? ($dueAmount <= 0 ? 'Paid' : 'Due');
        $preparedBy = $receipt->creator->name ?? '—';
        $formatQty = fn($qty) => rtrim(rtrim(number_format((float) $qty, 2, '.', ''), '0'), '.');
        $amountInWords = numberToWords($receipt->total_amount);
    @endphp

    <body>

        <main class="sheet design-{{ $design }} {{ $header === 'no' ? 'without-header' : '' }}">
            <header class="company-header">
                <div class="company-logo-cell">
                    @if (optional(setting())->logo)
                        <img class="company-logo" src="{{ public_path('uploads/settings/' . setting()->logo) }}"
                            alt="Company Logo">
                    @else
                        <div class="logo-placeholder">BIMS</div>
                    @endif
                </div>
                <div class="company-info">
                    <h1>{{ $companyName }}</h1>
                    <p>{{ $companyAddress }}</p>
                    <p>
                        Phone: {{ $companyPhone }} · Email: {{ $companyEmail }} · Web: {{ $companyWebsite }}
                    </p>
                    <p>
                        BIN: {{ data_get($company, 'bin', '—') }}
                        · Trade License: {{ data_get($company, 'trade_license', '—') }}
                    </p>
                </div>
            </header>

            <div>
                <h2 class="document-title">INVOICE <span>/ DELIVERY MEMO</span></h2>
                <h3 style="text-align: center">ORIGINAL</h3>
            </div>

            <section class="information-grid">
                <div class="information-cell">
                    <div class="information-card">
                        <h4>Customer Information</h4>
                        <div class="information-row">
                            <span>Customer</span><span>:</span><strong>{{ $customerName }}</strong>
                        </div>
                        <div class="information-row">
                            <span>Address</span><span>:</span><strong>{{ $customerAddress }}</strong>
                        </div>
                        <div class="information-row">
                            <span>Phone</span><span>:</span><strong>{{ $customerPhone }}</strong>
                        </div>
                        <div class="information-row">
                            <span>Email</span><span>:</span><strong>{{ $customerEmail }}</strong>
                        </div>
                        @if (!empty($receipt->customer_company_id))
                            <div class="information-row"><span>Customer
                                    ID</span><span>:</span><strong>{{ $receipt->customer_company_id }}</strong></div>
                        @endif
                    </div>
                </div>

                <div class="information-cell">
                    <div class="information-card">
                        <h4>Invoice Information</h4>
                        <div class="information-row"><span>Invoice
                                No</span><span>:</span><strong>{{ $orderNumber }}</strong></div>
                        <div class="information-row"><span>Sales
                                Order</span><span>:</span><strong>{{ $receipt->so_no ?? $orderNumber }}</strong></div>
                        <div class="information-row">
                            <span>Date</span><span>:</span><strong>{{ $invoiceDate }}</strong>
                        </div>
                        <div class="information-row">
                            <span>Branch</span><span>:</span><strong>{{ $branchName }}</strong>
                        </div>
                        <div class="information-row"><span>Prepared
                                By</span><span>:</span><strong>{{ $preparedBy }}</strong></div>
                        {{-- <div class="information-row"><span>Status</span><span>:</span><strong><span
                                    class="status {{ strtolower($status) === 'draft' ? 'draft' : (strtolower($status) === 'cancelled' ? 'cancelled' : '') }}">{{ $status }}</span></strong>
                        </div> --}}
                    </div>
                </div>
            </section>

            <section>
                <div class="meta-grid">
                    <div class="meta-item">
                        <span class="meta-label">Payment Status</span>
                        <div class="meta-value">{{ $paymentStatus }}</div>
                    </div>
                    <div class="meta-item">
                        <span class="meta-label">Total Items</span>
                        <div class="meta-value">{{ $items->count() }}</div>
                    </div>
                    <div class="meta-item">
                        <span class="meta-label">Currency</span>
                        <div class="meta-value">{{ $currency }}</div>
                    </div>
                </div>
            </section>

            <section>
                <h3 class="section-title">{{ __('common.order_details') }}</h3>
                <table class="items">
                    <thead>
                        <tr>
                            <th style="width: 5%;" class="center">SN</th>
                            <th style="width: 12%;">Part No</th>
                            <th style="width: 27%;">Product / Description</th>
                            <th style="width: 10%;">Warranty</th>
                            <th style="width: 8%;" class="number">Qty</th>
                            <th style="width: 8%;">UOM</th>
                            <th style="width: 15%;" class="number">Unit Price</th>
                            <th style="width: 15%;" class="number">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($items as $item)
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
                                </td>
                                <td>{{ $product->warranty_days ?? '—' }} Days</td>
                                <td class="number">{{ $formatQty($item->qty) }}</td>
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
                                <td colspan="5" class="center">{{ __('common.no_items_found_invoice') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </section>

            <section class="summary-grid">
                <div class="summary-left">
                    <div class="amount-words">
                        Amount in Words:
                        <div class="amount-words-value">{{ $amountInWords }}</div>
                    </div>
                    <div class="payment-status"><strong>Payment Status:</strong> {{ $paymentStatus }}</div>
                </div>

                <div class="summary-right">
                    <table class="totals">
                        <tr>
                            <td>{{ __('common.subtotal') }}</td>
                            <td class="number">{{ $money($subtotal) }}</td>
                        </tr>
                        @if ($discount > 0)
                            <tr>
                                <td>{{ __('common.discount') }}</td>
                                <td class="number">- {{ $money($discount) }}</td>
                            </tr>
                        @endif
                        @if ($vatPercent > 0 || $vatAmount > 0)
                            <tr>
                                <td>VAT ({{ number_format($vatPercent, 2) }}%)</td>
                                <td class="number">{{ $money($vatAmount) }}</td>
                            </tr>
                        @endif
                        <tr class="grand">
                            <td>{{ __('common.grand_total') }}</td>
                            <td class="number">{{ $money($grandTotal) }}</td>
                        </tr>
                        <tr class="paid">
                            <td>{{ __('common.paid_amount') }}</td>
                            <td class="number">{{ $money($paidAmount) }}</td>
                        </tr>
                        <tr class="due">
                            <td>{{ __('common.due_amount') }}</td>
                            <td class="number">{{ $money($dueAmount) }}</td>
                        </tr>
                    </table>
                </div>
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

            <div class="remarks-box">
                <strong>{{ __('common.remarks_notes') }}:</strong>
                {{ $receipt->remarks ?: '—' }}
            </div>

            <section class="terms">
                <strong>{{ __('common.terms_conditions') }}:</strong>
                <div>{{ __('common.please_check_items_amounts') }}</div>
                <div>Contact us if you have any questions regarding this invoice.</div>
                <div>{{ __('common.thank_you_business') }}</div>
            </section>

            <section class="signature-section">
                <div class="signature">{{ __('common.prepared_by') }}<br><small>{{ $preparedBy }}</small></div>
                <div class="signature">{{ __('common.authorized_signature') }}</div>
            </section>

            <footer class="document-footer">
                <div class="footer-left">
                    <strong>{{ $companyName }}</strong> · {{ $companyAddress }}
                    · {{ $companyPhone }} · {{ $companyWebsite }}
                </div>
                <div class="footer-right">
                    {{ __('common.printed_on') }}: {{ now()->format('d-M-Y h:i A') }}
                </div>
            </footer>
        </main>
    </body>

</html>
