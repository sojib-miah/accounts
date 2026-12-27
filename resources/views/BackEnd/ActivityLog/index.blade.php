@extends('BackEnd.Layouts.layout')

@section('title', __('common.activity_logs'))

@section('content')
    @php
        $moduleLabels = [
            'authentication' => __('common.activity_authentication'),
            'company' => __('common.activity_company'),
            'branch' => __('common.activity_branch'),
            'user' => __('common.activity_user'),
            'package' => __('common.activity_package'),
            'companypackage' => __('common.activity_company_package'),
            'product' => __('common.activity_product'),
            'brand' => __('common.brand'),
            'category' => __('common.category'),
            'serialnumber' => __('common.serial_number'),
            'stocktransaction' => __('common.activity_stock_transaction'),
            'party' => __('common.activity_party'),
            'customercompany' => __('common.customer_company'),
            'receipt' => __('common.activity_receipt'),
            'receiptitem' => __('common.activity_receipt_item'),
            'receiptpayment' => __('common.activity_receipt_payment'),
            'payment' => __('common.payment'),
            'paymenttype' => __('common.payment_type'),
            'account' => __('common.account'),
            'accounthead' => __('common.activity_account_head'),
            'accounttransaction' => __('common.activity_account_transaction'),
            'setting' => __('common.activity_setting'),
            'contact' => __('common.contact'),
        ];
    @endphp
    <div class="p-4">
        <div class="mt-5">
            {{-- Header --}}
            <div class="d-flex flex-wrap gap-3 justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="mb-1"><i class="fa-solid fa-user-check me-2"></i> {{ __('common.activity_logs') }}</h4>
                    <small class="text-muted">
                        {{ __('common.monitor_user_activities') }}
                    </small>
                </div>
            </div>
            {{-- Filters --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">

                    <form action="{{ route('admin.activity-log.index') }}" method="GET">
                        <div class="row g-3">

                            {{-- Search --}}
                            <div class="col-md-3">
                                <label class="form-label">{{ __('common.search') }}</label>
                                <input type="search" name="search" value="{{ request('search') }}" class="form-control"
                                    placeholder="{{ __('common.search_activity_user') }}">
                            </div>

                            {{-- User --}}
                            <div class="col-md-2">
                                <label class="form-label">{{ __('common.user') }}</label>
                                <select name="user_id" class="form-select select2">
                                    <option value="">{{ __('common.all_users') }}</option>

                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}" @selected(request('user_id') == $user->id)>
                                            {{ $user->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Module --}}
                            <div class="col-md-2">
                                <label class="form-label">{{ __('common.module') }}</label>
                                <select name="module" class="form-select select2">
                                    <option value="">{{ __('common.all_modules') }}</option>

                                    @foreach ($moduleLabels as $key => $value)
                                        <option value="{{ $key }}" @selected(request('module') == $key)>
                                            {{ $value }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Event --}}
                            <div class="col-md-2">
                                <label class="form-label">{{ __('common.event') }}</label>
                                <select name="event" class="form-select select2">
                                    <option value="">{{ __('common.all_events') }}</option>

                                    @foreach ([
            'created' => __('common.activity_created'),
            'updated' => __('common.activity_updated'),
            'deleted' => __('common.activity_deleted'),
            'registered' => __('common.activity_registered'),
            'login' => __('common.activity_login'),
            'logout' => __('common.activity_logout'),
            'failed_login' => __('common.activity_failed_login'),
            'custom' => __('common.activity_custom'),
        ] as $key => $value)
                                        <option value="{{ $key }}" @selected(request('event') == $key)>
                                            {{ $value }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- From Date --}}
                            <div class="col-md-3">
                                <label class="form-label">{{ __('common.from_date') }}</label>
                                <input type="date" name="from_date" value="{{ request('from_date') }}"
                                    class="form-control">
                            </div>

                            {{-- To Date --}}
                            <div class="col-md-3">
                                <label class="form-label">{{ __('common.to_date') }}</label>
                                <input type="date" name="to_date" value="{{ request('to_date') }}" class="form-control">
                            </div>

                            {{-- Buttons --}}
                            <div class="col-md-3 d-flex flex-wrap align-items-end gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa fa-search me-1"></i>
                                    {{ __('common.filter') }}
                                </button>

                                <a href="{{ route('admin.activity-log.index') }}" class="btn btn-secondary">
                                    <i class="fa fa-refresh me-1"></i>
                                    {{ __('common.reset') }}
                                </a>
                            </div>

                        </div>
                    </form>
                </div>
            </div>
            {{-- Activity Table --}}
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ __('common.user') }}</th>
                                    <th>{{ __('common.activity') }}</th>
                                    <th>{{ __('common.module') }}</th>
                                    <th>{{ __('common.event') }}</th>
                                    <th>{{ __('common.ip_address') }}</th>
                                    <th>{{ __('common.date_time') }}</th>
                                    <th>{{ __('common.details') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($activities as $index => $activity)
                                    @php
                                        $event = strtolower($activity->event ?? 'custom');
                                        $badgeClass = match ($event) {
                                            'created' => 'bg-success',
                                            'updated' => 'bg-warning text-dark',
                                            'deleted' => 'bg-danger',
                                            'login' => 'bg-primary',
                                            'logout' => 'bg-secondary',
                                            default => 'bg-info text-dark',
                                        };
                                        $properties = $activity->properties ?? collect();
                                        $changes = $activity->attribute_changes ?? [];
                                    @endphp
                                    <tr>
                                        <td>
                                            {{ $activities->firstItem() + $index }}
                                        </td>
                                        <td>
                                            <div class="fw-semibold">
                                                {{ $activity->causer?->name ?? __('common.system_guest') }}
                                            </div>
                                            <small class="text-muted">
                                                {{ $activity->causer?->email ?? '' }}
                                            </small>
                                        </td>
                                        <td>
                                            {{ $activity->description }}
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark">
                                                {{ $moduleLabels[strtolower($activity->log_name ?? '')] ?? __('common.activity_system') }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge {{ $badgeClass }}">
                                                {{ __('common.activity_' . $event) }}
                                            </span>
                                        </td>
                                        <td>
                                            {{ data_get($properties, 'ip_address', __('common.not_available')) }}
                                        </td>
                                        <td>
                                            {{ $activity->created_at?->format('d M Y h:i A') }}
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-outline-primary"
                                                data-bs-toggle="modal" data-bs-target="#activityModal{{ $activity->id }}">
                                                <i class="fa fa-eye"></i>
                                                {{ __('common.view') }}
                                            </button>
                                        </td>
                                    </tr>
                                    {{-- Details Modal --}}
                                    <div class="modal fade" id="activityModal{{ $activity->id }}" tabindex="-1"
                                        aria-hidden="true">

                                        <div class="modal-dialog modal-lg modal-dialog-centered">
                                            <div class="modal-content">

                                                <div class="modal-header">
                                                    <h5 class="modal-title">
                                                        <i class="fa-solid fa-user-check me-2"></i>
                                                        {{ __('common.activity_details') }}
                                                        #{{ $activity->id }}
                                                    </h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal">
                                                    </button>
                                                </div>

                                                <div class="modal-body">

                                                    <div class="row g-3 mb-3">
                                                        <div class="col-md-6">
                                                            <strong>{{ __('common.user') }}</strong>
                                                            <div>
                                                                {{ $activity->causer?->name ?? __('common.system_guest') }}
                                                            </div>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <strong>{{ __('common.activity') }}</strong>
                                                            <div>{{ $activity->description }}</div>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <strong>{{ __('common.ip_address') }}</strong>
                                                            <div>
                                                                {{ data_get($properties, 'ip_address', __('common.not_available')) }}
                                                            </div>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <strong>{{ __('common.date') }}</strong>
                                                            <div>
                                                                {{ $activity->created_at?->format('d M Y h:i:s A') }}
                                                            </div>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <strong>{{ __('common.url') }}</strong>
                                                            <div class="text-break">
                                                                {{ data_get($properties, 'url', __('common.not_available')) }}
                                                            </div>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <strong>{{ __('company.branch_id') }}</strong>
                                                            <div>
                                                                {{ data_get($properties, 'branch_id', __('common.not_available')) }}
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <hr>

                                                    <h6>{{ __('common.changed_attributes') }}</h6>

                                                    <pre class="bg-light rounded p-3 small" style="max-height: 300px; overflow:auto;">{{ json_encode($changes, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>

                                                    <h6>{{ __('common.additional_properties') }}</h6>

                                                    <pre class="bg-light rounded p-3 small" style="max-height: 250px; overflow:auto;">{{ json_encode($properties, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>

                                                </div>

                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">
                                                        <i class="fa fa-times me-1"></i> {{ __('common.close') }}
                                                    </button>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-5">
                                            {{ __('common.no_activity_found') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="p-3">
                        {{ $activities->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
