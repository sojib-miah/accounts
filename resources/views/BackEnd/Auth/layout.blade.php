<!doctype html>
<html lang="{{ app()->getLocale() }}">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title')</title>
        <link rel="icon" type="image/x-icon"
            href="{{ optional(setting())->favaicon ? asset('uploads/settings/' . setting()->favaicon) : asset('default-favicon.png') }}">
        <link rel="stylesheet" href="{{ versioned_asset('/assets/vendor/css/core.css') }}">
        <link rel="stylesheet" href="{{ versioned_asset('/assets/vendor/fonts/fontawesome.css') }}">
        <style>
            body.auth-page {
                min-height: 100vh;
                background: linear-gradient(135deg, rgba(12, 25, 48, .82), rgba(12, 88, 112, .56)),
                    url('{{ asset('assets/img/bg.jpg') }}') center / cover fixed;
            }

            .auth-card {
                width: 100%;
                max-width: 34rem;
                margin-inline: auto;
                border-radius: 1.25rem;
                background: rgba(255, 255, 255, .96);
            }

            .auth-logo {
                display: block;
                width: min(11rem, 100%);
                height: auto;
                max-height: 4.5rem;
                object-fit: contain;
            }

            .auth-input-group .form-control {
                min-width: 0;
            }

            .auth-submit {
                border: 0;
                background: linear-gradient(110deg, #087fbd, #13a5b8);
            }

            .auth-submit:hover,
            .auth-submit:focus {
                background: linear-gradient(110deg, #066b9f, #0b8899);
            }

            @media (max-width: 575.98px) {
                body.auth-page {
                    padding: 1rem .5rem;
                }

                .auth-card {
                    border-radius: 1rem;
                }
            }
        </style>
    </head>

    <body class="auth-page d-flex flex-wrap gap-3 align-items-center py-4">
        <main class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-12 col-sm-10 col-md-8 col-lg-6 col-xl-5">
                    <section class="card auth-card border-0 shadow-lg">
                        <div class="card-body p-4 p-sm-5">
                            @yield('content')
                        </div>
                    </section>
                </div>
            </div>
        </main>

        @stack('scripts')
    </body>

</html>
