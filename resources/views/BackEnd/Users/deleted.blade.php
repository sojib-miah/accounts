@extends('BackEnd.Layouts.layout')

@section('title', __('common.soft_delete_users_list'))

@section('content')
    <div class="p-5">
        <div class="card mt-5">
            <div class="card-header">
                <h4><i class="fa-solid fa-list-ul me-2"></i> {{ __('common.deleted_users_list') }}</h4>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead>
                        <tr>
                            <th>{{ __('common.sn') }}</th>
                            <th>{{ __('common.name') }}</th>
                            <th>{{ __('common.email') }}</th>
                            <th>{{ __('common.company') }}</th>
                            <th>{{ __('common.branch') }}</th>
                            <th>{{ __('common.deleted_at') }}</th>
                            <th width="180">{{ __('common.action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ optional($user->company)->name }}</td>
                                <td>{{ optional($user->branch)->name }}</td>
                                <td>{{ $user->deleted_at->format('d M Y h:i A') }}</td>
                                <td class="text-center">
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-light border-0" data-bs-toggle="dropdown">
                                            <i class="fa fa-ellipsis-v"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end shadow">
                                            <li>
                                                <form action="{{ route('users.restore', $user->id) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <button class="dropdown-item" type="submit"
                                                        onclick="return confirm(@json(__('messages.restore_user')))"
                                                        title="{{ __('common.restore_user_label') }}">
                                                        <i class="fa fa-sync"></i> {{ __('common.restore') }}
                                                    </button>
                                                </form>
                                            </li>
                                            <li>
                                                <form action="{{ route('users.forceDelete', $user->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="dropdown-item text-danger" type="submit"
                                                        title="{{ __('common.permanent_delete_user') }}"
                                                        onclick="return confirm(@json(__('messages.permanently_delete_user_confirm')))">
                                                        <i class="fa fa-trash"></i> {{ __('common.permanent_delete') }}
                                                    </button>
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">
                                    {{ __('common.no_deleted_users_found') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="p-3">
                    {{ $users->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
