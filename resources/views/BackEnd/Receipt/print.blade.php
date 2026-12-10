<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>{{ __('common.expense_receipt_title', ['number' => $receipt->receipt_no]) }}</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@400;500;600;700&display=swap" rel="stylesheet">

        <style>
            :root {
                --primary: #b54708;
                --primary-light: #fff4e5;
                --text: #273244;
                --muted: #687386;
                --border: #dce3ec;
                --light: #f6f8fb;
                --danger: #b42318;
                --success: #16804a;
            }

            * {
                box-sizing: border-box;
            }

            body {
                margin: 0;
                padding: 24px;
                background: #edf1f6;
                color: var(--text);
                font-family: "Noto Sans Bengali", "Nirmala UI", sans-serif;
                font-size: 13px;
                line-height: 1.55;
            }

            .toolbar {
                max-width: 1000px;
                margin: 0 auto 18px;
                padding: 14px 18px;
                background: #fff;
                border: 1px solid var(--border);
                border-radius: 9px;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
                flex-wrap: wrap;
            }

            .toolbar-group {
                display: flex;
                align-items: center;
                gap: 10px;
                flex-wrap: wrap;
            }

            .toolbar label {
                font-weight: 700;
            }

            .toolbar select,
            .toolbar button {
                min-height: 38px;
                padding: 8px 13px;
                border-radius: 6px;
                font-size: 13px;
                cursor: pointer;
            }

            .toolbar select {
                border: 1px solid #cbd3df;
                background: #fff;
                color: var(--text);
            }

            .toolbar button {
                border: 0;
                background: var(--primary);
                color: #fff;
                font-weight: 700;
            }

            .toolbar .secondary {
                background: #e8edf5;
                color: #273449;
            }

            .receipt {
                --receipt-primary: #b54708;
                --receipt-light: #fff4e5;
                max-width: 1000px;
                min-height: 850px;
                margin: 0 auto;
                padding: 40px;
                background: #fff;
                box-shadow: 0 5px 28px rgba(22, 34, 51, .09);
            }

            .receipt-header {
                display: flex;
                justify-content: space-between;
                align-items: flex-start;
                gap: 24px;
                padding-bottom: 23px;
                border-bottom: 3px solid var(--receipt-primary);
            }

            .company-block {
                display: flex;
                align-items: flex-start;
                gap: 14px;
                flex: 1;
                min-width: 0;
            }

            .company-logo {
                max-width: 95px;
                max-height: 72px;
                object-fit: contain;
            }

            .company-name {
                margin: 0 0 7px;
                color: var(--receipt-primary);
                font-size: 23px;
                font-weight: 800;
                overflow-wrap: anywhere;
            }

            .company-info {
                color: var(--muted);
                font-size: 11px;
                overflow-wrap: anywhere;
            }

            .company-info div {
                margin: 2px 0;
            }

            .receipt-heading {
                flex: 0 0 auto;
                text-align: right;
            }

            .receipt-heading h1 {
                margin: 0;
                color: var(--receipt-primary);
                font-size: 29px;
                line-height: 1.2;
                letter-spacing: 1.2px;
            }

            .receipt-number {
                margin-top: 8px;
                font-size: 14px;
                font-weight: 800;
                overflow-wrap: anywhere;
            }

            .status {
                display: inline-block;
                margin-top: 8px;
                padding: 4px 10px;
                border-radius: 20px;
                background: #e7f7ee;
                color: var(--success);
                font-size: 10px;
                font-weight: 800;
                text-transform: uppercase;
            }

            .status.draft {
                background: #fff0cf;
                color: #946200;
            }

            .status.cancelled {
                background: #fde8e7;
                color: var(--danger);
            }

            .section {
                margin-top: 25px;
            }

            .section-title {
                margin: 0 0 11px;
                color: var(--receipt-primary);
                font-size: 11px;
                font-weight: 800;
                letter-spacing: 1px;
                text-transform: uppercase;
            }

            .details-grid {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 18px;
            }

            .details-card {
                padding: 16px;
                border: 1px solid var(--border);
                border-radius: 7px;
                min-width: 0;
            }

            .details-label {
                margin-bottom: 8px;
                color: var(--receipt-primary);
                font-size: 10px;
                font-weight: 800;
                letter-spacing: .7px;
                text-transform: uppercase;
            }

            .party-name {
                margin-bottom: 5px;
                font-size: 15px;
                font-weight: 800;
                overflow-wrap: anywhere;
            }

            .muted {
                color: var(--muted);
            }

            .meta-grid {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 10px;
                margin-top: 17px;
            }

            .meta-item {
                padding: 11px 12px;
                background: var(--light);
                border-radius: 6px;
                min-width: 0;
            }

            .meta-label {
                display: block;
                margin-bottom: 4px;
                color: var(--muted);
                font-size: 10px;
                font-weight: 700;
                text-transform: uppercase;
            }

            .meta-value {
                font-weight: 700;
                overflow-wrap: anywhere;
            }

            .items-table,
            .payments-table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 11px;
            }

            .items-table thead {
                display: table-header-group;
            }

            .items-table th {
                padding: 11px 8px;
                background: var(--receipt-primary);
                color: #fff;
                font-size: 10px;
                text-align: left;
                text-transform: uppercase;
            }

            .items-table td {
                padding: 11px 8px;
                border-bottom: 1px solid var(--border);
                vertical-align: top;
                overflow-wrap: anywhere;
            }

            .items-table tbody tr:nth-child(even) {
                background: #fafbfd;
            }

            .number {
                text-align: right;
                white-space: nowrap;
            }

            .item-name {
                font-weight: 700;
            }

            .item-details {
                margin-top: 4px;
                color: var(--muted);
                font-size: 11px;
                overflow-wrap: anywhere;
            }

            .amount-in-words {
                margin-top: 20px;
                padding: 13px 15px;
                background: var(--receipt-light);
                border-left: 3px solid var(--receipt-primary);
            }

            .amount-in-words strong {
                display: block;
                margin-bottom: 4px;
                color: var(--receipt-primary);
            }

            .totals-wrap {
                display: flex;
                justify-content: flex-end;
                margin-top: 20px;
            }

            .totals {
                width: 360px;
                max-width: 100%;
            }

            .total-line {
                display: flex;
                justify-content: space-between;
                gap: 16px;
                padding: 8px 3px;
                border-bottom: 1px solid var(--border);
            }

            .total-line strong {
                text-align: right;
                white-space: nowrap;
            }

            .total-line.grand-total {
                margin-top: 5px;
                padding: 13px 12px;
                background: var(--receipt-primary);
                color: #fff;
                border-radius: 6px;
                font-size: 15px;
                font-weight: 800;
            }

            .total-line.paid {
                color: var(--success);
            }

            .total-line.due {
                color: var(--danger);
                font-weight: 800;
            }

            .payments-table th,
            .payments-table td {
                padding: 9px;
                border: 1px solid var(--border);
                text-align: left;
                vertical-align: top;
            }

            .payments-table th {
                background: var(--light);
                font-size: 10px;
            }

            .remarks {
                margin-top: 23px;
                padding: 14px 16px;
                background: var(--light);
                border-left: 3px solid var(--receipt-primary);
                overflow-wrap: anywhere;
            }

            .remarks-title {
                margin-bottom: 5px;
                font-weight: 800;
            }

            .approval-note {
                margin-top: 20px;
                padding: 12px 14px;
                border: 1px dashed #c5ceda;
                color: #4b5563;
                font-size: 11px;
            }

            .signature-grid {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 25px;
                margin-top: 75px;
            }

            .signature {
                padding-top: 9px;
                border-top: 1px solid #687386;
                text-align: center;
                font-size: 11px;
                font-weight: 700;
            }

            .signature small {
                display: block;
                margin-top: 4px;
                color: var(--muted);
                font-size: 10px;
                font-weight: 400;
            }

            .footer {
                margin-top: 30px;
                padding-top: 12px;
                border-top: 1px solid var(--border);
                color: var(--muted);
                font-size: 10px;
                text-align: center;
            }

            /* CLASSIC */
            .design-classic {
                --receipt-primary: #292929;
                --receipt-light: #f4f4f4;
            }

            .design-classic .receipt-header {
                border-bottom-width: 1px;
            }

            .design-classic .details-card {
                border-radius: 0;
                border-color: #999;
            }

            .design-classic .meta-item {
                border: 1px solid #ddd;
                border-radius: 0;
                background: #fff;
            }

            .design-classic .items-table th {
                background: #eee;
                color: #222;
                border-bottom: 1px solid #444;
            }

            .design-classic .items-table tbody tr:nth-child(even) {
                background: #fff;
            }

            .design-classic .total-line.grand-total {
                background: #eee;
                color: #222;
                border-top: 1px solid #555;
                border-bottom: 1px solid #555;
                border-radius: 0;
            }

            .design-classic .remarks {
                background: #fff;
                border: 1px solid #aaa;
                border-left: 3px solid #444;
            }

            /* COMPACT */
            .design-compact {
                min-height: auto;
                padding: 25px;
            }

            .design-compact .receipt-header {
                padding-bottom: 14px;
            }

            .design-compact .company-name {
                font-size: 19px;
            }

            .design-compact .receipt-heading h1 {
                font-size: 24px;
            }

            .design-compact .section {
                margin-top: 16px;
            }

            .design-compact .details-card {
                padding: 10px;
            }

            .design-compact .meta-grid {
                margin-top: 10px;
            }

            .design-compact .meta-item {
                padding: 7px;
            }

            .design-compact .items-table th,
            .design-compact .items-table td {
                padding: 7px 5px;
            }

            .design-compact .signature-grid {
                margin-top: 52px;
            }

            /* PAYMENT VOUCHER */
            .design-voucher .receipt-header {
                border-bottom: 5px double var(--receipt-primary);
            }

            .design-voucher .receipt-heading h1 {
                font-size: 25px;
            }

            .design-voucher .receipt-heading h1:after {
                content: "PAYMENT VOUCHER";
                display: block;
                margin-top: 5px;
                font-size: 9px;
                letter-spacing: 2px;
            }

            .design-voucher .amount-in-words {
                border: 1px solid #d6a875;
                border-left: 4px solid var(--receipt-primary);
            }

            .design-voucher .approval-note {
                padding: 17px;
                border: 1px solid #aaa;
                background: #fcfcfc;
            }

            @media print {
                @page { size: A4 portrait; margin: 20mm 12mm 24mm; }
                body {
                    margin: 0;
                    padding: 0;
                    background: #fff;
                    -webkit-print-color-adjust: exact;
                    print-color-adjust: exact;
                }

                .toolbar {
                    display: none !important;
                }

                .receipt {
                    width: 100%;
                    max-width: none;
                    min-height: 0;
                    margin: 0;
                    padding: 0;
                    box-shadow: none;
                }

                .details-card,
                .meta-item,
                .amount-in-words,
                .total-line,
                .remarks,
                .approval-note,
                .signature-grid {
                    break-inside: avoid;
                    page-break-inside: avoid;
                }

                .items-table tr,
                .payments-table tr {
                    break-inside: avoid;
                    page-break-inside: avoid;
                }
            }

            @media screen and (max-width: 650px) {
                body {
                    padding: 10px;
                }

                .receipt {
                    padding: 20px;
                }

                .receipt-header {
                    flex-direction: column;
                }

                .receipt-heading {
                    text-align: left;
                }

                .details-grid {
                    grid-template-columns: 1fr;
                }

                .meta-grid {
                    grid-template-columns: 1fr 1fr;
                }

                .signature-grid {
                    grid-template-columns: 1fr;
                    gap: 40px;
                }

                .items-table th,
                .items-table td {
                    padding: 6px 4px;
                    font-size: 10px;
                }
            }
        </style>
    </head>

    <body>

        @php
            $company = $receipt->company;
            $branch = $receipt->branch;
            $party = $receipt->party;
            $items = $receipt->items ?? collect();
            $payments = $receipt->payments ?? collect();

            $companyName = $company->name ?? ($company->company_name ?? config('app.name'));

            $partyName = $party->name ?? ($party->company_name ?? __('common.payee'));

            $receiptNo = $receipt->receipt_no ?? 'EXP-' . $receipt->id;

            $receiptDate = $receipt->receipt_date
                ? \Illuminate\Support\Carbon::parse($receipt->receipt_date)->format('d M Y')
                : '—';

            $status = $receipt->status ?? 'Completed';

            $design = request()->query('design', 'modern');

            if (!in_array($design, ['modern', 'classic', 'compact', 'voucher'], true)) {
                $design = 'modern';
            }

            $subtotal = (float) ($receipt->sub_total ?? $items->sum('amount'));

            $discount = (float) ($receipt->discount ?? 0);
            $vatPercent = (float) ($receipt->vat ?? 0);

            $vatAmount = (float) ($receipt->vat_amount ?? (($subtotal - $discount) * $vatPercent) / 100);

            $grandTotal = (float) ($receipt->total_amount ?? $items->sum('amount'));

            $paidAmount = (float) ($receipt->paid_amount ?? $payments->sum('amount'));

            $dueAmount = (float) ($receipt->due_amount ?? max(0, $grandTotal - $paidAmount));

            $currency = $receipt->currency ?? 'BDT';

            $money = function ($amount) use ($currency) {
                return $currency . ' ' . number_format((float) $amount, 2);
            };

            $formatQty = function ($qty) {
                return rtrim(rtrim(number_format((float) $qty, 2, '.', ''), '0'), '.');
            };
            $partyPhone = $party->phone ?? ($party->phone_one ?? null);
            $totalQty = (float) ($receipt->total_qty ?? $items->sum('qty'));
        @endphp

        <div class="toolbar">
            <div class="toolbar-group">
                <label for="receiptDesign">{{ __('common.receipt_design') }}</label>

                <select id="receiptDesign" onchange="changeDesign(this.value)">
                    <option value="modern" {{ $design === 'modern' ? 'selected' : '' }}>
                        {{ __('common.modern_expense_receipt') }}
                    </option>
                    <option value="classic" {{ $design === 'classic' ? 'selected' : '' }}>
                        {{ __('common.classic_receipt') }}
                    </option>
                    <option value="compact" {{ $design === 'compact' ? 'selected' : '' }}>
                        {{ __('common.compact_receipt') }}
                    </option>
                    <option value="voucher" {{ $design === 'voucher' ? 'selected' : '' }}>
                        {{ __('common.payment_voucher') }}
                    </option>
                </select>
            </div>

            <div class="toolbar-group">
                <button type="button" onclick="window.print()">
                    {{ __('common.print_receipt') }}
                </button>
            </div>
        </div>

        <main id="expenseReceipt" class="receipt design-{{ $design }}">

            <header class="receipt-header">
                <div class="company-block">
                    @if (optional(setting())->logo)
                        <div class="company-logo">
                            <img class="company-logo" src="{{ asset('uploads/settings/' . setting()->logo) }}"
                                alt="Logo">
                        </div>
                    @endif
                    <div>
                        <h2 class="company-name">{{ $companyName }}</h2>
                        <div class="company-info">
                            @if ($branch && $branch->name)
                                <div><strong>{{ $branch->name }}</strong></div>
                            @endif

                            @if ($branch && $branch->address)
                                <div>{{ $branch->address }}</div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="receipt-heading">
                    <h1>{{ __('common.expense_receipt_upper') }}</h1>

                    <div class="receipt-number">{{ $receiptNo }}</div>

                    <div class="muted">{{ __('common.date_colon') }} {{ $receiptDate }}</div>

                    <span
                        class="status
                {{ strtolower($status) === 'draft' ? 'draft' : '' }}
                {{ strtolower($status) === 'cancelled' ? 'cancelled' : '' }}">
                        {{ __('common.' . strtolower($status)) }}
                    </span>
                </div>
            </header>

            <section class="section details-grid">
                <div class="details-card">
                    <div class="details-label">{{ __('common.paid_to_payee') }}</div>

                    <div class="party-name">{{ $partyName }}</div>

                    @if ($party && $party->address)
                        <div class="muted">{{ __('common.address_colon') }} {{ $party->address }}</div>
                    @endif

                    @if ($partyPhone)
                        <div class="muted">{{ __('common.phone_colon') }} {{ $partyPhone }}</div>
                    @endif

                    @if ($party && $party->email)
                        <div class="muted">{{ __('common.email_colon') }} {{ $party->email }}</div>
                    @endif
                </div>

                <div class="details-card">
                    <div class="details-label">{{ __('common.receipt_information') }}</div>

                    <div>
                        <span class="muted">{{ __('common.receipt_no_colon') }}</span>
                        <strong>{{ $receiptNo }}</strong>
                    </div>

                    <div>
                        <span class="muted">{{ __('common.expense_date_colon') }}</span>
                        <strong>{{ $receiptDate }}</strong>
                    </div>

                    <div>
                        <span class="muted">{{ __('common.branch_colon') }}</span>
                        <strong>{{ $branch->name ?? '—' }}</strong>
                    </div>

                    <div>
                        <span class="muted">{{ __('common.prepared_by') }}</span>
                        <strong>{{ $receipt->creator->name ?? '—' }}</strong>
                    </div>
                </div>
            </section>

            <section class="section">
                <div class="meta-grid">
                    <div class="meta-item">
                        <span class="meta-label">{{ __('common.expense_category') }}</span>
                        <div class="meta-value">
                            @if ($items->isNotEmpty())
                                {{ $items->first()->category->name ?? ($items->first()->accountHead->name ?? __('common.general_expense')) }}
                            @else
                                {{ __('common.general_expense') }}
                            @endif
                        </div>
                    </div>

                    <div class="meta-item">
                        <span class="meta-label">{{ __('common.payment_status') }}</span>
                        <div class="meta-value">
                            {{ __('common.' . strtolower($receipt->payment_status ?? ($dueAmount <= 0 ? 'Paid' : 'Pending'))) }}
                        </div>
                    </div>

                    <div class="meta-item">
                        <span class="meta-label">{{ __('common.total_items') }}</span>
                        <div class="meta-value">{{ $items->count() }}</div>
                    </div>
                </div>
            </section>

            <section class="section">
                <h3 class="section-title">{{ __('common.expense_details') }}</h3>

                <table class="items-table">
                    <thead>
                        <tr>
                            <th style="width: 6%;">{{ __('common.sn') }}</th>
                            <th style="width: 38%;">{{ __('common.expense_description') }}</th>
                            <th style="width: 20%;">{{ __('common.category_head') }}</th>
                            <th class="number" style="width: 12%;">{{ __('common.qty') }}</th>
                            <th class="number" style="width: 24%;">{{ __('common.amount') }}</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($items as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td>
                                    <div class="item-name">
                                        {{ $item->details ?: $item->category->name ?? ($item->accountHead->name ?? 'Expense') }}
                                    </div>

                                    @if ($item->details && $item->category)
                                        <div class="item-details">
                                            {{ __('common.category_colon') }} {{ $item->category->name }}
                                        </div>
                                    @endif
                                </td>

                                <td>
                                    {{ $item->category->name ?? ($item->accountHead->name ?? 'General') }}
                                </td>

                                <td class="number">{{ $formatQty($item->qty) }}</td>

                                <td class="number">{{ $money($item->amount) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align:center;">
                                    {{ __('common.no_expense_items_found') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="totals-wrap">
                    <div class="totals">
                        <div class="total-line">
                            <span>{{ __('common.subtotal') }}</span>
                            <strong>{{ $money($subtotal) }}</strong>
                        </div>

                        @if ($discount > 0)
                            <div class="total-line">
                                <span>{{ __('common.discount') }}</span>
                                <strong>- {{ $money($discount) }}</strong>
                            </div>
                        @endif

                        @if ($vatPercent > 0 || $vatAmount > 0)
                            <div class="total-line">
                                <span>VAT ({{ number_format($vatPercent, 2) }}%)</span>
                                <strong>{{ $money($vatAmount) }}</strong>
                            </div>
                        @endif

                        <div class="total-line grand-total">
                            <span>{{ __('common.total_expense') }}</span>
                            <strong>{{ $money($grandTotal) }}</strong>
                        </div>

                        <div class="total-line paid">
                            <span>{{ __('common.paid_amount') }}</span>
                            <strong>{{ $money($paidAmount) }}</strong>
                        </div>

                        <div class="total-line due">
                            <span>{{ __('common.due_amount') }}</span>
                            <strong>{{ $money($dueAmount) }}</strong>
                        </div>
                    </div>
                </div>
            </section>

            @if ($payments->isNotEmpty())
                <section class="section">
                    <h3 class="section-title">{{ __('common.payment_details') }}</h3>

                    <table class="payments-table">
                        <thead>
                            <tr>
                                <th>{{ __('common.date') }}</th>
                                <th>{{ __('common.payment_method') }}</th>
                                <th>{{ __('common.account') }}</th>
                                <th>{{ __('common.received_processed_by') }}</th>
                                <th class="number">{{ __('common.amount') }}</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($payments as $payment)
                                <tr>
                                    <td>
                                        {{ $payment->payment_date ? \Illuminate\Support\Carbon::parse($payment->payment_date)->format('d M Y') : '—' }}
                                    </td>

                                    <td>
                                        {{ $payment->paymentType->name ?? ($payment->payment_type ?? '—') }}
                                    </td>

                                    <td>{{ $payment->account->name ?? '—' }}</td>

                                    <td>{{ $payment->user->name ?? '—' }}</td>

                                    <td class="number">
                                        {{ $money($payment->amount ?? 0) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </section>
            @endif

            @if (!empty($receipt->remarks))
                <section class="section remarks">
                    <div class="remarks-title">{{ __('common.expense_purpose') }}</div>
                    {{ $receipt->remarks }}
                </section>
            @endif

            <div class="amount-in-words">
                <strong>{{ __('common.expense_acknowledgement') }}</strong>
                {{ __('common.receipt_expense_statement') }}
                {{ __('common.retain_for_accounting_audit') }}
            </div>

            <div class="approval-note">
                <strong>{{ __('common.approval_verification') }}</strong>
                <p>
                    {{ __('common.expense_receipt_confirmation') }}
                </p>
            </div>

            <section class="signature-grid">
                <div class="signature">
                    {{ __('common.prepared_by_label') }}
                    <small>{{ $receipt->creator->name ?? 'Name & Signature' }}</small>
                </div>

                <div class="signature">
                    {{ __('common.checked_approved_by') }}
                    <small>{{ __('common.name_signature_date') }}</small>
                </div>

                <div class="signature">
                    {{ __('common.received_by') }}
                    <small>{{ __('common.name_signature_date') }}</small>
                </div>
            </section>

            <footer class="footer">
                {{ $companyName }} · Expense Receipt · {{ $receiptNo }}
            </footer>

        </main>

        <script>
            function changeDesign(design) {
                const allowed = ['modern', 'classic', 'compact', 'voucher'];

                if (!allowed.includes(design)) {
                    design = 'modern';
                }

                const url = new URL(window.location.href);
                url.searchParams.set('design', design);

                window.location.href = url.toString();
            }
        </script>

    </body>

</html>
