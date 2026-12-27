@extends('BackEnd.Layouts.layout')

@section('title', __('common.account_management'))

@section('content')
    <div class="p-5">
        <div class="card">
            <div class="card-header">
                <div class="d-flex flex-wrap gap-3 justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="mb-0 fw-bold"><i class="fa-solid fa-list-ul me-2"></i>
                            {{ __('common.account_management_list') }}</h4>
                        <small class="text-muted">{{ __('common.cash_bank_mobile_other_accounts') }}</small>
                    </div>
                    <div class="d-flex flex-wrap justify-content-center align-items-center gap-2">
                        <form action="{{ route('accounts.index') }}" method="GET"
                            class="d-flex flex-wrap justify-content-center align-items-center gap-2">
                            <div style="width: 200px;">
                                <select name="company_id" class="form-select select2 w-100">
                                    <option value="">{{ __('account.select_company') }}</option>
                                    @foreach ($companies as $company)
                                        <option value="{{ $company->id }}"
                                            {{ request('company_id') == $company->id ? 'selected' : '' }}>
                                            {{ $company->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <input type="search" name="search" value="{{ request('search') }}" class="form-control"
                                    placeholder="{{ __('common.search_company_account') }}">
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-search me-1"></i>
                                {{ __('common.search') }}
                            </button>
                            @if (request('search') || request('company_id'))
                                <a href="{{ route('accounts.index') }}" class="btn btn-secondary">
                                    <i class="fa-solid fa-rotate-left me-1"></i> {{ __('common.reset') }}
                                </a>
                            @endif
                        </form>
                        @can('account-create')
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addAccountModal">
                                <i class="fa fa-plus me-2"></i>
                                {{ __('common.add_account') }}
                            </button>
                        @endcan
                    </div>
                </div>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead>
                            <tr>
                                <th>{{ __('common.sn') }}</th>
                                <th>{{ __('common.company') }}</th>
                                <th>{{ __('common.branch') }}</th>
                                <th>{{ __('common.account_name') }}</th>
                                <th>{{ __('common.address') }}</th>
                                <th>{{ __('common.account_holder') }}</th>
                                <th>{{ __('common.account_number') }}</th>
                                <th>{{ __('account.payment_type') }}</th>
                                <th class="text-end">{{ __('common.opening_balance') }}</th>
                                <th class="text-end">{{ __('common.current_balance') }}</th>
                                <th class="text-center">
                                    <div class="d-flex">
                                        {{ __('common.is_default') }} <i class="fa-solid fa-circle-info text-danger fs-5"
                                            title="{{ __('common.default_cash_account_help') }}"></i>
                                    </div>
                                </th>
                                <th class="text-center">{{ __('common.status_label') }}</th>
                                <th class="text-center">{{ __('common.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($accounts as $account)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $account->company->name ?? '-' }}</td>
                                    <td>{{ $account->branch->name ?? '-' }}</td>
                                    <td>
                                        <a href="{{ route('accounts.show', $account->id) }}"
                                            class="fw-bold text-decoration-none">
                                            {{ $account->account_name }}
                                        </a>
                                    </td>
                                    <td>{{ $account->address ?? '-' }}</td>
                                    <td>{{ $account->account_holder_name }}</td>
                                    <td>{{ $account->account_number }}</td>
                                    <td>{{ $account->paymentType->name ?? '-' }}</td>
                                    <td class="text-end">{{ format_number($account->opening_balance, 2) }}</td>
                                    <td class="text-end">
                                        <strong>{{ format_number($account->current_balance, 2) }}</strong>
                                    </td>
                                    <td class="text-center">
                                        @if ($account->is_default == true)
                                            <span class="badge bg-primary">{{ __('common.default') }}</span>
                                        @else
                                            <span class="badge bg-secondary">{{ __('common.not_default') }}</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if ($account->status == 'Active')
                                            <span class="badge bg-success">{{ __('common.active') }}</span>
                                        @else
                                            <span class="badge bg-danger">{{ __('common.inactive') }}</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-light border-0" data-bs-toggle="dropdown">
                                                <i class="fa fa-ellipsis-v"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end shadow">
                                                <li class="mb-2">
                                                    @can('account-edit')
                                                        <button type="button" class="dropdown-item" data-bs-toggle="modal"
                                                            data-bs-target="#editAccountModal{{ $account->id }}">
                                                            <i class="fa fa-edit"></i> {{ __('common.edit') }}
                                                        </button>
                                                    @endcan
                                                </li>
                                                <li>
                                                    @can('account-delete')
                                                        <form action="{{ route('accounts.destroy', $account->id) }}"
                                                            method="POST">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button class="dropdown-item text-danger" type="submit"
                                                                onclick="return confirm(@js(__('messages.delete_account_confirm')))">
                                                                <i class="fa fa-trash"></i> {{ __('common.delete') }}
                                                            </button>
                                                        </form>
                                                    @endcan
                                                </li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="13" class="text-center">{{ __('common.no_account_found') }}</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="p-3">
                        {{ $accounts->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- add modal  --}}
    <div class="modal fade" id="addAccountModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static"
        data-bs-keyboard="false">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form action="{{ route('accounts.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fa fa-plus-circle me-2"></i>
                            {{ __('common.add_new_account') }}
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            {{-- company  --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">{{ __('common.company') }} <span
                                        class="text-danger">*</span></label>
                                <select name="company_id" id="add_company_id"
                                    class="form-select select2 @error('company_id', 'add') is-invalid @enderror" required>
                                    <option value="">{{ __('account.select_company') }}</option>
                                    @foreach ($companies as $company)
                                        <option {{ old('company_id') == $company->id ? 'selected' : '' }}
                                            value="{{ $company->id }}">
                                            {{ $company->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('company_id', 'add')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            {{-- branch  --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">{{ __('common.branch') }} <span
                                        class="text-danger">*</span></label>
                                <select name="branch_id" id="add_branch_id"
                                    class="form-select select2 @error('branch_id', 'add') is-invalid @enderror" required>
                                    <option value="">{{ __('common.select_branch') }}</option>
                                </select>
                                @error('branch_id', 'add')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            {{-- payment type  --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">{{ __('account.payment_type') }} <span
                                        class="text-danger">*</span></label>
                                <select name="payment_type_id"
                                    class="form-select select2 @error('payment_type_id', 'add') is-invalid @enderror"
                                    required>
                                    <option value="">{{ __('common.select_payment_type') }}</option>
                                    @foreach ($paymentTypes as $paymentType)
                                        <option {{ old('payment_type_id') == $paymentType->id ? 'selected' : '' }}
                                            value="{{ $paymentType->id }}">
                                            {{ $paymentType->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('payment_type_id', 'add')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            {{-- Account Name --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">{{ __('common.account_name') }} <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="account_name"
                                    class="form-control @error('account_name', 'add') is-invalid @enderror"
                                    value="{{ old('account_name') }}"
                                    placeholder="{{ __('common.enter_account_name') }}" required>
                                @error('account_name', 'add')
                                    <small class="invalid-feedback">{{ $message }}</small>
                                @enderror
                            </div>
                            {{-- Account address --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">{{ __('common.account_address') }} <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="address"
                                    class="form-control @error('address', 'add') is-invalid @enderror"
                                    value="{{ old('address') }}" placeholder="{{ __('common.enter_account_address') }}"
                                    required>
                                @error('address', 'add')
                                    <small class="invalid-feedback">{{ $message }}</small>
                                @enderror
                            </div>
                            {{-- Holder Name --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">{{ __('common.account_holder_name') }} <span
                                        class="text-danger">*</span></label>
                                <input type="text" value="{{ old('account_holder_name') }}"
                                    name="account_holder_name"
                                    class="form-control @error('account_holder_name', 'add') is-invalid @enderror"
                                    placeholder="{{ __('common.enter_account_holder_name') }}" required>
                                @error('account_holder_name', 'add')
                                    <small class="invalid-feedback">{{ $message }}</small>
                                @enderror
                            </div>
                            {{-- Account Number --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">{{ __('common.account_number') }} <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="account_number"
                                    class="form-control @error('account_number', 'add') is-invalid @enderror"
                                    value="{{ old('account_number') }}"
                                    placeholder="{{ __('common.enter_account_number') }}" required>
                                @error('account_number', 'add')
                                    <small class="invalid-feedback">{{ $message }}</small>
                                @enderror
                            </div>
                            {{-- Opening Balance --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">{{ __('common.opening_balance') }} <span
                                        class="text-danger">*</span></label>
                                <input type="number" step="any" min="0" name="opening_balance"
                                    value="{{ old('opening_balance') }}"
                                    class="form-control @error('opening_balance', 'add') is-invalid @enderror"
                                    placeholder="{{ __('common.enter_opening_balance') }}" required>
                                @error('opening_balance', 'add')
                                    <small class="invalid-feedback">{{ $message }}</small>
                                @enderror
                            </div>
                            {{-- isdefault --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">{{ __('common.is_default') }} <span
                                        class="text-danger">*</span></label>
                                <select name="is_default"
                                    class="form-select select2 @error('is_default', 'add') is-invalid @enderror" required>
                                    <option value="0" {{ old('is_default', 0) == 0 ? 'selected' : '' }}>
                                        {{ __('common.not_default') }}
                                    </option>
                                    <option value="1" {{ old('is_default', 0) == 1 ? 'selected' : '' }}>
                                        {{ __('common.default') }}
                                    </option>
                                </select>
                                @error('is_default', 'add')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            {{-- Status --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">{{ __('common.status_label') }} <span
                                        class="text-danger">*</span></label>
                                <select name="status"
                                    class="form-select select2 @error('status', 'add') is-invalid @enderror" required>
                                    <option value="Active" {{ old('status', 'Active') == 'Active' ? 'selected' : '' }}>
                                        {{ __('common.active') }}</option>
                                    <option value="Inactive"
                                        {{ old('status', 'Active') == 'Inactive' ? 'selected' : '' }}>
                                        {{ __('common.inactive') }}</option>
                                </select>
                                @error('status', 'add')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fa fa-times me-1"></i>
                            {{ __('common.close') }}
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-save me-1"></i>
                            {{ __('common.save_account') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Edit Account Modal --}}
    @foreach ($accounts as $account)
        <div class="modal fade" id="editAccountModal{{ $account->id }}" tabindex="-1" aria-hidden="true"
            data-bs-backdrop="static" data-bs-keyboard="false">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <form action="{{ route('accounts.update', $account->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-header">
                            <h5 class="modal-title"><i class="fa fa-edit me-2"></i> {{ __('common.edit_account') }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                {{-- company  --}}
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">{{ __('common.company') }} <span
                                            class="text-danger">*</span></label>
                                    <select name="company_id" id="edit_company_id_{{ $account->id }}"
                                        class="form-select select2 @error('company_id', 'edit') is-invalid @enderror"
                                        required>
                                        <option value="">{{ __('account.select_company') }}</option>
                                        @foreach ($companies as $company)
                                            <option value="{{ $company->id }}"
                                                {{ (string) old('company_id', $account->company_id) === (string) $company->id ? 'selected' : '' }}>
                                                {{ $company->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('company_id', 'edit')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                {{-- branch  --}}
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">{{ __('common.branch') }} <span
                                            class="text-danger">*</span></label>
                                    <select name="branch_id" id="edit_branch_id_{{ $account->id }}"
                                        class="form-select select2" required>
                                        <option value="">{{ __('common.select_branch') }}</option>
                                        @foreach ($account->company->branches as $branch)
                                            <option value="{{ $branch->id }}"
                                                {{ old('branch_id', $account->branch_id) == $branch->id ? 'selected' : '' }}>
                                                {{ $branch->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                {{-- payment type  --}}
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">{{ __('account.payment_type') }} <span
                                            class="text-danger">*</span></label>
                                    <select name="payment_type_id"
                                        class="form-select select2 @error('payment_type_id', 'edit') is-invalid @enderror"
                                        required>
                                        <option value="">{{ __('common.select_payment_type') }}</option>
                                        @foreach ($paymentTypes as $paymentType)
                                            <option value="{{ $paymentType->id }}"
                                                {{ (string) old('payment_type_id', $account->payment_type_id) === (string) $paymentType->id ? 'selected' : '' }}>
                                                {{ $paymentType->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('payment_type_id', 'edit')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                {{-- Account Name --}}
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">{{ __('common.account_name') }} <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="account_name"
                                        value="{{ session('edit_account_id') == $account->id && $errors->getBag('edit')->any() ? old('account_name', $account->account_name) : $account->account_name }}"
                                        class="form-control @error('account_name', 'edit') is-invalid @enderror"
                                        placeholder="{{ __('common.enter_account_name') }}" required>
                                    @error('account_name', 'edit')
                                        <small class="invalid-feedback">{{ $message }}</small>
                                    @enderror
                                </div>
                                {{-- Account address --}}
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">{{ __('common.account_address') }} <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="address"
                                        value="{{ session('edit_account_id') == $account->id && $errors->getBag('edit')->any() ? old('address', $account->address) : $account->address }}"
                                        class="form-control @error('address', 'edit') is-invalid @enderror"
                                        placeholder="{{ __('common.enter_account_address') }}" required>
                                    @error('address', 'edit')
                                        <small class="invalid-feedback">{{ $message }}</small>
                                    @enderror
                                </div>
                                {{-- Account Holder --}}
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">{{ __('common.account_holder_name') }} <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="account_holder_name"
                                        value="{{ session('edit_account_id') == $account->id && $errors->getBag('edit')->any() ? old('account_holder_name', $account->account_holder_name) : $account->account_holder_name }}"
                                        class="form-control @error('account_holder_name', 'edit') is-invalid @enderror"
                                        placeholder="{{ __('common.enter_account_holder_name') }}" required>
                                    @error('account_holder_name', 'edit')
                                        <small class="invalid-feedback">{{ $message }}</small>
                                    @enderror
                                </div>
                                {{-- Account Number --}}
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">{{ __('common.account_number') }} <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="account_number"
                                        value="{{ session('edit_account_id') == $account->id && $errors->getBag('edit')->any() ? old('account_number', $account->account_number) : $account->account_number }}"
                                        class="form-control @error('account_number', 'edit') is-invalid @enderror"
                                        placeholder="{{ __('common.enter_account_number') }}" required>
                                    @error('account_number', 'edit')
                                        <small class="invalid-feedback">{{ $message }}</small>
                                    @enderror
                                </div>
                                {{-- Opening Balance --}}
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">{{ __('common.opening_balance') }} <span
                                            class="text-danger">*</span></label>
                                    <input type="number" step="any" min="0" name="opening_balance"
                                        value="{{ session('edit_account_id') == $account->id && $errors->getBag('edit')->any() ? old('opening_balance', $account->opening_balance) : $account->opening_balance }}"
                                        class="form-control @error('opening_balance', 'edit') is-invalid @enderror"
                                        placeholder="{{ __('common.enter_opening_balance') }}" required>
                                    @error('opening_balance', 'edit')
                                        <small class="invalid-feedback">{{ $message }}</small>
                                    @enderror
                                </div>
                                {{-- isdefault --}}
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">{{ __('common.is_default') }} <span
                                            class="text-danger">*</span></label>
                                    <select name="is_default"
                                        class="form-select select2 @error('is_default', 'edit') is-invalid @enderror"
                                        required>
                                        <option value="0"
                                            {{ old('is_default', $account->is_default) == 0 ? 'selected' : '' }}>
                                            {{ __('common.not_default') }}</option>
                                        <option value="1"
                                            {{ old('is_default', $account->is_default) == 1 ? 'selected' : '' }}>
                                            {{ __('common.default') }}
                                        </option>
                                    </select>
                                    @error('is_default', 'edit')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                {{-- Status --}}
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">{{ __('common.status_label') }} <span
                                            class="text-danger">*</span></label>
                                    <select name="status"
                                        class="form-select select2 @error('status', 'edit') is-invalid @enderror"
                                        required>
                                        <option value="Active"
                                            {{ old('status', $account->status) == 'Active' ? 'selected' : '' }}>
                                            {{ __('common.active') }}
                                        </option>
                                        <option value="Inactive"
                                            {{ old('status', $account->status) == 'Inactive' ? 'selected' : '' }}>
                                            {{ __('common.inactive') }}
                                        </option>
                                    </select>
                                    @error('status', 'edit')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                <i class="fa fa-times me-1"></i>
                                {{ __('common.close') }}
                            </button>
                            <button type="submit" class="btn btn-warning">
                                <i class="fa fa-save me-1"></i>
                                {{ __('common.update_account') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            function loadBranches(companyId, selectedBranch = null) {
                let branchSelect = $('#add_branch_id');
                branchSelect.html('<option value="">{{ __('common.select_branch') }}</option>');
                if (!companyId) {
                    return;
                }
                $.get('/admin/ajax/company/' + companyId + '/branches', function(res) {
                    $.each(res.branches, function(index, branch) {
                        let selected = selectedBranch == branch.id ? 'selected' : '';
                        branchSelect.append(
                            '<option value="' + branch.id + '" ' + selected + '>' + branch
                            .name + '</option>'
                        );
                    });
                    branchSelect.trigger('change');
                });
            }
            $('#add_company_id').on('change', function() {
                loadBranches($(this).val());
            });
            let oldCompanyId = "{{ old('company_id') }}";
            let oldBranchId = "{{ old('branch_id') }}";
            if (oldCompanyId) {
                loadBranches(oldCompanyId, oldBranchId);
            }
        });
    </script>

    <script>
        $(document).on('change', '[id^="edit_company_id_"]', function() {
            let companyId = $(this).val();
            let accountId = $(this).attr('id').replace('edit_company_id_', '');
            let branchSelect = $('#edit_branch_id_' + accountId);
            branchSelect.html('<option value="">{{ __('common.select_branch') }}</option>');
            if (!companyId) {
                return;
            }
            $.get('/admin/ajax/company/' + companyId + '/branches', function(res) {
                $.each(res.branches, function(index, branch) {
                    branchSelect.append(
                        `<option value="${branch.id}">${branch.name}</option>`
                    );
                });
                branchSelect.trigger('change');
            });
        });
    </script>

    @if ($errors->getBag('add')->any())
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const modalElement = document.getElementById('addAccountModal');

                if (modalElement) {
                    bootstrap.Modal.getOrCreateInstance(modalElement).show();
                }
            });
        </script>
    @endif

    @if ($errors->getBag('edit')->any() && session('edit_account_id'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const accountId = @json(session('edit_account_id'));
                const modal = document.getElementById('editAccountModal' + accountId);

                if (modal) {
                    bootstrap.Modal.getOrCreateInstance(modal).show();
                }
            });
        </script>
    @endif
@endpush
