@extends('BackEnd.Layouts.layout')
@section('title', __('common.admin_login_as_user'))
@section('content')
    <div class="p-5 mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">
                            <i class="fa fa-user-secret me-2"></i>
                            {{ __('common.login_as_user') }}
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-warning">
                            <i class="fa fa-exclamation-triangle me-2"></i>
                            {{ __('common.login_as_user_notice') }}
                        </div>
                        <form action="{{ route('admin.login-as-user.login') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">
                                    {{ __('common.user_id') }} <span class="text-danger">*</span>
                                </label>

                                <input type="number" name="user_id"
                                    class="form-control @error('user_id') is-invalid @enderror" value="{{ old('user_id') }}"
                                    placeholder="{{ __('common.enter_user_id') }}" min="1" required>

                                @error('user_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">
                                    {{ __('common.username') }} <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="name"
                                    class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}"
                                    placeholder="{{ __('common.enter_username') }}" required>

                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-primary w-100"
                                onclick="return confirm(@json(__('messages.login_as_user_confirm')))">
                                <i class="fa fa-sign-in-alt me-1"></i>
                                {{ __('common.login_as_user') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
