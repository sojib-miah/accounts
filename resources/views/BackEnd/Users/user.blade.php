@extends('BackEnd.Layouts.layout')

@section('title', __('common.user_management'))

@section('content')
    <div class="p-5">
        <div class="container-p-y">
            <div class="row g-6 mb-6">
                <div class="col-sm-6 col-xl-3">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-start justify-content-between">
                                <div class="content-left">
                                    <span class="text-heading">{{ __('common.session') }}</span>
                                    <div class="d-flex align-items-center my-1">
                                        <h4 class="mb-0 me-2">{{ $users->count() }}</h4>
                                    </div>
                                    <small class="mb-0">{{ __('common.total_users') }}</small>
                                </div>
                                <div class="avatar">
                                    <span class="avatar-initial rounded bg-label-primary">
                                        <i class="icon-base ti tabler-users icon-26px"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- <div class="col-sm-6 col-xl-3">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-start justify-content-between">
                                <div class="content-left">
                                    <span class="text-heading">{{ __('common.active_users') }}</span>
                                    <div class="d-flex align-items-center my-1">
                                        <h4 class="mb-0 me-2">{{ $users->where('status', 1)->count() }}</h4>
                                    </div>
                                    <small class="mb-0">{{ __('common.last_week_analytics') }}</small>
                                </div>
                                <div class="avatar">
                                    <span class="avatar-initial rounded bg-label-success">
                                        <i class="icon-base ti tabler-user-check icon-26px"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> --}}
            </div>
            <!-- Users List Table -->
            <div class="card">
                <div class="card-header border-bottom">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0"><i class="fa-solid fa-list-ul me-2"></i> {{ __('common.all_users_list') }}</h4>
                        <div class="d-flex align-items-center gap-2">
                            <form action="{{ route('users.index') }}" method="GET"
                                class="d-flex justify-content-center align-items-center gap-2">
                                <div style="width: 200px;">
                                    <select name="company_id" class="form-select select2 w-100">
                                        <option value="">{{ __('common.select_company') }}</option>
                                        @foreach ($companies as $company)
                                            <option value="{{ $company->id }}"
                                                {{ request('company_id') == $company->id ? 'selected' : '' }}>
                                                {{ $company->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <input type="search" name="search" value="{{ request('search') }}"
                                        class="form-control" placeholder="{{ __('common.search_users') }}">
                                </div>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa fa-search me-1"></i>
                                    {{ __('common.search') }}
                                </button>
                                @if (request('search') || request('company_id'))
                                    <a href="{{ route('users.index') }}" class="btn btn-secondary">
                                        <i class="fa-solid fa-rotate-left me-1"></i> {{ __('common.reset') }}
                                    </a>
                                @endif
                            </form>
                            @can('user-create')
                                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal">
                                    <i class="fa fa-plus me-2"></i> {{ __('common.add_user') }}
                                </button>
                            @endcan
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center row pt-4 gap-4 gap-md-0">
                        <div class="col-md-4 user_role"></div>
                        <div class="col-md-4 user_plan"></div>
                        <div class="col-md-4 user_status"></div>
                    </div>
                </div>
                <div class="card-datatable">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>{{ __('common.sn') }}</th>
                                <th>{{ __('common.id') }}</th>
                                <th>{{ __('common.company_name') }}</th>
                                <th>{{ __('common.user_name') }}</th>
                                <th>{{ __('company.phone_no') }}</th>
                                <th>{{ __('common.email') }}</th>
                                <th>{{ __('common.role') }}</th>
                                <th>{{ __('common.package') }}</th>
                                <th>{{ __('common.created') }}</th>
                                <th width="180">{{ __('common.action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $user)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $user->id }}</td>
                                    <td>{{ $user->company->name ?? '-' }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">

                                            <div class="avatar avatar-sm me-3">
                                                <span class="avatar-initial rounded-circle bg-label-primary">
                                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                                </span>
                                            </div>
                                            <span>{{ $user->name }}</span>
                                        </div>
                                    </td>
                                    <td>{{ $user->phone }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                        @foreach ($user->roles as $role)
                                            <span class="badge bg-label-primary">
                                                {{ $role->name }}
                                            </span>
                                        @endforeach
                                    </td>
                                    <td>
                                        @if ($user->companyPackage)
                                            <span class="badge bg-primary">
                                                {{ $user->companyPackage->package->name }}
                                            </span>
                                        @else
                                            <span class="badge bg-danger">
                                                {{ __('common.no_package') }}
                                            </span>
                                        @endif
                                    </td>
                                    <td>{{ $user->created_at->format('d M Y') }}</td>
                                    <td class="text-center">
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-light border-0" data-bs-toggle="dropdown">
                                                <i class="fa fa-ellipsis-v"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end shadow">
                                                @if (!$user->hasRole('Super-Admin'))
                                                    <li class="mb-2">
                                                        @can('user-edit')
                                                            <button class="dropdown-item" data-bs-toggle="modal"
                                                                data-bs-target="#editUser{{ $user->id }}">
                                                                <i class="fa fa-edit"></i> {{ __('common.edit') }}
                                                            </button>
                                                        @endcan
                                                    </li>
                                                    <li>
                                                        @can('user-delete')
                                                            <form action="{{ route('users.destroy', $user->id) }}"
                                                                method="POST" class="d-inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="dropdown-item text-danger"
                                                                    onclick="return confirm(@json(__('messages.are_you_sure_delete_user')))">
                                                                    <i class="fa fa-trash"></i> {{ __('common.delete') }}
                                                                </button>
                                                            </form>
                                                        @endcan
                                                    </li>
                                                @endif
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="p-3">
                    {{ $users->links() }}
                </div>
            </div>
        </div>
    </div>

    {{-- add modal  --}}
    <div class="modal fade" id="addUserModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-body">
                    <button type="button" class="btn-close btn-pinned" data-bs-dismiss="modal">
                    </button>
                    <div class="text-center mb-4">
                        <h3>{{ __('common.add_new_user') }}</h3>
                    </div>
                    <form action="{{ route('users.store') }}" method="POST">
                        @csrf
                        <div class="row mb-4">
                            <div class="col-md-6 mb-4">
                                <label class="form-label">{{ __('common.user_name') }}</label>
                                <input type="text" name="name" class="form-control" value="{{ old('name') }}"
                                    required>
                                @error('name', 'add')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label">{{ __('common.company_name') }}</label>
                                <input type="text" name="company_name" class="form-control"
                                    value="{{ old('company_name') }}" required>
                                @error('company_name', 'add')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label">{{ __('common.branch_name') }}</label>
                                <input type="text" name="branch_name" class="form-control"
                                    value="{{ old('branch_name') }}" required>
                                @error('branch_name', 'add')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label">{{ __('common.user_email') }}</label>
                                <input type="email" name="email" class="form-control" required
                                    value="{{ old('email') }}">
                                @error('email', 'add')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label">{{ __('common.password') }}</label>
                                <input type="password" name="password" class="form-control" required>
                                @error('password', 'add')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label">{{ __('common.role') }}</label>
                                <select name="role" class="form-select select2" required>
                                    <option value="">
                                        {{ __('common.select_role') }}
                                    </option>
                                    @foreach ($roles as $role)
                                        <option value="{{ $role->name }}">
                                            {{ $role->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('role', 'add')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label">{{ __('common.package') }}</label>
                                <select name="package_id" class="form-select select2" required>
                                    <option value="">{{ __('common.select_package') }}</option>
                                    @foreach ($packages as $package)
                                        <option value="{{ $package->id }}">
                                            {{ $package->name }}
                                            ({{ number_format($package->price, 2) }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('package_id', 'add')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <hr>
                        <div class="text-end">
                            <button type="submit" class="btn btn-primary me-2">
                                {{ __('common.create_user') }}
                            </button>
                            <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">
                                {{ __('common.cancel') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- edit modal  --}}
    @foreach ($users as $user)
        <div class="modal fade" id="editUser{{ $user->id }}" tabindex="-1" data-bs-backdrop="static"
            data-bs-keyboard="false">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <form action="{{ route('users.update', $user->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-header">
                            <h5>{{ __('common.edit_user') }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal">
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="mb-3 col-md-6">
                                    <label>{{ __('common.user_name') }}</label>
                                    <input type="text" name="name" value="{{ $user->name }}"
                                        class="form-control">
                                    @error('name', 'edit')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label class="form-label">{{ __('common.company_name') }}</label>
                                    <input type="text" name="company_name" class="form-control"
                                        value="{{ $user->company->name ?? '' }}" required>
                                    @error('company_name', 'add')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label class="form-label">{{ __('common.branch_name') }}</label>
                                    <input type="text" name="branch_name" class="form-control"
                                        value="{{ $user->branch->name ?? '' }}" required>
                                    @error('branch_name', 'add')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label class="form-label">{{ __('common.user_email') }}</label>
                                    <input type="email" name="email" value="{{ $user->email }}"
                                        class="form-control">
                                    @error('email', 'edit')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label class="form-label">{{ __('common.role') }}</label>
                                    <select name="role" class="form-select select2">
                                        <option value="">
                                            {{ __('common.select_role') }}
                                        </option>
                                        @foreach ($roles as $role)
                                            <option value="{{ $role->name }}"
                                                {{ $user->hasRole($role->name) ? 'selected' : '' }}>
                                                {{ $role->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('role', 'edit')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label class="form-label">{{ __('common.package') }}</label>
                                    <select name="package_id" class="form-select select2" required>
                                        <option value="">{{ __('common.select_package') }}</option>
                                        @foreach ($packages as $package)
                                            <option value="{{ $package->id }}"
                                                {{ optional($user->companyPackage)->package_id == $package->id ? 'selected' : '' }}>
                                                {{ $package->name }}
                                                ({{ number_format($package->price, 2) }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('package_id', 'edit')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">
                                {{ __('company.update_user') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
@endsection

@push('scripts')
    @if ($errors->add->any())
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                new bootstrap.Modal(document.getElementById('addUserModal')).show();
            });
        </script>
    @endif
@endpush
