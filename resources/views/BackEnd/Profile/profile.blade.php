@extends('BackEnd.Layouts.layout')

@section('title', __('common.profile_management'))

@section('content')
    <div class="container-p-y p-5">
        <div class="row">
            <!-- Left Side -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body text-center">
                        @if ($user->image)
                            <img src="{{ asset('uploads/users/' . $user->image) }}" class="rounded-circle mb-3" width="120">
                        @else
                            <img src="https://ui-avatars.com/api/?name={{ $user->name }}" class="rounded-circle mb-3"
                                width="120">
                        @endif
                        <h4>{{ $user->name }}</h4>
                        <p class="text-muted">
                            {{ $user->email }}
                        </p>
                        <h6>
                            {{ __('common.role_colon') }}
                            @foreach ($user->roles as $role)
                                <span class="badge bg-primary">
                                    {{ $role->name }}
                                </span>
                            @endforeach
                        </h6>
                        <hr>
                        <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#passwordModal">
                            {{ __('common.change_password') }}
                        </button>
                    </div>
                </div>
            </div>
            <!-- Right Side -->
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5>{{ __('common.update_profile') }}</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label>{{ __('common.name') }}</label>
                                <input type="text" name="name" class="form-control" value="{{ $user->name }}">
                            </div>
                            <div class="mb-3">
                                <label>{{ __('common.email') }}</label>
                                <input type="email" name="email" class="form-control" value="{{ $user->email }}">
                            </div>
                            <div class="mb-3">
                                <label>{{ __('common.role') }}</label>
                                <input type="text" class="form-control"
                                    value="{{ $user->roles->pluck('name')->implode(', ') }}" readonly>
                            </div>
                            <div class="mb-3">
                                <label>{{ __('common.profile_image') }}</label>
                                <input type="file" name="image" class="form-control">
                            </div>
                            <button class="btn btn-primary">
                                {{ __('common.update_profile') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Password Modal -->
    <div class="modal fade" id="passwordModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('profile.password') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5>
                            {{ __('common.change_password') }}
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal">
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>
                                {{ __('common.current_password') }}
                            </label>
                            <input type="password" name="current_password" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label>
                                {{ __('common.new_password') }}
                            </label>
                            <input type="password" name="password" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label>
                                {{ __('common.confirm_password') }}
                            </label>
                            <input type="password" name="password_confirmation" class="form-control">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">
                            {{ __('common.update_password') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
