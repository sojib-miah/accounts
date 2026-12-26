@extends('BackEnd.Layouts.layout')

@section('title', __('common.permission_management'))

@section('content')
    <div class="p-5">
        <div class="card">
            <div class="card-header mb-4">
                <div class="row align-items-center g-3">
                    {{-- Title --}}
                    <div class="col-12 col-lg-4">
                        <h4 class="mb-0">
                            <i class="fa-solid fa-list-ul me-2"></i>
                            {{ __('common.permissions_list') }}
                        </h4>
                    </div>

                    {{-- Search & Create Buttons --}}
                    <div class="col-12 col-lg-8">
                        <div class="row g-2">
                            {{-- Search Form --}}
                            <div class="col-12 col-md">
                                <form action="{{ route('permissions.index') }}" method="GET">
                                    <div class="row g-2">
                                        {{-- Search Input --}}
                                        <div class="col-12 col-sm">
                                            <input type="search" name="search" value="{{ request('search') }}"
                                                class="form-control" placeholder="{{ __('common.search_permission') }}">
                                        </div>

                                        {{-- Search Button --}}
                                        <div class="col-6 col-sm-auto">
                                            <button type="submit" class="btn btn-primary w-100">
                                                <i class="fa fa-search me-1"></i>
                                                {{ __('common.search') }}
                                            </button>
                                        </div>

                                        {{-- Reset Button --}}
                                        @if (request('search'))
                                            <div class="col-6 col-sm-auto">
                                                <a href="{{ route('permissions.index') }}" class="btn btn-secondary w-100">
                                                    <i class="fa-solid fa-rotate-left me-1"></i>
                                                    {{ __('common.reset') }}
                                                </a>
                                            </div>
                                        @endif

                                    </div>
                                </form>
                            </div>

                            {{-- Create Permission --}}
                            @can('permission-create')
                                <div class="col-12 col-md-auto">
                                    <button class="btn btn-primary w-100" data-bs-toggle="modal"
                                        data-bs-target="#addPermissionModal">
                                        <i class="fa fa-plus me-2"></i>
                                        {{ __('common.create_permission') }}
                                    </button>
                                </div>
                            @endcan
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="card-datatable table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>{{ __('common.sn') }}</th>
                                <th>{{ __('common.name') }}</th>
                                <th>{{ __('common.assigned_roles') }}</th>
                                <th>{{ __('common.created_date') }}</th>
                                <th class="text-center">{{ __('common.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($permissions as $permission)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <strong>{{ $permission->name }}</strong>
                                    </td>
                                    <td>
                                        @foreach ($permission->roles as $role)
                                            <span class="badge bg-label-primary me-1">
                                                {{ $role->name ?? '-' }}
                                            </span>
                                        @endforeach
                                    </td>
                                    <td>
                                        {{ $permission->created_at->format('d M Y') }}
                                    </td>
                                    <td class="text-center">
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-light border-0" data-bs-toggle="dropdown">
                                                <i class="fa fa-ellipsis-v"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end shadow">
                                                <li>
                                                    @can('permission-edit')
                                                        <button class="dropdown-item" data-bs-toggle="modal"
                                                            data-bs-target="#editPermissionModal{{ $permission->id }}">
                                                            <i class="fa fa-edit"></i> {{ __('common.edit') }}
                                                        </button>
                                                    @endcan
                                                </li>
                                                <li>
                                                    @can('permission-delete')
                                                        <form action="{{ route('permissions.destroy', $permission->id) }}"
                                                            method="POST" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="dropdown-item text-danger"
                                                                onclick="return confirm(@json(__('messages.delete_permission')))">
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
                                    <td colspan="5" class="text-center">
                                        {{ __('common.no_permission_found') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="p-3">
                        {{ $permissions->links() }}
                    </div>
                </div>
            </div>
        </div>

        {{-- ADD MODAL --}}
        <div class="modal fade" id="addPermissionModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
            <div class="modal-dialog modal-dialog-centered modal-simple">
                <div class="modal-content">
                    <div class="modal-body">
                        <button type="button" class="btn-close btn-pinned" data-bs-dismiss="modal">
                        </button>
                        <div class="text-center mb-4">
                            <h3><i class="fa fa-plus me-2"></i> {{ __('common.add_new_permission') }}</h3>
                            <p class="text-body-secondary">
                                {{ __('common.permissions_you_may_use') }}
                            </p>
                        </div>
                        <form action="{{ route('permissions.store') }}" method="POST">
                            @csrf
                            <div class="mb-4">
                                <label class="form-label">{{ __('common.permission_name') }} <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="name"
                                    class="form-control @error('name', 'add') is-invalid @enderror"
                                    placeholder="{{ __('common.permission_name_placeholder') }}"
                                    value="{{ old('name') }}" required>
                                @error('name', 'add')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                                <div class="my-2">
                                    <label>
                                        <input type="checkbox" id="checkAll">
                                        {{ __('common.select_all') }}
                                    </label>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-3">
                                        <label>
                                            <input type="checkbox" name="actions[]" value="list">
                                            {{ __('common.list_label') }}
                                        </label>
                                    </div>
                                    <div class="col-3">
                                        <label>
                                            <input type="checkbox" name="actions[]" value="create">
                                            {{ __('common.create') }}
                                        </label>
                                    </div>
                                    <div class="col-3">
                                        <label>
                                            <input type="checkbox" name="actions[]" value="edit">
                                            {{ __('common.edit') }}
                                        </label>
                                    </div>
                                    <div class="col-3">
                                        <label>
                                            <input type="checkbox" name="actions[]" value="delete">
                                            {{ __('common.delete') }}
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="text-center pt-5">
                                <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">
                                    <i class="fa-solid fa-xmark me-1"></i> {{ __('common.cancel') }}
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa fa-save me-1"></i> {{ __('common.create_permission') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        {{-- EDIT MODALS --}}
        @foreach ($permissions as $permission)
            <div class="modal fade" id="editPermissionModal{{ $permission->id }}" tabindex="-1"
                data-bs-backdrop="static" data-bs-keyboard="false">
                <div class="modal-dialog modal-dialog-centered modal-simple">
                    <div class="modal-content">
                        <div class="modal-body">
                            <button type="button" class="btn-close btn-pinned" data-bs-dismiss="modal">
                            </button>
                            <div class="text-center mb-4">
                                <h3><i class="fa fa-edit me-2"></i> {{ __('common.edit_permission') }}</h3>
                                <p class="text-body-secondary">
                                    {{ __('common.edit_permission_description') }}
                                </p>
                            </div>
                            <div class="alert alert-warning">
                                <h6 class="alert-heading">
                                    {{ __('common.permission_name_warning') }}
                                </h6>
                                <p class="mb-0">
                                    {{ __('common.permission_change_warning') }}
                                </p>
                            </div>
                            <form action="{{ route('permissions.update', $permission->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="mb-4">
                                    <label class="form-label">
                                        {{ __('common.permission_name') }}
                                    </label>
                                    <input type="text" name="name" value="{{ $permission->name }}"
                                        class="form-control">
                                    @error('name', 'edit')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="text-center pt-5">
                                    <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">
                                        <i class="fa-solid fa-xmark me-1"></i> {{ __('common.close') }}
                                    </button>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fa fa-save me-1"></i> {{ __('common.update_permission') }}
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection

@push('scripts')
    <script>
        $('#checkAll').change(function() {

            $('input[name="actions[]"]')
                .prop('checked', $(this).prop('checked'));

        });
    </script>

    @if ($errors->add->any())
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                new bootstrap.Modal(document.getElementById('addPermissionModal')).show();
            });
        </script>
    @endif
@endpush
