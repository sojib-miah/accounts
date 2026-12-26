<!doctype html>
{{-- layout-navbar-fixed layout-menu-fixed layout-compact  --}}
<html lang="{{ app()->getLocale() }}" class="layout-menu-collapsed" dir="ltr" data-skin="default" data-bs-theme="light"
    data-assets-path="{{ asset('assets/') }}/" data-template="vertical-menu-template">

    <head>
        <meta charset="utf-8" />
        <meta name="viewport"
            content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
        <meta name="robots" content="noindex, nofollow" />
        <title>@yield('title')</title>

        <meta name="description" content="" />

        <!-- Favicon -->
        <link rel="icon" type="image/x-icon"
            href="{{ optional(setting())->favaicon ? asset('uploads/settings/' . setting()->favaicon) : asset('default-favicon.png') }}" />


        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;600;700&display=swap"
            rel="stylesheet">

        <link rel="stylesheet" href="{{ asset('/assets/vendor/fonts/iconify-icons.css') }}" />

        <link rel="stylesheet" href="{{ asset('/assets/vendor/css/core.css') }}" />
        <link rel="stylesheet" href="{{ asset('/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />
        <link rel="stylesheet" href="{{ asset('/assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css') }}" />
        <link rel="stylesheet"
            href="{{ asset('/assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css') }}" />
        <link rel="stylesheet" href="{{ asset('/assets/vendor/fonts/fontawesome.css') }}" />
        <link rel="stylesheet" href="{{ asset('/assets/vendor/libs/select2/select2.css') }}" />
        <script src="{{ asset('/assets/vendor/js/helpers.js') }}"></script>
        <script src="{{ asset('/assets/vendor/js/template-customizer.js') }}"></script>
        <script src="{{ asset('/assets/js/config.js') }}"></script>
        <link rel="stylesheet" href="{{ asset('/assets/vendor/libs/pickr/pickr-themes.css') }}" />

        {{-- <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/css/select2.min.css" rel="stylesheet" /> --}}
        {{-- <script src="{{ asset('/assets/vendor/libs/@algolia/autocomplete-js.js') }}"></script> --}}
        {{-- <link rel="stylesheet" href="{{ asset('/assets/vendor/libs/node-waves/node-waves.css') }}" /> --}}
        {{-- <link rel="stylesheet" href="{{ asset('/assets/css/demo.css') }}" /> --}}
        {{-- <link rel="stylesheet" href="{{ asset('/assets/vendor/libs/apex-charts/apex-charts.css') }}" /> --}}
        {{-- <link rel="stylesheet" href="{{ asset('/assets/vendor/libs/swiper/swiper.css') }}" /> --}}
        {{-- <link rel="stylesheet" href="{{ asset('/assets/vendor/fonts/flag-icons.css') }}" /> --}}
        {{-- <link rel="stylesheet" href="{{ asset('/assets/vendor/css/pages/cards-advance.css') }}" /> --}}
        {{-- <link rel="stylesheet" href="{{ asset('/assets/vendor/libs/tagify/tagify.css') }}" /> --}}
        {{-- <link rel="stylesheet" href="{{ asset('/assets/vendor/libs/bootstrap-select/bootstrap-select.css') }}" /> --}}
        {{-- <link rel="stylesheet" href="{{ asset('/assets/vendor/libs/typeahead-js/typeahead.css') }}" /> --}}

        <style>
            .select2-container--default .select2-results__option--selected {
                background-color: #393C64 !important;
                color: #ddd !important;
            }

            .select2-selection__clear {
                display: none !important;
            }

            .table-bordered> :not(caption)>*>* {
                border-width: 1px;
            }

            .table> :not(caption)>*>* {
                padding: 5px 3px;
            }

            .table thead tr th {
                padding-block: 7px;
                padding-inline-end: 0rem;
            }

            .custome .select2-container--default {
                width: 180px !important;
            }

            .swal2-container {
                z-index: 999999 !important;
            }

            .swal2-toast .swal2-title {
                font-size: 14px !important;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            .swal2-toast .swal2-html-container {
                font-size: 13px;
            }

            body {
                overflow-x: hidden;
            }

            .menu-sub {
                padding-left: 10px;
            }

            .content-wrapper,
            .content-wrapper .card,
            .content-wrapper .card-body,
            .content-wrapper .card-header {
                min-width: 0;
            }

            .content-wrapper .table-responsive {
                min-width: 0;
                width: 100%;
                max-width: 100%;
                overflow-x: auto;
                overflow-y: hidden;
                -webkit-overflow-scrolling: touch;
                scrollbar-width: thin;
            }

            .content-wrapper .table-responsive>table {
                width: max-content;
                min-width: 100%;
                margin-bottom: 0;
            }

            .content-wrapper .table-responsive th,
            .content-wrapper .table-responsive td {
                vertical-align: middle;
            }

            .content-wrapper .table-responsive th,
            .content-wrapper .table-responsive td:not(:has(.form-control, .form-select, input, select, textarea)) {
                white-space: nowrap;
            }

            .content-wrapper .table-responsive td .form-control,
            .content-wrapper .table-responsive td .form-select,
            .content-wrapper .table-responsive td input,
            .content-wrapper .table-responsive td select,
            .content-wrapper .table-responsive td textarea {
                min-width: 7rem;
            }

            .content-wrapper .table-responsive td .btn-group,
            .content-wrapper .table-responsive td .btn-group-vertical {
                white-space: nowrap;
            }

            .content-wrapper .card-datatable {
                min-width: 0;
                max-width: 100%;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }

            .content-wrapper .select2-container {
                max-width: 100% !important;
            }

            @media (max-width: 1399.98px) {
                .content-wrapper .card-body form>.d-flex {
                    align-items: flex-end !important;
                    flex-wrap: wrap;
                    justify-content: flex-start !important;
                }

                .content-wrapper .card-body form>.d-flex>div {
                    flex: 1 1 180px;
                    min-width: min(100%, 180px);
                    width: auto !important;
                }

                .content-wrapper .card-body form>.d-flex>div.mt-5 {
                    display: flex;
                    flex: 1 1 100%;
                    flex-wrap: wrap;
                    gap: .5rem;
                    margin-top: 0 !important;
                }

                .content-wrapper .card-body form>.d-flex .form-control,
                .content-wrapper .card-body form>.d-flex .form-select,
                .content-wrapper .card-body form>.d-flex .select2-container {
                    max-width: 100%;
                    min-width: 0;
                    width: 100% !important;
                }

                .content-wrapper .card-body form .row.g-3>[class*="col-"] {
                    flex: 1 1 180px;
                    max-width: 100%;
                    min-width: 0;
                }

                .content-wrapper .card-body form .row.g-3>[class*="col-"] .btn {
                    max-width: 100%;
                    white-space: normal;
                }

                .content-wrapper .nav-tabs {
                    flex-wrap: wrap;
                }

                .content-wrapper .nav-tabs .nav-link {
                    white-space: normal;
                }

                .content-wrapper form .d-flex.gap-3>.btn.w-100 {
                    flex: 1 1 100%;
                    min-width: 0;
                    width: 100%;
                }
            }

            @media (max-width: 767.98px) {
                .content-wrapper .table-responsive {
                    overscroll-behavior-inline: contain;
                }

                .content-wrapper .btn,
                .content-wrapper button:not(.btn-close) {
                    max-width: 100%;
                    white-space: normal;
                }

                .content-wrapper .btn-group,
                .content-wrapper .btn-toolbar {
                    max-width: 100%;
                    flex-wrap: wrap;
                }

                .content-wrapper .card-body,
                .content-wrapper .card-header,
                .content-wrapper .container-p-y {
                    overflow-wrap: anywhere;
                }

                .content-wrapper .p-5 {
                    padding: 1rem !important;
                }

                .content-wrapper .card-header.d-flex,
                .content-wrapper .card-header>.d-flex {
                    align-items: flex-start !important;
                    flex-wrap: wrap;
                }

                .content-wrapper .card-header>form,
                .content-wrapper .card-header form.d-flex {
                    display: flex;
                    flex: 1 1 100%;
                    flex-wrap: wrap;
                    justify-content: flex-start !important;
                    min-width: 0;
                }

                .content-wrapper .card-header form.d-flex>div {
                    flex: 1 1 140px;
                    min-width: min(100%, 140px) !important;
                    width: auto !important;
                }

                .content-wrapper .card-body form>.d-flex {
                    align-items: flex-end !important;
                    flex-wrap: wrap;
                    justify-content: flex-start !important;
                }

                .content-wrapper .card-body form>.d-flex>div {
                    flex: 1 1 140px;
                    min-width: min(100%, 140px);
                }

                .content-wrapper .card-body form>.d-flex>div.mt-5 {
                    display: flex;
                    flex: 1 1 100%;
                    flex-wrap: wrap;
                    gap: .5rem;
                    margin-top: 0 !important;
                }

                .content-wrapper .container-p-y>.d-flex {
                    align-items: flex-start !important;
                    flex-wrap: wrap;
                }

                .content-wrapper .p-5>.d-flex.justify-content-between,
                .content-wrapper .p-5>.mt-3>.d-flex.justify-content-between {
                    align-items: flex-start !important;
                    flex-wrap: wrap;
                }

                .content-wrapper .p-5>.d-flex.justify-content-between>div,
                .content-wrapper .p-5>.mt-3>.d-flex.justify-content-between>div {
                    flex: 1 1 100%;
                    min-width: 0;
                }

                .content-wrapper .p-5>.d-flex.justify-content-between>div.d-flex,
                .content-wrapper .p-5>.mt-3>.d-flex.justify-content-between>div.d-flex {
                    flex-wrap: wrap;
                }

                .content-wrapper .p-5>.d-flex.justify-content-between form.d-flex,
                .content-wrapper .p-5>.mt-3>.d-flex.justify-content-between form.d-flex {
                    display: flex;
                    flex: 1 1 100%;
                    flex-wrap: wrap;
                    min-width: 0;
                }

                .content-wrapper .p-5>.d-flex.justify-content-between form.d-flex>div,
                .content-wrapper .p-5>.mt-3>.d-flex.justify-content-between form.d-flex>div {
                    flex: 1 1 140px;
                    min-width: min(100%, 140px) !important;
                    width: auto !important;
                }

                .content-wrapper .p-5>.d-flex.justify-content-between form.d-flex>input,
                .content-wrapper .p-5>.mt-3>.d-flex.justify-content-between form.d-flex>input {
                    flex: 1 1 100%;
                    min-width: 0;
                    width: 100%;
                }

                .content-wrapper .p-5>.d-flex.justify-content-between form.d-flex>.btn,
                .content-wrapper .p-5>.mt-3>.d-flex.justify-content-between form.d-flex>.btn,
                .content-wrapper .p-5>.d-flex.justify-content-between>div>.btn,
                .content-wrapper .p-5>.mt-3>.d-flex.justify-content-between>div>.btn {
                    flex: 1 1 100%;
                    max-width: 100%;
                    margin: 0;
                    white-space: normal;
                }

                .content-wrapper .container-p-y>.d-flex>form.d-flex {
                    flex: 1 1 100%;
                    flex-wrap: wrap;
                    justify-content: flex-start !important;
                    min-width: 0;
                }

                .content-wrapper .container-p-y>.d-flex>div.d-flex {
                    flex: 1 1 100%;
                    flex-wrap: wrap;
                    min-width: 0;
                }

                .content-wrapper .container-p-y form.d-flex {
                    flex-wrap: wrap;
                    justify-content: flex-start !important;
                    min-width: 0;
                }

                .content-wrapper .container-p-y>.d-flex>div.d-flex>.btn {
                    flex: 1 1 100%;
                    max-width: 100%;
                    white-space: normal;
                }

                .content-wrapper .container-p-y>.d-flex form.d-flex>div {
                    flex: 1 1 140px;
                    min-width: min(100%, 140px) !important;
                    width: auto !important;
                }

                .content-wrapper .container-p-y>.d-flex form.d-flex>.btn {
                    flex: 1 1 100%;
                    max-width: 100%;
                    margin: 0;
                    white-space: normal;
                }

                .content-wrapper .card-body form>.d-flex .form-control,
                .content-wrapper .card-body form>.d-flex .form-select,
                .content-wrapper .card-header form .form-control,
                .content-wrapper .card-header form .form-select,
                .content-wrapper .card-header form .select2-container {
                    max-width: 100%;
                    min-width: 0;
                    width: 100% !important;
                }

                .content-wrapper .nav-tabs {
                    flex-wrap: wrap;
                }

                .content-wrapper .nav-tabs .nav-link {
                    white-space: normal;
                }

                .content-wrapper .row>* {
                    min-width: 0;
                }

                .content-wrapper img,
                .content-wrapper canvas,
                .content-wrapper video {
                    max-width: 100%;
                }

                .content-wrapper .modal-dialog {
                    max-width: calc(100% - 1.5rem);
                    margin: .75rem auto;
                }

                .content-wrapper .modal-content,
                .content-wrapper .modal-body {
                    min-width: 0;
                }
            }

            @media (max-width: 575.98px) {

                .content-wrapper .card-header h1,
                .content-wrapper .card-header h2,
                .content-wrapper .card-header h3,
                .content-wrapper .card-header h4 {
                    font-size: 1.05rem;
                    line-height: 1.4;
                }

                .content-wrapper .card-header .btn {
                    white-space: normal;
                }

                #layout-navbar {
                    margin-left: .75rem !important;
                    margin-right: .75rem !important;
                    padding-inline: .75rem;
                }

                #navbar-collapse {
                    justify-content: space-between !important;
                    min-width: 0;
                    width: 100%;
                }

                #navbar-collapse>.navbar-nav:first-child,
                #navbar-collapse>.navbar-nav:first-child .nav-item,
                #navbar-collapse>.navbar-nav:first-child .nav-link {
                    min-width: 0;
                    max-width: 100%;
                }

                #navbar-collapse>.navbar-nav:first-child .nav-link {
                    display: block !important;
                    overflow: hidden;
                    text-overflow: ellipsis;
                    white-space: nowrap;
                }

                #navbar-collapse>.navbar-nav:last-child {
                    flex: 0 0 auto;
                    margin-left: .25rem !important;
                }
            }
        </style>
        @stack('styles')
    </head>

    <body>
        <div class="layout-wrapper layout-content-navbar  ">
            <div class="layout-container">
                @include('BackEnd.Layouts.sidebar')

                <div class="menu-mobile-toggler d-xl-none rounded-1">
                    <a href="javascript:void(0);"
                        class="layout-menu-toggle menu-link text-large text-bg-secondary p-2 rounded-1">
                        <i class="ti tabler-menu icon-base"></i>
                        <i class="ti tabler-chevron-right icon-base"></i>
                    </a>
                </div>

                <div class="layout-page">
                    @include('BackEnd.Layouts.navbar')
                    <div class="content-wrapper">
                        @yield('content')
                        @include('BackEnd.Layouts.footer')
                        <div class="content-backdrop fade"></div>
                    </div>
                </div>
            </div>
            <div class="layout-overlay layout-menu-toggle"></div>
            <div class="drag-target"></div>
        </div>

        <!-- Core JS -->
        <script src="{{ asset('/assets/vendor/libs/jquery/jquery.js') }}"></script>
        <script src="{{ asset('/assets/vendor/js/bootstrap.js') }}"></script>
        <script src="{{ asset('/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
        <script src="{{ asset('/assets/vendor/js/menu.js') }}"></script>
        <script src="{{ asset('/assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js') }}"></script>
        <script src="{{ asset('/assets/js/main.js') }}"></script>
        <script src="{{ asset('/assets/js/forms-selects.js') }}"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/js/select2.min.js"></script>
        <script src="{{ asset('/assets/vendor/libs/pickr/pickr.js') }}"></script>

        {{-- <script src="{{ asset('/assets/vendor/libs/popper/popper.js') }}"></script> --}}
        {{-- <script src="{{ asset('/assets/vendor/libs/node-waves/node-waves.js') }}"></script> --}}
        {{-- <script src="{{ asset('/assets/vendor/libs/hammer/hammer.js') }}"></script> --}}
        {{-- <script src="{{ asset('/assets/vendor/libs/i18n/i18n.js') }}"></script> --}}
        {{-- <script src="{{ asset('/assets/vendor/libs/apex-charts/apexcharts.js') }}"></script> --}}
        {{-- <script src="{{ asset('/assets/vendor/libs/swiper/swiper.js') }}"></script> --}}
        {{-- <script src="{{ asset('/assets/js/dashboards-analytics.js') }}"></script> --}}
        {{-- <script src="{{ asset('/assets/js/app-access-permission.js') }}"></script> --}}
        {{-- <script src="{{ asset('/assets/js/modal-add-permission.js') }}"></script> --}}
        {{-- <script src="{{ asset('/assets/js/modal-edit-permission.js') }}"></script> --}}
        {{-- <script src="{{ asset('/assets/js/app-access-roles.js') }}"></script> --}}
        {{-- <script src="{{ asset('/assets/js/modal-add-role.js') }}"></script> --}}
        {{-- <script src="{{ asset('/assets/js/app-user-list.js') }}"></script> --}}
        {{-- <script src="{{ asset('/assets/js/extended-ui-sweetalert2.js') }}"></script> --}}
        {{-- <script src="{{ asset('/assets/js/app-ecommerce-product-add.js') }}"></script> --}}
        {{-- <script src="{{ asset('/assets/js/forms-tagify.js') }}"></script> --}}
        {{-- <script src="{{ asset('/assets/js/forms-typeahead.js') }}"></script> --}}

        @if (session('success'))
            <script>
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    text: "{{ session('success') }}",
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true
                });
            </script>
        @endif

        @if (session('error'))
            <script>
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'error',
                    text: "{{ session('error') }}",
                    showConfirmButton: false,
                    timer: 9000,
                    timerProgressBar: true
                });
            </script>
        @endif

        <script>
            (() => {
                function makeTablesScrollable(root = document) {
                    root.querySelectorAll?.('.content-wrapper table').forEach((table) => {
                        if (table.closest(
                                '.table-responsive, .card-datatable, .dataTables_wrapper, .print-area, [data-print-layout]'
                            )) {
                            return;
                        }

                        const wrapper = document.createElement('div');
                        wrapper.className = 'table-responsive';
                        wrapper.tabIndex = 0;
                        wrapper.setAttribute('role', 'region');
                        wrapper.setAttribute('aria-label', 'Scrollable table');
                        table.parentNode.insertBefore(wrapper, table);
                        wrapper.appendChild(table);
                    });

                    root.querySelectorAll?.('.content-wrapper .table-responsive').forEach((wrapper) => {
                        if (!wrapper.hasAttribute('tabindex')) {
                            wrapper.tabIndex = 0;
                        }
                    });
                }

                makeTablesScrollable();
                new MutationObserver((mutations) => {
                    mutations.forEach((mutation) => {
                        mutation.addedNodes.forEach((node) => {
                            if (node.nodeType === Node.ELEMENT_NODE) {
                                makeTablesScrollable(node);
                            }
                        });
                    });
                }).observe(document.body, {
                    childList: true,
                    subtree: true
                });
            })();
        </script>

        <script>
            (() => {
                const originalParseFloat = window.parseFloat.bind(window);
                const originalParseInt = window.parseInt.bind(window);

                window.parseFloat = (value) => originalParseFloat(typeof value === 'string' ? value.replace(/,/g, '') :
                    value);
                window.parseInt = (value, radix) => originalParseInt(typeof value === 'string' ? value.replace(/,/g, '') :
                    value, radix);

                function formatIndianNumber(value) {
                    const rawValue = String(value ?? '').replace(/,/g, '').trim();
                    if (rawValue === '' || !/^-?(?:\d+\.?\d*|\.\d+)$/.test(rawValue)) {
                        return rawValue;
                    }

                    const isNegative = rawValue.startsWith('-');
                    const unsignedValue = isNegative ? rawValue.slice(1) : rawValue;
                    const [integerPart, decimalPart] = unsignedValue.split('.');
                    const wholeNumber = integerPart || '0';
                    const lastThreeDigits = wholeNumber.slice(-3);
                    const remainingDigits = wholeNumber.slice(0, -3).replace(/\B(?=(\d{2})+$)/g, ',');
                    const groupedInteger = `${remainingDigits ? `${remainingDigits},` : ''}${lastThreeDigits}`;

                    return `${isNegative ? '-' : ''}${groupedInteger}${decimalPart === undefined ? '' : `.${decimalPart}`}`;
                }

                function normalizeNumberInput(input) {
                    if (input.type !== 'number') {
                        return;
                    }

                    input.type = 'text';
                    input.inputMode = 'decimal';
                    input.dataset.numberFormat = 'indian';
                    input.value = formatIndianNumber(input.value);
                }

                function normalizeReadonlyNumberInput(input) {
                    if (!input.matches(
                            '.amount, .total, .stock, .base_price, .vat_amount, .unit_price, #totalQty, #subTotal, #grandTotal, #dueAmount, #total_qty, #sub_total, #grand_total, #total_vat, #totalAmount, #dueAmount'
                        )) {
                        return;
                    }

                    if (input.value.trim() !== '' && /^-?(?:\d+\.?\d*|\.\d+)$/.test(input.value.trim())) {
                        input.dataset.numberFormat = 'indian';
                        input.value = formatIndianNumber(input.value);
                    }
                }

                function normalizeNumberInputs(root = document) {
                    if (root.matches?.('input[type="number"]')) {
                        normalizeNumberInput(root);
                    }

                    root.querySelectorAll?.('input[type="number"]').forEach(normalizeNumberInput);
                    if (root.matches?.('input[readonly], input:disabled')) {
                        normalizeReadonlyNumberInput(root);
                    }
                    root.querySelectorAll?.('input[readonly], input:disabled').forEach(normalizeReadonlyNumberInput);
                }

                function stripNumberGrouping() {
                    document.querySelectorAll('input[data-number-format="indian"]').forEach((input) => {
                        input.value = input.value.replace(/,/g, '');
                    });
                }

                function restoreNumberGrouping() {
                    document.querySelectorAll('input[data-number-format="indian"]').forEach((input) => {
                        input.value = formatIndianNumber(input.value);
                    });
                }

                const originalJQueryVal = window.jQuery.fn.val;
                window.jQuery.fn.val = function(...args) {
                    const result = originalJQueryVal.apply(this, args);
                    if (args.length > 0) {
                        this.each(function() {
                            if (this.matches('input[readonly], input:disabled')) {
                                normalizeReadonlyNumberInput(this);
                            }
                        });
                    }

                    return result;
                };

                document.addEventListener('focusin', (event) => {
                    if (event.target.matches('input[data-number-format="indian"]')) {
                        event.target.value = event.target.value.replace(/,/g, '');
                    }
                });

                document.addEventListener('input', (event) => {
                    if (!event.target.matches('input[data-number-format="indian"]')) {
                        return;
                    }

                    const input = event.target;
                    let rawValue = input.value.replace(/,/g, '').replace(/[^\d.-]/g, '');
                    const isNegative = rawValue.startsWith('-');
                    rawValue = rawValue.replace(/-/g, '');
                    const decimalIndex = rawValue.indexOf('.');
                    if (decimalIndex !== -1) {
                        rawValue = rawValue.slice(0, decimalIndex + 1) + rawValue.slice(decimalIndex + 1).replace(
                            /\./g, '');
                    }
                    input.value = `${isNegative ? '-' : ''}${rawValue}`;
                    input.setCustomValidity('');
                });

                document.addEventListener('focusout', (event) => {
                    if (event.target.matches('input[data-number-format="indian"]')) {
                        event.target.value = formatIndianNumber(event.target.value);
                    }
                });

                document.addEventListener('submit', (event) => {
                    const numberInputs = Array.from(event.target.querySelectorAll(
                        'input[data-number-format="indian"]'));
                    let firstInvalidInput = null;

                    numberInputs.forEach((input) => {
                        const value = input.value.replace(/,/g, '').trim();
                        const numericValue = value === '' ? null : Number(value);
                        let message = '';

                        if (numericValue !== null && !Number.isFinite(numericValue)) {
                            message = 'Enter a valid number.';
                        } else if (numericValue !== null && input.min !== '' && numericValue < Number(input
                                .min)) {
                            message = `Enter a number greater than or equal to ${input.min}.`;
                        } else if (numericValue !== null && input.max !== '' && numericValue > Number(input
                                .max)) {
                            message = `Enter a number less than or equal to ${input.max}.`;
                        } else if (numericValue !== null && input.getAttribute('step') && input
                            .getAttribute('step') !== 'any') {
                            const step = Number(input.getAttribute('step'));
                            const stepBase = input.min !== '' ? Number(input.min) : 0;
                            const stepRatio = (numericValue - stepBase) / step;
                            if (Math.abs(stepRatio - Math.round(stepRatio)) > 1e-8) {
                                message = `Enter a number in increments of ${step}.`;
                            }
                        }

                        input.setCustomValidity(message);
                        if (message && !firstInvalidInput) {
                            firstInvalidInput = input;
                        }
                    });

                    if (firstInvalidInput) {
                        event.preventDefault();
                        firstInvalidInput.reportValidity();
                        queueMicrotask(restoreNumberGrouping);
                        return;
                    }

                    stripNumberGrouping();
                    queueMicrotask(() => {
                        if (event.defaultPrevented) {
                            restoreNumberGrouping();
                        }
                    });
                }, true);

                normalizeNumberInputs();
                new MutationObserver((mutations) => {
                    mutations.forEach((mutation) => {
                        mutation.addedNodes.forEach((node) => {
                            if (node.nodeType === Node.ELEMENT_NODE) {
                                normalizeNumberInputs(node);
                            }
                        });
                    });
                }).observe(document.body, {
                    childList: true,
                    subtree: true
                });

                window.setInterval(() => {
                    document.querySelectorAll(
                        'input[data-number-format="indian"][readonly], input[data-number-format="indian"]:disabled'
                    ).forEach((input) => {
                        input.value = formatIndianNumber(input.value);
                    });
                }, 200);
            })();
        </script>

        @yield('script')
        @stack('scripts')
    </body>

</html>
