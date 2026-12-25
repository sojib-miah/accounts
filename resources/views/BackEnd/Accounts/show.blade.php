@extends('BackEnd.Layouts.layout')

@section('title', __('common.account_details'))

@section('content')
    <div class="container-p-y mx-5">
        {{-- Page Header --}}
        <div class="d-flex flex-wrap gap-3 justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold mb-1">
                    {{ $account->account_name }}
                </h3>
            </div>
            <div>
                <a href="{{ route('accounts.index') }}" class="btn btn-secondary">
                    <i class="fa fa-arrow-left me-1"></i>
                    {{ __('common.back') }}
                </a>
                {{-- <a href="{{ route('account.print', $account->id) }}" target="_blank" class="btn btn-warning">
                    <i class="fa fa-print me-1"></i>
                    {{ __('common.print') }}
                </a>
                <a href="{{ route('account.pdf', $account->id) }}" target="_blank" class="btn btn-danger">
                    <i class="fa fa-file-pdf me-1"></i>
                    {{ __('dashboard.pdf') }}
                </a>
                <a href="{{ route('account.excel', $account->id) }}" class="btn btn-success">
                    <i class="fa fa-file-excel me-1"></i>
                    {{ __('common.excel') }}
                </a> --}}
            </div>
        </div>
        {{-- Account Information --}}
        <div class="card shadow mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    {{ __('common.account_information') }}
                </h5>
            </div>
            <div class="card-body mt-5">
                <div class="row">
                    <div class="col-md-3">
                        <strong>{{ __('account.payment_type') }}</strong>
                        <br>
                        {{ $account->paymentType->name ?? '' }}
                    </div>
                    <div class="col-md-3">
                        <strong>{{ __('common.account_holder') }}</strong>
                        <br>
                        {{ $account->account_holder_name }}
                    </div>
                    <div class="col-md-3">
                        <strong>{{ __('common.account_number') }}</strong>
                        <br>
                        {{ $account->account_number }}
                    </div>
                    <div class="col-md-3">
                        <strong>{{ __('common.status_label') }}</strong>
                        <br>
                        @if ($account->status == 'Active')
                            <span class="badge bg-success">
                                {{ __('common.active') }}
                            </span>
                        @else
                            <span class="badge bg-danger">
                                {{ __('common.inactive') }}
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        {{-- Summary --}}
        <div class="row mb-4">
            <div class="col-lg-3">
                <div class="card border-0 shadow bg-primary text-white">
                    <div class="card-body">
                        <h6>
                            {{ __('common.opening_balance') }}
                        </h6>
                        <h3>
                            {{ format_number($openingBalance, 2) }}
                        </h3>
                    </div>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="card border-0 shadow bg-success text-white">
                    <div class="card-body">
                        <h6>
                            {{ __('common.total_credit') }}
                        </h6>
                        <h3>
                            {{ format_number($totalCredit, 2) }}
                        </h3>
                    </div>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="card border-0 shadow bg-danger text-white">
                    <div class="card-body">
                        <h6>
                            {{ __('common.total_debit') }}
                        </h6>
                        <h3>
                            {{ format_number($totalDebit, 2) }}
                        </h3>
                    </div>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="card border-0 shadow bg-dark text-white">
                    <div class="card-body">
                        <h6>
                            {{ __('common.current_balance') }}
                        </h6>
                        <h3>
                            {{ format_number($currentBalance, 2) }}
                        </h3>
                    </div>
                </div>
            </div>
        </div>
        {{-- Filter --}}
        <div class="card shadow mb-4">
            <div class="card-body">
                <form method="GET">
                    <div class="row">
                        <div class="col-md-3">
                            <label>
                                {{ __('common.from_date') }}
                            </label>
                            <input type="date" name="from_date" value="{{ request('from_date') }}" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label>
                                {{ __('common.to_date') }}
                            </label>
                            <input type="date" name="to_date" value="{{ request('to_date') }}" class="form-control">
                        </div>
                        <div class="col-md-3 d-flex flex-wrap gap-2 align-items-end">
                            <button class="btn btn-primary me-2">
                                <i class="fa fa-search"></i>
                                {{ __('common.search') }}
                            </button>
                            <a href="{{ route('accounts.show', $account->id) }}" class="btn btn-danger">
                                {{ __('common.reset') }}
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        {{-- Ledger --}}
        <div class="card shadow">
            <div class="card-header d-flex flex-wrap gap-2 justify-content-between">
                <h5 class="mb-0">
                    {{ __('common.transaction_history') }}
                </h5>
                <div>
                    <input type="text" id="ledgerSearch" class="form-control"
                        placeholder="{{ __('common.search_voucher_purpose') }}">
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th width="60">
                                    #
                                </th>
                                <th>
                                    {{ __('common.date') }}
                                </th>
                                <th>
                                    {{ __('common.voucher') }}
                                </th>
                                <th>
                                    {{ __('common.type') }}
                                </th>
                                <th>
                                    {{ __('common.purpose') }}
                                </th>
                                <th class="text-end">
                                    {{ __('common.credit') }}
                                </th>
                                <th class="text-end">
                                    {{ __('common.debit') }}
                                </th>
                                <th class="text-end">
                                    {{ __('common.balance') }}
                                </th>
                                <th>
                                    {{ __('common.created_by') }}
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $runningBalance = $openingBalance;
                            @endphp
                            @forelse($transactions as $transaction)
                                @php
                                    $runningBalance += $transaction->credit;
                                    $runningBalance -= $transaction->debit;
                                @endphp
                                <tr>
                                    <td>
                                        {{ $loop->iteration + ($transactions->currentPage() - 1) * $transactions->perPage() }}
                                    </td>
                                    <td>
                                        {{ \Carbon\Carbon::parse($transaction->transaction_date)->format('d M Y') }}
                                    </td>
                                    <td>
                                        @if ($transaction->receipt)
                                            <a href="{{ route('receipt.show', $transaction->receipt_id) }}"
                                                target="_blank">
                                                {{ $transaction->voucher_no }}
                                            </a>
                                        @else
                                            {{ $transaction->voucher_no }}
                                        @endif
                                    </td>
                                    <td>
                                        @switch($transaction->transaction_type)
                                            @case('Income')
                                                <span class="badge bg-success">
                                                    {{ __('common.income') }}
                                                </span>
                                            @break

                                            @case('Expense')
                                                <span class="badge bg-danger">
                                                    {{ __('common.expense') }}
                                                </span>
                                            @break

                                            @case('Transfer')
                                                <span class="badge bg-primary">
                                                    {{ __('common.transfer') }}
                                                </span>
                                            @break

                                            @case('Opening Balance')
                                                <span class="badge bg-dark">
                                                    {{ __('common.opening') }}
                                                </span>
                                            @break

                                            @default
                                                <span class="badge bg-secondary">
                                                    {{ $transaction->transaction_type }}
                                                </span>
                                        @endswitch
                                    </td>
                                    <td>
                                        {{ $transaction->purpose }}
                                    </td>
                                    <td class="text-end text-success fw-bold">
                                        @if ($transaction->credit > 0)
                                            {{ format_number($transaction->credit, 2) }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="text-end text-danger fw-bold">
                                        @if ($transaction->debit > 0)
                                            {{ format_number($transaction->debit, 2) }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <strong>
                                            {{ format_number($runningBalance, 2) }}
                                        </strong>
                                    </td>
                                    <td>
                                        {{ $transaction->user->name ?? '' }}
                                    </td>
                                </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center py-5">
                                            <i class="fa fa-folder-open fa-4x text-secondary mb-3"></i>
                                            <br>
                                            {{ __('common.no_transaction_found') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr class="table-primary">
                                    <th colspan="5" class="text-end">
                                        {{ __('common.grand_total') }}
                                    </th>
                                    <th class="text-end text-success">
                                        {{ format_number($totalCredit, 2) }}
                                    </th>
                                    <th class="text-end text-danger">
                                        {{ format_number($totalDebit, 2) }}
                                    </th>
                                    <th class="text-end">
                                        {{ format_number($currentBalance, 2) }}
                                    </th>
                                    <th></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <small class="text-muted">
                            {{ __('common.showing_transactions', ['first' => $transactions->firstItem() ?? 0, 'last' => $transactions->lastItem() ?? 0, 'total' => $transactions->total()]) }}
                        </small>
                    </div>
                    <div class="col-md-6 text-end">
                        {{ $transactions->withQueryString()->links() }}
                    </div>
                </div>
            </div>
        </div>
    @endsection

    @push('styles')
        <style>
            .summary-card {
                border: none;
                border-radius: 10px;
            }

            .table th {
                white-space: nowrap;
                vertical-align: middle;
            }

            .table td {
                vertical-align: middle;
            }

            .table-hover tbody tr:hover {
                background: #f8f9fa;
            }

            @media print {

                .btn,
                .pagination,
                form,
                .sidebar,
                .navbar,
                .layout-menu,
                .layout-navbar,
                footer {
                    display: none !important;
                }

                .card {
                    border: none !important;
                    box-shadow: none !important;
                }

                body {
                    background: #fff !important;
                }

                @page {
                    size: A4 portrait;
                    margin: 20mm 12mm 24mm;

                }
            }
        </style>
    @endpush
    @push('scripts')
        <script>
            $(document).ready(function() {
                $("#ledgerSearch").on("keyup", function() {
                    let value = $(this).val().toLowerCase();
                    $("table tbody tr").filter(function() {
                        $(this).toggle(
                            $(this).text().toLowerCase().indexOf(value) > -1
                        );
                    });
                });
            });

            function printLedger() {
                window.print();
            }
        </script>
    @endpush
