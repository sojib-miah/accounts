<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

    <head>
        <meta charset="UTF-8">
        <title>
            {{ __('common.direct_income_title', ['number' => $receipt->receipt_no]) }}
        </title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="icon" type="image/x-icon"
            href="{{ optional(setting())->favaicon ? public_path('uploads/settings/' . setting()->favaicon) : asset('default-favicon.ico') }}" />
        <style>
            @page { size: A4; margin: 20mm 12mm 24mm; }
            * {
                box-sizing: border-box;
            }

            body {
                margin: 0;
                padding: 20px;
                background: #f2f2f2;
                font-family: "Noto Sans Bengali", "Nirmala UI", sans-serif;
                color: #000;
                font-size: 13px;
            }

            .print-container {
                width: 210mm;
                min-height: 297mm;
                margin: 0 auto;
                background: #fff;
                padding: 15mm;
            }

            .header {
                display: flex;
                justify-content: space-between;
                align-items: flex-start;
                border-bottom: 2px solid #000;
                padding-bottom: 12px;
                margin-bottom: 15px;
            }

            .company-info {
                width: 65%;
            }

            .company-logo img {
                max-width: 160px;
                max-height: 65px;
                object-fit: contain;
                margin-bottom: 5px;
            }

            .company-name {
                font-size: 20px;
                font-weight: bold;
                margin-bottom: 5px;
            }

            .company-info p {
                margin: 2px 0;
                line-height: 1.4;
            }

            .document-info {
                width: 35%;
                text-align: right;
            }

            .document-title {
                font-size: 22px;
                font-weight: bold;
                margin-bottom: 10px;
            }

            .document-info table {
                width: 100%;
                border-collapse: collapse;
            }

            .document-info td {
                padding: 3px;
            }

            .document-info td:first-child {
                font-weight: bold;
                text-align: left;
            }

            .document-info td:last-child {
                text-align: right;
            }

            .section-title {
                font-weight: bold;
                font-size: 14px;
                margin-bottom: 6px;
                padding-bottom: 4px;
                border-bottom: 1px solid #999;
            }

            .info-section {
                display: flex;
                gap: 15px;
                margin-bottom: 18px;
            }

            .info-box {
                width: 50%;
                border: 1px solid #aaa;
                padding: 10px;
            }

            .info-table {
                width: 100%;
                border-collapse: collapse;
            }

            .info-table td {
                padding: 3px 0;
                vertical-align: top;
            }

            .info-table td:first-child {
                width: 110px;
                font-weight: bold;
            }

            .items-table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 8px;
            }

            .items-table th,
            .items-table td {
                border: 1px solid #000;
                padding: 7px 6px;
            }

            .items-table th {
                background: #eee;
                font-weight: bold;
                text-align: center;
            }

            .text-center {
                text-align: center;
            }

            .text-right {
                text-align: right;
            }

            .text-left {
                text-align: left;
            }

            .totals-wrapper {
                display: flex;
                justify-content: flex-end;
                margin-top: 15px;
            }

            .totals-table {
                width: 330px;
                border-collapse: collapse;
            }

            .totals-table td {
                padding: 5px 8px;
                border-bottom: 1px solid #ccc;
            }

            .totals-table td:first-child {
                font-weight: bold;
            }

            .totals-table td:last-child {
                text-align: right;
            }

            .grand-total td {
                font-size: 15px;
                font-weight: bold;
                border-top: 2px solid #000;
                border-bottom: 2px solid #000;
            }

            .payment-section {
                margin-top: 25px;
            }

            .payment-table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 8px;
            }

            .payment-table th,
            .payment-table td {
                border: 1px solid #000;
                padding: 6px;
            }

            .payment-table th {
                background: #eee;
                text-align: center;
            }

            .payment-summary {
                width: 330px;
                margin-left: auto;
                margin-top: 10px;
                border-collapse: collapse;
            }

            .payment-summary td {
                padding: 5px 8px;
                border-bottom: 1px solid #ccc;
            }

            .payment-summary td:first-child {
                font-weight: bold;
            }

            .payment-summary td:last-child {
                text-align: right;
            }

            .status {
                font-weight: bold;
            }

            .footer {
                margin-top: 60px;
                display: flex;
                justify-content: space-between;
                gap: 50px;
            }

            .signature {
                width: 30%;
                text-align: center;
            }

            .signature-line {
                border-top: 1px solid #000;
                padding-top: 5px;
                margin-top: 45px;
            }

            .print-info {
                margin-top: 25px;
                text-align: center;
                font-size: 10px;
                color: #555;
            }

            @media print {
                body {
                    padding: 0;
                    background: #fff;
                }

                .print-container { width: 100%; min-height: auto; padding: 0 12mm; margin: 0; }

                .no-print {
                    display: none !important;
                }

            }

            @media screen {
                .print-button {
                    position: fixed;
                    top: 15px;
                    right: 15px;
                    padding: 10px 18px;
                    border: 0;
                    background: #000;
                    color: #fff;
                    border-radius: 4px;
                    cursor: pointer;
                    font-size: 14px;
                }
            }
        </style>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@400;500;600;700&display=swap" rel="stylesheet">
    </head>

    <body>
        <div class="print-toolbar no-print" style="position:fixed;top:12px;left:12px;z-index:10;display:flex;gap:8px;align-items:center;background:#fff;padding:8px;border:1px solid #ddd;border-radius:8px">
            <label for="print-design">{{ __('common.invoice_design') }}</label>
            <select id="print-design" data-pdf-base="{{ route('direct.income.pdf', ['receipt' => $receipt->id]) }}" onchange="const selector=this;const layout=selector.value;document.querySelector('.print-container').className='print-container design-'+layout;document.getElementById('direct-pdf-link').href=selector.dataset.pdfBase+'?design='+encodeURIComponent(layout)">
                @foreach (['modern', 'classic', 'compact'] as $layout)
                    <option value="{{ $layout }}" @selected($design === $layout)>{{ __('common.' . $layout) }}</option>
                @endforeach
            </select>
            <button type="button" class="print-button" onclick="window.print()">{{ __('common.print_invoice') }}</button>
            <a id="direct-pdf-link" href="{{ route('direct.income.pdf', ['receipt' => $receipt->id, 'design' => $design]) }}">{{ __('common.download_pdf') }}</a>
        </div>
        <div class="print-container design-{{ $design }}">
            <style>
                .design-classic .header { border-bottom: 3px double #222; }
                .design-compact { font-size: 10px; }
                .design-compact .items-table th, .design-compact .items-table td { padding: 4px; }
            </style>
            <div class="header">
                <div class="company-info">
                    @if (optional(setting())->logo)
                        <div class="company-logo">
                            <img src="{{ asset('uploads/settings/' . setting()->logo) }}" alt="Logo">
                        </div>
                    @endif
                    <div class="company-name">
                        {{ $receipt->company->name ?? '' }}
                    </div>
                    @if ($receipt->branch)
                        <p>
                            <strong>{{ __('common.branch_colon') }}</strong>
                            {{ $receipt->branch->name }}
                        </p>
                        @if ($receipt->branch->address)
                            <p>
                                <strong>{{ __('common.address_colon') }}</strong>
                                {{ $receipt->branch->address }}
                            </p>
                        @endif
                        @if ($receipt->branch->phone_one)
                            <p>
                                <strong>{{ __('common.phone_colon') }}</strong>
                                {{ $receipt->branch->phone_one }}
                            </p>
                        @endif
                        @if ($receipt->branch->email)
                            <p>
                                <strong>{{ __('common.email_colon') }}</strong>
                                {{ $receipt->branch->email }}
                            </p>
                        @endif
                    @endif
                </div>
                <div class="document-info">
                    <div class="document-title">
                        {{ __('common.direct_sales_upper') }}
                    </div>
                    <table>
                        <tr>
                            <td>{{ __('common.receipt_no_colon') }}</td>
                            <td>
                                {{ $receipt->receipt_no }}
                            </td>
                        </tr>
                        <tr>
                            <td>{{ __('common.date_colon') }}</td>
                            <td>
                                {{ $receipt->receipt_date ? \Carbon\Carbon::parse($receipt->receipt_date)->format('d-m-Y') : '' }}
                            </td>
                        </tr>
                        <tr>
                            <td>{{ __('common.status_colon') }}</td>
                            <td>
                                {{ __('common.' . strtolower($receipt->status)) }}
                            </td>
                        </tr>
                        <tr>
                            <td>{{ __('common.payment_colon') }}</td>
                            <td class="status">
                                {{ __('common.' . strtolower($receipt->payment_status)) }}
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
            <div class="info-section">
                <div class="info-box">
                    <div class="section-title">
                        {{ __('common.customer_company') }}
                    </div>
                    <table class="info-table">
                        <tr>
                            <td>{{ __('common.name_colon') }}</td>
                            <td>
                                @if ($receipt->customer_name)
                                    {{ $receipt->customer_name ?? '' }}
                                @elseif ($receipt->customerCompany->name)
                                    {{ $receipt->customerCompany->name ?? '' }}
                                @else
                                    {{ $receipt->customer_name ?? '' }} | {{ $receipt->customerCompany->name ?? '' }}
                                @endif
                            </td>
                        </tr>
                        @if ($receipt->customerCompany)
                            @if ($receipt->customerCompany->phone)
                                <tr>
                                    <td>{{ __('common.mobile_colon') }}</td>
                                    <td>
                                        {{ $receipt->customerCompany->phone }}
                                    </td>
                                </tr>
                            @endif
                            @if ($receipt->customerCompany->email)
                                <tr>
                                    <td>{{ __('common.email_colon') }}</td>
                                    <td>
                                        {{ $receipt->customerCompany->email }}
                                    </td>
                                </tr>
                            @endif
                            @if ($receipt->customerCompany->address)
                                <tr>
                                    <td>{{ __('common.address_colon') }}</td>
                                    <td>
                                        {{ $receipt->customerCompany->address }}
                                    </td>
                                </tr>
                            @endif
                        @endif
                    </table>
                </div>
                <div class="info-box">
                    <div class="section-title">
                        {{ __('common.contact_person') }}
                    </div>
                    <table class="info-table">
                        @if ($receipt->customer_phone)
                            <tr>
                                <td>{{ __('common.phone_colon') }}</td>
                                <td>
                                    {{ $receipt->customer_phone ?? '' }}
                                </td>
                            </tr>
                        @elseif ($receipt->party->name)
                            <tr>
                                <td>{{ __('common.name_colon') }}</td>
                                <td>
                                    {{ $receipt->party->name ?? '' }}
                                </td>
                            </tr>
                        @else
                            <tr>
                                <td>{{ __('common.phone_colon') }}</td>
                                <td>
                                    {{ $receipt->customer_phone ?? '' }}
                                </td>
                                <td>{{ __('common.name_colon') }}</td>
                                <td>
                                    {{ $receipt->party->name ?? '' }}
                                </td>
                            </tr>
                        @endif

                        @if ($receipt->party)
                            @if ($receipt->party->designation)
                                <tr>
                                    <td>{{ __('common.designation_colon') }}</td>
                                    <td>
                                        {{ $receipt->party->designation ?? '' }}
                                    </td>
                                </tr>
                            @endif
                            @if ($receipt->party->phone)
                                <tr>
                                    <td>{{ __('common.mobile_colon') }}</td>
                                    <td>
                                        {{ $receipt->party->phone ?? '' }}
                                    </td>
                                </tr>
                            @endif
                            @if ($receipt->party->email)
                                <tr>
                                    <td>{{ __('common.email_colon') }}</td>
                                    <td>
                                        {{ $receipt->party->email ?? '' }}
                                    </td>
                                </tr>
                            @endif
                            @if ($receipt->party->address)
                                <tr>
                                    <td>{{ __('common.address_colon') }}</td>
                                    <td>
                                        {{ $receipt->party->address ?? '' }}
                                    </td>
                                </tr>
                            @endif
                        @endif
                    </table>
                </div>
            </div>
            <div class="section-title">
                {{ __('common.income_details') }}
            </div>
            <table class="items-table">
                <thead>
                    <tr>
                        <th width="45">
                            SL
                        </th>
                        <th>
                            {{ __('common.details') }}
                        </th>
                        <th width="90">
                            {{ __('common.qty') }}
                        </th>
                        <th width="110">
                            {{ __('common.rate') }}
                        </th>
                        <th width="120">
                            {{ __('common.amount') }}
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($receipt->items as $index => $item)
                        <tr>
                            <td class="text-center">
                                {{ $index + 1 }}
                            </td>
                            <td>
                                {{ $item->details ?? '' }}
                            </td>
                            <td class="text-center">
                                {{ number_format($item->qty, 2) }}
                            </td>
                            <td class="text-right">
                                {{ number_format($item->rate, 2) }}
                            </td>
                            <td class="text-right">
                                {{ number_format($item->amount, 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">
                                {{ __('common.no_income_items_found') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="totals-wrapper">
                <table class="totals-table">
                    <tr>
                        <td>
                            {{ __('common.total_qty') }}
                        </td>
                        <td>
                            {{ number_format($receipt->items->sum('qty'), 2) }}
                        </td>
                    </tr>
                    <tr>
                        <td>
                            {{ __('common.sub_total') }}
                        </td>
                        <td>
                            {{ number_format($receipt->sub_total, 2) }}
                        </td>
                    </tr>
                    <tr>
                        <td>
                            {{ __('common.discount') }}
                        </td>
                        <td>
                            {{ number_format($receipt->discount, 2) }}
                        </td>
                    </tr>
                    <tr>
                        <td>
                            VAT ({{ number_format($receipt->vat ?? 0, 2) }}%)
                        </td>
                        <td>
                            {{ number_format($receipt->vat_amount ?? 0, 2) }}
                        </td>
                    </tr>
                    <tr class="grand-total">
                        <td>
                            {{ __('common.grand_total') }}
                        </td>
                        <td>
                            {{ number_format($receipt->total_amount, 2) }}
                        </td>
                    </tr>
                </table>
            </div>
            <div class="payment-section">
                <div class="section-title">
                    {{ __('common.payment_history') }}
                </div>
                @if ($receipt->payments->count())
                    <table class="payment-table">
                        <thead>
                            <tr>
                                <th width="45">
                                    SL
                                </th>
                                <th width="100">
                                    {{ __('common.date') }}
                                </th>
                                <th>
                                    {{ __('common.payment_type') }}
                                </th>
                                <th>
                                    {{ __('common.account') }}
                                </th>
                                <th width="120">
                                    {{ __('common.amount') }}
                                </th>
                                <th>
                                    {{ __('common.note') }}
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($receipt->payments as $index => $payment)
                                <tr>
                                    <td class="text-center">
                                        {{ $index + 1 }}
                                    </td>
                                    <td class="text-center">
                                        {{ $payment->payment_date ? \Carbon\Carbon::parse($payment->payment_date)->format('d-m-Y') : '' }}
                                    </td>
                                    <td>
                                        {{ $payment->paymentType->name ?? '' }}
                                    </td>
                                    <td>
                                        {{ $payment->account->account_name ?? '' }}
                                        @if ($payment->account?->account_number)
                                            <br>
                                            <small>
                                                {{ __('common.account_colon') }}
                                                {{ $payment->account->account_number }}
                                            </small>
                                        @endif
                                    </td>
                                    <td class="text-right">
                                        {{ number_format($payment->amount, 2) }}
                                    </td>
                                    <td>
                                        {{ $payment->note ?? '' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p>
                        {{ __('common.no_payment_received_yet') }}
                    </p>

                @endif
                {{-- Payment Summary --}}
                <table class="payment-summary">
                    <tr>
                        <td>
                            {{ __('common.grand_total') }}
                        </td>
                        <td>
                            {{ number_format($receipt->total_amount, 2) }}
                        </td>
                    </tr>
                    <tr>
                        <td>
                            {{ __('common.paid_amount') }}
                        </td>
                        <td>
                            {{ number_format($receipt->paid_amount, 2) }}
                        </td>
                    </tr>
                    <tr>
                        <td>
                            {{ __('common.due_amount') }}
                        </td>
                        <td>
                            {{ number_format($receipt->due_amount, 2) }}
                        </td>
                    </tr>
                    <tr>
                        <td>
                            {{ __('common.payment_status') }}
                        </td>
                        <td>
                            {{ __('common.' . strtolower($receipt->payment_status)) }}
                        </td>
                    </tr>
                </table>
            </div>
            <div class="footer">
                <div class="signature">
                    <div class="signature-line">
                        {{ __('common.prepared_by_label') }}
                    </div>
                    <div>
                        {{ $receipt->creator->name ?? '' }}
                    </div>
                </div>
                <div class="signature">
                    <div class="signature-line">
                        {{ __('common.customer_signature') }}
                    </div>
                </div>
                <div class="signature">
                    <div class="signature-line">
                        {{ __('common.authorized_signature') }}
                    </div>
                </div>
            </div>
            <div class="print-info">
                {{ __('common.printed_on') }}
                {{ now()->format('d-m-Y h:i A') }}
            </div>
        </div>
    </body>

</html>
