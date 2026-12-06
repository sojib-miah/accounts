{{-- ================= TERMS & CONDITIONS MODAL ================= --}}
<div id="termsConditionsModal" class="fixed inset-0 z-[9999] invisible opacity-0 transition-all duration-300"
    role="dialog" aria-modal="true" aria-labelledby="termsConditionsTitle" aria-hidden="true">

    {{-- Overlay --}}
    <div id="termsConditionsOverlay" class="absolute inset-0 bg-slate-950/80 backdrop-blur-md">
    </div>

    {{-- Modal Wrapper --}}
    <div class="relative flex min-h-full items-center justify-center p-3 sm:p-5">

        {{-- Modal Content --}}
        <div id="termsConditionsContent" tabindex="-1"
            class="relative flex w-full max-w-5xl max-h-[92vh] flex-col overflow-hidden rounded-2xl sm:rounded-3xl bg-white shadow-2xl scale-95 translate-y-5 transition-all duration-300">

            {{-- ================= HEADER ================= --}}
            <div
                class="relative shrink-0 overflow-hidden bg-gradient-to-br from-slate-950 via-slate-900 to-cyan-950 px-5 py-8 sm:px-10 sm:py-10">

                {{-- Background Decoration --}}
                <div class="absolute -top-24 -right-20 h-72 w-72 rounded-full bg-cyan-500/10 blur-3xl"></div>
                <div class="absolute -bottom-32 -left-20 h-72 w-72 rounded-full bg-blue-500/10 blur-3xl"></div>

                <div class="relative z-10">

                    {{-- Close Button --}}
                    <button type="button" id="closeTermsConditions" aria-label="{{ __('common.close_terms_conditions') }}"
                        class="absolute -top-3 -right-2 sm:top-0 sm:right-0 flex h-10 w-10 items-center justify-center rounded-full bg-white/10 text-white hover:bg-white/20 hover:rotate-90 transition-all duration-300">

                        <i class="fa-solid fa-xmark text-lg"></i>
                    </button>

                    {{-- Brand --}}
                    <div class="flex items-center gap-3 mb-6">

                        <div
                            class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-cyan-400 to-blue-600 shadow-lg shadow-cyan-500/20">
                            <i class="fa-solid fa-file-contract text-2xl text-white"></i>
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
                    <span
                        class="inline-flex items-center gap-2 rounded-full border border-cyan-400/30 bg-cyan-400/10 px-4 py-1.5 text-xs font-semibold uppercase tracking-wider text-cyan-300">

                        <i class="fa-solid fa-scale-balanced"></i>
                        {{ __('home.terms_service') }}

                    </span>

                    <h2 id="termsConditionsTitle" class="mt-5 text-2xl font-extrabold leading-tight text-white">

                        {{ __('home.terms') }}
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-300 to-blue-400">
                            {{ __('home.conditions') }}
                        </span>

                    </h2>

                    <p class="mt-4 max-w-2xl text-sm sm:text-base leading-7 text-slate-300">
                        {{ __('home.please_read') }}
                    </p>

                    <div class="mt-6 flex flex-wrap items-center gap-3 text-xs text-slate-300">

                        <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-2">
                            <i class="fa-solid fa-file-signature text-cyan-400"></i>
                            {{ __('home.service_agreement') }}
                        </span>

                        <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-2">
                            <i class="fa-solid fa-handshake text-cyan-400"></i>
                            {{ __('home.user_responsibilities') }}
                        </span>

                    </div>

                </div>
            </div>


            {{-- ================= MODAL BODY ================= --}}
            <div class="flex-1 overflow-y-auto overscroll-contain bg-slate-50">

                <div class="px-5 py-8 sm:px-10 sm:py-10">

                    {{-- Introduction --}}
                    <section class="mb-10">

                        <div
                            class="rounded-2xl border border-cyan-100 bg-gradient-to-br from-cyan-50 to-blue-50 p-5 sm:p-7">

                            <div class="flex items-center gap-3 mb-4">

                                <div
                                    class="flex h-11 w-11 items-center justify-center rounded-xl bg-white text-cyan-700 shadow-sm">
                                    <i class="fa-solid fa-file-circle-check text-xl"></i>
                                </div>

                                <h3 class="text-xl font-extrabold text-slate-900">
                                    {{ __('home.introduction') }}
                                </h3>

                            </div>

                            <p class="text-sm sm:text-base leading-8 text-slate-600">
                                {{ __('home.welcome_to') }} <strong
                                    class="text-slate-900">{{ __('home.bims_with_full_meaning') }}</strong>,
                                {{ __('home.developed_by_comits') }}
                            </p>

                            <p class="mt-3 text-sm sm:text-base leading-8 text-slate-600">
                                {{ __('home.these_terms') }}
                            </p>

                            <p class="mt-3 text-sm sm:text-base leading-8 text-slate-600">
                                {{ __('home.by_registering') }}
                            </p>

                        </div>

                    </section>


                    {{-- Terms Sections --}}
                    <div class="space-y-8">

                        {{-- 01 Acceptance --}}
                        <section>

                            <div class="flex items-start gap-4">

                                <div
                                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-100 text-blue-700">
                                    <i class="fa-solid fa-handshake text-lg"></i>
                                </div>

                                <div class="flex-1">

                                    <h3 class="text-lg font-bold text-slate-900">
                                        01. {{ __('home.acceptance') }}
                                    </h3>

                                    <p class="mt-2 text-sm leading-7 text-slate-600">
                                        {{ __('home.by_accessing') }}
                                    </p>

                                    <p class="mt-3 text-sm leading-7 text-slate-600">
                                        {{ __('home.if_you_do') }}
                                    </p>

                                </div>

                            </div>

                        </section>


                        <div class="border-t border-slate-200"></div>


                        {{-- 02 Services --}}
                        <section>

                            <div class="flex items-start gap-4">

                                <div
                                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-cyan-100 text-cyan-700">
                                    <i class="fa-solid fa-layer-group text-lg"></i>
                                </div>

                                <div class="flex-1">

                                    <h3 class="text-lg font-bold text-slate-900">
                                        02. {{ __('home.bims_services') }}
                                    </h3>

                                    <p class="mt-2 text-sm leading-7 text-slate-600">
                                        {{ __('home.bims_is_a_business') }}
                                    </p>

                                    <p class="mt-3 text-sm leading-7 text-slate-600">
                                        {{ __('home.depending_on') }}
                                    </p>

                                    <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-3">

                                        @php
                                            $services = [
                                                ['icon' => 'fa-box-open', 'name' => __('home.product_management')],
                                                ['icon' => 'fa-warehouse', 'name' => __('home.inventory_management')],
                                                [
                                                    'icon' => 'fa-cart-shopping',
                                                    'name' => __('home.purchase_management'),
                                                ],
                                                [
                                                    'icon' => 'fa-file-invoice-dollar',
                                                    'name' => __('home.sales_billing'),
                                                ],
                                                ['icon' => 'fa-chart-pie', 'name' => __('home.business_reports')],
                                                ['icon' => 'fa-building', 'name' => __('home.company_branch')],
                                            ];
                                        @endphp

                                        @foreach ($services as $service)
                                            <div
                                                class="flex items-center gap-3 rounded-xl border border-slate-200 bg-white p-3">
                                                <i class="fa-solid {{ $service['icon'] }} text-cyan-600"></i>
                                                <span class="text-sm font-medium text-slate-700">
                                                    {{ $service['name'] }}
                                                </span>
                                            </div>
                                        @endforeach

                                    </div>

                                    <p class="mt-4 text-sm leading-7 text-slate-600">
                                        {{ __('home.we_reserve') }}
                                    </p>

                                </div>

                            </div>

                        </section>


                        <div class="border-t border-slate-200"></div>


                        {{-- 03 Account --}}
                        <section>

                            <div class="flex items-start gap-4">

                                <div
                                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
                                    <i class="fa-solid fa-user-lock text-lg"></i>
                                </div>

                                <div class="flex-1">

                                    <h3 class="text-lg font-bold text-slate-900">
                                        03. {{ __('home.user_account_register') }}
                                    </h3>

                                    <p class="mt-2 text-sm leading-7 text-slate-600">
                                        {{ __('home.to_access') }}
                                    </p>

                                    <p class="mt-3 text-sm font-semibold text-slate-800">
                                        {{ __('home.you_agree') }}
                                    </p>

                                    <ul class="mt-3 space-y-3 text-sm text-slate-600">

                                        <li class="flex gap-3">
                                            <i class="fa-solid fa-check-circle mt-1 text-emerald-600"></i>
                                            <span>{{ __('home.provide_accurate') }}</span>
                                        </li>

                                        <li class="flex gap-3">
                                            <i class="fa-solid fa-check-circle mt-1 text-emerald-600"></i>
                                            <span>{{ __('home.keep_your') }}</span>
                                        </li>

                                        <li class="flex gap-3">
                                            <i class="fa-solid fa-check-circle mt-1 text-emerald-600"></i>
                                            <span>{{ __('home.maintain') }}</span>
                                        </li>

                                        <li class="flex gap-3">
                                            <i class="fa-solid fa-check-circle mt-1 text-emerald-600"></i>
                                            <span>{{ __('home.notify') }}</span>
                                        </li>

                                        <li class="flex gap-3">
                                            <i class="fa-solid fa-check-circle mt-1 text-emerald-600"></i>
                                            <span>{{ __('home.ensure') }}</span>
                                        </li>

                                    </ul>

                                </div>

                            </div>

                        </section>


                        <div class="border-t border-slate-200"></div>


                        {{-- 04 Subscription --}}
                        <section>

                            <div class="flex items-start gap-4">

                                <div
                                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-purple-100 text-purple-700">
                                    <i class="fa-solid fa-cubes-stacked text-lg"></i>
                                </div>

                                <div class="flex-1">

                                    <h3 class="text-lg font-bold text-slate-900">
                                        04. {{ __('home.subscription') }}
                                    </h3>

                                    <p class="mt-2 text-sm leading-7 text-slate-600">
                                        {{ __('home.bims_may_offer') }}
                                    </p>

                                    <div class="mt-4 rounded-xl border border-slate-200 bg-white p-5">

                                        <h4 class="font-bold text-slate-800">
                                            {{ __('home.subscription_conditions') }}
                                        </h4>

                                        <ul class="mt-3 space-y-3 text-sm text-slate-600">

                                            <li class="flex gap-3">
                                                <i class="fa-solid fa-check-circle mt-1 text-purple-600"></i>
                                                <span>{{ __('home.each_package') }}</span>
                                            </li>

                                            <li class="flex gap-3">
                                                <i class="fa-solid fa-check-circle mt-1 text-purple-600"></i>
                                                <span>{{ __('home.package_limits') }}</span>
                                            </li>

                                            <li class="flex gap-3">
                                                <i class="fa-solid fa-check-circle mt-1 text-purple-600"></i>
                                                <span>{{ __('home.access_to') }}</span>
                                            </li>

                                            <li class="flex gap-3">
                                                <i class="fa-solid fa-check-circle mt-1 text-purple-600"></i>
                                                <span>{{ __('home.upgrades') }}</span>
                                            </li>

                                        </ul>

                                    </div>

                                    <p class="mt-3 text-sm leading-7 text-slate-600">
                                        {{ __('home.we_will') }}
                                    </p>

                                </div>

                            </div>

                        </section>


                        <div class="border-t border-slate-200"></div>


                        {{-- 05 Payment --}}
                        <section>

                            <div class="flex items-start gap-4">

                                <div
                                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-orange-100 text-orange-700">
                                    <i class="fa-solid fa-credit-card text-lg"></i>
                                </div>

                                <div class="flex-1">

                                    <h3 class="text-lg font-bold text-slate-900">
                                        05. {{ __('home.payment') }}
                                    </h3>

                                    <p class="mt-2 text-sm leading-7 text-slate-600">
                                        {{ __('home.paid_bims') }}
                                    </p>

                                    <ul class="mt-4 space-y-3 text-sm text-slate-600">

                                        <li class="flex gap-3">
                                            <i class="fa-solid fa-check-circle mt-1 text-orange-600"></i>
                                            <span>{{ __('home.subscription_prices') }}</span>
                                        </li>

                                        <li class="flex gap-3">
                                            <i class="fa-solid fa-check-circle mt-1 text-orange-600"></i>
                                            <span>{{ __('home.payments_are') }}</span>
                                        </li>

                                        <li class="flex gap-3">
                                            <i class="fa-solid fa-check-circle mt-1 text-orange-600"></i>
                                            <span>{{ __('home.users_are') }}</span>
                                        </li>

                                        <li class="flex gap-3">
                                            <i class="fa-solid fa-check-circle mt-1 text-orange-600"></i>
                                            <span>{{ __('home.applicable') }}</span>
                                        </li>

                                    </ul>

                                    <p class="mt-4 text-sm leading-7 text-slate-600">
                                        {{ __('home.any_refound') }}
                                    </p>

                                </div>

                            </div>

                        </section>


                        <div class="border-t border-slate-200"></div>


                        {{-- 06 Responsibilities --}}
                        <section>

                            <div class="flex items-start gap-4">

                                <div
                                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-teal-100 text-teal-700">
                                    <i class="fa-solid fa-list-check text-lg"></i>
                                </div>

                                <div class="flex-1">

                                    <h3 class="text-lg font-bold text-slate-900">
                                        06. {{ __('home.user_responsibility') }}
                                    </h3>

                                    <p class="mt-2 text-sm leading-7 text-slate-600">
                                        {{ __('home.users_are_responsible') }}
                                    </p>

                                    <ul class="mt-4 space-y-3 text-sm text-slate-600">

                                        <li class="flex gap-3">
                                            <i class="fa-solid fa-check-circle mt-1 text-teal-600"></i>
                                            <span>{{ __('home.maintain_accurate') }}</span>
                                        </li>

                                        <li class="flex gap-3">
                                            <i class="fa-solid fa-check-circle mt-1 text-teal-600"></i>
                                            <span>{{ __('home.ensure_appropriate') }}</span>
                                        </li>

                                        <li class="flex gap-3">
                                            <i class="fa-solid fa-check-circle mt-1 text-teal-600"></i>
                                            <span>{{ __('home.maintain_independent') }}</span>
                                        </li>

                                        <li class="flex gap-3">
                                            <i class="fa-solid fa-check-circle mt-1 text-teal-600"></i>
                                            <span>{{ __('home.use_bims') }}</span>
                                        </li>

                                    </ul>

                                </div>

                            </div>

                        </section>


                        <div class="border-t border-slate-200"></div>


                        {{-- 07 Acceptable Use --}}
                        <section>

                            <div class="flex items-start gap-4">

                                <div
                                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-rose-100 text-rose-700">
                                    <i class="fa-solid fa-ban text-lg"></i>
                                </div>

                                <div class="flex-1">

                                    <h3 class="text-lg font-bold text-slate-900">
                                        07. {{ __('home.acceptable') }}
                                    </h3>

                                    <p class="mt-2 text-sm leading-7 text-slate-600">
                                        {{ __('home.you_must') }}
                                    </p>

                                    <p class="mt-3 text-sm font-semibold text-slate-800">
                                        {{ __('home.prohibited') }}
                                    </p>

                                    <ul class="mt-3 space-y-3 text-sm text-slate-600">

                                        <li class="flex gap-3">
                                            <i class="fa-solid fa-xmark mt-1 text-rose-600"></i>
                                            <span>{{ __('home.attempting') }}</span>
                                        </li>

                                        <li class="flex gap-3">
                                            <i class="fa-solid fa-xmark mt-1 text-rose-600"></i>
                                            <span>{{ __('home.uploading') }}</span>
                                        </li>

                                        <li class="flex gap-3">
                                            <i class="fa-solid fa-xmark mt-1 text-rose-600"></i>
                                            <span>{{ __('home.interfering') }}</span>
                                        </li>

                                        <li class="flex gap-3">
                                            <i class="fa-solid fa-xmark mt-1 text-rose-600"></i>
                                            <span>{{ __('home.using_the') }}</span>
                                        </li>

                                        <li class="flex gap-3">
                                            <i class="fa-solid fa-xmark mt-1 text-rose-600"></i>
                                            <span>{{ __('home.copying') }}</span>
                                        </li>

                                    </ul>

                                </div>

                            </div>

                        </section>


                        <div class="border-t border-slate-200"></div>


                        {{-- 08 Data Ownership --}}
                        <section>

                            <div class="flex items-start gap-4">

                                <div
                                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-indigo-100 text-indigo-700">
                                    <i class="fa-solid fa-database text-lg"></i>
                                </div>

                                <div class="flex-1">

                                    <h3 class="text-lg font-bold text-slate-900">
                                        08. {{ __('home.data_ownership') }}
                                    </h3>

                                    <p class="mt-2 text-sm leading-7 text-slate-600">
                                        {{ __('home.subject_to_applicable') }}
                                    </p>

                                    <p class="mt-3 text-sm leading-7 text-slate-600">
                                        {{ __('home.comits_does') }}
                                    </p>

                                    <p class="mt-3 text-sm leading-7 text-slate-600">
                                        {{ __('home.we_process') }}
                                    </p>

                                    <a href="#"
                                        class="inline-flex items-center gap-2 mt-4 text-sm font-semibold text-cyan-700 hover:text-cyan-900">

                                        {{ __('home.read_our') }}
                                        <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>

                                    </a>

                                </div>

                            </div>

                        </section>


                        <div class="border-t border-slate-200"></div>


                        {{-- 09 Intellectual Property --}}
                        <section>

                            <div class="flex items-start gap-4">

                                <div
                                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                                    <i class="fa-solid fa-copyright text-lg"></i>
                                </div>

                                <div class="flex-1">

                                    <h3 class="text-lg font-bold text-slate-900">
                                        09. {{ __('home.intellectual') }}
                                    </h3>

                                    <p class="mt-2 text-sm leading-7 text-slate-600">
                                        {{ __('home.the_bims') }}
                                    </p>

                                    <p class="mt-3 text-sm leading-7 text-slate-600">
                                        {{ __('home.users_are_granted') }}
                                    </p>

                                    <p class="mt-3 text-sm leading-7 text-slate-600">
                                        {{ __('home.no_ownership') }}
                                    </p>

                                </div>

                            </div>

                        </section>


                        <div class="border-t border-slate-200"></div>


                        {{-- 10 Availability --}}
                        <section>

                            <div class="flex items-start gap-4">

                                <div
                                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-sky-100 text-sky-700">
                                    <i class="fa-solid fa-server text-lg"></i>
                                </div>

                                <div class="flex-1">

                                    <h3 class="text-lg font-bold text-slate-900">
                                        10. {{ __('home.service') }}
                                    </h3>

                                    <p class="mt-2 text-sm leading-7 text-slate-600">
                                        {{ __('home.we_aim') }}
                                    </p>

                                    <p class="mt-3 text-sm leading-7 text-slate-600">
                                        {{ __('home.access_may') }}
                                    </p>

                                </div>

                            </div>

                        </section>


                        <div class="border-t border-slate-200"></div>


                        {{-- 11 Liability --}}
                        <section>

                            <div class="flex items-start gap-4">

                                <div
                                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-orange-100 text-orange-700">
                                    <i class="fa-solid fa-scale-balanced text-lg"></i>
                                </div>

                                <div class="flex-1">

                                    <h3 class="text-lg font-bold text-slate-900">
                                        11. {{ __('home.limitation') }}
                                    </h3>

                                    <p class="mt-2 text-sm leading-7 text-slate-600">
                                        {{ __('home.bims_is_provided') }}
                                    </p>

                                    <p class="mt-3 text-sm leading-7 text-slate-600">
                                        {{ __('home.to_the_content') }}
                                    </p>

                                    <p class="mt-3 text-sm leading-7 text-slate-600">
                                        {{ __('home.nothing') }}
                                    </p>

                                </div>

                            </div>

                        </section>


                        <div class="border-t border-slate-200"></div>


                        {{-- 12 Suspension --}}
                        <section>

                            <div class="flex items-start gap-4">

                                <div
                                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-rose-100 text-rose-700">
                                    <i class="fa-solid fa-user-slash text-lg"></i>
                                </div>

                                <div class="flex-1">

                                    <h3 class="text-lg font-bold text-slate-900">
                                        12. {{ __('home.suspension') }}
                                    </h3>

                                    <p class="mt-2 text-sm leading-7 text-slate-600">
                                        {{ __('home.we_may_restrict') }}
                                    </p>

                                    <ul class="mt-4 space-y-3 text-sm text-slate-600">

                                        <li class="flex gap-3">
                                            <i class="fa-solid fa-check-circle mt-1 text-rose-600"></i>
                                            <span>{{ __('home.these_terms_are') }}</span>
                                        </li>

                                        <li class="flex gap-3">
                                            <i class="fa-solid fa-check-circle mt-1 text-rose-600"></i>
                                            <span>{{ __('home.there_is') }}</span>
                                        </li>

                                        <li class="flex gap-3">
                                            <i class="fa-solid fa-check-circle mt-1 text-rose-600"></i>
                                            <span>{{ __('home.a_subscription') }}</span>
                                        </li>

                                        <li class="flex gap-3">
                                            <i class="fa-solid fa-check-circle mt-1 text-rose-600"></i>
                                            <span>{{ __('home.required') }}</span>
                                        </li>

                                    </ul>

                                    <p class="mt-4 text-sm leading-7 text-slate-600">
                                        {{ __('home.where') }}
                                    </p>

                                </div>

                            </div>

                        </section>


                        <div class="border-t border-slate-200"></div>


                        {{-- 13 Changes --}}
                        <section>

                            <div class="flex items-start gap-4">

                                <div
                                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-teal-100 text-teal-700">
                                    <i class="fa-solid fa-arrows-rotate text-lg"></i>
                                </div>

                                <div class="flex-1">

                                    <h3 class="text-lg font-bold text-slate-900">
                                        13. {{ __('home.changes') }}
                                    </h3>

                                    <p class="mt-2 text-sm leading-7 text-slate-600">
                                        {{ __('home.we_may_update') }}
                                    </p>

                                    <p class="mt-3 text-sm leading-7 text-slate-600">
                                        {{ __('home.updated') }}
                                    </p>

                                </div>

                            </div>

                        </section>


                        <div class="border-t border-slate-200"></div>


                        {{-- 14 Governing Law --}}
                        <section>

                            <div class="flex items-start gap-4">

                                <div
                                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
                                    <i class="fa-solid fa-gavel text-lg"></i>
                                </div>

                                <div class="flex-1">

                                    <h3 class="text-lg font-bold text-slate-900">
                                        14. {{ __('home.governing') }}
                                    </h3>

                                    <p class="mt-2 text-sm leading-7 text-slate-600">
                                        {{ __('home.these_terms_are_intended') }}
                                    </p>

                                    <p class="mt-3 text-sm leading-7 text-slate-600">
                                        {{ __('home.any_dispute') }}
                                    </p>

                                </div>

                            </div>

                        </section>

                    </div>


                    {{-- Contact Section --}}
                    <section class="mt-12">

                        <div
                            class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-slate-900 to-cyan-950 p-6 sm:p-8">

                            <div class="absolute -right-12 -bottom-20 h-56 w-56 rounded-full bg-cyan-400/10 blur-2xl">
                            </div>

                            <div class="relative z-10">

                                <div
                                    class="flex h-12 w-12 items-center justify-center rounded-xl bg-cyan-400/15 text-cyan-300">
                                    <i class="fa-solid fa-headset text-xl"></i>
                                </div>

                                <h3 class="mt-5 text-2xl font-extrabold text-white">
                                    {{ __('common.contact_us') }}
                                </h3>

                                <p class="mt-3 text-sm leading-7 text-slate-300">
                                    {{ __('home.if_you_have') }}
                                </p>

                                {{-- Update with your official contact details --}}
                                <div class="mt-6 space-y-3">
                                    <a href="mailto:sales@comitsbd.com"
                                        class="flex items-center gap-3 text-sm text-cyan-300 hover:text-white transition-colors">
                                        <i class="fa-solid fa-envelope"></i>
                                        sales@comitsbd.com
                                    </a>
                                    <a href="https://comitsbd.com" target="_blank" rel="noopener noreferrer"
                                        class="flex items-center gap-3 text-sm text-cyan-300 hover:text-white transition-colors">

                                        <i class="fa-solid fa-globe"></i>
                                        www.comitsbd.com
                                    </a>
                                </div>
                                <p class="mt-6 border-t border-white/10 pt-5 text-xs text-slate-400">
                                    {{ __('home.bims_with_full_meaning') }}
                                    <br>
                                    {{ __('home.developed_by_comits') }}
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
                    <button type="button" id="closeTermsConditionsBottom"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-slate-900 px-6 py-3 text-sm font-bold text-white transition-all duration-300 hover:bg-cyan-600">
                        <i class="fa-solid fa-check"></i>
                        {{ __('home.got_it') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
{{-- ================= END TERMS & CONDITIONS MODAL ================= --}}
