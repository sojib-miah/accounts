@extends('BackEnd.Layouts.layout')

@section('title', __('party.customer_company_list'))

@section('content')
    <div class="p-5 mt-5 sales-customer-index-page">
        <div class="card">
            {{-- HEADER --}}
            <div class="card-header">
                <div class="d-flex flex-wrap gap-3 justify-content-between align-items-center mb-3">
                    <div>
                        <h4 class="mb-0"><i class="fa-solid fa-list-ul me-2"></i> {{ __('party.customer_company_list') }}
                        </h4>
                        <small class="text-muted">{{ __('party.manage_customer_companies') }}</small>
                    </div>
                    <div class="d-flex flex-wrap gap-3 align-items-center">
                        <form action="{{ route('customer-company.index') }}" method="GET" class="d-flex flex-wrap gap-2">
                            <div style="width: 200px;">
                                <select name="company_id" class="form-select select2 w-100">
                                    <option value="">{{ __('party.select_company') }}</option>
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
                                    placeholder="{{ __('party.search_customer') }}">
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-search me-1"></i>
                                {{ __('common.search') }}
                            </button>
                            @if (request('search') || request('company_id'))
                                <a href="{{ route('customer-company.index') }}" class="btn btn-secondary">
                                    <i class="fa fa-refresh me-1"></i>
                                    {{ __('common.reset') }}
                                </a>
                            @endif
                        </form>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                            data-bs-target="#addCustomerModal">
                            <i class="fa fa-plus me-1"></i>
                            {{ __('party.add_customer_company') }}
                        </button>
                    </div>
                </div>
            </div>

            {{-- TABLE --}}
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle" id="customerCompanyTable">
                        <thead>
                            <tr>
                                <th>{{ __('common.sn') }}</th>
                                <th>{{ __('party.company') }}</th>
                                <th>{{ __('party.customer_company') }}</th>
                                <th>{{ __('common.email') }}</th>
                                <th>{{ __('common.phone') }}</th>
                                <th>{{ __('common.address') }}</th>
                                <th>{{ __('common.status') }}</th>
                                <th class="text-center">{{ __('common.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($customerCompanies as $key => $company)
                                <tr id="row-{{ $company->id }}">
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $company->company->name ?? '-' }}</td>
                                    <td>{{ $company->name ?? '-' }}</td>
                                    <td>{{ $company->email ?? '-' }}</td>
                                    <td>{{ $company->phone ?? '-' }}</td>
                                    <td>{{ $company->address ?? '-' }}</td>
                                    <td>
                                        @if ($company->status === 'Customer')
                                            <span class="badge bg-success">
                                                {{ __('party.customer') }}
                                            </span>
                                        @else
                                            <span class="badge bg-warning text-dark">
                                                {{ __('party.supplier') }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-light border-0" data-bs-toggle="dropdown">
                                                <i class="fa fa-ellipsis-v"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end shadow">
                                                <li class="mb-2">
                                                    <button type="button" class="dropdown-item" data-bs-toggle="modal"
                                                        data-bs-target="#editCustomerModal{{ $company->id }}">
                                                        <i class="fa fa-edit"></i> {{ __('common.edit') }}
                                                    </button>
                                                </li>
                                                <li>
                                                    <form action="{{ route('customer-company.destroy', $company->id) }}"
                                                        method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="dropdown-item text-danger"
                                                            onclick="return confirm(@json(__('messages.are_you_sure_delete_company')))">
                                                            <i class="fa fa-trash"></i> {{ __('common.delete') }}
                                                        </button>
                                                    </form>
                                                </li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">
                                        {{ __('party.no_customer_company_found') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="p-3">
                        {{ $customerCompanies->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ADD MODAL --}}
    <div class="modal fade" id="addCustomerModal" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('customer-company.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="addCustomerModalLabel">
                            <i class="fa fa-plus me-2"></i> {{ __('party.add_customer_company') }}
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">{{ __('party.company_name') }} <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="name" value="{{ old('name') }}"
                                class="form-control @error('name', 'add') is-invalid @enderror"
                                placeholder="{{ __('party.enter_company_name') }}" required>
                            @error('name', 'add')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">{{ __('common.email') }}</label>
                            <input type="email" name="email" value="{{ old('email') }}"
                                class="form-control @error('email', 'add') is-invalid @enderror"
                                placeholder="{{ __('party.enter_email') }}">
                            @error('email', 'add')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">{{ __('common.phone') }}</label>
                            <input type="text" name="phone" value="{{ old('phone') }}"
                                class="form-control @error('phone', 'add') is-invalid @enderror"
                                placeholder="{{ __('party.enter_phone_number') }}">
                            @error('phone', 'add')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">{{ __('common.address') }}</label>
                            <textarea name="address" rows="3" class="form-control @error('address', 'add') is-invalid @enderror"
                                placeholder="{{ __('party.enter_address') }}">{{ old('address') }}</textarea>
                            @error('address', 'add')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i
                                class="fa-solid fa-xmark me-1"></i> {{ __('common.close') }}</button>
                        <button type="submit" class="btn btn-primary"><i class="fa fa-save me-1"></i>
                            {{ __('common.save') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- edit modal  --}}
    @foreach ($customerCompanies as $company)
        <div class="modal fade" id="editCustomerModal{{ $company->id }}" tabindex="-1" aria-hidden="true"
            data-bs-backdrop="static" data-bs-keyboard="false">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="{{ route('customer-company.update', $company->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-header">
                            <h5 class="modal-title"><i class="fa fa-edit me-2"></i>
                                {{ __('party.edit_customer_company') }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">{{ __('party.company_name') }} <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="name"
                                    value="{{ session('edit_customer_id') == $company->id && $errors->getBag('edit')->any() ? old('name', $company->name) : $company->name }}"
                                    class="form-control @error('name', 'edit') is-invalid @enderror"
                                    placeholder="{{ __('party.enter_company_name') }}" required>
                                @error('name', 'edit')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">{{ __('common.email') }}</label>
                                <input type="email" name="email"
                                    value="{{ session('edit_customer_id') == $company->id && $errors->getBag('edit')->any() ? old('email', $company->email) : $company->email }}"
                                    class="form-control @error('email', 'edit') is-invalid @enderror"
                                    placeholder="{{ __('party.enter_email') }}">
                                @error('email', 'edit')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">{{ __('common.phone') }}</label>
                                <input type="text" name="phone"
                                    value="{{ session('edit_customer_id') == $company->id && $errors->getBag('edit')->any() ? old('phone', $company->phone) : $company->phone }}"
                                    class="form-control @error('phone', 'edit') is-invalid @enderror"
                                    placeholder="{{ __('party.enter_phone_number') }}">
                                @error('phone', 'edit')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">{{ __('common.address') }}</label>
                                <textarea name="address" rows="3" class="form-control @error('address', 'edit') is-invalid @enderror"
                                    placeholder="{{ __('party.enter_address') }}">{{ session('edit_customer_id') == $company->id && $errors->getBag('edit')->any() ? old('address', $company->address) : $company->address }}</textarea>
                                @error('address', 'edit')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i
                                    class="fa-solid fa-xmark me-1"></i> {{ __('common.close') }}</button>
                            <button type="submit" class="btn btn-primary"><i class="fa fa-save me-1"></i>
                                {{ __('common.update') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
@endsection

@push('scripts')
    @if ($errors->getBag('add')->any())
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const modalElement = document.getElementById('addCustomerModal');

                if (modalElement) {
                    bootstrap.Modal.getOrCreateInstance(modalElement).show();
                }
            });
        </script>
    @endif

    @if ($errors->getBag('edit')->any() && session('edit_customer_id'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const customerId = @json(session('edit_customer_id'));
                const modal = document.getElementById('editCustomerModal' + customerId);

                if (modal) {
                    bootstrap.Modal.getOrCreateInstance(modal).show();
                }
            });
        </script>
    @endif
@endpush

@push('styles')
    <style>
        @media (max-width: 767.98px) {
            .sales-customer-index-page {
                padding: 1rem !important;
            }

            .sales-customer-index-page>.d-flex {
                align-items: stretch !important;
                flex-direction: column;
                gap: 1rem;
            }

            .sales-customer-index-page>.d-flex>div:last-child,
            .sales-customer-index-page>.d-flex>div:last-child>form,
            .sales-customer-index-page>.d-flex>div:last-child>button {
                width: 100%;
            }

            .sales-customer-index-page>.d-flex>div:last-child {
                align-items: stretch !important;
                flex-direction: column;
            }

            .sales-customer-index-page>.d-flex form {
                flex-wrap: wrap;
            }

            .sales-customer-index-page>.d-flex form>div,
            .sales-customer-index-page>.d-flex form>button,
            .sales-customer-index-page>.d-flex form>a {
                flex: 1 1 100%;
                width: 100% !important;
                min-width: 0;
            }
        }
    </style>
@endpush
