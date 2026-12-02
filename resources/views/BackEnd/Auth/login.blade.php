<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>{{ __('common.login_page') }}</title>

        <link rel="icon" type="image/x-icon"
            href="{{ optional(setting())->favaicon ? asset('uploads/settings/' . setting()->favaicon) : asset('default-favicon.png') }}" />
        <!-- Tailwind CSS -->
        <script src="https://cdn.tailwindcss.com"></script>
        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

        <style>
            input:-webkit-autofill,
            input:-webkit-autofill:hover,
            input:-webkit-autofill:focus,
            input:-webkit-autofill:active {
                -webkit-box-shadow: 0 0 0 1000px transparent inset !important;
                -webkit-text-fill-color: white !important;
                transition: background-color 9999s ease-in-out 0s;
            }
        </style>
    </head>

    <body>
        <main class="relative flex min-h-screen items-center justify-center bg-cover bg-center"
            style="background-image: url('{{ asset('assets/img/bg.jpg') }}');">
            <div class="absolute inset-0 bg-black/50 backdrop-blur-sm"></div>
            <div class="relative z-10 w-full max-w-md px-5">
                <div class="rounded-3xl border border-white/30 bg-white/5 p-8 shadow-2xl backdrop-blur-xl">
                    <div class="mb-8 flex justify-center">
                        <div class="rounded-2xl bg-white px-3 py-2 shadow-lg">
                            @if (optional(setting())->logo)
                                <img src="{{ optional(setting())->logo ? asset('uploads/settings/' . setting()->logo) : '' }}"
                                    alt="COMITS" class="h-auto w-44 object-contain">
                            @else
                                <img src="{{ asset('uploads/logo.png') }}" class="h-auto w-44 object-contain"
                                    alt="COMITS">
                            @endif
                        </div>
                    </div>
                    <div class="text-center">
                        <h2 class="text-3xl font-bold text-white">
                            {{ __('common.welocome_back') }}
                        </h2>
                        <p class="mt-2 text-white/70">
                            {{ __('common.sign_in') }}
                        </p>
                    </div>
                    <form id="formAuthentication" class="mb-6" method="POST"
                        action="{{ route('admin.login.submit') }}">

                        @if (session('error'))
                            <div class="my-2 rounded-lg bg-red-100 border border-red-400 text-red-700 px-4 py-3">
                                {{ session('error') }}
                            </div>
                        @endif

                        @if (session('success'))
                            <div class="my-2 rounded-lg bg-green-100 border border-green-400 text-green-700 px-4 py-3">
                                {{ session('success') }}
                            </div>
                        @endif

                        @csrf
                        <div class="mt-8">
                            <label class="text-sm text-white">
                                {{ __('common.email_username') }}
                            </label>
                            <div
                                class="mt-2 flex items-center rounded-xl border border-white/20 bg-white/10 backdrop-blur-md">
                                <div class="flex h-12 w-12 items-center justify-center text-white">
                                    <i class="fa-solid fa-user"></i>
                                </div>
                                <input id="mobile" type="text" name="login" value="{{ old('login') }}"
                                    placeholder="{{ __('common.enter_email_username') }}"
                                    class="flex-1 bg-transparent text-white placeholder:text-gray-300 outline-none">
                            </div>
                            @error('login')
                                <div class="text-red-500 text-sm mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mt-5">
                            <label class="text-sm text-white">
                                {{ __('common.password') }}
                            </label>
                            <div
                                class="mt-2 flex items-center rounded-xl border border-white/20 bg-white/10 backdrop-blur-md">
                                <div class="flex h-12 w-12 items-center justify-center text-white">
                                    <i class="fa-solid fa-lock"></i>
                                </div>
                                <input id="password" type="password" placeholder="{{ __('common.enter_password') }}"
                                    name="password"
                                    class="flex-1 bg-transparent text-white placeholder:text-gray-300 outline-none">
                                <button type="button" id="togglePassword"
                                    class="flex h-12 w-12 items-center justify-center text-white">
                                    <i class="fa-solid fa-eye"></i>
                                </button>
                            </div>
                            @error('password')
                                <div class="text-red-500 text-sm mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mt-6 flex items-center justify-between">
                            <label class="flex items-center gap-2 text-sm text-white">
                                <input type="checkbox" name="remember">
                                {{ __('common.remember_me') }}
                            </label>
                            <a href="{{ route('admin.password.request') }}"
                                class="text-cyan-300 transition hover:text-cyan-200">
                                {{ __('common.forgot_password') }}
                            </a>
                        </div>
                        <!-- Button -->
                        <button type="submit" id="loginBtn"
                            class="mt-8 w-full rounded-xl bg-cyan-500 py-3 text-lg font-semibold text-white transition duration-300 hover:scale-[1.02]">
                            {{ __('common.login') }}
                        </button>
                    </form>
                    <p class="mt-6 text-center text-white/80">
                        {{ __('common.dont_account') }}
                        <a href="{{ route('admin.register') }}"
                            class="font-semibold text-cyan-300 hover:text-cyan-200">
                            {{ __('common.register') }}
                        </a>
                    </p>
                </div>
            </div>
        </main>

        <script>
            const togglePassword = document.querySelector('#togglePassword');
            const password = document.querySelector('#password');
            const icon = togglePassword.querySelector('i');

            togglePassword.addEventListener('click', function() {
                // toggle type attribute
                const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                password.setAttribute('type', type);

                // toggle icon
                if (type === 'text') {
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                } else {
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                }
            });
        </script>
    </body>

</html>
