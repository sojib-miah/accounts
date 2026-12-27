<!doctype html>
<html lang="{{ app()->getLocale() }}">

    <head>
        <meta charset="utf-8">
        <title>{{ __('common.direct_income_title', ['number' => document_number($receipt->receipt_no, 'RC-')]) }}</title>

        <style>
            @page {
                margin: {{ ($design ?? '') === 'thermal' ? '3mm' : '0' }};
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
                font-family: "Noto Sans Bengali", "Nirmala UI", DejaVu Sans, sans-serif;
                font-size: 11px;
            }

            body {
                padding: 0;
            }

            .sheet {
                width: 190mm;
                max-width: 190mm;
                min-height: 0;
                margin: 0 auto;
                padding: 25px 0;
                background: #fff;
                color: #263445;
                display: block;
                position: relative;
            }

            .company-header {
                display: table;
                width: 100%;
                table-layout: fixed;
                padding-bottom: 10px;
                border-bottom: 3px solid #24598b;
                margin-bottom: 12px;
            }

            .header-hidden .company-header {
                display: none;
            }

            .header-hidden.sheet {
                padding-top: 120px;
                padding-bottom: 70px;
            }

            .company-logo-cell {
                display: table-cell;
                width: 70px;
                vertical-align: middle;
            }

            .company-logo {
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

            #invoice-copy-label {
                text-align: center;
                font-size: 11px;
                margin: 0 0 12px;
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
                padding: 0 5px;
            }

            .information-card {
                width: 90%;
                border: 1px solid #24598b;
                border-radius: 5px;
                padding: 10px 12px;
                min-height: 180px;
                height: auto;
            }

            .information-card h4 {
                margin: 0 0 9px;
                color: #24598b;
                font-size: 11px;
                font-weight: bold;
                text-transform: uppercase;
            }

            .information-row {
                display: table;
                width: 100%;
                table-layout: auto;
                margin-bottom: 5px;
                font-size: 10px;
                line-height: 1.45;
            }

            .information-row span,
            .information-row strong {
                display: table-cell;
                vertical-align: top;
            }

            /* Keep the value close to the colon in DomPDF. */
            .information-row span:first-child {
                width: 70px;
                min-width: 70px;
                white-space: normal;
            }

            .information-row span:nth-child(2) {
                width: 7px;
                min-width: 7px;
                padding-right: 1px;
                white-space: nowrap;
            }

            .information-row strong {
                width: auto;
                font-weight: bold;
                word-wrap: break-word;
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
                width: 190mm;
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

            .number {
                text-align: right;
                white-space: nowrap;
            }

            .center {
                text-align: center;
            }

            .summary-grid {
                display: table;
                width: 190mm;
                max-width: 190mm;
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
                border-bottom: 1px solid #24598b;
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

            .payment-section {
                margin-top: 18px;
                page-break-inside: avoid;
            }

            .payment-table {
                width: 190mm;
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
                word-wrap: break-word;
            }

            .payment-table th {
                background: #edf2fa;
                color: #30465f;
                font-weight: 700;
                text-transform: uppercase;
            }

            .payment-summary {
                width: 52%;
                margin: 10px 0 0 auto;
            }

            .payment-summary td {
                padding: 6px;
                border-bottom: 1px solid #24598b;
                font-size: 10px;
            }

            .payment-summary td:first-child {
                font-weight: 700;
            }

            .payment-summary td:last-child {
                text-align: right;
            }

            .payment-summary .due td {
                color: #b42318;
                font-weight: 700;
            }

            .remarks-box {
                border: 1px solid #24598b;
                padding: 10px;
                margin-top: 18px;
                min-height: 42px;
                font-size: 10px;
                line-height: 1.6;
                word-wrap: break-word;
            }

            .remarks-box strong {
                color: #24598b;
            }

            .signature-section {
                display: table;
                width: 100%;
                table-layout: fixed;
                margin-top: 55px;
                page-break-inside: avoid;
            }

            .signature {
                display: table-cell;
                width: 33.33%;
                text-align: center;
                padding: 7px 18px 0;
                font-size: 10px;
            }

            .signature-line {
                border-top: 1px solid #24598b;
                padding-top: 6px;
                margin-top: 42px;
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
                color: #111;
            }

            .design-classic .information-card {
                border-color: #24598b;
                border-radius: 0;
            }

            .design-classic .totals .grand td {
                color: #222;
                border-color: #24598b;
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

            /* 80mm thermal receipt: use the same selected thermal layout, not a narrow A4 column. */
            @page thermal {
                size: 80mm auto;
                margin: 3mm;
            }

            .design-thermal.sheet {
                page: thermal;
                width: 74mm;
                min-width: 74mm;
                max-width: 74mm;
                min-height: 0;
                margin: 0 auto;
                padding: 5mm 0 7mm;
                display: block;
                font-size: 8px;
            }

            .design-thermal .information-grid,
            .design-thermal .items,
            .design-thermal .summary-grid,
            .design-thermal .payment-table {
                width: 100%;
                max-width: 100%;
            }

            .design-thermal .company-header {
                display: block;
                width: 100%;
                text-align: center;
                padding-bottom: 7px;
                margin-bottom: 8px;
                border-bottom: 1px dashed #8795a5;
            }

            .design-thermal .company-logo-cell,
            .design-thermal .company-info {
                display: block;
                width: 100%;
                text-align: center;
            }

            .design-thermal .company-logo {
                max-width: 38px;
                max-height: 38px;
            }

            .design-thermal .company-info h1 {
                font-size: 13px;
            }

            .design-thermal .company-info p {
                font-size: 6px;
                line-height: 1.4;
            }

            .design-thermal .document-title {
                font-size: 15px;
                margin: 7px 0 2px;
            }

            .design-thermal #invoice-copy-label {
                font-size: 8px;
                margin-bottom: 8px;
            }

            .design-thermal .information-grid,
            .design-thermal .information-cell {
                display: block;
                width: 100%;
                padding: 0;
            }

            .design-thermal .information-cell {
                margin-bottom: 6px;
            }

            .design-thermal .information-card {
                min-height: 0;
                padding: 6px;
                border: 1px solid #cbd5e1;
                border-radius: 3px;
            }

            .design-thermal .information-card h4 {
                font-size: 7px;
                margin: 0 0 5px;
            }

            .design-thermal .information-row {
                display: table;
                width: 100%;
                table-layout: auto;
                margin-bottom: 3px;
                font-size: 6px;
                line-height: 1.4;
            }

            .design-thermal .information-row span,
            .design-thermal .information-row strong {
                display: table-cell;
                vertical-align: top;
            }

            .design-thermal .information-row span:first-child {
                width: 22%;
            }

            .design-thermal .information-row span:nth-child(2) {
                width: 2%;
                padding-right: 0;
            }

            .design-thermal .information-row strong {
                width: 76%;
                text-align: left;
                word-wrap: break-word;
            }

            .design-thermal .section-title {
                font-size: 7px;
                margin: 8px 0 4px;
            }

            .design-thermal .items {
                width: 100%;
                min-width: 0;
                table-layout: fixed;
            }

            .design-thermal .items th,
            .design-thermal .items td {
                padding: 4px 2px;
                font-size: 6px;
                line-height: 1.35;
                white-space: normal;
                word-wrap: break-word;
            }

            .design-thermal .number {
                white-space: normal;
            }

            .design-thermal .summary-grid,
            .design-thermal .summary-left,
            .design-thermal .summary-right {
                display: block;
                width: 100%;
            }

            .design-thermal .summary-left {
                padding: 0;
                margin-bottom: 7px;
            }

            .design-thermal .amount-words {
                font-size: 7px;
                margin-bottom: 5px;
            }

            .design-thermal .amount-words-value,
            .design-thermal .payment-status {
                font-size: 6px;
            }

            .design-thermal .totals td {
                padding: 4px 3px;
                font-size: 6.5px;
                border-bottom: 1px dashed #aeb9c6;
            }

            .design-thermal .totals .grand td {
                font-size: 9px;
                padding: 6px 3px;
            }

            .design-thermal .payment-section {
                margin-top: 9px;
            }

            .design-thermal .payment-table th,
            .design-thermal .payment-table td {
                padding: 3px 2px;
                font-size: 5.5px;
            }

            .design-thermal .payment-summary {
                width: 100%;
            }

            .design-thermal .payment-summary td {
                padding: 4px 3px;
                font-size: 6px;
            }

            .design-thermal .remarks-box {
                min-height: 0;
                margin-top: 9px;
                padding: 6px;
                font-size: 6px;
                border: 1px dashed #9aa8b8;
            }

            .design-thermal .signature-section {
                margin-top: 22px;
            }

            .design-thermal .signature {
                padding: 4px 2px 0;
                font-size: 5.5px;
            }

            .design-thermal .signature-line {
                margin-top: 18px;
            }

            .design-thermal.header-hidden.sheet {
                padding-top: 120px;
                padding-bottom: 70px;
            }
        </style>

    </head>
    @php
        $design = $design ?? request('design', 'modern');
        $design = in_array($design, ['modern', 'classic', 'compact', 'thermal'], true) ? $design : 'modern';

        $header = $header ?? request('header', 'yes');
        $header = $header === 'no' ? 'no' : 'yes';

        $copyType = strtoupper($copyType ?? request('copy', 'ORIGINAL'));
        $copyType = in_array($copyType, ['ORIGINAL', 'DUPLICATE'], true) ? $copyType : 'ORIGINAL';

        $company = $receipt->company;
        $branch = $receipt->branch;
        $customerCompany = $receipt->customerCompany;
        $party = $receipt->party;
        $items = $receipt->items ?? collect();
        $payments = $receipt->payments ?? collect();

        $companyName = $company->name ?? config('app.name');
        $customerName = $receipt->customer_name ?: $customerCompany->name ?? 'Walk-in Customer';
        $contactName = $party->name ?? '';
        $contactPhone = $receipt->customer_phone ?: $party->phone ?? '';
        $receiptDate = $receipt->receipt_date
            ? \Illuminate\Support\Carbon::parse($receipt->receipt_date)->format('d-M-Y')
            : '—';

        $subtotal = (float) ($receipt->sub_total ?? 0);
        $discount = (float) ($receipt->discount ?? 0);
        $vatAmount = $receipt->vat_total;
        $grandTotal = (float) ($receipt->total_amount ?? 0);
        $paidAmount = (float) ($receipt->paid_amount ?? 0);
        $dueAmount = (float) ($receipt->due_amount ?? max(0, $grandTotal - $paidAmount));
        $paymentStatus = $receipt->document_status;
        $status = $receipt->status ?? 'Completed';
        $formatQty = fn($qty) => format_number((float) $qty, 2);
        $money = fn($amount) => format_number((float) $amount, 2);
        $totalQty = (float) $items->sum('qty');
        $companyAddress = $branch->address ?? ($company->address ?? '');
        $companyPhone = $branch->phone_one ?? ($company->phone ?? '');
        $companyEmail = $branch->email ?? ($company->email ?? '');
        $companyWebsite = $company->website ?? '';
        $preparedBy = $receipt->creator->name ?? '—';
        $amountInWords = numberToWords($receipt->total_amount);

        $companyLogoData = null;
        $logoFile = optional(setting())->logo;
        $logoPath = $logoFile ? public_path('uploads/settings/' . $logoFile) : null;

        if ($logoPath && is_file($logoPath)) {
            $logoMime = function_exists('mime_content_type') ? mime_content_type($logoPath) : 'image/png';

            $companyLogoData = 'data:' . $logoMime . ';base64,' . base64_encode(file_get_contents($logoPath));
        }
    @endphp

    <body>
        <main class="sheet design-{{ $design }} {{ $header === 'no' ? 'header-hidden' : '' }}">
            <header class="company-header">
                <div class="company-logo-cell">
                    @if (optional(setting())->logo)
                        <img class="company-logo" src="{{ $companyLogoData }}" alt="Company Logo">
                    @else
                        <div class="logo-placeholder">BIMS</div>
                    @endif
                </div>
                <div class="company-info">
                    <h1>{{ $companyName }}</h1>
                    @if ($branch)
                        <p><strong>{{ __('common.branch_colon') }}</strong> {{ $branch->name }}</p>
                    @endif
                    @if ($companyAddress)
                        <p><strong>{{ __('common.address_colon') }}</strong> {{ $companyAddress }}</p>
                    @endif
                    @if ($companyPhone || $companyEmail || $companyWebsite)
                        <p>
                            @if ($companyPhone)
                                <strong>{{ __('common.phone_colon') }}</strong> {{ $companyPhone }}
                            @endif
                            @if ($companyEmail)
                                · <strong>{{ __('common.email_colon') }}</strong> {{ $companyEmail }}
                            @endif
                            @if ($companyWebsite)
                                · <strong>Web:</strong> {{ $companyWebsite }}
                            @endif
                        </p>
                    @endif
                </div>
            </header>
            <div>
                <h2 class="document-title">INVOICE</h2>
                <h3 id="invoice-copy-label" style="text-align: center;">{{ $copyType }}</h3>
            </div>

            <section class="information-grid">
                <div class="information-cell">
                    <div class="information-card">
                        <h4>Customer Information</h4>
                        <div class="information-row">
                            <span>{{ rtrim(__('common.name_colon'), ' :') }}</span><span>:</span><strong>{{ $customerName }}</strong>
                        </div>
                        @if ($customerCompany?->phone)
                            <div class="information-row">
                                <span>{{ rtrim(__('common.mobile_colon'), ' :') }}</span><span>:</span><strong>{{ $customerCompany->phone }}</strong>
                            </div>
                        @endif
                        @if ($customerCompany?->email)
                            <div class="information-row">
                                <span>{{ rtrim(__('common.email_colon'), ' :') }}</span><span>:</span><strong>{{ $customerCompany->email }}</strong>
                            </div>
                        @endif
                        @if ($customerCompany?->address)
                            <div class="information-row">
                                <span>{{ rtrim(__('common.address_colon'), ' :') }}</span><span>:</span><strong>{{ $customerCompany->address }}</strong>
                            </div>
                        @endif
                    </div>
                </div>
                <div class="information-cell">
                    <div class="information-card">
                        <h4>Invoice Information</h4>
                        <div class="information-row">
                            <span>{{ __('common.invoice_no') }}</span><span>:</span><strong>{{ document_number($receipt->receipt_no, 'DI-') }}</strong>
                        </div>
                        <div class="information-row">
                            <span>{{ __('common.date') }}</span><span>:</span><strong>{{ \Illuminate\Support\Carbon::parse($receipt->receipt_date)->format('d-M-Y') }}</strong>
                        </div>
                        @if ($contactName)
                            <div class="information-row">
                                <span>{{ rtrim(__('common.name_colon'), ' :') }}</span><span>:</span><strong>{{ $contactName }}</strong>
                            </div>
                        @endif
                        @if ($contactPhone)
                            <div class="information-row">
                                <span>{{ rtrim(__('common.phone_colon'), ' :') }}</span><span>:</span><strong>{{ $contactPhone }}</strong>
                            </div>
                        @endif
                        @if ($party?->designation)
                            <div class="information-row">
                                <span>{{ rtrim(__('common.designation_colon'), ' :') }}</span><span>:</span><strong>{{ $party->designation }}</strong>
                            </div>
                        @endif
                        @if ($party?->email)
                            <div class="information-row">
                                <span>{{ rtrim(__('common.email_colon'), ' :') }}</span><span>:</span><strong>{{ $party->email }}</strong>
                            </div>
                        @endif
                        @if ($party?->address)
                            <div class="information-row">
                                <span>{{ rtrim(__('common.address_colon'), ' :') }}</span><span>:</span><strong>{{ $party->address }}</strong>
                            </div>
                        @endif
                    </div>
                </div>
            </section>

            <section>
                <h3 class="section-title">Invoice Details</h3>
                <table class="items">
                    <thead>
                        <tr>
                            <th style="width: 7%;" class="center">SL</th>
                            <th style="width: 43%;">{{ __('common.details') }}</th>
                            <th style="width: 14%;" class="number">{{ __('common.qty') }}</th>
                            <th style="width: 17%;" class="number">{{ __('common.rate') }}</th>
                            <th style="width: 19%;" class="number">{{ __('common.amount') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($items as $item)
                            <tr>
                                <td class="center">{{ $loop->iteration }}</td>
                                <td>{{ $item->details ?? '—' }}</td>
                                <td class="number">{{ $formatQty($item->qty) }}</td>
                                <td class="number">{{ $money($item->rate) }}</td>
                                <td class="number">{{ $money($item->amount) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="center">{{ __('common.no_income_items_found') }}</td>
                            </tr>
                        @endforelse
                        <tr>
                            <td></td>
                            <td align="right" colspan="2">{{ __('common.total_qty') }} :
                                {{ $formatQty($totalQty) }}</td>
                            <td colspan="2"></td>
                        </tr>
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
                            <td>{{ __('common.sub_total') }}</td>
                            <td class="number">{{ $money($subtotal) }}</td>
                        </tr>
                        <tr>
                            <td>{{ __('common.discount') }}</td>
                            <td class="number">{{ $money($discount) }}</td>
                        </tr>
                        <tr>
                            <td>VAT</td>
                            <td class="number">{{ $money($vatAmount) }}</td>
                        </tr>
                        <tr class="grand">
                            <td>{{ __('common.grand_total') }}</td>
                            <td class="number">{{ $money($grandTotal) }}</td>
                        </tr>
                        <tr>
                            <td>{{ __('common.paid_amount') }}</td>
                            <td class="number">{{ $money($paidAmount) }}</td>
                        </tr>
                        <tr>
                            <td>{{ __('common.due_amount') }}</td>
                            <td class="number">{{ $money($dueAmount) }}</td>
                        </tr>
                    </table>
                </div>
            </section>

            @if ($payments->count())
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
            @else
                <p>{{ __('common.no_payment_received_yet') }}</p>
            @endif

            @if ($receipt->remarks)
                <div class="remarks-box">
                    <strong>{{ __('common.remarks_notes') }}:</strong> {{ $receipt->remarks }}
                </div>
            @endif

            <section class="signature-section">
                <div class="signature">
                    <div class="signature-line">
                        {{ __('common.prepared_by_label') }}</div>
                </div>
                <div class="signature">
                    <div class="signature-line">{{ __('common.customer_signature') }}</div>
                </div>
                <div class="signature">
                    <div class="signature-line">{{ __('common.authorized_signature') }}</div>
                </div>
            </section>
        </main>
    </body>

</html>
