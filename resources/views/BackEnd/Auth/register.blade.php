@extends('BackEnd.Auth.layout')

@section('title', __('common.register_title'))

@section('content')
    <div class="text-center mb-4">
        <div class="mb-4">
            <img src="{{ optional(setting())->logo ? asset('uploads/settings/' . setting()->logo) : asset('uploads/logo.png') }}"
                alt="{{ config('app.name') }}" class="auth-logo mx-auto">
        </div>
        <h1 class="h3 fw-bold mb-2">{{ __('common.registration') }}</h1>
        <p class="text-body-secondary mb-0">{{ __('common.fill_in') }}</p>
    </div>

    <form id="formAuthentication" method="POST" action="{{ route('admin.register.store') }}">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">{{ __('common.username') }}</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}"
                placeholder="{{ __('common.enter_username') }}"
                class="form-control @error('name') is-invalid @enderror" autocomplete="username" required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">{{ __('home.email_address') }}</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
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

        <div class="mb-3">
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

        <div class="form-check mb-4">
            <input type="checkbox" name="terms" id="terms" class="form-check-input">
            <label for="terms" class="form-check-label small">
                {{ __('common.i_agree') }}
                <a href="javascript:void(0);" class="fw-semibold">{{ __('common.terms_conditions') }}</a>
            </label>
        </div>

        <button type="submit" id="registerBtn" class="btn btn-primary auth-submit w-100 py-2 fw-semibold">
            {{ __('common.create_account') }}
        </button>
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
