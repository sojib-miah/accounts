@extends('BackEnd.Auth.layout')

@section('title', __('common.forgot_password_title'))

@section('content')
    <div class="text-center mb-4">
        <div class="mb-4">
            <img src="{{ optional(setting())->logo ? asset('uploads/settings/' . setting()->logo) : asset('uploads/logo.png') }}"
                alt="{{ config('app.name') }}" class="auth-logo mx-auto">
        </div>
        <h1 class="h3 fw-bold mb-2">{{ __('common.forget_password') }}</h1>
        <p class="text-body-secondary mb-0">{{ __('common.fill_the_form') }}</p>
    </div>

    @if (session('error'))
        <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
    @endif

    @if (session('success'))
        <div class="alert alert-success" role="alert">{{ session('success') }}</div>
    @endif

    <form id="formAuthentication" method="POST" action="{{ route('admin.password.email') }}">
        @csrf
        <div class="mb-4">
            <label for="email" class="form-label">{{ __('home.email_address') }}</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                placeholder="{{ __('common.enter_email') }}"
                class="form-control @error('email') is-invalid @enderror" autocomplete="email" required>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-grid gap-2 d-sm-flex">
            <a href="{{ route('admin.login') }}" id="backBtn" class="btn btn-outline-primary flex-fill">
                {{ __('common.back_to_login') }}
            </a>
            <button id="registerBtn" type="submit" class="btn btn-primary auth-submit flex-fill">
                {{ __('common.submit') }}
            </button>
        </div>
    </form>

    <p class="text-center text-body-secondary mt-4 mb-0">
        {{ __('common.already_account') }}
        <a href="{{ route('admin.login') }}" class="fw-semibold">{{ __('common.login') }}</a>
    </p>
@endsection
