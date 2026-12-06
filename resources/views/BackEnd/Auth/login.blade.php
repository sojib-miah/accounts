@extends('BackEnd.Auth.layout')

@section('title', __('common.login_page'))

@section('content')
    <div class="text-center mb-4">
        <div class="mb-4">
            <img src="{{ optional(setting())->logo ? asset('uploads/settings/' . setting()->logo) : asset('uploads/logo.png') }}"
                alt="{{ config('app.name') }}" class="auth-logo mx-auto">
        </div>
        <h1 class="h3 fw-bold mb-2">{{ __('common.welocome_back') }}</h1>
        <p class="text-body-secondary mb-0">{{ __('common.sign_in') }}</p>
    </div>

    @if (session('error'))
        <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
    @endif

    @if (session('success'))
        <div class="alert alert-success" role="alert">{{ session('success') }}</div>
    @endif

    <form id="formAuthentication" method="POST" action="{{ route('admin.login.submit') }}">
        @csrf
        <div class="mb-3">
            <label for="mobile" class="form-label">{{ __('common.email_username') }}</label>
            <div class="input-group auth-input-group has-validation">
                <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                <input id="mobile" type="text" name="login" value="{{ old('login') }}"
                    placeholder="{{ __('common.enter_email_username') }}"
                    class="form-control @error('login') is-invalid @enderror" autocomplete="username" required>
                @error('login')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">{{ __('common.password') }}</label>
            <div class="input-group auth-input-group has-validation">
                <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                <input id="password" type="password" name="password"
                    placeholder="{{ __('common.enter_password') }}"
                    class="form-control @error('password') is-invalid @enderror" autocomplete="current-password" required>
                <button type="button" id="togglePassword" class="btn btn-outline-secondary" aria-label="Toggle password visibility">
                    <i class="fa-solid fa-eye"></i>
                </button>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
            <div class="form-check">
                <input type="checkbox" name="remember" id="remember" class="form-check-input">
                <label for="remember" class="form-check-label">{{ __('common.remember_me') }}</label>
            </div>
            <a href="{{ route('admin.password.request') }}" class="link-info">{{ __('common.forgot_password') }}</a>
        </div>

        <button type="submit" id="loginBtn" class="btn btn-primary auth-submit w-100 py-2 fw-semibold">
            {{ __('common.login') }}
        </button>
    </form>

    <p class="text-center text-body-secondary mt-4 mb-0">
        {{ __('common.dont_account') }}
        <a href="{{ route('admin.register') }}" class="fw-semibold">{{ __('common.register') }}</a>
    </p>
@endsection

@push('scripts')
    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');
        const passwordIcon = togglePassword?.querySelector('i');

        togglePassword?.addEventListener('click', function() {
            const isPassword = password.getAttribute('type') === 'password';
            password.setAttribute('type', isPassword ? 'text' : 'password');
            passwordIcon.classList.toggle('fa-eye', !isPassword);
            passwordIcon.classList.toggle('fa-eye-slash', isPassword);
        });
    </script>
@endpush
