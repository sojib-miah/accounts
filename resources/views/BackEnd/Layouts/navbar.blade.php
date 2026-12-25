<nav class="layout-navbar navbar-detached navbar navbar-expand-xl align-items-center bg-navbar-theme ms-5"
    id="layout-navbar">
    <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0   d-xl-none ">
        <a class="nav-item nav-link px-0 me-xl-6" href="javascript:void(0)">
            <i class="icon-base ti tabler-menu-2 icon-md"></i>
        </a>
    </div>

    <div class="navbar-nav-right d-flex flex-wrap gap-2 align-items-center justify-content-end" id="navbar-collapse">
        <!-- Search -->
        <div class="navbar-nav align-items-center">
            <div class="nav-item navbar-search-wrapper px-md-0 px-2 mb-0">
                <a class="nav-item nav-link search-toggler d-flex flex-wrap gap-2 align-items-center px-0"
                    href="javascript:void(0);">
                    <span class="d-inline-block text-body-secondary fw-normal" id="autocomplete"></span>
                    {{ __('common.welcome') }} {{ Auth::user()->name ?? '' }}
                </a>
            </div>
        </div>

        <!-- /Search -->

        <ul class="navbar-nav flex-row align-items-center ms-md-auto">
            <li class="nav-item dropdown-language dropdown me-2 me-xl-0">
                <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                    {{-- <i class="icon-base ti tabler-language icon-22px text-heading"></i> --}}
                    {{ app()->getLocale() === 'bn' ? 'বাংলা' : 'English' }}
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <form action="{{ route('language.switch', 'en') }}" method="POST">
                            @csrf
                            <button type="submit"
                                class="dropdown-item {{ app()->getLocale() === 'en' ? 'active' : '' }}">
                                <span>🇬🇧 English</span>
                                @if (app()->getLocale() === 'en')
                                    <i class="fa fa-check float-end mt-1"></i>
                                @endif
                            </button>
                        </form>
                    </li>
                    <li>
                        <form action="{{ route('language.switch', 'bn') }}" method="POST">
                            @csrf
                            <button type="submit"
                                class="dropdown-item {{ app()->getLocale() === 'bn' ? 'active' : '' }}">
                                <span>🇧🇩 বাংলা</span>
                                @if (app()->getLocale() === 'bn')
                                    <i class="fa fa-check float-end mt-1"></i>
                                @endif
                            </button>
                        </form>
                    </li>
                </ul>
            </li>
            <!--/ Language -->

            <!-- Style Switcher -->
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle hide-arrow btn btn-icon btn-text-secondary rounded-pill"
                    id="nav-theme" href="javascript:void(0);" data-bs-toggle="dropdown">
                    <i class="icon-base ti tabler-sun icon-22px theme-icon-active text-heading"></i>
                    <span class="d-none ms-2" id="nav-theme-text">{{ __('common.toggle_theme') }}</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="nav-theme-text">
                    <li>
                        <button type="button" class="dropdown-item align-items-center active"
                            data-bs-theme-value="light" aria-pressed="false">
                            <span><i class="icon-base ti tabler-sun icon-22px me-3"
                                    data-icon="sun"></i>{{ __('common.light') }}</span>
                        </button>
                    </li>
                    <li>
                        <button type="button" class="dropdown-item align-items-center" data-bs-theme-value="dark"
                            aria-pressed="true">
                            <span><i class="icon-base ti tabler-moon-stars icon-22px me-3"
                                    data-icon="moon-stars"></i>{{ __('common.dark') }}</span>
                        </button>
                    </li>
                    <li>
                        <button type="button" class="dropdown-item align-items-center" data-bs-theme-value="system"
                            aria-pressed="false">
                            <span><i class="icon-base ti tabler-device-desktop-analytics icon-22px me-3"
                                    data-icon="device-desktop-analytics"></i>{{ __('common.system') }}</span>
                        </button>
                    </li>
                </ul>
            </li>
            <!-- / Style Switcher-->

            <!-- {{ __('common.notification') }} -->
            {{-- <li class="nav-item dropdown-notifications navbar-dropdown dropdown me-3 me-xl-2">
                <a class="nav-link dropdown-toggle hide-arrow btn btn-icon btn-text-secondary rounded-pill"
                    href="javascript:void(0);" data-bs-toggle="dropdown" data-bs-auto-close="outside"
                    aria-expanded="false">
                    <span class="position-relative">
                        <i class="icon-base ti tabler-bell icon-22px text-heading"></i>
                        <span class="badge rounded-pill bg-danger badge-dot badge-notifications border"></span>
                    </span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end p-0">
                    <li class="dropdown-menu-header border-bottom">
                        <div class="dropdown-header d-flex flex-wrap gap-2 align-items-center py-3">
                            <h6 class="mb-0 me-auto">{{ __('common.notification') }}</h6>
                            <div class="d-flex flex-wrap gap-2 align-items-center h6 mb-0">
                                <span class="badge bg-label-primary me-2">8 New</span>
                                <a href="javascript:void(0)" class="dropdown-notifications-all p-2 btn btn-icon"
                                    data-bs-toggle="tooltip" data-bs-placement="top" title="{{ __('common.mark_all_as_read') }}"><i
                                        class="icon-base ti tabler-mail-opened text-heading"></i></a>
                            </div>
                        </div>
                    </li>
                    <li class="dropdown-notifications-list scrollable-container">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item list-group-item-action dropdown-notifications-item">
                                <div class="d-flex flex-wrap gap-2">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="avatar">
                                            <img src="../../assets/img/avatars/1.png" alt class="rounded-circle" />
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="small mb-1">{{ __('common.congratulation_name') }}</h6>
                                        <small class="mb-1 d-block text-body">{{ __('common.monthly_best_seller_badge') }}</small>
                                        <small class="text-body-secondary">{{ __('common.one_hour_ago') }}</small>
                                    </div>
                                    <div class="flex-shrink-0 dropdown-notifications-actions">
                                        <a href="javascript:void(0)" class="dropdown-notifications-read"><span
                                                class="badge badge-dot"></span></a>
                                        <a href="javascript:void(0)" class="dropdown-notifications-archive"><span
                                                class="icon-base ti tabler-x"></span></a>
                                    </div>
                                </div>
                            </li>
                            <li class="list-group-item list-group-item-action dropdown-notifications-item">
                                <div class="d-flex flex-wrap gap-2">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="avatar">
                                            <span class="avatar-initial rounded-circle bg-label-danger">CF</span>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1 small">{{ __('common.customer_name_charles') }}</h6>
                                        <small class="mb-1 d-block text-body">{{ __('common.connection_accepted') }}</small>
                                        <small class="text-body-secondary">12hr ago</small>
                                    </div>
                                    <div class="flex-shrink-0 dropdown-notifications-actions">
                                        <a href="javascript:void(0)" class="dropdown-notifications-read"><span
                                                class="badge badge-dot"></span></a>
                                        <a href="javascript:void(0)" class="dropdown-notifications-archive"><span
                                                class="icon-base ti tabler-x"></span></a>
                                    </div>
                                </div>
                            </li>
                            <li
                                class="list-group-item list-group-item-action dropdown-notifications-item marked-as-read">
                                <div class="d-flex flex-wrap gap-2">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="avatar">
                                            <img src="../../assets/img/avatars/2.png" alt class="rounded-circle" />
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1 small">{{ __('common.new_message_title') }}</h6>
                                        <small class="mb-1 d-block text-body">{{ __('common.new_message_from_natalie') }}</small>
                                        <small class="text-body-secondary">{{ __('common.one_hour_ago') }}</small>
                                    </div>
                                    <div class="flex-shrink-0 dropdown-notifications-actions">
                                        <a href="javascript:void(0)" class="dropdown-notifications-read"><span
                                                class="badge badge-dot"></span></a>
                                        <a href="javascript:void(0)" class="dropdown-notifications-archive"><span
                                                class="icon-base ti tabler-x"></span></a>
                                    </div>
                                </div>
                            </li>
                            <li class="list-group-item list-group-item-action dropdown-notifications-item">
                                <div class="d-flex flex-wrap gap-2">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="avatar">
                                            <span class="avatar-initial rounded-circle bg-label-success"><i
                                                    class="icon-base ti tabler-shopping-cart"></i></span>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1 small">{{ __('common.new_order_notification') }}</h6>
                                        <small class="mb-1 d-block text-body">{{ __('common.sample_order_made') }}</small>
                                        <small class="text-body-secondary">{{ __('common.one_day_ago') }}</small>
                                    </div>
                                    <div class="flex-shrink-0 dropdown-notifications-actions">
                                        <a href="javascript:void(0)" class="dropdown-notifications-read"><span
                                                class="badge badge-dot"></span></a>
                                        <a href="javascript:void(0)" class="dropdown-notifications-archive"><span
                                                class="icon-base ti tabler-x"></span></a>
                                    </div>
                                </div>
                            </li>
                            <li
                                class="list-group-item list-group-item-action dropdown-notifications-item marked-as-read">
                                <div class="d-flex flex-wrap gap-2">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="avatar">
                                            <img src="../../assets/img/avatars/9.png" alt class="rounded-circle" />
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1 small">{{ __('common.application_has_been_approved') }} 🚀
                                        </h6>
                                        <small class="mb-1 d-block text-body">{{ __('common.sample_application_approved') }}</small>
                                        <small class="text-body-secondary">2 days ago</small>
                                    </div>
                                    <div class="flex-shrink-0 dropdown-notifications-actions">
                                        <a href="javascript:void(0)" class="dropdown-notifications-read"><span
                                                class="badge badge-dot"></span></a>
                                        <a href="javascript:void(0)" class="dropdown-notifications-archive"><span
                                                class="icon-base ti tabler-x"></span></a>
                                    </div>
                                </div>
                            </li>
                            <li
                                class="list-group-item list-group-item-action dropdown-notifications-item marked-as-read">
                                <div class="d-flex flex-wrap gap-2">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="avatar">
                                            <span class="avatar-initial rounded-circle bg-label-success"><i
                                                    class="icon-base ti tabler-chart-pie"></i></span>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1 small">{{ __('common.monthly_report_generated') }}</h6>
                                        <small class="mb-1 d-block text-body">{{ __('common.sample_monthly_report') }}</small>
                                        <small class="text-body-secondary">3 days ago</small>
                                    </div>
                                    <div class="flex-shrink-0 dropdown-notifications-actions">
                                        <a href="javascript:void(0)" class="dropdown-notifications-read"><span
                                                class="badge badge-dot"></span></a>
                                        <a href="javascript:void(0)" class="dropdown-notifications-archive"><span
                                                class="icon-base ti tabler-x"></span></a>
                                    </div>
                                </div>
                            </li>
                            <li
                                class="list-group-item list-group-item-action dropdown-notifications-item marked-as-read">
                                <div class="d-flex flex-wrap gap-2">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="avatar">
                                            <img src="../../assets/img/avatars/5.png" alt class="rounded-circle" />
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1 small">{{ __('common.send_connection_request') }}</h6>
                                        <small class="mb-1 d-block text-body">{{ __('common.sample_connection_request') }}</small>
                                        <small class="text-body-secondary">4 days ago</small>
                                    </div>
                                    <div class="flex-shrink-0 dropdown-notifications-actions">
                                        <a href="javascript:void(0)" class="dropdown-notifications-read"><span
                                                class="badge badge-dot"></span></a>
                                        <a href="javascript:void(0)" class="dropdown-notifications-archive"><span
                                                class="icon-base ti tabler-x"></span></a>
                                    </div>
                                </div>
                            </li>
                            <li class="list-group-item list-group-item-action dropdown-notifications-item">
                                <div class="d-flex flex-wrap gap-2">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="avatar">
                                            <img src="../../assets/img/avatars/6.png" alt class="rounded-circle" />
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1 small">{{ __('common.new_message_from_jane') }}</h6>
                                        <small class="mb-1 d-block text-body">{{ __('common.you_have_new_message_from_jane') }}</small>
                                        <small class="text-body-secondary">{{ __('common.five_days_ago') }}</small>
                                    </div>
                                    <div class="flex-shrink-0 dropdown-notifications-actions">
                                        <a href="javascript:void(0)" class="dropdown-notifications-read"><span
                                                class="badge badge-dot"></span></a>
                                        <a href="javascript:void(0)" class="dropdown-notifications-archive"><span
                                                class="icon-base ti tabler-x"></span></a>
                                    </div>
                                </div>
                            </li>
                            <li
                                class="list-group-item list-group-item-action dropdown-notifications-item marked-as-read">
                                <div class="d-flex flex-wrap gap-2">
                                    <div class="flex-shrink-0 me-3">
                                        <div class="avatar">
                                            <span class="avatar-initial rounded-circle bg-label-warning"><i
                                                    class="icon-base ti tabler-alert-triangle"></i></span>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1 small">{{ __('common.cpu_running_high') }}</h6>
                                        <small class="mb-1 d-block text-body">{{ __('common.cpu_utilization_sample') }}</small>
                                        <small class="text-body-secondary">{{ __('common.five_days_ago') }}</small>
                                    </div>
                                    <div class="flex-shrink-0 dropdown-notifications-actions">
                                        <a href="javascript:void(0)" class="dropdown-notifications-read"><span
                                                class="badge badge-dot"></span></a>
                                        <a href="javascript:void(0)" class="dropdown-notifications-archive"><span
                                                class="icon-base ti tabler-x"></span></a>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </li>
                    <li class="border-top">
                        <div class="d-grid p-4">
                            <a class="btn btn-primary btn-sm d-flex" href="javascript:void(0);">
                                <small class="align-middle">{{ __('common.view_all_notifications') }}</small>
                            </a>
                        </div>
                    </li>
                </ul>
            </li> --}}
            <!--/ {{ __('common.notification') }} -->

            <!-- User -->
            <li class="nav-item navbar-dropdown dropdown-user dropdown">
                <a class="nav-link dropdown-toggle hide-arrow p-0" href="javascript:void(0);" data-bs-toggle="dropdown">
                    <div class="avatar avatar-online">
                        @if (Auth::user()->image)
                            <img src="{{ asset('uploads/users/' . Auth::user()->image) }}" alt
                                class="rounded-circle" />
                        @else
                            <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}"
                                class="rounded-circle">
                        @endif
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <a class="dropdown-item mt-0" href="{{ route('profile') }}">
                            <div class="d-flex flex-wrap gap-2 align-items-center">
                                <div class="flex-shrink-0 me-2">
                                    <div class="avatar avatar-online">
                                        @if (Auth::user()->image)
                                            <img src="{{ asset('uploads/users/' . Auth::user()->image) }}" alt
                                                class="rounded-circle" />
                                        @else
                                            <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}"
                                                class="rounded-circle">
                                        @endif
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-0">{{ Auth::user()->name }}</h6>
                                    <small class="text-body-secondary">
                                        @foreach (Auth::user()->roles as $role)
                                            {{ $role->name }}{{ !$loop->last ? ', ' : '' }}
                                        @endforeach
                                    </small>
                                </div>
                            </div>
                        </a>
                    </li>
                    <li>
                        <div class="dropdown-divider my-1 mx-n2"></div>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ route('profile') }}">
                            <i class="icon-base ti tabler-user me-3 icon-md"></i><span
                                class="align-middle">{{ __('common.my_profile') }}</span>
                        </a>
                    </li>
                    <li>
                        <div class="d-grid px-2 pt-2 pb-1">
                            <form action="{{ route('admin.logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-danger d-flex flex-wrap gap-2 w-100">
                                    <small class="align-middle">{{ __('common.logout_button') }}</small>
                                    <i class="icon-base ti tabler-logout ms-2 icon-14px"></i>
                                </button>
                            </form>
                        </div>
                    </li>
                </ul>
            </li>
            <!--/ User -->
        </ul>
    </div>
</nav>

@if (session()->has('impersonator_id'))
    <div
        class="alert alert-danger mt-5 rounded-0 mb-0 d-flex flex-wrap gap-2 justify-content-between align-items-center">
        <div>
            <i class="fa fa-user-secret me-2"></i>
            {{ __('common.currently_logged_in_as') }}
            <strong>{{ auth()->user()->name }}</strong>
            <span class="ms-2">
                (ID: {{ auth()->id() }})
            </span>
        </div>
        <form action="{{ route('admin.stop-impersonation') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-sm btn-dark">
                <i class="fa fa-sign-out-alt me-1"></i>
                {{ __('common.back_to_super_admin') }}
            </button>
        </form>
    </div>
@endif
