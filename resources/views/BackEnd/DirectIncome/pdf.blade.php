<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

    <head>
        <meta charset="UTF-8">
        <title>
            {{ __('common.direct_income_title', ['number' => $receipt->receipt_no]) }}
        </title>
        <link rel="icon" type="image/x-icon"
            href="{{ optional(setting())->favaicon ? public_path('uploads/settings/' . setting()->favaicon) : asset('default-favicon.ico') }}" />
        <style>
            @page {
                size: A4 portrait;
                margin: 20mm 12mm 24mm;
            }

            * {
                box-sizing: border-box;
            }

            body {
                margin: 0;
                padding: 0;
                font-family: "Noto Sans Bengali", sans-serif;
                color: #000;
                font-size: 11px;
            }

            .header {
                width: 100%;
                border-bottom: 2px solid #000;
                padding-bottom: 10px;
                margin-bottom: 15px;
            }

            .header-table {
                width: 100%;
                border-collapse: collapse;
            }

            .header-table td {
                vertical-align: top;
            }

            .company-info {
                width: 62%;
            }

            .document-info {
                width: 38%;
                text-align: right;
            }

            .logo {
                max-width: 150px;
                max-height: 60px;
                margin-bottom: 5px;
            }

            .company-name {
                font-size: 18px;
                font-weight: bold;
                margin-bottom: 4px;
            }

            .company-info p {
                margin: 2px 0;
            }

            .document-title {
                font-size: 19px;
                font-weight: bold;
                margin-bottom: 8px;
            }

            .document-info table {
                width: 100%;
                border-collapse: collapse;
            }

            .document-info td {
                padding: 2px;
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
                font-size: 12px;
                border-bottom: 1px solid #777;
                padding-bottom: 4px;
                margin-bottom: 6px;
            }

            .info-table {
                width: 100%;
                border-collapse: collapse;
                margin-bottom: 15px;
            }

            .info-table td {
                width: 50%;
                vertical-align: top;
                border: 1px solid #aaa;
                padding: 8px;
            }

            .inner-table {
                width: 100%;
                border-collapse: collapse;
            }

            .inner-table td {
                border: 0;
                padding: 2px 0;
                width: auto;
            }

            .inner-table td:first-child {
                width: 85px;
                font-weight: bold;
            }

            .items-table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 5px;
            }

            .items-table th,
            .items-table td {
                border: 1px solid #000;
                padding: 6px;
            }

            .items-table th {
                background-color: #eeeeee;
                text-align: center;
                font-weight: bold;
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

            .totals-container {
                width: 100%;
                margin-top: 12px;
            }

            .totals-table {
                width: 310px;
                margin-left: auto;
                border-collapse: collapse;
            }

            .totals-table td {
                padding: 5px 7px;
                border-bottom: 1px solid #ccc;
            }

            .totals-table td:first-child {
                font-weight: bold;
            }

            .totals-table td:last-child {
                text-align: right;
            }

            .grand-total td {
                border-top: 2px solid #000;
                border-bottom: 2px solid #000;
                font-size: 13px;
                font-weight: bold;
            }

            .payment-section {
                margin-top: 18px;
            }

            .payment-table {
                width: 100%;
                border-collapse: collapse;
            }

            .payment-table th,
            .payment-table td {
                border: 1px solid #000;
                padding: 5px;
            }

            .payment-table th {
                background-color: #eeeeee;
                text-align: center;
            }

            .payment-summary {
                width: 310px;
                margin-left: auto;
                margin-top: 8px;
                border-collapse: collapse;
            }

            .payment-summary td {
                padding: 5px 7px;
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
                width: 100%;
                margin-top: 55px;
            }

            .signature-table {
                width: 100%;
                border-collapse: collapse;
            }

            .signature-table td {
                width: 33.33%;
                text-align: center;
                vertical-align: bottom;
                padding: 0 15px;
            }

            .signature-line {
                border-top: 1px solid #000;
                padding-top: 5px;
                margin-top: 35px;
            }

            .printed {
                text-align: center;
                font-size: 8px;
                color: #555;
                margin-top: 20px;
            }

            .design-classic .header { border-bottom: 3px double #222; }
            .design-compact { font-size: 9px; }
            .design-compact .items-table th,
            .design-compact .items-table td { padding: 4px; }
        </style>
    </head>

    <body class="design-{{ $design }}">
        <div class="header">
            <table class="header-table">
                <tr>
                    <td class="company-info">
                        @if (optional(setting())->logo)
                            <img class="logo" src="{{ public_path('uploads/settings/' . setting()->logo) }}"
                                alt="Logo">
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
                    </td>
                    <td class="document-info">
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
                    </td>
                </tr>
            </table>
        </div>
        <div class="section-title">
            {{ __('common.customer_information') }}
        </div>
        <table class="info-table">
            <tr>
                <td>
                    <table class="inner-table">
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
                </td>
                <td>
                    <table class="inner-table">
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
                </td>
            </tr>
        </table>
        <div class="section-title">
            {{ __('common.income_details') }}
        </div>
        <table class="items-table">
            <thead>
                <tr>
                    <th width="40">
                        SL
                    </th>
                    <th>
                        {{ __('common.details') }}
                    </th>
                    <th width="70">
                        {{ __('common.qty') }}
                    </th>
                    <th width="90">
                        {{ __('common.rate') }}
                    </th>
                    <th width="100">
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
        <div class="totals-container">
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
                            <th width="35">
                                SL
                            </th>
                            <th width="75">
                                {{ __('common.date') }}
                            </th>
                            <th>
                                {{ __('common.payment_type') }}
                            </th>
                            <th>
                                {{ __('common.account') }}
                            </th>
                            <th width="90">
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
                    <td class="status">
                        {{ __('common.' . strtolower($receipt->payment_status)) }}
                    </td>
                </tr>
            </table>
        </div>
        <div class="footer">
            <table class="signature-table">
                <tr>
                    <td>
                        <div class="signature-line">
                            {{ __('common.prepared_by_label') }}
                        </div>
                        {{ $receipt->creator->name ?? '' }}
                    </td>
                    <td>
                        <div class="signature-line">
                            {{ __('common.customer_signature') }}
                        </div>
                    </td>
                    <td>
                        <div class="signature-line">
                            {{ __('common.authorized_signature') }}
                        </div>
                    </td>
                </tr>
            </table>
        </div>
        <div class="printed">
            {{ __('common.printed_on') }}
            {{ now()->format('d-m-Y h:i A') }}
        </div>
    </body>

</html>
