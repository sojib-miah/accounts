{{-- ================= ABOUT US MODAL ================= --}}
<div id="aboutUsModal" class="fixed inset-0 z-[9999] invisible opacity-0 transition-all duration-300" role="dialog"
    aria-modal="true" aria-labelledby="aboutUsTitle" aria-hidden="true">

    {{-- Overlay --}}
    <div id="aboutUsOverlay" class="absolute inset-0 bg-slate-950/80 backdrop-blur-md">
    </div>

    {{-- Modal Wrapper --}}
    <div class="relative flex min-h-full items-center justify-center p-3 sm:p-5">

        {{-- Modal Content --}}
        <div id="aboutUsContent" tabindex="-1"
            class="relative w-full max-w-5xl max-h-[92vh] overflow-hidden rounded-2xl sm:rounded-3xl bg-white shadow-2xl shadow-black/30 scale-95 translate-y-5 transition-all duration-300 flex flex-col">

            {{-- ================= HEADER ================= --}}
            <div
                class="relative shrink-0 overflow-hidden bg-gradient-to-br from-slate-950 via-slate-900 to-cyan-950 px-5 py-8 sm:px-10 sm:py-12">

                {{-- Background Decoration --}}
                <div class="absolute -top-24 -right-20 w-72 h-72 rounded-full bg-cyan-500/10 blur-3xl"></div>
                <div class="absolute -bottom-32 -left-20 w-72 h-72 rounded-full bg-blue-500/10 blur-3xl"></div>

                <div class="relative z-10">

                    {{-- Close Button --}}
                    <button type="button" id="closeAboutUs" aria-label="{{ __('common.close_about_us') }}"
                        class="absolute -top-3 -right-2 sm:top-0 sm:right-0 flex h-10 w-10 items-center justify-center rounded-full bg-white/10 text-white hover:bg-white/20 hover:rotate-90 transition-all duration-300">

                        <i class="fa-solid fa-xmark text-lg"></i>
                    </button>

                    {{-- Brand --}}
                    <div class="flex items-center gap-3 mb-6">

                        <div
                            class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-cyan-400 to-blue-600 shadow-lg shadow-cyan-500/20">
                            <span class="text-2xl font-black text-white">B</span>
                        </div>

                        <div>
                            <h3 class="text-2xl font-extrabold tracking-wider text-white">
                                {{ __('home.bims') }}
                            </h3>
                            <p class="text-[10px] sm:text-xs font-medium tracking-[0.18em] text-cyan-300">
                                {{ __('home.bims_full_meaning') }}
                            </p>
                        </div>

                    </div>

                    {{-- Heading --}}
                    <div class="max-w-3xl">

                        <span
                            class="inline-flex items-center gap-2 rounded-full border border-cyan-400/30 bg-cyan-400/10 px-4 py-1.5 text-xs font-semibold uppercase tracking-wider text-cyan-300">
                            <span class="h-2 w-2 rounded-full bg-cyan-400 animate-pulse"></span>
                            {{ __('home.about_us') }}
                        </span>
                        <h2 id="aboutUsTitle" class="mt-5 text-2xl font-semibold leading-tight text-white">
                            {{ __('home.empowering') }}
                            <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-300 to-blue-400">
                                {{ __('home.stock_management') }}
                            </span>
                        </h2>
                        <p class="mt-5 max-w-2xl text-sm sm:text-base leading-7 text-slate-300">
                            {{ __('home.simplifying') }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- ================= MODAL BODY ================= --}}
            <div class="flex-1 overflow-y-auto overscroll-contain bg-slate-50">

                <div class="px-5 py-8 sm:px-10 sm:py-10">

                    {{-- Introduction --}}
                    <section class="mb-12">

                        <div class="flex items-center gap-3 mb-5">
                            <div
                                class="flex h-11 w-11 items-center justify-center rounded-xl bg-cyan-100 text-cyan-700">
                                <i class="fa-solid fa-building text-lg"></i>
                            </div>

                            <div>
                                <span class="text-xs font-bold uppercase tracking-widest text-cyan-600">
                                    {{ __('home.our_story') }}
                                </span>
                                <h3 class="text-xl sm:text-2xl font-extrabold text-slate-900">
                                    {{ __('home.who_we_are') }}
                                </h3>
                            </div>
                        </div>

                        <div class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-7 shadow-sm">

                            <p class="text-sm sm:text-base leading-8 text-slate-600">
                                <strong class="text-slate-900">{{ __('home.bims_with_full_meaning') }}</strong>
                                {{ __('home.is_a_business') }}
                            </p>

                            <p class="mt-4 text-sm sm:text-base leading-8 text-slate-600">
                                {{ __('home.we_understand') }}
                            </p>

                            <p class="mt-4 text-sm sm:text-base leading-8 text-slate-600">
                                {{ __('home.our_goal_is') }}
                            </p>

                        </div>

                    </section>


                    {{-- Mission & Vision --}}
                    <section class="mb-12">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            {{-- Mission --}}
                            <div
                                class="group relative overflow-hidden rounded-2xl bg-gradient-to-br from-cyan-600 to-blue-700 p-6 sm:p-7 text-white shadow-lg shadow-cyan-700/10">

                                <div
                                    class="absolute -right-10 -top-10 h-36 w-36 rounded-full bg-white/10 transition-transform duration-500 group-hover:scale-150">
                                </div>

                                <div class="relative z-10">

                                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-white/15">
                                        <i class="fa-solid fa-bullseye text-2xl"></i>
                                    </div>

                                    <h3 class="mt-5 text-xl font-bold">
                                        {{ __('home.our_mission') }}
                                    </h3>

                                    <p class="mt-3 text-sm leading-7 text-cyan-50">
                                        {{ __('home.to_simplify') }}
                                    </p>

                                </div>
                            </div>


                            {{-- Vision --}}
                            <div
                                class="group relative overflow-hidden rounded-2xl bg-gradient-to-br from-slate-800 to-slate-950 p-6 sm:p-7 text-white shadow-lg">

                                <div
                                    class="absolute -right-10 -top-10 h-36 w-36 rounded-full bg-cyan-400/10 transition-transform duration-500 group-hover:scale-150">
                                </div>

                                <div class="relative z-10">

                                    <div
                                        class="flex h-12 w-12 items-center justify-center rounded-xl bg-cyan-400/15 text-cyan-300">
                                        <i class="fa-solid fa-eye text-2xl"></i>
                                    </div>

                                    <h3 class="mt-5 text-xl font-bold">
                                        {{ __('home.our_vission') }}
                                    </h3>

                                    <p class="mt-3 text-sm leading-7 text-slate-300">
                                        {{ __('home.to_become') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- What We Do --}}
                    <section class="mb-12">
                        <div class="mb-6">
                            <span class="text-xs font-bold uppercase tracking-widest text-cyan-600">
                                {{ __('home.our_solutions') }}
                            </span>
                            <h3 class="mt-2 text-2xl sm:text-3xl font-extrabold text-slate-900">
                                {{ __('home.what_we_do') }}
                            </h3>

                            <p class="mt-3 max-w-2xl text-sm sm:text-base leading-7 text-slate-500">
                                {{ __('home.bims_brings') }}
                            </p>
                        </div>


                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">

                            {{-- Product --}}
                            <div
                                class="group rounded-2xl border border-slate-200 bg-white p-5 transition-all duration-300 hover:-translate-y-1 hover:border-cyan-300 hover:shadow-lg">

                                <div
                                    class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-600 transition-colors group-hover:bg-blue-600 group-hover:text-white">
                                    <i class="fa-solid fa-box-open text-xl"></i>
                                </div>

                                <h4 class="mt-4 font-bold text-slate-900">
                                    {{ __('home.product_management') }}
                                </h4>

                                <p class="mt-2 text-sm leading-6 text-slate-500">
                                    {{ __('home.organize') }}
                                </p>
                            </div>


                            {{-- Inventory --}}
                            <div
                                class="group rounded-2xl border border-slate-200 bg-white p-5 transition-all duration-300 hover:-translate-y-1 hover:border-cyan-300 hover:shadow-lg">

                                <div
                                    class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600 transition-colors group-hover:bg-emerald-600 group-hover:text-white">
                                    <i class="fa-solid fa-warehouse text-xl"></i>
                                </div>

                                <h4 class="mt-4 font-bold text-slate-900">
                                    {{ __('home.inventory') }}
                                </h4>

                                <p class="mt-2 text-sm leading-6 text-slate-500">
                                    {{ __('home.monitor') }}
                                </p>
                            </div>


                            {{-- Purchase --}}
                            <div
                                class="group rounded-2xl border border-slate-200 bg-white p-5 transition-all duration-300 hover:-translate-y-1 hover:border-cyan-300 hover:shadow-lg">

                                <div
                                    class="flex h-12 w-12 items-center justify-center rounded-xl bg-orange-50 text-orange-600 transition-colors group-hover:bg-orange-600 group-hover:text-white">
                                    <i class="fa-solid fa-cart-shopping text-xl"></i>
                                </div>

                                <h4 class="mt-4 font-bold text-slate-900">
                                    {{ __('home.purchase_management') }}
                                </h4>

                                <p class="mt-2 text-sm leading-6 text-slate-500">
                                    {{ __('home.organize_purchase') }}
                                </p>
                            </div>


                            {{-- Billing --}}
                            <div
                                class="group rounded-2xl border border-slate-200 bg-white p-5 transition-all duration-300 hover:-translate-y-1 hover:border-cyan-300 hover:shadow-lg">

                                <div
                                    class="flex h-12 w-12 items-center justify-center rounded-xl bg-purple-50 text-purple-600 transition-colors group-hover:bg-purple-600 group-hover:text-white">
                                    <i class="fa-solid fa-file-invoice-dollar text-xl"></i>
                                </div>

                                <h4 class="mt-4 font-bold text-slate-900">
                                    {{ __('home.billing_management') }}
                                </h4>

                                <p class="mt-2 text-sm leading-6 text-slate-500">
                                    {{ __('home.manage_billing') }}
                                </p>
                            </div>


                            {{-- Reports --}}
                            <div
                                class="group rounded-2xl border border-slate-200 bg-white p-5 transition-all duration-300 hover:-translate-y-1 hover:border-cyan-300 hover:shadow-lg sm:col-span-2 lg:col-span-1">

                                <div
                                    class="flex h-12 w-12 items-center justify-center rounded-xl bg-cyan-50 text-cyan-600 transition-colors group-hover:bg-cyan-600 group-hover:text-white">
                                    <i class="fa-solid fa-chart-pie text-xl"></i>
                                </div>

                                <h4 class="mt-4 font-bold text-slate-900">
                                    {{ __('home.business_reports') }}
                                </h4>

                                <p class="mt-2 text-sm leading-6 text-slate-500">
                                    {{ __('home.access') }}
                                </p>
                            </div>

                        </div>

                        <p class="mt-5 text-sm leading-7 text-slate-500">
                            {{ __('home.we_continuously') }}
                        </p>

                    </section>


                    {{-- Why Choose BIMS --}}
                    <section class="mb-12">

                        <div class="mb-6">
                            <span class="text-xs font-bold uppercase tracking-widest text-cyan-600">
                                {{ __('home.our_commitment') }}
                            </span>

                            <h3 class="mt-2 text-2xl sm:text-3xl font-extrabold text-slate-900">
                                {{ __('home.why_choose') }}
                            </h3>

                            <p class="mt-3 text-sm sm:text-base text-slate-500 leading-7">
                                {{ __('home.we_believe') }}
                            </p>
                        </div>


                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                            @php
                                $benefits = [
                                    [
                                        'icon' => 'fa-face-smile',
                                        'title' => __('home.easy_to_use'),
                                        'description' => __('home.a_user_friendly'),
                                        'color' => 'cyan',
                                    ],
                                    [
                                        'icon' => 'fa-layer-group',
                                        'title' => __('home.organized_management'),
                                        'description' => __('home.keep_essential'),
                                        'color' => 'blue',
                                    ],
                                    [
                                        'icon' => 'fa-shield-halved',
                                        'title' => __('home.better_control'),
                                        'description' => __('home.improve_visibility'),
                                        'color' => 'emerald',
                                    ],
                                    [
                                        'icon' => 'fa-clock',
                                        'title' => __('home.time_efficiency'),
                                        'description' => __('home.reduce_repetitive'),
                                        'color' => 'orange',
                                    ],
                                    [
                                        'icon' => 'fa-briefcase',
                                        'title' => __('home.business_focused'),
                                        'description' => __('home.designed'),
                                        'color' => 'purple',
                                    ],
                                    [
                                        'icon' => 'fa-arrows-rotate',
                                        'title' => __('home.continuous_improvement'),
                                        'description' => __('home.a_commitment'),
                                        'color' => 'pink',
                                    ],
                                ];
                            @endphp

                            @foreach ($benefits as $benefit)
                                <div
                                    class="flex gap-4 rounded-2xl border border-slate-200 bg-white p-5 transition-all duration-300 hover:border-cyan-300 hover:shadow-md">

                                    <div
                                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-cyan-50 text-cyan-700">
                                        <i class="fa-solid {{ $benefit['icon'] }} text-lg"></i>
                                    </div>

                                    <div>
                                        <h4 class="font-bold text-slate-900">
                                            {{ $benefit['title'] }}
                                        </h4>

                                        <p class="mt-2 text-sm leading-6 text-slate-500">
                                            {{ $benefit['description'] }}
                                        </p>
                                    </div>

                                </div>
                            @endforeach

                        </div>

                    </section>


                    {{-- Powered by COMITS --}}
                    <section class="mb-10">

                        <div
                            class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-slate-900 to-slate-800 p-6 sm:p-8">

                            <div class="absolute -right-10 -bottom-20 h-60 w-60 rounded-full bg-cyan-500/10 blur-2xl">
                            </div>

                            <div class="relative z-10 flex flex-col sm:flex-row sm:items-center gap-5">

                                <div
                                    class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-white shadow-lg">
                                    <span class="text-3xl font-black tracking-tight text-cyan-600">
                                        C
                                    </span>
                                </div>

                                <div>
                                    <span class="text-xs font-bold uppercase tracking-widest text-cyan-400">
                                        {{ __('home.powered_by') }}
                                    </span>

                                    <h3 class="mt-1 text-2xl font-extrabold text-white">
                                        {{ __('home.comits') }}
                                    </h3>

                                    <p class="mt-3 text-sm leading-7 text-slate-300">
                                        {{ __('home.bims_is') }}
                                    </p>

                                    <p class="mt-3 text-sm leading-7 text-slate-300">
                                        {{ __('home.with_a_focus') }}
                                    </p>
                                </div>

                            </div>

                        </div>

                    </section>


                    {{-- Final CTA --}}
                    <section>

                        <div
                            class="rounded-2xl border border-cyan-100 bg-gradient-to-br from-cyan-50 to-blue-50 px-5 py-8 sm:px-8 sm:py-10 text-center">

                            <div
                                class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-white text-cyan-600 shadow-sm">
                                <i class="fa-solid fa-rocket text-2xl"></i>
                            </div>

                            <h3 class="mt-5 text-2xl sm:text-3xl font-extrabold text-slate-900">
                                {{ __('home.building') }}
                            </h3>

                            <p class="mx-auto mt-4 max-w-2xl text-sm sm:text-base leading-8 text-slate-600">
                                {{ __('home.every_successful') }}
                            </p>
                            <p class="mx-auto mt-3 max-w-2xl text-sm sm:text-base leading-8 text-slate-600">
                                {{ __('home.weather') }}
                            </p>

                            <div class="mt-7">
                                <p class="text-lg sm:text-xl font-extrabold text-slate-900">
                                    {{ __('home.bims_business') }}
                                </p>
                                <p class="mt-2 text-base font-bold text-cyan-700">
                                    {{ __('home.simplify') }}
                                </p>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
            {{-- ================= FOOTER ================= --}}
            <div class="shrink-0 border-t border-slate-200 bg-white px-5 py-4 sm:px-8">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <p class="text-xs text-slate-500 text-center sm:text-left">
                        © {{ date('Y') }} {{ __('home.bims') }}. {{ __('home.developed_by') }}
                        <span class="font-bold text-slate-800">{{ __('home.comits') }}</span>.
                    </p>
                    <button type="button" id="closeAboutUsBottom"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-slate-900 px-6 py-3 text-sm font-bold text-white transition-all duration-300 hover:bg-cyan-600">
                        <i class="fa-solid fa-check"></i>
                        {{ __('home.got_it') }}
                    </button>

                </div>

            </div>

        </div>

    </div>

</div>
{{-- ================= END ABOUT US MODAL ================= --}}
