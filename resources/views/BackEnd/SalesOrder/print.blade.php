<!doctype html>
<html lang="{{ app()->getLocale() }}">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ __('common.sales_invoice_title', ['number' => document_number($receipt->inv_no, 'INV-', document_number($receipt->so_no, 'SO-'))]) }}</title>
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
                border: 1px solid #263445;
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
                padding: 25px 10mm;
                background: #fff;
                display: flex;
                flex-direction: column;
                box-sizing: border-box;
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

            .information-row span:first-child {
                width: 78px;
                min-width: 78px;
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

            .items .vat-detail {
                display: block;
                margin-top: 3px;
                color: #526579;
                font-size: 8px;
                line-height: 1.35;
            }

            .pos-item-meta {
                display: none;
                margin-top: 3px;
                color: #526579;
                font-size: 7px;
                line-height: 1.35;
                font-weight: normal;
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
                width: 40%;
                text-align: center;
                padding: 7px 25px 0;
                border-top: 1px solid #24598b;
                font-size: 10px;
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


            @page thermal {
                size: 80mm auto;
                margin: 3mm;
            }

            /* Compact 80mm POS thermal receipt; keeps all invoice information. */
            .design-thermal.sheet {
                page: thermal;
                height: auto;
                margin: 0 auto;
                display: block;
                color: #202a35;
                width: 80mm;
                max-width: 80mm;
                min-height: 0;
                padding: 7mm 5mm;
                font-size: 9px;
                border-top: 3px solid #24598b;
            }

            .design-thermal .company-header {
                display: block;
                text-align: center;
                padding: 0 0 7px;
                margin: 0 0 8px;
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
                font-size: 11px;
            }

            .design-thermal .company-info h1 {
                font-size: 14px;
                line-height: 1.25;
                margin: 0 0 4px;
            }

            .design-thermal .company-info p {
                font-size: 7px;
                line-height: 1.35;
                margin: 2px 0;
                overflow-wrap: break-word;
            }

            .design-thermal .document-title {
                font-size: 15px;
                margin: 7px 0 2px;
                line-height: 1.25;
            }

            .design-thermal #invoice-copy-label {
                font-size: 8px;
                margin: 0 0 8px;
            }

            .design-thermal .information-grid,
            .design-thermal .information-cell {
                display: block;
                width: 100%;
            }

            .design-thermal .information-cell {
                padding: 0;
                margin: 0 0 6px;
            }

            .design-thermal .information-card {
                min-height: 0;
                padding: 6px;
                border: 1px solid #cbd5e1;
                border-radius: 3px;
            }

            .design-thermal .information-card h4 {
                font-size: 8px;
                margin: 0 0 4px;
                padding-bottom: 3px;
                border-bottom: 1px solid #e2e8f0;
            }

            .design-thermal .information-row {
                display: table;
                table-layout: auto;
                width: 100%;
                margin: 2px 0;
                font-size: 7px;
                line-height: 1.35;
            }

            .design-thermal .information-row span:first-child {
                width: 25%;
                min-width: 25%;
            }

            .design-thermal .information-row span:nth-child(2) {
                width: 5%;
                min-width: 5%;
            }

            .design-thermal .information-row strong {
                width: 70%;
                overflow-wrap: break-word;
            }

            .design-thermal .section-title {
                font-size: 8px;
                margin: 8px 0 5px;
                padding-bottom: 3px;
                border-bottom: 1px solid #24598b;
            }

            .design-thermal .items {
                width: 100%;
                min-width: 0;
                table-layout: fixed;
            }

            .design-thermal .items th,
            .design-thermal .items td {
                padding: 4px 2px;
                font-size: 6.5px;
                line-height: 1.35;
                white-space: normal;
                overflow-wrap: break-word;
            }

            .design-thermal .items th:nth-child(2),
            .design-thermal .items td:nth-child(2),
            .design-thermal .items th:nth-child(4),
            .design-thermal .items td:nth-child(4),
            .design-thermal .items th:nth-child(6),
            .design-thermal .items td:nth-child(6),
            .design-thermal .items th:nth-child(7),
            .design-thermal .items td:nth-child(7),
            .design-thermal .items th:nth-child(8),
            .design-thermal .items td:nth-child(8),
            .design-thermal .items th:nth-child(9),
            .design-thermal .items td:nth-child(9) {
                display: none;
            }

            .design-thermal .items th:nth-child(1),
            .design-thermal .items td:nth-child(1) {
                width: 9% !important;
            }

            .design-thermal .items th:nth-child(3),
            .design-thermal .items td:nth-child(3) {
                width: 63% !important;
            }

            .design-thermal .items th:nth-child(5),
            .design-thermal .items td:nth-child(5) {
                width: 10% !important;
            }

            .design-thermal .items th:nth-child(10),
            .design-thermal .items td:nth-child(10) {
                width: 18% !important;
            }

            .design-thermal .pos-item-meta {
                display: block;
            }

            .design-thermal .items .product-name {
                font-size: 7px;
            }

            .design-thermal .items td:nth-child(3) {
                padding-left: 4px;
                padding-right: 4px;
            }

            .design-thermal .items .product-details,
            .design-thermal .items .vat-detail {
                font-size: 6px;
            }

            .design-thermal .pos-item-meta {
                display: block;
                margin-top: 4px;
                padding-top: 3px;
                border-top: 1px dotted #cbd5e1;
                color: #475569;
                font-size: 6px;
                line-height: 1.4;
                font-weight: normal;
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

            .design-thermal .summary-right {
                margin-top: 5px;
            }

            .design-thermal .amount-words {
                font-size: 8px;
                margin-bottom: 5px;
            }

            .design-thermal .amount-words-value {
                font-size: 7px;
                margin-top: 2px;
            }

            .design-thermal .payment-status {
                font-size: 7px;
                margin-top: 5px;
            }

            .design-thermal .totals {
                width: 100%;
                table-layout: fixed;
                border-collapse: collapse;
                margin-top: 4px;
            }

            .design-thermal .totals td {
                padding: 4px 3px;
                font-size: 7px;
                line-height: 1.35;
                border-bottom: 1px dashed #aeb9c6;
                vertical-align: top;
            }

            .design-thermal .totals td:first-child {
                width: 58%;
            }

            .design-thermal .totals td:last-child {
                width: 42%;
            }

            .design-thermal .totals .discount-row td {
                color: #b45309;
            }

            .design-thermal .totals .vat-row td {
                color: #475569;
            }

            .design-thermal .totals .grand td {
                font-size: 9px;
                font-weight: 800;
                padding: 6px 3px;
                border-bottom: 2px solid #24598b;
                color: #24598b;
            }

            .design-thermal .totals .paid td {
                color: #16804a;
            }

            .design-thermal .totals .due td {
                color: #b42318;
                font-weight: 700;
            }

            .design-thermal .payment-section {
                margin-top: 9px;
            }

            .design-thermal .payment-table th,
            .design-thermal .payment-table td {
                padding: 3px 2px;
                font-size: 6px;
                line-height: 1.3;
            }

            .design-thermal .remarks-box {
                min-height: 0;
                margin-top: 9px;
                padding: 6px;
                font-size: 7px;
                border: 1px dashed #9aa8b8;
            }

            .design-thermal .signature-section {
                display: table;
                width: 100%;
                margin-top: 18px;
                padding-top: 0;
                table-layout: fixed;
            }

            .design-thermal .signature {
                display: table-cell;
                width: 50%;
                padding: 5px 2px 0;
                font-size: 6.5px;
            }

            .design-thermal.without-header.sheet {
                padding-top: 120px;
                padding-bottom: 70px;
            }

            @media screen and (max-width: 800px) {
                body {
                    padding: 8px;
                }

                .sheet {
                    width: 100%;
                    min-height: 297mm;
                    padding: 25px 15px;
                    overflow-x: auto;
                }

                .sheet.without-header {
                    padding-top: 120px;
                    padding-bottom: 70px;
                }

                .design-thermal.sheet {
                    width: 74mm;
                    min-height: 0;
                    padding: 5mm 0 7mm;
                    overflow: visible;
                }

                .items {
                    min-width: 650px;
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
                    margin-top: 35px;
                }
            }

            @media print {
                @page {
                    size: A4 portrait;
                    margin: 0;
                }

                @page thermal {
                    size: 80mm auto;
                    margin: 3mm;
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
                    padding: 18mm 10mm;
                    box-sizing: border-box;
                    display: flex;
                    flex-direction: column;
                    box-shadow: none;
                }

                .sheet.without-header {
                    padding-top: 120px;
                    padding-bottom: 70px;
                }

                .design-thermal.sheet {
                    page: thermal;
                    width: 74mm;
                    min-width: 74mm;
                    max-width: 74mm;
                    min-height: 0;
                    height: auto;
                    margin: 0 auto;
                    padding: 5mm 0 7mm;
                    display: block;
                }

                .signature-section {
                    margin-top: auto;
                    margin-bottom: 0;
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
        $header = $header ?? request('header', 'yes');
        $copyType = strtoupper($copyType ?? request('copy', 'ORIGINAL'));

        $design = in_array($design, ['modern', 'classic', 'compact', 'thermal'], true) ? $design : 'modern';
        $header = in_array($header, ['yes', 'no'], true) ? $header : 'yes';
        $copyType = in_array($copyType, ['ORIGINAL', 'DUPLICATE'], true) ? $copyType : 'ORIGINAL';

        $company = $receipt->company;
        $branch = $receipt->branch;
        $party = $receipt->party;
        $items = $receipt->items ?? collect();
        $payments = $receipt->payments ?? collect();

        $companyName = $company->name ?? ($company->company_name ?? config('app.name'));
        $branchName = $branch->name ?? '—';
        $customerName = $party->name ?? ($party->company_name ?? 'Customer');
        $orderNumber = document_number($receipt->inv_no, 'INV-', document_number($receipt->so_no, 'SO-', 'SO-' . $receipt->id));
        $invoiceDate = $receipt->receipt_date
            ? \Illuminate\Support\Carbon::parse($receipt->receipt_date)->format('d-M-Y')
            : '—';

        $subtotal = (float) ($receipt->sub_total ?? $items->sum('amount'));
        $discount = (float) ($receipt->discount ?? 0);
        $vatAmount = $receipt->vat_total;
        $vatPercent = (float) ($items->sum('vat_percent') > 0 ? $items->avg('vat_percent') : 0);
        $grandTotal = (float) ($receipt->total_amount ?? 0);
        $paidAmount = (float) ($receipt->paid_amount ?? $payments->sum('amount'));
        $dueAmount = (float) ($receipt->due_amount ?? max(0, $grandTotal - $paidAmount));
        // $currency = $receipt->currency ?? 'BDT';
        $currency = '';
        $money = fn($amount) => $currency . ' ' . format_number((float) $amount, 2);
        $customerAddress = $party->address ?? '—';
        $customerPhone = $party->phone ?? ($party->phone_one ?? '—');
        $customerEmail = $party->email ?? '—';
        $companyAddress = $company->address ?? ($branch->address ?? '');
        $companyPhone = $company->phone ?? ($branch->phone_one ?? '');
        $companyEmail = $company->email ?? ($branch->email ?? '');
        $companyWebsite = $company->website ?? '';
        $status = $receipt->status ?? 'Completed';
        $paymentStatus = $receipt->document_status;
        $preparedBy = $receipt->creator->name ?? '—';
        $formatQty = fn($qty) => rtrim(rtrim(format_number((float) $qty, 2), '0'), '.');
        $amountInWords = numberToWords($receipt->total_amount);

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
        <div class="toolbar no-print">
            <label for="design"><strong>{{ __('common.invoice_design') }}:</strong></label>
            <select id="design">
                <option value="modern" @selected($design === 'modern')>Modern</option>
                <option value="classic" @selected($design === 'classic')>Classic</option>
                <option value="compact" @selected($design === 'compact')>Compact</option>
                <option value="thermal" @selected($design === 'thermal')>POS Thermal (80mm)</option>
            </select>

            <label for="header"><strong>Company Header:</strong></label>
            <select id="header">
                <option value="yes" @selected($header === 'yes')>With Header</option>
                <option value="no" @selected($header === 'no')>Without Header</option>
            </select>

            <label for="copyType"><strong>Copy Type:</strong></label>
            <select id="copyType">
                <option value="ORIGINAL" @selected($copyType === 'ORIGINAL')>Original</option>
                <option value="DUPLICATE" @selected($copyType === 'DUPLICATE')>Duplicate</option>
            </select>

            <button type="button" onclick="window.print()">{{ __('common.print_invoice') }}</button>
            <a id="invoice-pdf-link" class="pdf-btn"
                href="{{ route('sales.order.pdf', ['receipt' => $receipt->id, 'design' => $design, 'header' => $header, 'copy' => $copyType]) }}"
                target="_blank">
                {{ __('common.download_pdf') }}
            </a>
        </div>

        <main class="sheet design-{{ $design }} {{ $header === 'no' ? 'without-header' : '' }}">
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
                    <p>{{ $companyAddress }}</p>
                    <p>
                        Phone: {{ $companyPhone }} · Email: {{ $companyEmail }}{{ $companyWebsite ? ' · Web: ' . $companyWebsite : '' }}
                    </p>
                    <p>
                        BIN: {{ data_get($company, 'bin', '—') }}
                        · Trade License: {{ data_get($company, 'trade_license', '—') }}
                    </p>
                </div>
            </header>
            <div>
                <h2 class="document-title">INVOICE</h2>
                <h3 id="invoice-copy-label" style="text-align: center">{{ $copyType }}</h3>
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
                                Order</span><span>:</span><strong>{{ document_number($receipt->so_no, 'SO-') ?? $orderNumber }}</strong></div>
                        <div class="information-row">
                            <span>Date</span><span>:</span><strong>{{ $invoiceDate }}</strong>
                        </div>
                        <div class="information-row">
                            <span>Branch</span><span>:</span><strong>{{ $branchName }}</strong>
                        </div>
                        <div class="information-row"><span>Prepared
                                By</span><span>:</span><strong>{{ $preparedBy }}</strong></div>
                    </div>
                </div>
            </section>

            <section>
                <h3 class="section-title">{{ __('common.order_details') }}</h3>
                <table class="items">
                    <thead>
                        <tr>
                            <th style="width: 4%;" class="center">SN</th>
                            <th style="width: 10%;">Part No</th>
                            <th style="width: 22%;">Product / Description</th>
                            <th style="width: 10%;">Warranty</th>
                            <th style="width: 6%;" class="number">Qty</th>
                            <th style="width: 6%;">UOM</th>
                            <th style="width: 12%;" class="number">Unit Price</th>
                            <th style="width: 8%;" class="number">VAT %</th>
                            <th style="width: 10%;" class="number">VAT Amount</th>
                            <th style="width: 12%;" class="number">Amount</th>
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
                                    <strong>{{ $product->name ?? __('common.deleted_product') }}</strong><br>
                                    @if ($model)
                                        Model: {{ $model }}
                                    @endif

                                    @if ($sku)
                                        {{ $model ? ' | ' : '' }}SKU: {{ $sku }}
                                    @endif

                                    @if ($serials)
                                        <br>S/N: {{ $serials }}
                                    @endif

                                    @if (!$model && !$sku && !$serials && $product?->description)
                                        {{ $product->description }}
                                    @endif

                                    <div class="pos-item-meta">
                                        Part: {{ $product->sku ?? '—' }} |
                                        Warranty: {{ $product->warranty_days ?? '—' }} Days |
                                        UOM: {{ $product->unit ?? '—' }} |
                                        Unit: {{ $money($item->rate) }} |
                                        VAT: {{ format_number((float) ($item->vat_percent ?? 0), 2) }}%
                                        ({{ $money($item->vat_amount ?? 0) }})
                                    </div>
                                </td>
                                <td>{{ $product->warranty_days ?? '—' }} Days</td>
                                <td class="number">{{ $formatQty($item->qty) }}</td>
                                <td class="center">
                                    {{ $product->unit ?? '—' }}
                                </td>
                                <td class="number"> {{ format_number($item->rate, 2) }}</td>
                                <td class="number">{{ format_number((float) ($item->vat_percent ?? 0), 2) }}%</td>
                                <td class="number"> {{ format_number((float) ($item->vat_amount ?? 0), 2) }}</td>
                                <td class="number"> {{ format_number($item->amount, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="center">{{ __('common.no_items_found_invoice') }}</td>
                            </tr>
                        @endforelse
                        @if ($design === 'thermal')
                        <tr>
                            <td></td>
                            <td></td>
                            <td class="number"><strong>Total Qty</strong></td>
                            <td></td>
                            <td class="number"><strong>{{ format_number($items->sum('qty'), 2) }}</strong></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        @else
                        <tr>
                            <td colspan="4"></td>
                            <td align="right" colspan="2">Total Qty:
                                {{ format_number($items->sum('qty'), 2) }}</td>
                            <td colspan="4"></td>
                        </tr>
                        @endif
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
                        <tr class="discount-row">
                            <td>{{ __('common.discount') }}</td>
                            <td class="number">- {{ $money($discount) }}</td>
                        </tr>
                        <tr>
                            <td>{{ __('common.total_vat') }}</td>
                            <td class="number">{{ $money($vatAmount) }}</td>
                        </tr>
                        <tr class="grand">
                            <td>{{ __('common.grand_total') }}</td>
                            <td class="number">{{ $money($grandTotal) }}</td>
                        </tr>
                        <tr class="paid">
                            <td>{{ __('common.paid_amount') }}</td>
                            <td class="number">{{ $money($paidAmount) }}</td>
                        </tr>
                        @include('BackEnd.partials.return-totals', ['order' => $receipt])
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

            <section class="signature-section">
                <div class="signature">{{ __('common.prepared_by_label') }}</div>
                <div></div>
                <div class="signature">{{ __('common.authorized_signature') }}</div>
            </section>
        </main>

        <script>
            const designSelect = document.getElementById('design');
            const headerSelect = document.getElementById('header');
            const copyTypeSelect = document.getElementById('copyType');
            const copyLabel = document.getElementById('invoice-copy-label');
            const pdfLink = document.getElementById('invoice-pdf-link');

            function updateInvoiceView() {
                const design = designSelect.value;
                const header = headerSelect.value;
                const copyType = copyTypeSelect.value;

                // Update Original / Duplicate label immediately.
                copyLabel.textContent = copyType;

                // Keep selected options in the PDF download URL.
                const pdfUrl = new URL(pdfLink.href, window.location.origin);
                pdfUrl.searchParams.set('design', design);
                pdfUrl.searchParams.set('header', header);
                pdfUrl.searchParams.set('copy', copyType);
                pdfLink.href = pdfUrl.toString();

                // Preserve all selections in the current print page URL.
                const currentUrl = new URL(window.location.href);
                const oldDesign = currentUrl.searchParams.get('design') || 'modern';
                const oldHeader = currentUrl.searchParams.get('header') || 'yes';
                const oldCopy = (currentUrl.searchParams.get('copy') || 'ORIGINAL').toUpperCase();

                currentUrl.searchParams.set('design', design);
                currentUrl.searchParams.set('header', header);
                currentUrl.searchParams.set('copy', copyType);

                if (
                    design !== oldDesign ||
                    header !== oldHeader ||
                    copyType !== oldCopy
                ) {
                    window.location.href = currentUrl.toString();
                }
            }

            designSelect.addEventListener('change', updateInvoiceView);
            headerSelect.addEventListener('change', updateInvoiceView);
            copyTypeSelect.addEventListener('change', updateInvoiceView);

            updateInvoiceView();
        </script>
    </body>

</html>
