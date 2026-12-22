<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>{{ __('home.bims') }}</title>

        <link rel="icon" type="image/x-icon"
            href="{{ optional(setting())->favaicon ? asset('uploads/settings/' . setting()->favaicon) : asset('default-favicon.png') }}" />

        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
        <!-- Tailwind CSS CDN -->
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.0/css/all.min.css" />
        <!-- Google Font -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet">

        @include('FrontEnd.Home.style')

    </head>

    <body class="bg-light text-dark">

        @include('FrontEnd.Home.header')

        <main>
            <section class="hero-section">
                <div class="hero-blur-left"></div>
                <div class="hero-blur-right">
                </div>
                <div class="hero-container">
                    <div>
                        <span
                            class="inline-flex items-center rounded-full bg-cyan-100 px-4 py-2 text-sm font-semibold text-cyan-700">
                            {{ __('home.smart_company') }}
                        </span>
                        <h1 class="mt-6 text-4xl font-extrabold leading-tight text-slate-900 lg:text-4xl">
                            {{ __('home.manage_business') }}
                        </h1>
                        <p class="mt-6 max-w-xl text-lg leading-8 text-slate-600">
                            {{ __('home.bims_description_top') }}
                        </p>
                        @if (Auth::user())
                            <div class="mt-10">
                                <a href="{{ route('dashboard.index') }}"
                                    class="px-5 py-2 rounded-xl bg-emerald-600 text-white font-semibold hover:bg-emerald-700 transition-all duration-300 shadow-sm hover:shadow">
                                    {{ __('common.go_to_dashboard') }}
                                </a>
                            </div>
                        @else
                            <div class="mt-10 flex flex-wrap gap-4">
                                <a href="{{ route('admin.login') }}"
                                    class="rounded-xl border border-slate-300 bg-cyan-600 px-6 py-2 text-lg text-white transition hover:shadow-lg">
                                    {{ __('common.get_started') }}
                                </a>
                                <a href="{{ route('admin.register') }}"
                                    class="rounded-xl border border-slate-300 bg-green-600 px-6 py-2 text-lg text-white transition hover:shadow-lg">
                                    {{ __('common.free_trial') }}
                                </a>
                                <a href="{{ route('admin.register') }}"
                                    class="rounded-xl border border-slate-300 bg-white px-6 py-2 text-lg transition hover:shadow-lg">
                                    {{ __('common.demo_request') }}
                                </a>
                            </div>
                        @endif
                        <div class="mt-14 flex flex-wrap gap-10">
                            <div>
                                <h3 class="text-3xl font-bold text-cyan-600">{{ __('home.500') }}</h3>
                                <p class="text-slate-500">{{ __('common.companies') }}</p>
                            </div>
                            <div>
                                <h3 class="text-3xl font-bold text-cyan-600">{{ __('home.10k') }}</h3>
                                <p class="text-slate-500">{{ __('common.users') }}</p>
                            </div>
                            <div>
                                <h3 class="text-3xl font-bold text-cyan-600">{{ __('home.99.9%') }}</h3>
                                <p class="text-slate-500">{{ __('common.uptime') }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="relative group">
                        <div
                            class="absolute -inset-5 rounded-[2rem] bg-gradient-to-br from-cyan-200 via-blue-100 to-emerald-100 blur-2xl opacity-70">
                        </div>
                        <div
                            class="relative rounded-3xl border border-white/80 bg-white/70 p-2 sm:p-3 shadow-2xl shadow-slate-300/50 backdrop-blur-sm">
                            <div class="relative overflow-hidden rounded-2xl bg-slate-100">
                                <img src="{{ asset('assets/img/bg-image.jpeg') }}"
                                    alt="BIMS Business Management Dashboard"
                                    class="w-full h-auto object-cover transition-transform duration-700 group-hover:scale-[1.03]">
                                <div
                                    class="absolute inset-0 bg-gradient-to-tr from-slate-950/10 via-transparent to-white/10 pointer-events-none">
                                </div>
                            </div>
                        </div>
                        {{-- <div
                            class="absolute -left-3 sm:-left-8 top-10 sm:top-16 z-10 animate-[float_4s_ease-in-out_infinite]">
                            <div
                                class="flex items-center gap-3 rounded-xl border border-white bg-white/95 p-3 sm:p-4 shadow-xl shadow-slate-300/30 backdrop-blur-md">
                                <div
                                    class="flex h-10 w-10 items-center justify-center rounded-xl bg-cyan-100 text-cyan-700">
                                    <i class="fa-solid fa-boxes-stacked text-lg"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-slate-500">{{ __('home.inventory') }}</p>
                                    <p class="text-sm font-bold text-slate-900">{{ __('home.stock_management') }}</p>
                                </div>
                            </div>
                        </div> 
                         <div
                            class="absolute -right-2 sm:-right-7 bottom-12 sm:bottom-20 z-10 animate-[float_5s_ease-in-out_infinite]">
                            <div
                                class="flex items-center gap-3 rounded-xl border border-white bg-white/95 p-3 sm:p-4 shadow-xl shadow-slate-300/30 backdrop-blur-md">
                                <div
                                    class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
                                    <i class="fa-solid fa-chart-line text-lg"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-slate-500">{{ __('home.business_reports') }}</p>
                                    <p class="text-sm font-bold text-slate-900">{{ __('home.smart_analytics') }}</p>
                                </div>
                            </div>
                        </div> --}}
                        {{-- Bottom Badge --}}
                        <div class="absolute -bottom-5 left-1/2 -translate-x-1/2 z-10 w-max">
                            <div
                                class="flex items-center gap-2 rounded-full border border-white bg-slate-900 px-5 py-3 text-white shadow-xl">
                                <span class="flex h-2.5 w-2.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                <span class="text-xs sm:text-sm font-semibold tracking-wide">
                                    {{ __('home.powered_by') }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="features" class="py-8 bg-white">
                <div class="sojib">
                    <div class="max-w-3xl mx-auto text-center">
                        <span
                            class="inline-block px-4 py-2 rounded-full bg-cyan-100 text-cyan-600 text-sm font-semibold">
                            {{ __('common.features') }}
                        </span>
                        <h2 class="mt-5 text-3xl font-extrabold text-slate-900">
                            {{ __('home.everything_business') }}
                        </h2>
                        <p class="mt-6 text-lg text-slate-600 leading-8">
                            {{ __('home.bims_description_middle') }}
                        </p>
                    </div>
                    <div class="mt-16 grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-5">
                        <!-- Card 1 -->
                        <div
                            class="group relative overflow-hidden rounded-sm border border-slate-200 bg-white p-5 text-center transition-all duration-500 hover:-translate-y-3 hover:border-cyan-300 hover:bg-gradient-to-br hover:from-cyan-50 hover:via-white hover:to-blue-50 hover:shadow-[0_20px_50px_rgba(6,182,212,.18)]">
                            <!-- Top Line -->
                            <div
                                class="absolute left-0 top-0 h-1 w-full scale-x-0 origin-left bg-gradient-to-r from-blue-600 to-cyan-500 transition-transform duration-500 group-hover:scale-x-100">
                            </div>
                            <!-- Glow -->
                            <div
                                class="absolute inset-0 rounded-2xl bg-gradient-to-br from-cyan-200/20 via-transparent to-blue-200/20 opacity-0 blur-2xl transition-opacity duration-500 group-hover:opacity-100">
                            </div>
                            <div class="relative z-10">
                                <div
                                    class="mx-auto flex h-16 w-16 items-center justify-center rounded-sm bg-yellow-100 transition-all duration-500 group-hover:scale-110 group-hover:rotate-6 group-hover:shadow-lg">
                                    <i class="fa-solid fa-cart-plus text-2xl text-green-600"></i>
                                </div>
                                <h3 class="mt-6 text-xl font-bold text-slate-900 transition group-hover:text-cyan-600">
                                    {{ __('home.product_purchase') }}
                                </h3>
                                <p class="mt-4 leading-7 text-slate-600 transition group-hover:text-slate-700 text-sm">
                                    {{ __('home.product_purchase_desc') }}
                                </p>
                            </div>
                        </div>
                        <!-- Card 2 -->
                        <div
                            class="group relative overflow-hidden rounded-sm border border-slate-200 bg-white p-5 text-center transition-all duration-500 hover:-translate-y-3 hover:border-cyan-300 hover:bg-gradient-to-br hover:from-cyan-50 hover:via-white hover:to-blue-50 hover:shadow-[0_20px_50px_rgba(6,182,212,.18)]">
                            <div
                                class="absolute left-0 top-0 h-1 w-full scale-x-0 origin-left bg-gradient-to-r from-blue-600 to-cyan-500 transition-transform duration-500 group-hover:scale-x-100">
                            </div>
                            <div
                                class="absolute inset-0 rounded-sm bg-gradient-to-br from-cyan-200/20 via-transparent to-blue-200/20 opacity-0 blur-2xl transition-opacity duration-500 group-hover:opacity-100">
                            </div>
                            <div class="relative z-10">
                                <div
                                    class="mx-auto flex h-16 w-16 items-center justify-center rounded-sm bg-green-100 transition-all duration-500 group-hover:scale-110 group-hover:rotate-6 group-hover:shadow-lg">
                                    <i class="fa-solid fa-warehouse text-2xl text-green-600"></i>
                                </div>
                                <h3 class="mt-6 text-xl font-bold text-slate-900 transition group-hover:text-cyan-600">
                                    {{ __('home.inventory') }}
                                </h3>
                                <p class="mt-4 leading-7 text-slate-600 transition group-hover:text-slate-700 text-sm">
                                    {{ __('home.inventory_desc') }}
                                </p>
                            </div>
                        </div>
                        <!-- Card 3 -->
                        <div
                            class="group relative overflow-hidden rounded-sm border border-slate-200 bg-white p-5 text-center transition-all duration-500 hover:-translate-y-3 hover:border-cyan-300 hover:bg-gradient-to-br hover:from-cyan-50 hover:via-white hover:to-blue-50 hover:shadow-[0_20px_50px_rgba(6,182,212,.18)]">
                            <div
                                class="absolute left-0 top-0 h-1 w-full scale-x-0 origin-left bg-gradient-to-r from-blue-600 to-cyan-500 transition-transform duration-500 group-hover:scale-x-100">
                            </div>
                            <div
                                class="absolute inset-0 rounded-sm bg-gradient-to-br from-cyan-200/20 via-transparent to-blue-200/20 opacity-0 blur-2xl transition-opacity duration-500 group-hover:opacity-100">
                            </div>
                            <div class="relative z-10">
                                <div
                                    class="mx-auto flex h-16 w-16 items-center justify-center rounded-sm bg-blue-100 transition-all duration-500 group-hover:scale-110 group-hover:rotate-6 group-hover:shadow-lg">
                                    <i class="fa-solid fa-chart-line text-2xl text-blue-600"></i>
                                </div>
                                <h3 class="mt-6 text-xl font-bold text-slate-900 transition group-hover:text-cyan-600">
                                    {{ __('home.sales') }}
                                </h3>
                                <p class="mt-4 leading-7 text-slate-600 transition group-hover:text-slate-700 text-sm">
                                    {{ __('home.sales_desc') }}
                                </p>
                            </div>
                        </div>
                        <!-- Card 4 -->
                        <div
                            class="group relative overflow-hidden rounded-sm border border-slate-200 bg-white p-5 text-center transition-all duration-500 hover:-translate-y-3 hover:border-cyan-300 hover:bg-gradient-to-br hover:from-cyan-50 hover:via-white hover:to-blue-50 hover:shadow-[0_20px_50px_rgba(6,182,212,.18)]">
                            <div
                                class="absolute left-0 top-0 h-1 w-full scale-x-0 origin-left bg-gradient-to-r from-blue-600 to-cyan-500 transition-transform duration-500 group-hover:scale-x-100">
                            </div>
                            <div
                                class="absolute inset-0 rounded-sm bg-gradient-to-br from-cyan-200/20 via-transparent to-blue-200/20 opacity-0 blur-2xl transition-opacity duration-500 group-hover:opacity-100">
                            </div>
                            <div class="relative z-10">
                                <div
                                    class="mx-auto flex h-16 w-16 items-center justify-center rounded-sm bg-purple-100 transition-all duration-500 group-hover:scale-110 group-hover:rotate-6 group-hover:shadow-lg">
                                    <i class="fa-solid fa-calculator text-2xl text-purple-600"></i>
                                </div>
                                <h3 class="mt-6 text-xl font-bold text-slate-900 transition group-hover:text-cyan-600">
                                    {{ __('home.accounting') }}
                                </h3>
                                <p class="mt-4 leading-7 text-slate-600 transition group-hover:text-slate-700 text-sm">
                                    {{ __('home.accounting_desc') }}
                                </p>
                            </div>
                        </div>
                        <!-- Card 5 -->
                        <div
                            class="group relative overflow-hidden rounded-sm border border-slate-200 bg-white p-5 text-center transition-all duration-500 hover:-translate-y-3 hover:border-cyan-300 hover:bg-gradient-to-br hover:from-cyan-50 hover:via-white hover:to-blue-50 hover:shadow-[0_20px_50px_rgba(6,182,212,.18)]">
                            <div
                                class="absolute left-0 top-0 h-1 w-full scale-x-0 origin-left bg-gradient-to-r from-blue-600 to-cyan-500 transition-transform duration-500 group-hover:scale-x-100">
                            </div>
                            <div
                                class="absolute inset-0 rounded-sm bg-gradient-to-br from-cyan-200/20 via-transparent to-blue-200/20 opacity-0 blur-2xl transition-opacity duration-500 group-hover:opacity-100">
                            </div>
                            <div class="relative z-10">
                                <div
                                    class="mx-auto flex h-16 w-16 items-center justify-center rounded-sm bg-lime-100 transition-all duration-500 group-hover:scale-110 group-hover:rotate-6 group-hover:shadow-lg">
                                    <i class="fa-solid fa-file-invoice text-2xl text-lime-600"></i>
                                </div>
                                <h3 class="mt-6 text-xl font-bold text-slate-900 transition group-hover:text-cyan-600">
                                    {{ __('home.business_reports') }}
                                </h3>
                                <p class="mt-4 leading-7 text-slate-600 transition group-hover:text-slate-700 text-sm">
                                    {{ __('home.business_reports_desc') }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="partner-section">
                <div class="partner-container">
                    <div class="text-center mb-12">
                        <span class="inline-flex px-4 py-2 rounded-full bg-cyan-100 text-cyan-600 font-semibold">
                            {{ __('common.partners') }}
                        </span>
                        <h2 class="mt-5 text-3xl font-bold text-slate-900">
                            {{ __('home.our_partners') }}
                        </h2>
                        <p class="mt-4 text-slate-600 text-lg max-w-2xl mx-auto">
                            {{ __('home.our_partners_desc') }}
                        </p>
                    </div>
                    <div class="swiper partnerSlider logo-slider">
                        <div class="swiper-wrapper">

                            <div class="swiper-slide logo-slide">
                                <div class="logo-card">
                                    <img src="{{ asset('assets/img/Agrey Handicraft logo.jpg') }}" class="logo-image"
                                        alt="">
                                </div>
                            </div>

                            <div class="swiper-slide logo-slide">
                                <div class="logo-card">
                                    <img src="{{ asset('assets/img/Computer Point logo.jpg') }}" class="logo-image"
                                        alt="">
                                </div>
                            </div>

                            <div class="swiper-slide logo-slide">
                                <div class="logo-card">
                                    <img src="{{ asset('assets/img/Enlive logo.jpg') }}" class="logo-image"
                                        alt="">
                                </div>
                            </div>
                            <div class="swiper-slide logo-slide">
                                <div class="logo-card">
                                    <img src="{{ asset('assets/img/HM electronics logo.jpg') }}" class="logo-image"
                                        alt="">
                                </div>
                            </div>
                            <div class="swiper-slide logo-slide">
                                <div class="logo-card">
                                    <img src="{{ asset('assets/img/Khati Organic logo.jpg') }}" class="logo-image"
                                        alt="">
                                </div>
                            </div>
                            <div class="swiper-slide logo-slide">
                                <div class="logo-card">
                                    <img src="{{ asset('assets/img/Khatir Choya logo.jpg') }}" class="logo-image"
                                        alt="">
                                </div>
                            </div>
                            <div class="swiper-slide logo-slide">
                                <div class="logo-card">
                                    <img src="{{ asset('assets/img/Wisdom Electronics BD logo.jpg') }}"
                                        class="logo-image" alt="">
                                </div>
                            </div>
                            <div class="swiper-slide logo-slide">
                                <div class="logo-card">
                                    <img src="{{ asset('assets/img/Yes Electronics logo.png') }}" class="logo-image"
                                        alt="">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="pricing" class="py-20 bg-slate-50">
                <div class="max-w-7xl mx-auto px-6 lg:px-8">

                    {{-- Section Header --}}
                    <div class="text-center max-w-2xl mx-auto mb-14">
                        <span
                            class="inline-flex items-center px-4 py-1.5 rounded-full bg-cyan-100 text-cyan-700 text-sm font-semibold tracking-wide uppercase">
                            {{ __('common.our_pricing') }}
                        </span>

                        <h2 class="mt-4 text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                            {{ __('home.packages_pricing') }}
                        </h2>

                        <p class="mt-4 text-slate-600 text-base sm:text-lg">
                            {{ __('home.packages_pricing_desc') }}
                        </p>
                    </div>

                    {{-- Packages --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">

                        @forelse($packages as $package)

                            @php
                                $popular = $loop->iteration === 2;
                            @endphp

                            <div
                                class="relative flex flex-col bg-white rounded-2xl border
                    {{ $popular ? 'border-cyan-500 shadow-xl shadow-cyan-100 lg:scale-105 z-10' : 'border-slate-200 shadow-sm' }}
                    transition duration-300 hover:-translate-y-2 hover:shadow-xl">

                                {{-- Popular Badge --}}
                                @if ($popular)
                                    <div class="absolute -top-4 left-1/2 -translate-x-1/2">
                                        <span
                                            class="inline-flex items-center gap-1 px-5 py-2 rounded-full bg-cyan-600 text-white text-xs font-bold uppercase tracking-wider shadow-lg">
                                            <i class="fas fa-star"></i>
                                            {{ __('home.most_popular') }}
                                        </span>
                                    </div>
                                @endif

                                <div class="p-8 flex-1">

                                    {{-- Package Name --}}
                                    <h3 class="text-xl font-bold text-slate-900">
                                        {{ $package->name }}
                                    </h3>

                                    <p class="mt-2 text-sm text-slate-500">
                                        {{ $package->remarks ?: 'Everything you need to manage your business.' }}
                                    </p>

                                    {{-- Price --}}
                                    <div class="mt-7 pb-7 border-b border-slate-100">
                                        <div class="flex items-end gap-1">
                                            <span class="text-4xl font-extrabold text-slate-900">
                                                ৳{{ number_format($package->price, 0) }}
                                            </span>
                                            <span class="text-sm text-slate-500 mb-1">
                                                / {{ __('home.package') }}
                                            </span>
                                        </div>
                                    </div>

                                    {{-- Features --}}
                                    <div class="mt-7">
                                        <h4 class="text-sm font-bold text-slate-900 mb-5">
                                            {{ __('home.include') }}
                                        </h4>
                                        <ul class="space-y-4 text-sm text-slate-600">
                                            @php
                                                $features = [
                                                    __('common.companies_feature') => $package->company_limit,
                                                    __('common.branches_feature') => $package->branch_limit,
                                                    __('common.users_feature') => $package->user_limit,
                                                    __('common.suppliers_feature') => $package->supplier_limit,
                                                    __('common.customers_feature') => $package->customer_limit,
                                                    __('common.payment_types_feature') => $package->payment_type_limit,
                                                    __('common.accounts_feature') => $package->account_limit,
                                                    __('common.products_feature') => $package->product_limit,
                                                    __('common.sales_orders_feature') => $package->sales_order_limit,
                                                    __('common.storage_feature') => $package->storage_limit . ' MB',
                                                ];
                                            @endphp
                                            @foreach ($features as $label => $value)
                                                <li class="flex items-center justify-between gap-3">
                                                    <span class="flex items-center gap-3">
                                                        <span
                                                            class="flex items-center justify-center w-5 h-5 rounded-full bg-emerald-100 text-emerald-600">
                                                            <i class="fas fa-check text-[10px]"></i>
                                                        </span>
                                                        {{ $label }}
                                                    </span>
                                                    <span class="font-semibold text-slate-800 text-right">
                                                        @if ($value === 'Unlimited' || $value === '-1')
                                                            {{ __('common.unlimited') }}
                                                        @else
                                                            {{ $value }}
                                                        @endif
                                                    </span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>

                                {{-- Button --}}
                                <div class="p-8 pt-0">
                                    <form action="{{ route('payment.sslcommerz.initiate', $package->id) }}"
                                        method="POST">
                                        @csrf
                                        <button type="submit"
                                            class="flex items-center cursor-pointer justify-center gap-2 w-full py-3.5 px-6 rounded-xl font-bold text-sm transition duration-300
                                            {{ $popular
                                                ? 'bg-cyan-600 text-white hover:bg-cyan-700 shadow-lg shadow-cyan-200'
                                                : 'bg-slate-900 text-white hover:bg-cyan-600' }}">
                                            {{ __('common.get_started') }}
                                            <i class="fas fa-arrow-right ms-2"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-full text-center py-12">
                                <p class="text-slate-500 text-lg">
                                    {{ __('home.no_package') }}
                                </p>
                            </div>
                        @endforelse
                    </div>

                    {{-- Bottom Note --}}
                    <div class="text-center mt-14">
                        <p class="text-slate-500 text-sm">
                            {{ __('home.need_customize') }}
                            <a href="#contact" class="font-semibold text-cyan-600 hover:text-cyan-700">
                                {{ __('home.contact_our_team') }}
                            </a>
                        </p>
                    </div>

                </div>
            </section>

            <!-- ================= CONTACT SECTION ================= -->
            <section id="contact" class="pb-16 pt-8 bg-gradient-to-br from-cyan-50 via-white to-cyan-50">
                <div class="max-w-7xl mx-auto px-5 lg:px-8">
                    <!-- Heading -->
                    <div class="max-w-3xl mx-auto text-center">
                        <span
                            class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-cyan-100 text-cyan-600 font-semibold">
                            <i class="fa-solid fa-headset"></i>
                            {{ __('common.contact_us') }}
                        </span>
                    </div>
                    <!-- Contact Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
                        <!-- Address -->
                        <div
                            class="group relative overflow-hidden rounded-sm border border-slate-200 bg-white p-8 text-center shadow-sm transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl">
                            <div
                                class="absolute top-0 left-0 h-1 w-full bg-gradient-to-r from-red-500 via-red-300 to-red-100 scale-x-0 group-hover:scale-x-100 origin-left transition-transform duration-500">
                            </div>
                            <div
                                class="mx-auto flex h-16 w-16 items-center justify-center rounded-sm bg-gradient-to-br from-red-100 to-red-100 shadow-md transition duration-500 group-hover:scale-110">
                                <i class="fa-solid fa-location-dot text-2xl text-red-600"></i>
                            </div>
                            <h3 class="mt-6 text-xl font-bold text-slate-900">
                                {{ __('common.our_address') }}
                            </h3>
                            <p class="mt-3 text-slate-600 leading-7">
                                3<sup>rd</sup> floor,
                                House-375, Road-28<br>
                                DOHS Mohakhali<br>
                                Dhaka-1212, Bangladesh
                            </p>
                        </div>
                        <!-- Phone -->
                        <div
                            class="group relative overflow-hidden rounded-sm border border-slate-200 bg-white p-8 text-center shadow-sm transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl">
                            <div
                                class="absolute top-0 left-0 h-1 w-full bg-gradient-to-r from-emerald-500 via-green-500 to-teal-500 scale-x-0 group-hover:scale-x-100 origin-left transition-transform duration-500">
                            </div>
                            <div
                                class="mx-auto flex h-16 w-16 items-center justify-center rounded-sm bg-gradient-to-br from-emerald-100 to-green-100 shadow-md transition duration-500 group-hover:scale-110">
                                <i class="fa-solid fa-phone text-2xl text-emerald-600"></i>
                            </div>
                            <h3 class="mt-6 text-xl font-bold text-slate-900">
                                {{ __('common.phone_number') }}
                            </h3>
                            <p class="mt-3 text-slate-600 text-lg font-medium">
                                {{ __('common.phone_one') }}
                                <br>
                                {{ __('common.phone_two') }}
                            </p>
                        </div>
                        <!-- Email -->
                        <div
                            class="group relative overflow-hidden rounded-sm border border-slate-200 bg-white p-8 text-center shadow-sm transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl">
                            <div
                                class="absolute top-0 left-0 h-1 w-full bg-gradient-to-r from-cyan-500 via-cyan-300 to-cyan-100 scale-x-0 group-hover:scale-x-100 origin-left transition-transform duration-500">
                            </div>
                            <div
                                class="mx-auto flex h-16 w-16 items-center justify-center rounded-sm bg-gradient-to-br from-cyan-100 to-cyan-100 shadow-md transition duration-500 group-hover:scale-110">
                                <i class="fa-solid fa-envelope text-2xl text-cyan-600"></i>
                            </div>
                            <h3 class="mt-6 text-xl font-bold text-slate-900">
                                {{ __('common.email_address') }}
                            </h3>
                            <p class="mt-3 text-slate-600 break-all">
                                sales@bims.bd
                            </p>
                        </div>
                    </div>
                    <!-- Map + Form -->
                    <div class="flex gap-8 mt-5" id="form">
                        <!-- Google Map -->
                        <div class="overflow-hidden rounded-sm border border-slate-200 shadow-lg w-1/2">
                            <iframe
                                src="https://www.google.com/maps?q=House+375+Road+28+DOHS+Mohakhali+Dhaka&output=embed"
                                class="w-full h-full border-0" loading="lazy">
                            </iframe>
                        </div>

                        <!-- Form -->
                        <div class="bg-white rounded-sm border border-slate-200 shadow-lg p-4 lg:p-5 w-1/2">
                            @if (session('success'))
                                <div class="mb-4 flex items-center justify-between rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-700"
                                    role="alert">
                                    <div class="flex items-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20"
                                            fill="currentColor">
                                            <path fill-rule="evenodd"
                                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l3-3z"
                                                clip-rule="evenodd" />
                                        </svg>

                                        <span>{{ session('success') }}</span>
                                    </div>

                                    <button type="button" onclick="this.parentElement.remove()"
                                        class="ml-4 text-green-600 hover:text-green-900"
                                        aria-label="{{ __('common.close') }}">
                                        ✕
                                    </button>
                                </div>
                            @endif
                            <form method="POST" action="{{ route('contact.store') }}" class="space-y-4">
                                @csrf
                                <input type="text" name="name" value="{{ old('name') }}"
                                    placeholder="{{ __('home.your_name') }}" required
                                    class="w-full rounded-sm border border-slate-300 px-5 py-3.5 outline-none focus:border-cyan-600 focus:ring-2 focus:ring-cyan-100">
                                @error('name')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                                <input type="tel" name="phone" value="{{ old('phone') }}"
                                    placeholder="{{ __('home.phone_number') }}" required
                                    class="w-full rounded-sm border border-slate-300 px-5 py-3.5 outline-none focus:border-cyan-600 focus:ring-2 focus:ring-cyan-100">
                                @error('phone')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                                <input type="email" name="email" value="{{ old('email') }}"
                                    placeholder="{{ __('home.email_address') }}" required
                                    class="w-full rounded-sm border border-slate-300 px-5 py-3.5 outline-none focus:border-cyan-600 focus:ring-2 focus:ring-cyan-100">
                                @error('email')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                                <textarea rows="4" name="message" placeholder="{{ __('home.tell_us') }}"
                                    class="w-full rounded-sm border border-slate-300 px-5 py-3 outline-none focus:border-cyan-600 focus:ring-2 focus:ring-cyan-100">{{ old('message') }}</textarea>
                                @error('message')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                                <button type="submit"
                                    class="w-100 rounded-sm bg-gradient-to-r from-cyan-600 to-cyan-500 py-3.5 text-base font-semibold text-white hover:shadow-xl hover:scale-[1.02] transition-all cursor-pointer">
                                    {{ __('common.request_free_demo') }}
                                </button>
                            </form>

                            <p class="mt-5 flex items-center justify-center gap-2 text-center text-sm text-slate-500">
                                <i class="fa-solid fa-lock text-slate-500"></i>
                                <span>
                                    {{ __('home.your_information') }}
                                </span>
                            </p>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        @include('FrontEnd.Home.footer')

        @include('FrontEnd.Home.Footer.implementation')
        @include('FrontEnd.Home.Footer.data_migration')
        @include('FrontEnd.Home.Footer.user_training')
        @include('FrontEnd.Home.Footer.tecnical_support')
        @include('FrontEnd.Home.Footer.customization')
        @include('FrontEnd.Home.Footer.maintenance')
        @include('FrontEnd.Home.Footer.about_us')
        @include('FrontEnd.Home.Footer.privacy')
        @include('FrontEnd.Home.Footer.terms')

        <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

        @include('FrontEnd.Home.script')
    </body>

</html>
