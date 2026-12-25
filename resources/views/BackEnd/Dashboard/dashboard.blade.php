@extends('BackEnd.Layouts.layout')

@section('title', __('dashboard.title'))

@section('content')

    {{-- PACKAGE RESTRICTION MODAL --}}
    @if (session('package_restricted'))
        @php
            $packageStatus = session('package_status', __('common.no_package'));
        @endphp
        <div class="modal fade" id="packageRestrictionModal" tabindex="-1" aria-labelledby="packageRestrictionModalLabel"
            aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-body text-center p-5">
                        {{-- ICON --}}
                        <div class="mx-auto mb-4 d-flex align-items-center justify-content-center"
                            style="
                            width:80px;
                            height:80px;
                            border-radius:50%;
                            background:#fff3cd;
                            font-size:38px;
                        ">
                            @if ($packageStatus === 'Expired')
                                ⏰
                            @elseif($packageStatus === 'Cancelled')
                                ❌
                            @else
                                🔒
                            @endif
                        </div>
                        {{-- TITLE --}}
                        <h4 class="fw-bold mb-3" id="packageRestrictionModalLabel">
                            @if ($packageStatus === 'Expired')
                                {{ __('dashboard.Your_package_expire') }}
                            @elseif($packageStatus === 'Cancelled')
                                {{ __('dashboard.your_package_cancelled') }}
                            @else
                                {{ __('dashboard.no_active_package') }}
                            @endif
                        </h4>
                        {{-- MESSAGE --}}
                        <p class="text-muted mb-4">
                            @if ($packageStatus === 'Expired')
                                {{ __('dashboard.your_package_has_expire') }}
                            @elseif($packageStatus === 'Cancelled')
                                {{ __('dashboard.your_package_has_cancelled') }}
                            @else
                                {{ __('dashboard.your_package_no_active') }}
                            @endif
                        </p>
                        {{-- STATUS --}}
                        <div class="mb-4">
                            @if ($packageStatus === 'Expired')
                                <span class="badge bg-danger px-3 py-2">
                                    {{ __('dashboard.package_expired') }}
                                </span>
                            @elseif($packageStatus === 'Cancelled')
                                <span class="badge bg-secondary px-3 py-2">
                                    {{ __('dashboard.package_cancelled') }}
                                </span>
                            @else
                                <span class="badge bg-warning text-dark px-3 py-2">
                                    {{ __('dashboard.no_active_package') }}
                                </span>
                            @endif
                        </div>
                        {{-- BUTTON --}}
                        <a href="{{ route('upgrade.index') }}" class="btn btn-primary px-4 py-2">
                            <i class="fa fa-arrow-up-circle me-1"></i>
                            {{ __('dashboard.upgrade_package') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
        {{-- OPEN MODAL --}}
        <script>
            document.addEventListener(
                'DOMContentLoaded',
                function() {
                    const modalElement =
                        document.getElementById(
                            'packageRestrictionModal'
                        );
                    if (modalElement) {

                        const modal =
                            new bootstrap.Modal(
                                modalElement
                            );
                        modal.show();
                    }
                }
            );
        </script>
    @endif

    {{-- check package expire date --}}
    @if (
        $package &&
            $package->status === 'Active' &&
            $packageExpiryDays !== null &&
            $packageExpiryDays >= 0 &&
            $packageExpiryDays <= 3)
        <div id="packageExpiryAlert" class="package-expiry-alert shadow-lg">
            <a href="{{ route('upgrade.index') }}" class="text-decoration-none text-dark flex-grow-1">
                <div class="d-flex flex-wrap align-items-start gap-3">
                    <div class="expiry-icon">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div>
                        <strong class="d-block mb-1">
                            {{ __('common.package_expiration_notice') }}
                        </strong>
                        <span>
                            @if ($packageExpiryDays === 0)
                                আপনার Package-এর মেয়াদ আজই শেষ হবে!
                            @else
                                আপনার Package-এর মেয়াদ আর
                                <strong>{{ $packageExpiryDays }} দিন</strong>
                                বাকি আছে।
                            @endif
                        </span>
                        <div class="mt-2">
                            <strong class="text-primary">
                                {{ __('common.upgrade_package') }}
                                <i class="fas fa-arrow-right ms-1"></i>
                            </strong>
                        </div>
                    </div>
                </div>
            </a>
            <button type="button" class="btn-close expiry-close" id="closePackageExpiryAlert"
                aria-label="{{ __('common.close') }}"></button>
        </div>
    @endif

    <div class="mt-5">
        <div class="p-5">
            {{-- dash board header  --}}
            <div class="dashboard-header mb-4">
                <div class="row align-items-center">
                    <div class="col-md-7">
                        <div class="d-flex flex-wrap gap-2 align-items-center">
                            <div class="header-icon me-3">
                                <i class="fa fa-chart-line"></i>
                            </div>
                            <div>
                                <h3 class="fw-bold mb-1">
                                    {{ __('dashboard.financial_dashboard') }}
                                </h3>
                                <p class="text-muted mb-0">
                                    {{ __('dashboard.sales_purchase') }}
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-5 mt-3 mt-md-0">
                        <div class="d-flex flex-wrap justify-content-md-end align-items-center gap-2">
                            @if ($package)
                                <div class="package-box">
                                    <div>
                                        <small class="text-muted d-block">
                                            {{ __('dashboard.package') }}
                                        </small>
                                        <strong>
                                            {{ $package?->package?->name ?? __('common.no_package') }}
                                        </strong>
                                    </div>
                                    <div>
                                        <strong class="d-block">{{ __('common.start_colon') }}</strong>
                                        {{ $package?->start_date?->format('d M Y') ?? '-' }}
                                    </div>
                                    <div>
                                        <strong class="d-block">{{ __('common.expire_colon') }}</strong>
                                        {{ $package?->expire_date?->format('d M Y') ?? '-' }}
                                    </div>
                                    @if ($package?->status === 'Active')
                                        <span class="badge bg-success">
                                            {{ __('dashboard.active') }}
                                        </span>
                                    @elseif($package?->status === 'Expired')
                                        <span class="badge bg-danger">
                                            {{ __('dashboard.expired') }}
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            {{ $package?->status ?? __('dashboard.inactive') }}
                                        </span>
                                    @endif
                                </div>
                            @endif
                            <a href="{{ route('dashboard.pdf') }}" target="_blank" class="btn btn-danger btn-sm">
                                <i class="fa fa-file-pdf me-1"></i>
                                {{ __('dashboard.pdf') }}
                            </a>
                            <a href="{{ url()->current() }}" class="btn btn-primary">
                                <i class="fa fa-refresh"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- TODAY TITLE --}}
            <div class="section-title mb-3">
                <div>
                    <h5 class="fw-bold mb-0">
                        {{ __('dashboard.todays_overview') }}
                    </h5>
                    <small class="text-muted">
                        {{ now()->format('d F Y') }}
                    </small>
                </div>
            </div>

            {{-- TODAY CARDS --}}
            <div class="row g-4">
                {{-- SALES --}}
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="stat-card sales-card shadow-lg">
                        <div class="stat-content">
                            <div>
                                <span class="stat-title">
                                    {{ __('dashboard.todays_sales') }}
                                </span>
                                <h3>
                                    ৳ {{ format_number($todaySales, 2) }}
                                </h3>
                            </div>
                            <div class="stat-icon">
                                <i class="fa fa-shopping-cart"></i>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- PURCHASE --}}
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="stat-card purchase-card shadow-lg">
                        <div class="stat-content">
                            <div>
                                <span class="stat-title">
                                    {{ __('dashboard.todays_purchase') }}
                                </span>
                                <h3>
                                    ৳ {{ format_number($todayPurchases, 2) }}
                                </h3>
                            </div>
                            <div class="stat-icon">
                                <i class="fa fa-truck"></i>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- RECEIVED --}}
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="stat-card received-card shadow-lg">
                        <div class="stat-content">
                            <div>
                                <span class="stat-title">
                                    {{ __('dashboard.todays_received') }}
                                </span>
                                <h3>
                                    ৳ {{ format_number($todayReceived, 2) }}
                                </h3>
                            </div>
                            <div class="stat-icon">
                                <i class="fa fa-arrow-down"></i>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- PAID --}}
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="stat-card paid-card shadow-lg">
                        <div class="stat-content">
                            <div>
                                <span class="stat-title">
                                    {{ __('dashboard.todays_paid') }}
                                </span>
                                <h3>
                                    ৳ {{ format_number($todayPaid, 2) }}
                                </h3>
                            </div>
                            <div class="stat-icon">
                                <i class="fa fa-arrow-up"></i>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- EXPENSE --}}
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="stat-card expense-card shadow-lg">
                        <div class="stat-content">
                            <div>
                                <span class="stat-title">
                                    {{ __('dashboard.todays_expense') }}
                                </span>
                                <h3>
                                    ৳ {{ format_number($todayExpenses, 2) }}
                                </h3>
                            </div>
                            <div class="stat-icon">
                                <i class="fa fa-money-bill-wave"></i>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- PROFIT --}}
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="stat-card profit-card shadow-lg">
                        <div class="stat-content">
                            <div>
                                <span class="stat-title">
                                    {{ __('dashboard.todays_profit') }}
                                </span>
                                <h3>
                                    ৳ {{ format_number($todayProfit, 2) }}
                                </h3>
                            </div>
                            <div class="stat-icon">
                                <i class="fa fa-chart-line"></i>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- RECEIVABLE --}}
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="stat-card receivable-card shadow-lg">
                        <div class="stat-content">
                            <div>
                                <span class="stat-title">
                                    {{ __('dashboard.receivable') }}
                                </span>
                                <h3>
                                    ৳ {{ format_number($receivable, 2) }}
                                </h3>
                            </div>
                            <div class="stat-icon">
                                <i class="fa fa-hand-holding-usd"></i>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- PAYABLE --}}
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="stat-card payable-card shadow-lg">
                        <div class="stat-content">
                            <div>
                                <span class="stat-title">
                                    {{ __('dashboard.payable') }}
                                </span>
                                <h3>
                                    ৳ {{ format_number($payable, 2) }}
                                </h3>
                            </div>
                            <div class="stat-icon">
                                <i class="fa fa-file-invoice-dollar"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- MASTER DATA CARDS --}}
            <div class="section-title mt-5 mb-3">
                <div>
                    <h5 class="fw-bold mb-0">
                        {{ __('dashboard.business_overview') }}
                    </h5>
                    <small class="text-muted">
                        {{ __('dashboard.current_view') }}
                    </small>
                </div>
            </div>
            <div class="row g-4">
                {{-- CUSTOMERS --}}
                <div class="col-xl-3 col-lg-3 col-md-6">
                    <div class="small-stat customer-stat shadow-lg">
                        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center">
                            <div>
                                <span>{{ __('common.customers') }}</span>
                                <h4>{{ format_number($customers) }}</h4>
                            </div>
                            <div class="small-stat-icon">
                                <i class="fa fa-users"></i>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- SUPPLIERS --}}
                <div class="col-xl-3 col-lg-3 col-md-6">
                    <div class="small-stat supplier-stat shadow-lg">
                        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center">
                            <div>
                                <span>{{ __('common.suppliers') }}</span>
                                <h4>{{ format_number($suppliers) }}</h4>
                            </div>
                            <div class="small-stat-icon">
                                <i class="fa fa-truck"></i>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- BRANCHES --}}
                <div class="col-xl-3 col-lg-3 col-md-6">
                    <div class="small-stat branch-stat shadow-lg">
                        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center">
                            <div>
                                <span>{{ __('common.branches') }}</span>
                                <h4>{{ format_number($branches) }}</h4>
                            </div>
                            <div class="small-stat-icon">
                                <i class="fa fa-code-branch"></i>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ACCOUNTS --}}
                <div class="col-xl-3 col-lg-3 col-md-6">
                    <div class="small-stat account-stat shadow-lg">
                        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center">
                            <div>
                                <span>{{ __('dashboard.accounts') }}</span>
                                <h4>{{ format_number($accounts->count()) }}</h4>
                            </div>
                            <div class="small-stat-icon">
                                <i class="fa fa-wallet"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ACCOUNT SUMMARY --}}
            <div class="section-title mt-5 mb-3">
                <div>
                    <h5 class="fw-bold mb-0">
                        {{ __('dashboard.account_summary') }}
                    </h5>
                    <small class="text-muted">
                        {{ __('dashboard.all_active') }}
                    </small>
                </div>
            </div>
            <div class="row g-4">
                {{-- TOTAL BALANCE --}}
                <div class="col-xl-3 col-lg-3">
                    <div class="account-total-card shadow-lg">
                        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center">
                            <div>
                                <span>
                                    {{ __('dashboard.total_account') }}
                                </span>
                                <h4>
                                    ৳ {{ format_number($totalAccountBalance, 2) }}
                                </h4>
                            </div>
                            <div class="account-big-icon">
                                <i class="fa fa-wallet"></i>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- TODAY CREDIT --}}
                <div class="col-xl-3 col-lg-3">
                    <div class="account-credit-card shadow-lg">
                        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center">
                            <div>
                                <span>
                                    {{ __('dashboard.todays_credit') }}
                                </span>
                                <h4>
                                    ৳ {{ format_number($todayAccountCredit, 2) }}
                                </h4>
                            </div>
                            <div class="account-big-icon">
                                <i class="fa fa-arrow-down"></i>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- TODAY DEBIT --}}
                <div class="col-xl-3 col-lg-3">
                    <div class="account-debit-card shadow-lg">
                        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center">
                            <div>
                                <span>
                                    {{ __('dashboard.todays_debit') }}
                                </span>
                                <h4>
                                    ৳ {{ format_number($todayAccountDebit, 2) }}
                                </h4>
                            </div>
                            <div class="account-big-icon">
                                <i class="fa fa-arrow-up"></i>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Current Stock --}}
                <div class="col-xl-3 col-lg-3">
                    <div class="small-stat account-stat shadow-lg">
                        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center">
                            <div>
                                <span>
                                    {{ __('dashboard.total_stock') }}
                                </span>

                                <h4>
                                    ৳ {{ format_number($totalStockValue, 2) }}
                                </h4>
                            </div>

                            <div class="small-stat-icon">
                                <i class="fa fa-chart-column"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ACCOUNT SUMMARY --}}
            <div class="section-title mt-5 mb-3">
                <div>
                    <h5 class="fw-bold mb-0">
                        {{ __('dashboard.sales_purchase_two') }}
                    </h5>
                </div>
            </div>

            {{-- SALES, PURCHASE, EXPENSE & DIRECT INCOME CHART --}}
            <div class="card dashboard-panel mt-4">
                <div class="card-header">
                    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center">
                        <div>
                            <h5 class="fw-bold mb-0">
                                <i class="fa fa-chart-line text-primary me-2"></i>
                                {{ __('dashboard.sales_purchase_two') }}
                            </h5>
                            <small class="text-muted">
                                {{ __('dashboard.monthly_comparison') }}
                            </small>
                        </div>
                        <span class="badge bg-light text-primary border">
                            {{ __('dashboard.12_month') }}
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <div style="height: 380px;">
                        <canvas id="salesPurchaseChart"></canvas>
                    </div>
                </div>
            </div>

            {{-- TOP CUSTOMERS / SUPPLIERS --}}
            <div class="row g-4 mt-2">
                {{-- TOP CUSTOMERS --}}
                <div class="col-lg-6">
                    <div class="card dashboard-panel h-100">
                        <div class="card-header">
                            <div class="d-flex flex-wrap gap-2 justify-content-between">
                                <h5 class="fw-bold mb-0">
                                    <i class="fa fa-users text-success me-2"></i>
                                    {{ __('dashboard.top_customers') }}
                                </h5>
                                <span class="badge bg-success">
                                    {{ __('dashboard.top_10') }}
                                </span>
                            </div>
                        </div>
                        <div class="card-body mt-2">
                            @forelse($topCustomers as $customer)
                                @php
                                    $percentage = $totalIncome > 0 ? ($customer->total / $totalIncome) * 100 : 0;
                                @endphp
                                <div class="customer-row mb-4">
                                    <div class="d-flex flex-wrap gap-2 justify-content-between">
                                        <strong>
                                            {{ $customer->name }}
                                        </strong>
                                        <span class="text-success fw-bold">
                                            ৳ {{ format_number($customer->total, 2) }}
                                        </span>
                                    </div>
                                    <div class="progress mt-2">
                                        <div class="progress-bar bg-success" style="width: {{ min($percentage, 100) }}%">
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center text-muted py-4">
                                    {{ __('dashboard.no_customer') }}
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
                {{-- TOP SUPPLIERS --}}
                <div class="col-lg-6">
                    <div class="card dashboard-panel h-100">
                        <div class="card-header">
                            <div class="d-flex flex-wrap gap-2 justify-content-between">
                                <h5 class="fw-bold mb-0">
                                    <i class="fa fa-truck text-danger me-2"></i>
                                    {{ __('dashboard.top_suppliers') }}
                                </h5>
                                <span class="badge bg-danger">
                                    {{ __('dashboard.top_10') }}
                                </span>
                            </div>
                        </div>
                        <div class="card-body mt-2">
                            @forelse($topSuppliers as $supplier)
                                @php
                                    $percentage = $totalExpense > 0 ? ($supplier->total / $totalExpense) * 100 : 0;
                                @endphp
                                <div class="supplier-row mb-4">
                                    <div class="d-flex flex-wrap gap-2 justify-content-between">
                                        <strong>
                                            {{ $supplier->name }}
                                        </strong>
                                        <span class="text-danger fw-bold">
                                            ৳ {{ format_number($supplier->total, 2) }}
                                        </span>
                                    </div>
                                    <div class="progress mt-2">
                                        <div class="progress-bar bg-danger" style="width: {{ min($percentage, 100) }}%">
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center text-muted py-4">
                                    {{ __('dashboard.no_supplier') }}
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            {{-- QUICK ACTION --}}
            <div class="card dashboard-panel mt-4">
                <div class="card-header">
                    <h5 class="fw-bold mb-0">
                        {{ __('dashboard.quick_actions') }}
                    </h5>
                </div>
                <div class="card-body text-center py-4">
                    <a href="{{ route('sales.order.create') }}" class="btn btn-success m-1">
                        <i class="fa fa-plus-circle me-1"></i>
                        {{ __('dashboard.new_sales') }}
                    </a>
                    <a href="{{ route('receipt.expense.create') }}" class="btn btn-danger m-1">
                        <i class="fa fa-minus-circle me-1"></i>
                        {{ __('dashboard.new_expense') }}
                    </a>
                    <a href="{{ route('sales.order.index') }}" class="btn btn-primary m-1">
                        <i class="fa fa-list me-1"></i>
                        {{ __('dashboard.sales_list') }}
                    </a>
                    <a href="{{ route('receipt.expense.index') }}" class="btn btn-warning m-1">
                        <i class="fa fa-list me-1"></i>
                        {{ __('dashboard.expense_list') }}
                    </a>
                    <a href="{{ route('dashboard.pdf') }}" target="_blank" class="btn btn-dark m-1">
                        <i class="fa fa-file-pdf me-1"></i>
                        {{ __('dashboard.export_pdf') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection

{{-- CHART --}}
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    @include('BackEnd.Dashboard.dashboard_script')
@endpush

@push('styles')
    @include('BackEnd.Dashboard.dashboard_style')
@endpush
