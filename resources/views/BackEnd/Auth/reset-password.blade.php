@extends('BackEnd.Auth.layout')

@section('title', __('common.reset_password_title'))

@section('content')
    <div class="text-center mb-4">
        <div class="mb-4">
            <img src="{{ optional(setting())->logo ? asset('uploads/settings/' . setting()->logo) : asset('uploads/logo.png') }}"
                alt="{{ config('app.name') }}" class="auth-logo mx-auto">
        </div>
        <h1 class="h3 fw-bold mb-2">{{ __('common.reset_passwoed') }}</h1>
        <p class="text-body-secondary mb-0">{{ __('common.fill_the_form') }}</p>
    </div>

    @if (session('error'))
        <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
    @endif

    @if (session('success'))
        <div class="alert alert-success" role="alert">{{ session('success') }}</div>
    @endif

    <form id="formAuthentication" method="POST" action="{{ route('admin.password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div class="mb-3">
            <label for="email" class="form-label">{{ __('home.email_address') }}</label>
            <input id="email" type="email" name="email" value="{{ old('email', $email) }}"
                placeholder="{{ __('common.enter_email') }}"
                class="form-control @error('email') is-invalid @enderror" autocomplete="email" required>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">{{ __('common.password') }}</label>
            <div class="input-group auth-input-group">
                <input id="password" type="password" name="password" placeholder="{{ __('common.enter_password') }}"
                    class="form-control @error('password') is-invalid @enderror" autocomplete="new-password" required>
                <button id="togglePassword" type="button" class="btn btn-outline-secondary" aria-label="Toggle password visibility">
                    <i class="fa-solid fa-eye"></i>
                </button>
            </div>
            @error('password')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label for="confirmPassword" class="form-label">{{ __('common.confirm_password') }}</label>
            <div class="input-group auth-input-group">
                <input id="confirmPassword" type="password" name="password_confirmation"
                    placeholder="{{ __('common.enter_comfirm_password') }}"
                    class="form-control" autocomplete="new-password" required>
                <button id="toggleConfirmPassword" type="button" class="btn btn-outline-secondary" aria-label="Toggle password visibility">
                    <i class="fa-solid fa-eye"></i>
                </button>
            </div>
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

@push('scripts')
    <script>
        function setupPasswordToggle(inputId, buttonId) {
            const input = document.getElementById(inputId);
            const button = document.getElementById(buttonId);
            const icon = button?.querySelector('i');

            button?.addEventListener('click', function() {
                const isPassword = input.getAttribute('type') === 'password';
                input.setAttribute('type', isPassword ? 'text' : 'password');
                icon.classList.toggle('fa-eye', !isPassword);
                icon.classList.toggle('fa-eye-slash', isPassword);
            });
        }

        setupPasswordToggle('password', 'togglePassword');
        setupPasswordToggle('confirmPassword', 'toggleConfirmPassword');
    </script>
@endpush
