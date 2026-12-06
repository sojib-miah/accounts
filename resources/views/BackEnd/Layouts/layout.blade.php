<!doctype html>

<html lang="{{ app()->getLocale() }}" class=" layout-navbar-fixed layout-menu-fixed layout-compact " dir="ltr"
    data-skin="default" data-bs-theme="light" data-assets-path="{{ asset('assets/') }}/"
    data-template="vertical-menu-template">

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
                -webkit-overflow-scrolling: touch;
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
                .content-wrapper .card-body form > .d-flex {
                    align-items: flex-end !important;
                    flex-wrap: wrap;
                    justify-content: flex-start !important;
                }

                .content-wrapper .card-body form > .d-flex > div {
                    flex: 1 1 180px;
                    min-width: min(100%, 180px);
                    width: auto !important;
                }

                .content-wrapper .card-body form > .d-flex > div.mt-5 {
                    display: flex;
                    flex: 1 1 100%;
                    flex-wrap: wrap;
                    gap: .5rem;
                    margin-top: 0 !important;
                }

                .content-wrapper .card-body form > .d-flex .form-control,
                .content-wrapper .card-body form > .d-flex .form-select,
                .content-wrapper .card-body form > .d-flex .select2-container {
                    max-width: 100%;
                    min-width: 0;
                    width: 100% !important;
                }

                .content-wrapper .card-body form .row.g-3 > [class*="col-"] {
                    flex: 1 1 180px;
                    max-width: 100%;
                    min-width: 0;
                }

                .content-wrapper .card-body form .row.g-3 > [class*="col-"] .btn {
                    max-width: 100%;
                    white-space: normal;
                }

                .content-wrapper .nav-tabs {
                    flex-wrap: wrap;
                }

                .content-wrapper .nav-tabs .nav-link {
                    white-space: normal;
                }

                .content-wrapper .sales-order-actions > .btn {
                    flex: 1 1 100%;
                    min-width: 0;
                    width: 100%;
                }

                .content-wrapper form .d-flex.gap-3 > .btn.w-100 {
                    flex: 1 1 100%;
                    min-width: 0;
                    width: 100%;
                }
            }

            @media (max-width: 767.98px) {
                .content-wrapper .p-5 {
                    padding: 1rem !important;
                }

                .content-wrapper .card-header.d-flex,
                .content-wrapper .card-header > .d-flex {
                    align-items: flex-start !important;
                    flex-wrap: wrap;
                }

                .content-wrapper .card-header > form,
                .content-wrapper .card-header form.d-flex {
                    display: flex;
                    flex: 1 1 100%;
                    flex-wrap: wrap;
                    justify-content: flex-start !important;
                    min-width: 0;
                }

                .content-wrapper .card-header form.d-flex > div {
                    flex: 1 1 140px;
                    min-width: min(100%, 140px) !important;
                    width: auto !important;
                }

                .content-wrapper .card-body form > .d-flex {
                    align-items: flex-end !important;
                    flex-wrap: wrap;
                    justify-content: flex-start !important;
                }

                .content-wrapper .card-body form > .d-flex > div {
                    flex: 1 1 140px;
                    min-width: min(100%, 140px);
                }

                .content-wrapper .card-body form > .d-flex > div.mt-5 {
                    display: flex;
                    flex: 1 1 100%;
                    flex-wrap: wrap;
                    gap: .5rem;
                    margin-top: 0 !important;
                }

                .content-wrapper .container-p-y > .d-flex {
                    align-items: flex-start !important;
                    flex-wrap: wrap;
                }

                .content-wrapper .p-5 > .d-flex.justify-content-between,
                .content-wrapper .p-5 > .mt-3 > .d-flex.justify-content-between {
                    align-items: flex-start !important;
                    flex-wrap: wrap;
                }

                .content-wrapper .p-5 > .d-flex.justify-content-between > div,
                .content-wrapper .p-5 > .mt-3 > .d-flex.justify-content-between > div {
                    flex: 1 1 100%;
                    min-width: 0;
                }

                .content-wrapper .p-5 > .d-flex.justify-content-between > div.d-flex,
                .content-wrapper .p-5 > .mt-3 > .d-flex.justify-content-between > div.d-flex {
                    flex-wrap: wrap;
                }

                .content-wrapper .p-5 > .d-flex.justify-content-between form.d-flex,
                .content-wrapper .p-5 > .mt-3 > .d-flex.justify-content-between form.d-flex {
                    display: flex;
                    flex: 1 1 100%;
                    flex-wrap: wrap;
                    min-width: 0;
                }

                .content-wrapper .p-5 > .d-flex.justify-content-between form.d-flex > div,
                .content-wrapper .p-5 > .mt-3 > .d-flex.justify-content-between form.d-flex > div {
                    flex: 1 1 140px;
                    min-width: min(100%, 140px) !important;
                    width: auto !important;
                }

                .content-wrapper .p-5 > .d-flex.justify-content-between form.d-flex > input,
                .content-wrapper .p-5 > .mt-3 > .d-flex.justify-content-between form.d-flex > input {
                    flex: 1 1 100%;
                    min-width: 0;
                    width: 100%;
                }

                .content-wrapper .p-5 > .d-flex.justify-content-between form.d-flex > .btn,
                .content-wrapper .p-5 > .mt-3 > .d-flex.justify-content-between form.d-flex > .btn,
                .content-wrapper .p-5 > .d-flex.justify-content-between > div > .btn,
                .content-wrapper .p-5 > .mt-3 > .d-flex.justify-content-between > div > .btn {
                    flex: 1 1 100%;
                    max-width: 100%;
                    margin: 0;
                    white-space: normal;
                }

                .content-wrapper .container-p-y > .d-flex > form.d-flex {
                    flex: 1 1 100%;
                    flex-wrap: wrap;
                    justify-content: flex-start !important;
                    min-width: 0;
                }

                .content-wrapper .container-p-y > .d-flex > div.d-flex {
                    flex: 1 1 100%;
                    flex-wrap: wrap;
                    min-width: 0;
                }

                .content-wrapper .container-p-y form.d-flex {
                    flex-wrap: wrap;
                    justify-content: flex-start !important;
                    min-width: 0;
                }

                .content-wrapper .container-p-y > .d-flex > div.d-flex > .btn {
                    flex: 1 1 100%;
                    max-width: 100%;
                    white-space: normal;
                }

                .content-wrapper .container-p-y > .d-flex form.d-flex > div {
                    flex: 1 1 140px;
                    min-width: min(100%, 140px) !important;
                    width: auto !important;
                }

                .content-wrapper .container-p-y > .d-flex form.d-flex > .btn {
                    flex: 1 1 100%;
                    max-width: 100%;
                    margin: 0;
                    white-space: normal;
                }

                .content-wrapper .card-body form > .d-flex .form-control,
                .content-wrapper .card-body form > .d-flex .form-select,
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

                .content-wrapper .row > * {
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

                #navbar-collapse > .navbar-nav:first-child,
                #navbar-collapse > .navbar-nav:first-child .nav-item,
                #navbar-collapse > .navbar-nav:first-child .nav-link {
                    min-width: 0;
                    max-width: 100%;
                }

                #navbar-collapse > .navbar-nav:first-child .nav-link {
                    display: block !important;
                    overflow: hidden;
                    text-overflow: ellipsis;
                    white-space: nowrap;
                }

                #navbar-collapse > .navbar-nav:last-child {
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

        @yield('script')
        @stack('scripts')
    </body>

</html>
