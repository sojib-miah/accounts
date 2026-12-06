{{-- ================= PRIVACY POLICY MODAL ================= --}}
<div id="privacyPolicyModal" class="fixed inset-0 z-[9999] invisible opacity-0 transition-all duration-300" role="dialog"
    aria-modal="true" aria-labelledby="privacyPolicyTitle" aria-hidden="true">

    {{-- Overlay --}}
    <div id="privacyPolicyOverlay" class="absolute inset-0 bg-slate-950/80 backdrop-blur-md">
    </div>

    {{-- Modal Wrapper --}}
    <div class="relative flex min-h-full items-center justify-center p-3 sm:p-5">

        {{-- Modal Content --}}
        <div id="privacyPolicyContent" tabindex="-1"
            class="relative flex w-full max-w-5xl max-h-[92vh] flex-col overflow-hidden rounded-2xl sm:rounded-3xl bg-white shadow-2xl scale-95 translate-y-5 transition-all duration-300">

            {{-- Header --}}
            <div
                class="relative shrink-0 overflow-hidden bg-gradient-to-br from-slate-950 via-slate-900 to-cyan-950 px-5 py-8 sm:px-10 sm:py-10">

                {{-- Background Decoration --}}
                <div class="absolute -top-24 -right-20 h-72 w-72 rounded-full bg-cyan-500/10 blur-3xl"></div>
                <div class="absolute -bottom-32 -left-20 h-72 w-72 rounded-full bg-blue-500/10 blur-3xl"></div>

                <div class="relative z-10">

                    {{-- Close Button --}}
                    <button type="button" id="closePrivacyPolicy" aria-label="{{ __('common.close_privacy_policy') }}"
                        class="absolute -top-3 -right-2 sm:top-0 sm:right-0 flex h-10 w-10 items-center justify-center rounded-full bg-white/10 text-white hover:bg-white/20 hover:rotate-90 transition-all duration-300">

                        <i class="fa-solid fa-xmark text-lg"></i>
                    </button>

                    {{-- Brand --}}
                    <div class="flex items-center gap-3 mb-6">

                        <div
                            class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-cyan-400 to-blue-600 shadow-lg shadow-cyan-500/20">
                            <i class="fa-solid fa-shield-halved text-2xl text-white"></i>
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

                    {{-- Title --}}
                    <span
                        class="inline-flex items-center gap-2 rounded-full border border-cyan-400/30 bg-cyan-400/10 px-4 py-1.5 text-xs font-semibold uppercase tracking-wider text-cyan-300">
                        <i class="fa-solid fa-lock"></i>
                        {{ __('home.your_privacy') }}
                    </span>

                    <h2 id="privacyPolicyTitle" class="mt-5 text-2xl font-extrabold leading-tight text-white">
                        {{ __('home.privacy') }}
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-300 to-blue-400">
                            {{ __('home.policy') }}
                        </span>
                    </h2>

                    <p class="mt-4 max-w-2xl text-sm sm:text-base leading-7 text-slate-300">
                        {{ __('home.your_trust') }}
                    </p>

                    <div class="mt-6 flex flex-wrap items-center gap-3 text-xs text-slate-300">

                        <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-2">
                            <i class="fa-solid fa-shield-halved text-cyan-400"></i>
                            {{ __('home.data_protection') }}
                        </span>

                        <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-2">
                            <i class="fa-solid fa-user-shield text-cyan-400"></i>
                            {{ __('home.privacy_security') }}
                        </span>

                    </div>

                </div>
            </div>


            {{-- Modal Body --}}
            <div class="flex-1 overflow-y-auto overscroll-contain bg-slate-50">

                <div class="px-5 py-8 sm:px-10 sm:py-10">

                    {{-- Introduction --}}
                    <section class="mb-10">

                        <div
                            class="rounded-2xl border border-cyan-100 bg-gradient-to-br from-cyan-50 to-blue-50 p-5 sm:p-7">

                            <div class="flex items-center gap-3 mb-4">

                                <div
                                    class="flex h-11 w-11 items-center justify-center rounded-xl bg-white text-cyan-700 shadow-sm">
                                    <i class="fa-solid fa-file-shield text-xl"></i>
                                </div>

                                <h3 class="text-xl font-extrabold text-slate-900">
                                    {{ __('home.introduction') }}
                                </h3>

                            </div>

                            <p class="text-sm sm:text-base leading-8 text-slate-600">
                                {{ __('home.introduction_desc_one') }}
                            </p>

                            <p class="mt-3 text-sm sm:text-base leading-8 text-slate-600">
                                {{ __('home.introduction_desc_two') }}
                            </p>

                        </div>

                    </section>


                    {{-- Policy Sections --}}
                    <div class="space-y-8">

                        {{-- 01 Information Collection --}}
                        <section>

                            <div class="flex items-start gap-4">

                                <div
                                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-100 text-blue-700">
                                    <i class="fa-solid fa-database text-lg"></i>
                                </div>

                                <div class="flex-1">

                                    <h3 class="text-lg font-bold text-slate-900">
                                        01. {{ __('home.information') }}
                                    </h3>

                                    <p class="mt-2 text-sm leading-7 text-slate-600">
                                        {{ __('home.depending_on') }}
                                    </p>

                                    <ul class="mt-4 space-y-3">

                                        <li class="flex gap-3 text-sm text-slate-600">
                                            <i class="fa-solid fa-check-circle mt-1 text-cyan-600"></i>
                                            <span>
                                                <strong
                                                    class="text-slate-800">{{ __('home.personal_information') }}</strong>
                                                {{ __('home.name_email') }}
                                            </span>
                                        </li>

                                        <li class="flex gap-3 text-sm text-slate-600">
                                            <i class="fa-solid fa-check-circle mt-1 text-cyan-600"></i>
                                            <span>
                                                <strong
                                                    class="text-slate-800">{{ __('home.business_information') }}</strong>
                                                {{ __('home.company_detailes') }}
                                            </span>
                                        </li>

                                        <li class="flex gap-3 text-sm text-slate-600">
                                            <i class="fa-solid fa-check-circle mt-1 text-cyan-600"></i>
                                            <span>
                                                <strong
                                                    class="text-slate-800">{{ __('home.tecnical_information') }}</strong>
                                                {{ __('home.ip_address') }}
                                            </span>
                                        </li>

                                        <li class="flex gap-3 text-sm text-slate-600">
                                            <i class="fa-solid fa-check-circle mt-1 text-cyan-600"></i>
                                            <span>
                                                <strong
                                                    class="text-slate-800">{{ __('home.communication_information') }}</strong>
                                                {{ __('home.messages') }}
                                            </span>
                                        </li>

                                    </ul>

                                </div>

                            </div>

                        </section>


                        <div class="border-t border-slate-200"></div>


                        {{-- 02 How We Use Information --}}
                        <section>

                            <div class="flex items-start gap-4">

                                <div
                                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
                                    <i class="fa-solid fa-gears text-lg"></i>
                                </div>

                                <div class="flex-1">

                                    <h3 class="text-lg font-bold text-slate-900">
                                        02. {{ __('home.how_we_use') }}
                                    </h3>

                                    <p class="mt-2 text-sm leading-7 text-slate-600">
                                        {{ __('home.information_may') }}
                                    </p>

                                    <ul class="mt-4 space-y-3 text-sm text-slate-600">

                                        <li class="flex gap-3">
                                            <i class="fa-solid fa-check-circle mt-1 text-emerald-600"></i>
                                            <span>{{ __('home.to_create') }}</span>
                                        </li>

                                        <li class="flex gap-3">
                                            <i class="fa-solid fa-check-circle mt-1 text-emerald-600"></i>
                                            <span>{{ __('home.to_provide') }}</span>
                                        </li>

                                        <li class="flex gap-3">
                                            <i class="fa-solid fa-check-circle mt-1 text-emerald-600"></i>
                                            <span>{{ __('home.to_process') }}</span>
                                        </li>

                                        <li class="flex gap-3">
                                            <i class="fa-solid fa-check-circle mt-1 text-emerald-600"></i>
                                            <span>{{ __('home.to_provide_customer') }}</span>
                                        </li>

                                        <li class="flex gap-3">
                                            <i class="fa-solid fa-check-circle mt-1 text-emerald-600"></i>
                                            <span>{{ __('home.to_improve_functionality') }}</span>
                                        </li>

                                        <li class="flex gap-3">
                                            <i class="fa-solid fa-check-circle mt-1 text-emerald-600"></i>
                                            <span>{{ __('home.to_protect') }}</span>
                                        </li>

                                    </ul>

                                </div>

                            </div>

                        </section>


                        <div class="border-t border-slate-200"></div>


                        {{-- 03 Data Security --}}
                        <section>

                            <div class="flex items-start gap-4">

                                <div
                                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-purple-100 text-purple-700">
                                    <i class="fa-solid fa-shield-halved text-lg"></i>
                                </div>

                                <div class="flex-1">

                                    <h3 class="text-lg font-bold text-slate-900">
                                        03. {{ __('home.data_protection') }}
                                    </h3>

                                    <p class="mt-2 text-sm leading-7 text-slate-600">
                                        {{ __('home.we_take') }}
                                    </p>

                                    <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-3">

                                        <div class="rounded-xl bg-white border border-slate-200 p-4">
                                            <i class="fa-solid fa-user-lock text-xl text-purple-600"></i>
                                            <h4 class="mt-2 text-sm font-bold text-slate-800">
                                                {{ __('home.access_control') }}
                                            </h4>
                                            <p class="mt-1 text-xs leading-6 text-slate-500">
                                                {{ __('home.access_permissions') }}
                                            </p>
                                        </div>

                                        <div class="rounded-xl bg-white border border-slate-200 p-4">
                                            <i class="fa-solid fa-server text-xl text-purple-600"></i>
                                            <h4 class="mt-2 text-sm font-bold text-slate-800">
                                                {{ __('home.system_protection') }}
                                            </h4>
                                            <p class="mt-1 text-xs leading-6 text-slate-500">
                                                {{ __('home.appropriate') }}
                                            </p>
                                        </div>

                                    </div>

                                    <p class="mt-4 text-xs leading-6 text-slate-500">
                                        {{ __('home.no_method') }}
                                    </p>

                                </div>

                            </div>

                        </section>


                        <div class="border-t border-slate-200"></div>


                        {{-- 04 Cookies --}}
                        <section>

                            <div class="flex items-start gap-4">

                                <div
                                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-orange-100 text-orange-700">
                                    <i class="fa-solid fa-cookie-bite text-lg"></i>
                                </div>

                                <div class="flex-1">

                                    <h3 class="text-lg font-bold text-slate-900">
                                        04. {{ __('home.cookies') }}
                                    </h3>

                                    <p class="mt-2 text-sm leading-7 text-slate-600">
                                        {{ __('home.bims_may') }}
                                    </p>

                                    <p class="mt-3 text-sm leading-7 text-slate-600">
                                        {{ __('home.you_can') }}
                                    </p>

                                </div>

                            </div>

                        </section>


                        <div class="border-t border-slate-200"></div>


                        {{-- 05 Information Sharing --}}
                        <section>

                            <div class="flex items-start gap-4">

                                <div
                                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-cyan-100 text-cyan-700">
                                    <i class="fa-solid fa-share-nodes text-lg"></i>
                                </div>

                                <div class="flex-1">

                                    <h3 class="text-lg font-bold text-slate-900">
                                        05. {{ __('home.information') }}
                                    </h3>

                                    <p class="mt-2 text-sm leading-7 text-slate-600">
                                        {{ __('home.we_do') }}
                                    </p>

                                    <ul class="mt-4 space-y-3 text-sm text-slate-600">

                                        <li class="flex gap-3">
                                            <i class="fa-solid fa-check-circle mt-1 text-cyan-600"></i>
                                            <span>
                                                {{ __('home.with_service') }}
                                            </span>
                                        </li>

                                        <li class="flex gap-3">
                                            <i class="fa-solid fa-check-circle mt-1 text-cyan-600"></i>
                                            <span>
                                                {{ __('home.when_required') }}
                                            </span>
                                        </li>

                                        <li class="flex gap-3">
                                            <i class="fa-solid fa-check-circle mt-1 text-cyan-600"></i>
                                            <span>
                                                {{ __('home.to_protect') }}
                                            </span>
                                        </li>

                                    </ul>

                                </div>

                            </div>

                        </section>


                        <div class="border-t border-slate-200"></div>


                        {{-- 06 Data Retention --}}
                        <section>

                            <div class="flex items-start gap-4">

                                <div
                                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-indigo-100 text-indigo-700">
                                    <i class="fa-solid fa-clock-rotate-left text-lg"></i>
                                </div>

                                <div class="flex-1">

                                    <h3 class="text-lg font-bold text-slate-900">
                                        06. {{ __('home.data_retention') }}
                                    </h3>

                                    <p class="mt-2 text-sm leading-7 text-slate-600">
                                        {{ __('home.we_return') }}
                                    </p>

                                    <p class="mt-3 text-sm leading-7 text-slate-600">
                                        {{ __('home.when_information') }}
                                    </p>

                                </div>

                            </div>

                        </section>


                        <div class="border-t border-slate-200"></div>


                        {{-- 07 User Rights --}}
                        <section>

                            <div class="flex items-start gap-4">

                                <div
                                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-pink-100 text-pink-700">
                                    <i class="fa-solid fa-user-check text-lg"></i>
                                </div>

                                <div class="flex-1">

                                    <h3 class="text-lg font-bold text-slate-900">
                                        07. {{ __('home.your_privacy_rights') }}
                                    </h3>

                                    <p class="mt-2 text-sm leading-7 text-slate-600">
                                        {{ __('home.subject_to') }}
                                    </p>

                                    <ul class="mt-4 space-y-3 text-sm text-slate-600">

                                        <li class="flex gap-3">
                                            <i class="fa-solid fa-check-circle mt-1 text-pink-600"></i>
                                            <span>{{ __('home.request_access') }}</span>
                                        </li>

                                        <li class="flex gap-3">
                                            <i class="fa-solid fa-check-circle mt-1 text-pink-600"></i>
                                            <span>{{ __('home.request_correction') }}</span>
                                        </li>

                                        <li class="flex gap-3">
                                            <i class="fa-solid fa-check-circle mt-1 text-pink-600"></i>
                                            <span>{{ __('home.request_deletion') }}</span>
                                        </li>

                                        <li class="flex gap-3">
                                            <i class="fa-solid fa-check-circle mt-1 text-pink-600"></i>
                                            <span>{{ __('home.withdrow') }}</span>
                                        </li>

                                    </ul>

                                    <p class="mt-3 text-xs leading-6 text-slate-500">
                                        {{ __('home.certain') }}
                                    </p>

                                </div>

                            </div>

                        </section>


                        <div class="border-t border-slate-200"></div>


                        {{-- 08 Third Party Services --}}
                        <section>

                            <div class="flex items-start gap-4">

                                <div
                                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                                    <i class="fa-solid fa-link text-lg"></i>
                                </div>

                                <div class="flex-1">

                                    <h3 class="text-lg font-bold text-slate-900">
                                        08. {{ __('home.third_party') }}
                                    </h3>

                                    <p class="mt-2 text-sm leading-7 text-slate-600">
                                        {{ __('home.bims_may') }}
                                    </p>

                                    <p class="mt-3 text-sm leading-7 text-slate-600">
                                        {{ __('home.these_services') }}
                                    </p>

                                </div>

                            </div>

                        </section>


                        <div class="border-t border-slate-200"></div>


                        {{-- 09 Children's Privacy --}}
                        <section>

                            <div class="flex items-start gap-4">

                                <div
                                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-rose-100 text-rose-700">
                                    <i class="fa-solid fa-children text-lg"></i>
                                </div>

                                <div class="flex-1">

                                    <h3 class="text-lg font-bold text-slate-900">
                                        09. {{ __('home.childran') }}
                                    </h3>

                                    <p class="mt-2 text-sm leading-7 text-slate-600">
                                        {{ __('home.bims_is_a') }}
                                    </p>

                                </div>

                            </div>

                        </section>


                        <div class="border-t border-slate-200"></div>


                        {{-- 10 Policy Updates --}}
                        <section>

                            <div class="flex items-start gap-4">

                                <div
                                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-teal-100 text-teal-700">
                                    <i class="fa-solid fa-arrows-rotate text-lg"></i>
                                </div>

                                <div class="flex-1">

                                    <h3 class="text-lg font-bold text-slate-900">
                                        10. {{ __('home.changes_to') }}
                                    </h3>

                                    <p class="mt-2 text-sm leading-7 text-slate-600">
                                        {{ __('home.we_may') }}
                                    </p>

                                    <p class="mt-3 text-sm leading-7 text-slate-600">
                                        {{ __('home.any_update') }}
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
                                    <i class="fa-solid fa-envelope-open-text text-xl"></i>
                                </div>

                                <h3 class="mt-5 text-2xl font-extrabold text-white">
                                    {{ __('home.contact_us') }}
                                </h3>

                                <p class="mt-3 text-sm leading-7 text-slate-300">
                                    {{ __('home.questions') }}
                                </p>

                                <div class="mt-6 space-y-3">

                                    {{-- Update email if necessary --}}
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
                                    {{ __('home.bims_business') }}
                                    <br>
                                    {{ __('home.developed_by_comits') }}
                                </p>

                            </div>

                        </div>

                    </section>

                </div>

            </div>


            {{-- Footer --}}
            <div class="shrink-0 border-t border-slate-200 bg-white px-5 py-4 sm:px-8">

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

                    <p class="text-xs text-slate-500 text-center sm:text-left">
                        © {{ date('Y') }} {{ __('home.bims') }}. {{ __('home.developed_by') }}
                        <span class="font-bold text-slate-800">{{ __('home.comits') }}</span>.
                    </p>

                    <button type="button" id="closePrivacyPolicyBottom"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-slate-900 px-6 py-3 text-sm font-bold text-white transition-all duration-300 hover:bg-cyan-600">

                        <i class="fa-solid fa-check"></i>
                        {{ __('home.got_it') }}
                    </button>

                </div>

            </div>

        </div>

    </div>

</div>
{{-- ================= END PRIVACY POLICY MODAL ================= --}}
