@extends('BackEnd.Layouts.layout')

@section('title', __('common.user_packages'))

@section('content')
    <div class="p-5">
        <div class="container-p-y">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="mb-1">
                        {{ __('common.user_packages') }}
                    </h4>
                    <small class="text-muted">
                        {{ __('common.manage_package_subscriptions') }}
                    </small>
                </div>
                <div class="d-flex justify-content-center align-items-center gap-2">
                    <form action="{{ route('admin.company-package.index') }}" method="GET"
                        class="d-flex justify-content-center align-items-center gap-2 flex-wrap">

                        {{-- Company --}}
                        <div style="width: 220px;">
                            <select name="company_id" class="form-select select2 w-100">
                                <option value="">{{ __('common.all_companies') }}</option>

                                @foreach ($companies as $company)
                                    <option value="{{ $company->id }}"
                                        {{ request('company_id') == $company->id ? 'selected' : '' }}>
                                        {{ $company->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>


                        {{-- Search --}}
                        <div style="width: 280px;">
                            <input type="search" name="search" value="{{ request('search') }}" class="form-control"
                                placeholder="{{ __('common.search_user_package_company') }}">
                        </div>


                        {{-- Search Button --}}
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-search me-1"></i>
                            {{ __('common.search') }}
                        </button>


                        {{-- Reset --}}
                        @if (request()->filled('search') || request()->filled('company_id'))
                            <a href="{{ route('admin.company-package.index') }}" class="btn btn-secondary">
                                <i class="fa fa-refresh me-1"></i>
                                {{ __('common.reset') }}
                            </a>
                        @endif

                    </form>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                        data-bs-target="#createPackageModal">
                        <i class="fa fa-plus-circle me-1"></i>
                        {{ __('common.assign_package') }}
                    </button>
                </div>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>{{ __('common.please_fix_following') }}</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th width="60">#</th>
                                    <th>{{ __('common.company') }}</th>
                                    <th>{{ __('common.user') }}</th>
                                    <th>{{ __('common.package') }}</th>
                                    <th>{{ __('common.start_date') }}</th>
                                    <th>{{ __('common.expire_date') }}</th>
                                    <th>{{ __('common.status_label') }}</th>
                                    <th width="150">{{ __('common.action') }}</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($companyPackageGroups as $index => $group)
                                    @php
                                        $companyPackage = $group['latest'];
                                        $historyId = 'packageHistory' . $companyPackage->id;
                                    @endphp

                                    {{-- LATEST ASSIGNMENT --}}
                                    <tr>
                                        <td>{{ $companyPackageGroups->firstItem() + $index }}</td>

                                        <td>
                                            <div class="fw-semibold">
                                                {{ $companyPackage->company?->name ?? __('common.not_available') }}
                                            </div>
                                        </td>

                                        <td>
                                            @if ($companyPackage->user)
                                                <div class="fw-semibold">
                                                    {{ $companyPackage->user->name }}
                                                </div>
                                                <small class="text-muted">
                                                    {{ $companyPackage->user->email }}
                                                </small>
                                            @else
                                                <span class="text-muted">{{ __('common.all_users') }}</span>
                                            @endif
                                        </td>

                                        <td>
                                            <span class="fw-semibold">
                                                {{ $companyPackage->package?->name ?? __('common.not_available') }}
                                            </span>
                                        </td>

                                        <td>
                                            {{ $companyPackage->start_date?->format('d M Y') ?? __('common.not_available') }}
                                        </td>

                                        <td>
                                            {{ $companyPackage->expire_date?->format('d M Y') ?? __('common.no_expiry') }}
                                        </td>

                                        <td>
                                            @if ($companyPackage->display_status === 'Active')
                                                <span class="badge bg-success">{{ __('common.active') }}</span>
                                            @elseif ($companyPackage->display_status === 'Expired')
                                                <span class="badge bg-danger">{{ __('dashboard.expired') }}</span>
                                            @else
                                                <span class="badge bg-secondary">{{ __('common.cancelled') }}</span>
                                            @endif

                                            <div class="small text-muted mt-1">
                                                {{ __('common.latest_assignment') }}
                                            </div>
                                        </td>

                                        <td class="text-center">
                                            <div class="dropdown">
                                                <button type="button" class="btn btn-sm btn-light border-0"
                                                    data-bs-toggle="dropdown">
                                                    <i class="fa fa-ellipsis-v"></i>
                                                </button>

                                                <ul class="dropdown-menu dropdown-menu-end shadow">
                                                    <li>
                                                        <button type="button" class="dropdown-item" data-bs-toggle="modal"
                                                            data-bs-target="#editPackageModal{{ $companyPackage->id }}">
                                                            <i class="fa fa-pencil me-2"></i>
                                                            {{ __('common.edit_latest') }}
                                                        </button>
                                                    </li>

                                                    <li>
                                                        <form
                                                            action="{{ route('admin.company-package.destroy', $companyPackage->id) }}"
                                                            method="POST"
                                                            onsubmit="return confirm(@json(__('messages.are_you_sure_delete_assignment')))">
                                                            @csrf
                                                            @method('DELETE')

                                                            <button type="submit" class="dropdown-item text-danger">
                                                                <i class="fa fa-trash me-2"></i>
                                                                {{ __('common.delete_latest') }}
                                                            </button>
                                                        </form>
                                                    </li>

                                                    @if ($group['total'] > 1)
                                                        <li>
                                                            <hr class="dropdown-divider">
                                                        </li>

                                                        <li>
                                                            <button type="button" class="dropdown-item text-primary"
                                                                data-bs-toggle="collapse"
                                                                data-bs-target="#{{ $historyId }}" aria-expanded="false"
                                                                aria-controls="{{ $historyId }}">
                                                                <i class="fa fa-history me-2"></i>
                                                                {{ __('common.previous_assignments') }}
                                                                <span class="badge bg-primary ms-1">
                                                                    {{ $group['previous']->count() }}
                                                                </span>
                                                            </button>
                                                        </li>
                                                    @endif
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>

                                    {{-- HISTORY ROW --}}
                                    @if ($group['previous']->isNotEmpty())
                                        <tr>
                                            <td colspan="8" class="p-0 border-0">
                                                <div class="collapse" id="{{ $historyId }}">
                                                    <div class="bg-light p-3">
                                                        <div class="border rounded bg-white p-3">

                                                            <div
                                                                class="d-flex justify-content-between align-items-center mb-3">
                                                                <h6 class="mb-0">
                                                                    <i class="fa fa-history me-2 text-primary"></i>
                                                                    {{ __('common.previous_package_assignments') }}
                                                                </h6>

                                                                <span class="badge bg-secondary">
                                                                    {{ __('common.records_count', ['count' => $group['previous']->count()]) }}
                                                                </span>
                                                            </div>

                                                            <div class="table-responsive">
                                                                <table
                                                                    class="table table-sm table-bordered align-middle mb-0">
                                                                    <thead class="table-light">
                                                                        <tr>
                                                                            <th>{{ __('common.id') }}</th>
                                                                            <th>{{ __('common.package') }}</th>
                                                                            <th>{{ __('common.start_date') }}</th>
                                                                            <th>{{ __('common.expire_date') }}</th>
                                                                            <th>{{ __('common.status_label') }}</th>
                                                                            <th>{{ __('common.created_at') }}</th>
                                                                            <th class="text-center">{{ __('common.action') }}</th>
                                                                        </tr>
                                                                    </thead>

                                                                    <tbody>
                                                                        @foreach ($group['previous'] as $previous)
                                                                            <tr>
                                                                                <td>{{ $previous->id }}</td>

                                                                                <td>
                                                                                    {{ $previous->package?->name ?? __('common.not_available') }}
                                                                                </td>

                                                                                <td>
                                                                                    {{ $previous->start_date?->format('d M Y') ?? __('common.not_available') }}
                                                                                </td>

                                                                                <td>
                                                                                    {{ $previous->expire_date?->format('d M Y') ?? __('common.no_expiry') }}
                                                                                </td>

                                                                                <td>
                                                                                    @if ($previous->display_status === 'Active')
                                                                                        <span
                                                                                            class="badge bg-success">{{ __('common.active') }}</span>
                                                                                    @endif
                                                                                    @if ($previous->display_status === 'Expired')
                                                                                        <span
                                                                                            class="badge bg-danger">{{ __('dashboard.expired') }}</span>
                                                                                    @endif
                                                                                    @if ($previous->display_status === 'Cancelled')
                                                                                        <span
                                                                                            class="badge bg-secondary">{{ __('common.cancelled') }}</span>
                                                                                    @endif
                                                                                </td>

                                                                                <td>
                                                                                    {{ $previous->created_at?->format('d M Y h:i A') }}
                                                                                </td>

                                                                                <td class="text-center">
                                                                                    <div class="dropdown">
                                                                                        <button type="button"
                                                                                            class="btn btn-sm btn-light border"
                                                                                            data-bs-toggle="dropdown">
                                                                                            <i class="fa fa-ellipsis-v"></i>
                                                                                        </button>

                                                                                        <ul
                                                                                            class="dropdown-menu dropdown-menu-end shadow">
                                                                                            <li>
                                                                                                <button type="button"
                                                                                                    class="dropdown-item"
                                                                                                    data-bs-toggle="modal"
                                                                                                    data-bs-target="#editPackageModal{{ $previous->id }}">
                                                                                                    <i
                                                                                                        class="fa fa-pencil me-2"></i>
                                                                                                    {{ __('common.edit') }}
                                                                                                </button>
                                                                                            </li>

                                                                                            <li>
                                                                                                <form
                                                                                                    action="{{ route('admin.company-package.destroy', $previous->id) }}"
                                                                                                    method="POST"
                                                                                                    onsubmit="return confirm(@json(__('messages.delete_previous_assignment')))">
                                                                                                    @csrf
                                                                                                    @method('DELETE')

                                                                                                    <button type="submit"
                                                                                                        class="dropdown-item text-danger">
                                                                                                        <i
                                                                                                            class="fa fa-trash me-2"></i>
                                                                                                        {{ __('common.delete') }}
                                                                                                    </button>
                                                                                                </form>
                                                                                            </li>
                                                                                        </ul>
                                                                                    </div>
                                                                                </td>
                                                                            </tr>
                                                                        @endforeach
                                                                    </tbody>
                                                                </table>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endif

                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-5">
                                            <div class="text-muted">
                                                <i class="fa-solid fa-boxes-stacked" style="font-size: 40px;"></i>
                                                <div class="mt-2">{{ __('common.no_packages_assigned_yet') }}</div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>
                    <div class="p-3">
                        {{ $companyPackageGroups->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- EDIT MODALS FOR ALL ASSIGNMENTS --}}
    @foreach ($companyPackageGroups as $group)
        @foreach (collect([$group['latest']])->concat($group['previous']) as $companyPackage)
            <div class="modal fade" id="editPackageModal{{ $companyPackage->id }}" tabindex="-1" aria-hidden="true"
                data-bs-backdrop="static" data-bs-keyboard="false">

                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">

                        <div class="modal-header">
                            <h5 class="modal-title">
                                <i class="fa fa-pencil me-2"></i>
                                {{ __('common.update_package_assignment') }}
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <form action="{{ route('admin.company-package.update', $companyPackage->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="modal-body">

                                <div class="bg-light rounded p-3 mb-3">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <small class="text-muted">{{ __('common.company') }}</small>
                                            <div class="fw-semibold">
                                                {{ $companyPackage->company?->name ?? __('common.not_available') }}
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <small class="text-muted">{{ __('common.user') }}</small>
                                            <div class="fw-semibold">
                                                {{ $companyPackage->user?->name ?? __('common.all_users') }}
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <small class="text-muted">{{ __('common.package') }}</small>
                                            <div class="fw-semibold">
                                                {{ $companyPackage->package?->name ?? __('common.not_available') }}
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <small class="text-muted">{{ __('common.assignment_id') }}</small>
                                            <div class="fw-semibold">
                                                #{{ $companyPackage->id }}
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">{{ __('common.start_date') }}</label>
                                    <input type="text" class="form-control"
                                        value="{{ $companyPackage->start_date?->format('d M Y') }}" readonly>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">{{ __('common.expire_date') }}</label>
                                    <input type="date" name="expire_date" class="form-control"
                                        value="{{ $companyPackage->expire_date?->format('Y-m-d') }}">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">{{ __('common.status_label') }}</label>
                                    <select name="status" class="form-select select2" required>
                                        <option value="Active" @selected($companyPackage->status === 'Active')>
                                            {{ __('common.active') }}
                                        </option>
                                        <option value="Expired" @selected($companyPackage->status === 'Expired')>
                                            {{ __('dashboard.expired') }}
                                        </option>
                                        <option value="Cancelled" @selected($companyPackage->status === 'Cancelled')>
                                            {{ __('common.cancelled') }}
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                                    {{ __('common.close') }}
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa fa-save me-1"></i>
                                    {{ __('common.update_package') }}
                                </button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        @endforeach
    @endforeach

    {{-- CREATE PACKAGE MODAL --}}
    <div class="modal fade" id="createPackageModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static"
        data-bs-keyboard="false">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fa-solid fa-boxes-stacked me-1"></i>
                        {{ __('common.assign_package') }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('admin.company-package.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">
                                    {{ __('common.company') }}
                                    <span class="text-danger">*</span>
                                </label>
                                <select name="company_id" id="company_id" class="form-select select2" required>
                                    <option value="">{{ __('common.select_company') }}</option>
                                    @foreach ($companies as $company)
                                        <option value="{{ $company->id }}"
                                            {{ old('company_id') == $company->id ? 'selected' : '' }}>
                                            {{ $company->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">
                                    {{ __('common.user') }}
                                </label>
                                <select name="user_id" id="user_id" class="form-select select2">
                                    <option value="">{{ __('common.all_users') }}</option>
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}" data-company="{{ $user->company_id }}"
                                            {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }}
                                            @if ($user->email)
                                                - {{ $user->email }}
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-muted">
                                    {{ __('common.leave_empty_company_package') }}
                                </small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">
                                    {{ __('common.package') }}
                                    <span class="text-danger">*</span>
                                </label>
                                <select name="package_id" class="form-select select2" required>
                                    <option value="">{{ __('common.select_package') }}</option>
                                    @foreach ($packages as $package)
                                        <option value="{{ $package->id }}"
                                            {{ old('package_id') == $package->id ? 'selected' : '' }}>
                                            {{ $package->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            {{-- START DATE --}}
                            <div class="col-md-6">
                                <label class="form-label">
                                    {{ __('common.start_date') }}
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="date" name="start_date" class="form-control"
                                    value="{{ old('start_date', date('Y-m-d')) }}" required>
                            </div>
                            {{-- EXPIRE DATE --}}
                            <div class="col-md-6">
                                <label class="form-label">{{ __('common.expire_date') }}</label>
                                <input type="date" name="expire_date" class="form-control"
                                    value="{{ old('expire_date') }}">
                                <small class="text-muted">
                                    {{ __('common.leave_empty_no_expiry') }}
                                </small>
                            </div>
                            {{-- STATUS --}}
                            <div class="col-md-6">
                                <label class="form-label">
                                    {{ __('common.status_label') }}
                                    <span class="text-danger">*</span>
                                </label>
                                <select name="status" class="form-select select2" required>
                                    <option value="Active">{{ __('common.active') }}</option>
                                    <option value="Expired">{{ __('dashboard.expired') }}</option>
                                    <option value="Cancelled">{{ __('common.cancelled') }}</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                            <i class="fa fa-times me-1"></i>
                            {{ __('common.close') }}
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save me-1"></i>
                            {{ __('common.assign_package') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- JAVASCRIPT --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const companySelect = document.getElementById('company_id');
            const userSelect = document.getElementById('user_id');
            if (companySelect && userSelect) {
                companySelect.addEventListener('change', function() {
                    const companyId = this.value;
                    Array.from(userSelect.options).forEach(function(option) {
                        if (!option.value) {
                            option.hidden = false;
                            return;
                        }
                        if (!companyId) {
                            option.hidden = false;
                        } else {
                            option.hidden =
                                option.dataset.company != companyId;
                        }
                    });
                    userSelect.value = '';
                });
            }
            document.querySelectorAll('.delete-form').forEach(function(form) {
                form.addEventListener('submit', function(e) {
                    if (!confirm(
                            @json(__('common.delete_package_assignment_confirm'))
                        )) {
                        e.preventDefault();
                    }
                });
            });
        });
    </script>
@endsection
