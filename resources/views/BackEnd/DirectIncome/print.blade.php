<!doctype html>
<html lang="{{ app()->getLocale() }}">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ __('common.direct_income_title', ['number' => document_number($receipt->receipt_no, 'RC-')]) }}</title>
        <!-- Favicon -->
        <link rel="icon" type="image/x-icon"
            href="{{ optional(setting())->favaicon ? asset('uploads/settings/' . setting()->favaicon) : asset('default-favicon.png') }}" />
        <style>
            @page {
                size: A4 portrait;
                margin: 0;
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
                min-height: 297mm;
                background: #fff;
                display: flex;
                flex-direction: column;
                box-sizing: border-box;
                margin: auto;
                padding: 25px 10mm;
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

            .header-hidden.sheet {
                padding-top: 120px;
                padding-bottom: 70px;
            }

            .company-logo-cell {
                display: table-cell;
                width: 165px;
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
                min-width: 105px;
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
                word-break: normal;
            }

            .section-title {
                margin: 3px 0 8px;
                color: #24598b;
                font-size: 11px;
                font-weight: 700;
                text-transform: uppercase;
            }

            .payment-status {
                margin-top: 12px;
                font-size: 10px;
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
            }

            .number {
                text-align: right !important;
                white-space: nowrap;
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
                overflow-wrap: break-word;
            }

            .remarks-box strong {
                color: #24598b;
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
                margin-top: auto;
                padding-top: 35px;
            }


            @page thermal {
                size: 80mm auto;
                margin: 3mm;
            }

            .design-thermal.sheet {
                page: thermal;
                height: auto;
                min-height: 0;
                margin: 0 auto;
                background: #fff;
                color: #202a35;
                display: block;
                width: 80mm;
                max-width: 80mm;
                padding: 7mm 5mm;
                font-size: 9px;
                border-top: 3px solid #24598b;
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
                object-fit: contain;
                margin: 0 auto 5px;
            }

            .design-thermal .logo-placeholder {
                width: 38px;
                height: 38px;
                line-height: 34px;
                margin: 0 auto 5px;
                border-radius: 50%;
                font-size: 10px;
            }

            .design-thermal .company-info h1 {
                font-size: 13px;
                line-height: 1.25;
                margin: 0 0 4px;
            }

            .design-thermal .company-info p {
                font-size: 6px;
                line-height: 1.4;
                margin: 2px 0;
                overflow-wrap: break-word;
            }

            .design-thermal .document-title {
                font-size: 15px;
                line-height: 1.25;
                margin: 7px 0 2px;
            }

            .design-thermal #invoice-copy-label {
                font-size: 8px;
                margin: 0 0 8px;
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
                padding-bottom: 3px;
                border-bottom: 1px solid #e2e8f0;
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
                min-width: 22%;
            }

            .design-thermal .information-row span:nth-child(2) {
                width: 3%;
                min-width: 3%;
                padding-right: 1px;
            }

            .design-thermal .information-row strong {
                width: 75%;
                overflow-wrap: break-word;
                word-wrap: break-word;
            }

            .design-thermal .section-title {
                font-size: 7px;
                margin: 8px 0 4px;
                padding-bottom: 3px;
                border-bottom: 1px solid #24598b;
            }

            .design-thermal .items {
                width: 100%;
                min-width: 0;
                table-layout: fixed;
                margin-top: 2px;
            }

            .design-thermal .items th,
            .design-thermal .items td {
                padding: 4px 2px;
                font-size: 6px;
                line-height: 1.35;
                white-space: normal;
                overflow-wrap: break-word;
                word-wrap: break-word;
            }

            .design-thermal .items th {
                font-size: 5.5px;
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

            .design-thermal .summary-grid {
                margin-top: 8px;
            }

            .design-thermal .summary-left {
                padding: 0;
                margin-bottom: 7px;
            }

            .design-thermal .summary-right {
                margin-top: 5px;
            }

            .design-thermal .amount-words {
                font-size: 7px;
                margin-bottom: 5px;
            }

            .design-thermal .amount-words-value,
            .design-thermal .payment-status {
                font-size: 6px;
                line-height: 1.4;
            }

            .design-thermal .totals td {
                padding: 4px 3px;
                font-size: 6.5px;
                line-height: 1.35;
                border-bottom: 1px dashed #aeb9c6;
            }

            .design-thermal .totals .grand td {
                font-size: 9px;
                padding: 6px 3px;
                border-bottom: 2px solid #24598b;
            }

            .design-thermal .payment-section {
                margin-top: 9px;
            }

            .design-thermal .payment-table th,
            .design-thermal .payment-table td {
                padding: 3px 2px;
                font-size: 5.5px;
                line-height: 1.3;
            }

            .design-thermal .payment-summary {
                width: 100%;
                margin-top: 6px;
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
                line-height: 1.45;
                border: 1px dashed #9aa8b8;
            }

            .design-thermal .signature-section {
                display: table;
                width: 100%;
                table-layout: fixed;
                margin-top: auto;
                padding-top: 22px;
                page-break-inside: avoid;
                break-inside: avoid;
            }

            .design-thermal .signature {
                display: table-cell;
                width: 33.33%;
                padding: 4px 2px 0;
                font-size: 5.5px;
            }

            .design-thermal .signature-line {
                margin-top: 18px;
                padding-top: 4px;
            }

            .design-thermal.header-hidden.sheet {
                padding-top: 120px;
                padding-bottom: 70px;
            }

            @media screen and (max-width: 800px) {
                body {
                    padding: 8px;
                }

                .sheet {
                    width: 100%;
                    height: auto;
                    min-height: 297mm;
                    padding: 18mm 15px;
                    overflow-x: auto;
                }

                .header-hidden.sheet {
                    padding-top: 120px;
                    padding-bottom: 70px;
                }

                .design-thermal.sheet {
                    width: 74mm;
                    min-width: 74mm;
                    max-width: 74mm;
                    min-height: 0;
                    padding: 5mm 0 7mm;
                    overflow: visible;
                }

                .design-thermal .items {
                    min-width: 0;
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

                .header-hidden.sheet {
                    padding-top: 120px;
                    padding-bottom: 70px;
                }

                .design-thermal.sheet {
                    page: thermal;
                    width: 74mm;
                    min-width: 74mm;
                    max-width: 74mm;
                    height: auto;
                    min-height: 0;
                    margin: 0 auto;
                    padding: 5mm 0 7mm;
                }

                .signature-section {
                    margin-top: auto;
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
                    width: 210mm;
                    height: 297mm;
                    min-height: 297mm;
                    margin: 0;
                    padding: 18mm 10mm;
                    box-sizing: border-box;
                    display: flex;
                    flex-direction: column;
                    box-shadow: none;
                    overflow: hidden;
                }

                .header-hidden.sheet {
                    padding-top: 120px;
                    padding-bottom: 70px;
                }

                .signature-section {
                    margin-top: auto;
                    margin-bottom: 0;
                    padding-top: 55px;
                    flex-shrink: 0;
                    page-break-inside: avoid;
                    break-inside: avoid;
                }

                thead {
                    display: table-header-group;
                }

                tr,
                .information-card,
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
    @endphp

    <body>
        <div class="toolbar no-print">
            <label for="design"><strong>{{ __('common.invoice_design') }}:</strong></label>
            <select id="design">
                <option value="modern" @selected($design === 'modern')>{{ __('common.modern') }}</option>
                <option value="classic" @selected($design === 'classic')>{{ __('common.classic') }}</option>
                <option value="compact" @selected($design === 'compact')>{{ __('common.compact') }}</option>
                <option value="thermal" @selected($design === 'thermal')>POS Thermal (80mm)</option>
            </select>
            <label for="header"><strong>Header:</strong></label>
            <select id="header">
                <option value="yes" @selected($header === 'yes')>Show Header</option>
                <option value="no" @selected($header === 'no')>Hide Header</option>
            </select>

            <label for="copyType"><strong>Copy Type:</strong></label>
            <select id="copyType">
                <option value="ORIGINAL" @selected($copyType === 'ORIGINAL')>Original</option>
                <option value="DUPLICATE" @selected($copyType === 'DUPLICATE')>Duplicate</option>
            </select>

            <button type="button" onclick="window.print()">{{ __('common.print_invoice') }}</button>
            <a class="pdf-btn"
                href="{{ route('direct.income.pdf', ['receipt' => $receipt->id, 'design' => $design, 'header' => $header, 'copy' => $copyType]) }}"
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

        <script>
            const designSelect = document.getElementById('design');
            const headerSelect = document.getElementById('header');
            const copyTypeSelect = document.getElementById('copyType');
            const copyLabel = document.getElementById('invoice-copy-label');
            const pdfLink = document.querySelector('.pdf-btn');

            function updateInvoiceOptions() {
                const design = designSelect.value;
                const header = headerSelect.value;
                const copyType = copyTypeSelect.value;

                // Update the visible invoice copy label immediately.
                copyLabel.textContent = copyType;

                // Keep the PDF download link synchronized with all selections.
                const pdfUrl = new URL(pdfLink.href, window.location.origin);
                pdfUrl.searchParams.set('design', design);
                pdfUrl.searchParams.set('header', header);
                pdfUrl.searchParams.set('copy', copyType);
                pdfLink.href = pdfUrl.toString();

                // Reload the preview so design/header changes are applied server-side.
                const currentUrl = new URL(window.location.href);
                const oldDesign = currentUrl.searchParams.get('design') || 'modern';
                const oldHeader = currentUrl.searchParams.get('header') || 'yes';
                const oldCopy = (currentUrl.searchParams.get('copy') || 'ORIGINAL').toUpperCase();

                if (design !== oldDesign || header !== oldHeader || copyType !== oldCopy) {
                    currentUrl.searchParams.set('design', design);
                    currentUrl.searchParams.set('header', header);
                    currentUrl.searchParams.set('copy', copyType);
                    window.location.href = currentUrl.toString();
                }
            }

            designSelect.addEventListener('change', updateInvoiceOptions);
            headerSelect.addEventListener('change', updateInvoiceOptions);
            copyTypeSelect.addEventListener('change', updateInvoiceOptions);

            updateInvoiceOptions();
        </script>
    </body>

</html>
