<!DOCTYPE html>
<html>

    <head>
        <meta charset="UTF-8">
        <title>{{ __('common.dashboard_report') }}</title>
        <style>
            @page {
                margin: 20mm 12mm 24mm;
                size: A4 portrait;
            }

            body {
                font-family: "Noto Sans Bengali", sans-serif;
                font-size: 12px;
                color: #333;
            }

            table {
                width: 100%;
                border-collapse: collapse;
            }

            .header {
                border-bottom: 3px solid #5b4fcf;
                padding-bottom: 12px;
                margin-bottom: 20px;
            }

            .logo {
                width: 80px;
            }

            .company {
                font-size: 26px;
                color: #5b4fcf;
                font-weight: bold;
            }

            .title {
                text-align: center;
                font-size: 22px;
                margin: 20px 0;
                color: #5b4fcf;
                font-weight: bold;
            }

            .section {
                background: #5b4fcf;
                color: #fff;
                padding: 8px;
                margin-top: 20px;
                font-size: 15px;
                font-weight: bold;
            }

            .summary td {
                border: 1px solid #ddd;
                padding: 10px;
            }

            .summary-title {
                background: #f8f8ff;
                font-weight: bold;
            }

            .text-right {
                text-align: right;
            }

            .income {
                color: #28a745;
                font-weight: bold;
            }

            .expense {
                color: #dc3545;
                font-weight: bold;
            }

            .profit {
                color: #0d6efd;
                font-weight: bold;
            }
        </style>
    </head>

    <body>
        <!-- ================================= -->
        <table class="header">
            <tr>
                <td>
                    <div class="company">
                        {{ $company->name ?? config('app.name') }}
                    </div>
                    @if ($branch?->address)
                        <div>{{ $branch->address }}</div>
                    @endif
                    @if ($branch?->phone)
                        <div>{{ __('common.phone_colon') }} {{ $branch->phone }}</div>
                    @endif
                </td>
                <td align="right">
                    <b>
                        {{ __('common.dashboard_report') }}
                    </b>
                    <br>
                    {{ __('common.generated_colon') }}
                    {{ now()->format('d M Y h:i A') }}
                </td>
            </tr>
        </table>
        <!-- ================================= -->
        <div class="title">
            {{ __('common.financial_dashboard_summary') }}
        </div>
        <!-- ================================= -->
        <div class="section">
            {{ __('common.financial_summary') }}
        </div>
        <table class="summary">
            <tr>
                <td class="summary-title">
                    {{ __('common.todays_income') }}
                </td>
                <td class="income text-right">
                    {{ format_number($todayIncome, 2) }}
                </td>
                <td class="summary-title">
                    {{ __('dashboard.todays_expense') }}
                </td>
                <td class="expense text-right">
                    {{ format_number($todayExpense, 2) }}
                </td>
            </tr>
            <tr>
                <td class="summary-title">
                    {{ __('dashboard.total_income') }}
                </td>
                <td class="income text-right">
                    {{ format_number($totalIncome, 2) }}
                </td>
                <td class="summary-title">
                    {{ __('common.total_expense') }}
                </td>
                <td class="expense text-right">
                    {{ format_number($totalExpense, 2) }}
                </td>
            </tr>
            <tr>
                <td class="summary-title">
                    {{ __('common.net_profit') }}
                </td>
                <td class="profit text-right">
                    {{ format_number($grossProfit, 2) }}
                </td>
                <td class="summary-title">
                    {{ __('common.current_balance') }}
                </td>
                <td class="profit text-right">
                    {{ format_number($currentBalance, 2) }}
                </td>
            </tr>
            <tr>
                <td class="summary-title">
                    {{ __('dashboard.receivable') }}
                </td>
                <td class="text-right">
                    {{ format_number($totalReceivable, 2) }}
                </td>
                <td class="summary-title">
                    {{ __('dashboard.payable') }}
                </td>
                <td class="text-right">
                    {{ format_number($totalPayable, 2) }}
                </td>
            </tr>
        </table>
        <!-- ================================= -->
        <div class="section">
            {{ __('common.system_statistics') }}
        </div>
        <table class="summary">
            <tr>
                <td class="summary-title">
                    {{ __('common.customers') }}
                </td>
                <td class="text-right">
                    {{ $totalCustomer }}
                </td>
                <td class="summary-title">
                    {{ __('common.suppliers') }}
                </td>
                <td class="text-right">
                    {{ $totalSupplier }}
                </td>
            </tr>
            <tr>
                <td class="summary-title">
                    {{ __('common.branches') }}
                </td>
                <td class="text-right">
                    {{ $totalBranch }}
                </td>
                <td class="summary-title">
                    {{ __('common.accounts') }}
                </td>
                <td class="text-right">
                    {{ $totalAccount }}
                </td>
            </tr>
        </table>
        <!-- ================================= -->
        <!-- {{ __('common.recent_receipts') }} -->
        <!-- ================================= -->
        <div class="section">
            {{ __('common.recent_receipts') }}
        </div>
        <table class="summary">
            <thead>
                <tr style="background:#f3f4f8;">
                    <th width="15%">{{ __('common.receipt_no') }}</th>
                    <th width="30%">{{ __('common.party') }}</th>
                    <th width="15%">{{ __('common.type') }}</th>
                    <th width="20%">{{ __('common.date') }}</th>
                    <th width="20%" class="text-right">{{ __('common.amount') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentReceipts as $receipt)
                    <tr>
                        <td>{{ document_number($receipt->receipt_no, 'RC-') }}</td>
                        <td>{{ $receipt->party->name ?? ($receipt->customer_name ?: '-') }}</td>
                        <td>{{ __('common.' . str($receipt->type)->lower()->replace('-', '_')) }}</td>
                        <td>{{ \Carbon\Carbon::parse($receipt->receipt_date)->format('d-m-Y') }}</td>
                        <td class="text-right">
                            {{ format_number($receipt->total_amount, 2) }}
                            @if (in_array($receipt->status, ['Cancelled', 'Draft'], true))
                                <br><small>({{ __('common.' . strtolower($receipt->status)) }})</small>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" align="center">
                            {{ __('common.no_receipt_found') }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <!-- ================================= -->
        <!-- {{ __('common.recent_payments') }} -->
        <!-- ================================= -->
        <div class="section">
            {{ __('common.recent_payments') }}
        </div>
        <table class="summary">
            <thead>
                <tr style="background:#f3f4f8;">
                    <th width="15%">{{ __('common.receipt_title') }}</th>
                    <th width="25%">{{ __('common.payment_type') }}</th>
                    <th width="20%">{{ __('common.date') }}</th>
                    <th width="20%">{{ __('common.account') }}</th>
                    <th width="20%" class="text-right">
                        {{ __('common.amount') }}
                    </th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentPayments as $payment)
                    <tr>
                        <td>
                            {{ document_number($payment->receipt->receipt_no, 'RC-') ?? '-' }}
                        </td>
                        <td>
                            {{ $payment->paymentType->name ?? '-' }}
                        </td>
                        <td>
                            {{ \Carbon\Carbon::parse($payment->payment_date)->format('d-m-Y') }}
                        </td>
                        <td>
                            {{ $payment->account->account_name ?? '-' }}
                        </td>
                        <td class="text-right">
                            {{ format_number($payment->amount, 2) }}
                            @if ($payment->receipt->isReturn())
                                <br><small>({{ __('common.refunded_amount') }})</small>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" align="center">
                            {{ __('common.no_payment_found') }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <!-- ================================= -->
        <!-- {{ __('common.recent_account_transactions') }} -->
        <!-- ================================= -->
        <div class="section">
            {{ __('common.recent_account_transactions') }}
        </div>
        <table class="summary">
            <thead>
                <tr style="background:#f3f4f8;">
                    <th width="18%">{{ __('common.voucher') }}</th>
                    <th width="15%">{{ __('common.type') }}</th>
                    <th width="22%">{{ __('common.date') }}</th>
                    <th width="20%">{{ __('common.account') }}</th>
                    <th width="12%" class="text-right">
                        {{ __('common.credit') }}
                    </th>
                    <th width="13%" class="text-right">
                        {{ __('common.debit') }}
                    </th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentTransactions as $tran)
                    <tr>
                        <td>
                            {{ $tran->voucher_no }}
                        </td>
                        <td>
                            {{ __('common.' . str($tran->receipt->type ?? $tran->transaction_type)->lower()->replace('-', '_')) }}
                        </td>
                        <td>
                            {{ \Carbon\Carbon::parse($tran->transaction_date)->format('d-m-Y') }}
                        </td>
                        <td>
                            {{ $tran->account->account_name ?? '-' }}
                        </td>
                        <td class="text-right">
                            {{ format_number($tran->credit, 2) }}
                        </td>
                        <td class="text-right">
                            {{ format_number($tran->debit, 2) }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" align="center">
                            {{ __('common.no_transaction_found') }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <!-- ================================= -->
        <!-- {{ __('common.report_highlights') }} -->
        <!-- ================================= -->
        <div class="section">
            {{ __('common.report_highlights') }}
        </div>
        <table class="summary">
            <tr>
                <td class="summary-title">
                    {{ __('common.total_receipts') }}
                </td>
                <td class="text-right">
                    {{ $totalReceipts }}
                </td>
                <td class="summary-title">
                    {{ __('common.total_payments') }}
                </td>
                <td class="text-right">
                    {{ $totalPayments }}
                </td>
            </tr>
            <tr>
                <td class="summary-title">
                    {{ __('common.total_receivable') }}
                </td>
                <td class="text-right">
                    {{ format_number($totalReceivable, 2) }}
                </td>
                <td class="summary-title">
                    {{ __('common.total_payable') }}
                </td>
                <td class="text-right">
                    {{ format_number($totalPayable, 2) }}
                </td>
            </tr>
            <tr>
                <td class="summary-title">
                    {{ __('common.net_balance') }}
                </td>
                <td colspan="3" class="text-right profit">
                    {{ format_number($currentBalance, 2) }}
                </td>
            </tr>
        </table>
        <!-- ================================= -->
        <!-- {{ __('common.business_summary') }} -->
        <!-- ================================= -->
        <div class="section">
            {{ __('common.business_summary') }}
        </div>
        <table class="summary">
            <tr>
                <td>
                    {{ __('dashboard.total_income') }}
                </td>
                <td class="income text-right">
                    {{ format_number($totalIncome, 2) }}
                </td>
            </tr>
            <tr>
                <td>
                    {{ __('dashboard.total_expense') }}
                </td>
                <td class="expense text-right">
                    {{ format_number($totalExpense, 2) }}
                </td>
            </tr>
            <tr>
                <td>
                    {{ __('common.net_profit') }}
                </td>
                <td class="profit text-right">
                    {{ format_number($grossProfit, 2) }}
                </td>
            </tr>
        </table>
        <!-- ================================= -->
        <!-- Notes -->
        <!-- ================================= -->
        <div class="section">
            {{ __('common.remarks') }}
        </div>
        <table class="summary">
            <tr>
                <td>
                    {{ __('common.report_auto_generated_erp') }}

                </td>
            </tr>
        </table>

        <!-- ================================= -->
        <!-- Signature -->
        <!-- ================================= -->
        <table style="margin-top:60px;width:100%;border:none;">
            <tr>
                <td align="center" style="border:none;width:33%;">
                    ______________________
                    <br><br>
                    {{ __('common.prepared_by_label') }}
                </td>
                <td align="center" style="border:none;width:34%;">
                    ______________________
                    <br><br>
                    {{ __('common.checked_by') }}
                </td>
                <td align="center" style="border:none;width:33%;">
                    ______________________
                    <br><br>
                    {{ __('common.approved_by') }}
                </td>
            </tr>
        </table>
        <!-- ================================= -->
        <!-- Footer -->
        <!-- ================================= -->
        <hr style="margin-top:40px;">
        <table style="width:100%;border:none;font-size:10px;">
            <tr>
                <td style="border:none;">
                    {{ __('common.erp_financial_dashboard_report') }}
                </td>
                <td align="center" style="border:none;">
                    {{ __('common.generated_colon') }}
                    {{ now()->format('d M Y h:i A') }}
                </td>
                <td align="right" style="border:none;">
                    {{ __('common.powered_by_akhi_prints') }}
                </td>
            </tr>
        </table>
    </body>

</html>
