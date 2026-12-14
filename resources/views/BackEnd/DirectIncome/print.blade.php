<!doctype html>
<html lang="{{ app()->getLocale() }}">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ __('common.direct_income_title', ['number' => $receipt->receipt_no]) }}</title>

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
                display: none !important;
            }

            .company-logo-cell {
                display: table-cell;
                width: 70px;
                vertical-align: middle;
            }

            .company-logo {
                width: 58px;
                height: 58px;
                object-fit: contain;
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
                width: 100%;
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
                overflow-wrap: break-word;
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

            .number {
                text-align: right !important;
                white-space: nowrap;
            }

            .center {
                text-align: center !important;
            }

            .quantity-box {
                display: table;
                width: 220px;
                margin: 12px 0 0 auto;
                padding: 9px 12px;
                background: #edf2fa;
                border: 1px solid #d7e4ff;
            }

            .quantity-box span,
            .quantity-box strong {
                display: table-cell;
            }

            .quantity-box strong {
                text-align: right;
                color: #24598b;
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

            .payment-summary {
                width: 52%;
                margin: 10px 0 0 auto;
            }

            .payment-summary td {
                padding: 6px;
                border-bottom: 1px solid #e1e6ee;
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
                border: 1px solid #d8dee8;
                padding: 10px;
                margin-top: 18px;
                min-height: 42px;
                font-size: 10px;
                line-height: 1.6;
                overflow-wrap: break-word;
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
                border-top: 1px solid #687586;
                padding-top: 6px;
                margin-top: 42px;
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
                    min-width: 600px;
                }

                .information-grid,
                .information-cell {
                    display: block;
                    width: 100%;
                }

                .information-cell {
                    margin-bottom: 8px;
                }

                .meta-grid,
                .meta-item {
                    display: block;
                    width: 100%;
                }

                .summary-grid,
                .summary-left,
                .summary-right {
                    display: block;
                    width: 100%;
                }

                .summary-right {
                    margin-top: 12px;
                }

                .signature-section,
                .signature {
                    display: block;
                    width: 100%;
                }

                .signature {
                    margin-top: 25px;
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
                    padding: 0;
                    box-shadow: none;
                }

                thead {
                    display: table-header-group;
                }

                tr,
                .information-card,
                .meta-item,
                .remarks-box,
                .signature-section {
                    break-inside: avoid;
                    page-break-inside: avoid;
                }
            }
        </style>
    </head>

    @php
        $design = $design ?? request('design', 'modern');
        $design = in_array($design, ['modern', 'classic', 'compact'], true) ? $design : 'modern';

        $header = $header ?? request('header', 'yes');
        $header = $header === 'no' ? 'no' : 'yes';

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
        $vatPercent = (float) ($receipt->vat ?? 0);
        $vatAmount = (float) ($receipt->vat_amount ?? 0);
        $grandTotal = (float) ($receipt->total_amount ?? 0);
        $paidAmount = (float) ($receipt->paid_amount ?? 0);
        $dueAmount = (float) ($receipt->due_amount ?? max(0, $grandTotal - $paidAmount));
        $paymentStatus = $receipt->payment_status ?? ($dueAmount <= 0 ? 'Paid' : 'Due');
        $status = $receipt->status ?? 'Completed';
        $formatQty = fn($qty) => number_format((float) $qty, 2);
        $money = fn($amount) => number_format((float) $amount, 2);
        $totalQty = (float) $items->sum('qty');
        $companyAddress = $branch->address ?? ($company->address ?? '');
        $companyPhone = $branch->phone_one ?? ($company->phone ?? '');
        $companyEmail = $branch->email ?? ($company->email ?? '');
        $companyWebsite = $company->website ?? '';
        $preparedBy = $receipt->creator->name ?? '—';
    @endphp

    <body>
        <div class="toolbar no-print">
            <label for="design"><strong>{{ __('common.invoice_design') }}:</strong></label>
            <select id="design">
                <option value="modern" @selected($design === 'modern')>{{ __('common.modern') }}</option>
                <option value="classic" @selected($design === 'classic')>{{ __('common.classic') }}</option>
                <option value="compact" @selected($design === 'compact')>{{ __('common.compact') }}</option>
            </select>
            <label for="header"><strong>Header:</strong></label>
            <select id="header">
                <option value="yes" @selected($header === 'yes')>Show Header</option>
                <option value="no" @selected($header === 'no')>Hide Header</option>
            </select>
            <button type="button" onclick="window.print()">{{ __('common.print_invoice') }}</button>
            <a class="pdf-btn"
                href="{{ route('direct.income.pdf', ['receipt' => $receipt->id, 'design' => $design, 'header' => $header]) }}"
                target="_blank">
                {{ __('common.download_pdf') }}
            </a>
        </div>

        <main class="sheet design-{{ $design }} {{ $header === 'no' ? 'header-hidden' : '' }}">
            <header class="company-header">
                <div class="company-logo-cell">
                    @if (optional(setting())->logo)
                        <img class="company-logo" src="{{ asset('uploads/settings/' . setting()->logo) }}"
                            alt="Company Logo">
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
                <h2 class="document-title">{{ __('common.direct_sales_upper') }}</h2>
                <h3 style="text-align: center;">ORIGINAL</h3>
            </div>

            <section class="information-grid">
                <div class="information-cell">
                    <div class="information-card">
                        <h4>{{ __('common.customer_company') }}</h4>
                        <div class="information-row">
                            <span>{{ __('common.name_colon') }}</span><span>:</span><strong>{{ $customerName }}</strong>
                        </div>
                        @if ($customerCompany?->phone)
                            <div class="information-row">
                                <span>{{ __('common.mobile_colon') }}</span><span>:</span><strong>{{ $customerCompany->phone }}</strong>
                            </div>
                        @endif
                        @if ($customerCompany?->email)
                            <div class="information-row">
                                <span>{{ __('common.email_colon') }}</span><span>:</span><strong>{{ $customerCompany->email }}</strong>
                            </div>
                        @endif
                        @if ($customerCompany?->address)
                            <div class="information-row">
                                <span>{{ __('common.address_colon') }}</span><span>:</span><strong>{{ $customerCompany->address }}</strong>
                            </div>
                        @endif
                    </div>
                </div>
                <div class="information-cell">
                    <div class="information-card">
                        <h4>{{ __('common.contact_person') }}</h4>
                        @if ($contactName)
                            <div class="information-row">
                                <span>{{ __('common.name_colon') }}</span><span>:</span><strong>{{ $contactName }}</strong>
                            </div>
                        @endif
                        @if ($contactPhone)
                            <div class="information-row">
                                <span>{{ __('common.phone_colon') }}</span><span>:</span><strong>{{ $contactPhone }}</strong>
                            </div>
                        @endif
                        @if ($party?->designation)
                            <div class="information-row">
                                <span>{{ __('common.designation_colon') }}</span><span>:</span><strong>{{ $party->designation }}</strong>
                            </div>
                        @endif
                        @if ($party?->email)
                            <div class="information-row">
                                <span>{{ __('common.email_colon') }}</span><span>:</span><strong>{{ $party->email }}</strong>
                            </div>
                        @endif
                        @if ($party?->address)
                            <div class="information-row">
                                <span>{{ __('common.address_colon') }}</span><span>:</span><strong>{{ $party->address }}</strong>
                            </div>
                        @endif
                    </div>
                </div>
            </section>

            <section>
                <div class="meta-grid">
                    <div class="meta-item">
                        <span class="meta-label">{{ __('common.receipt_no_colon') }}</span>
                        <div class="meta-value">{{ $receipt->receipt_no }}</div>
                    </div>
                    <div class="meta-item">
                        <span class="meta-label">{{ __('common.date_colon') }}</span>
                        <div class="meta-value">{{ $receiptDate }}</div>
                    </div>
                    <div class="meta-item">
                        <span class="meta-label">{{ __('common.status_colon') }} /
                            {{ __('common.payment_status') }}</span>
                        <div class="meta-value">
                            <span
                                class="status {{ strtolower($status) === 'draft' ? 'draft' : (strtolower($status) === 'cancelled' ? 'cancelled' : '') }}">{{ __('common.' . strtolower($status)) }}</span>
                            &nbsp; {{ __('common.' . strtolower($paymentStatus)) }}
                        </div>
                    </div>
                </div>
            </section>

            <section>
                <h3 class="section-title">{{ __('common.income_details') }}</h3>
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
                    </tbody>
                </table>

                <div class="quantity-box">
                    <span>{{ __('common.total_qty') }}</span>
                    <strong>{{ $formatQty($totalQty) }}</strong>
                </div>
            </section>

            <section class="summary-grid">
                <div class="summary-left">
                    @if (!empty($receipt->amount_in_words))
                        <div class="amount-words">
                            {{ __('common.amount_in_words') }}:
                            <div class="amount-words-value">{{ $receipt->amount_in_words }}</div>
                        </div>
                    @endif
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
                            <td>VAT ({{ number_format($vatPercent, 2) }}%)</td>
                            <td class="number">{{ $money($vatAmount) }}</td>
                        </tr>
                        <tr class="grand">
                            <td>{{ __('common.grand_total') }}</td>
                            <td class="number">{{ $money($grandTotal) }}</td>
                        </tr>
                    </table>
                </div>
            </section>

            <section class="payment-section">
                <h3 class="section-title">{{ __('common.payment_history') }}</h3>
                @if ($payments->count())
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
                @else
                    <p>{{ __('common.no_payment_received_yet') }}</p>
                @endif

                <table class="payment-summary">
                    <tr>
                        <td>{{ __('common.grand_total') }}</td>
                        <td>{{ $money($grandTotal) }}</td>
                    </tr>
                    <tr>
                        <td>{{ __('common.paid_amount') }}</td>
                        <td>{{ $money($paidAmount) }}</td>
                    </tr>
                    <tr class="due">
                        <td>{{ __('common.due_amount') }}</td>
                        <td>{{ $money($dueAmount) }}</td>
                    </tr>
                    <tr>
                        <td>{{ __('common.payment_status') }}</td>
                        <td>{{ __('common.' . strtolower($paymentStatus)) }}</td>
                    </tr>
                </table>
            </section>

            @if ($receipt->remarks)
                <div class="remarks-box">
                    <strong>{{ __('common.remarks_notes') }}:</strong> {{ $receipt->remarks }}
                </div>
            @endif

            <section class="signature-section">
                <div class="signature">
                    <div class="signature-line">
                        {{ __('common.prepared_by_label') }}<br><small>{{ $preparedBy }}</small></div>
                </div>
                <div class="signature">
                    <div class="signature-line">{{ __('common.customer_signature') }}</div>
                </div>
                <div class="signature">
                    <div class="signature-line">{{ __('common.authorized_signature') }}</div>
                </div>
            </section>

            <footer class="document-footer">
                <div class="footer-left">
                    <strong>{{ $companyName }}</strong>
                    @if ($companyAddress)
                        · {{ $companyAddress }}
                    @endif
                    @if ($companyPhone)
                        · {{ $companyPhone }}
                    @endif
                    @if ($companyWebsite)
                        · {{ $companyWebsite }}
                    @endif
                </div>
                <div class="footer-right">
                    {{ __('common.printed_on') }}: {{ now()->format('d-M-Y h:i A') }}
                </div>
            </footer>
        </main>

        <script>
            function updateInvoiceOption(key, value) {
                const url = new URL(window.location.href);
                url.searchParams.set(key, value);
                window.location.href = url.toString();
            }

            document.getElementById('design').addEventListener('change', function() {
                updateInvoiceOption('design', this.value);
            });

            document.getElementById('header').addEventListener('change', function() {
                updateInvoiceOption('header', this.value);
            });
        </script>
    </body>

</html>
