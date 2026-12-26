<?php

namespace App\Http\Controllers\BackEnd;

use App\Http\Controllers\Controller;
use App\Models\CompanyPackage;
use App\Models\Package;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class AdminAuthController extends Controller
{
    public function registerForm()
    {
        if (auth()->check()) {
            return redirect()->route('dashboard.index');
        }

        return view('BackEnd.Auth.register');
    }

    public function registerStore(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:users,name'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'confirmed', 'min:6'],
        ]);

        DB::beginTransaction();

        try {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'company_id' => null,
                'branch_id' => null,
            ]);

            $user->assignRole('User');

            $trialPackage = Package::where('name', 'Trial')->where('is_active', true)->first();

            if ($trialPackage) {
                CompanyPackage::create([
                    'company_id' => null,
                    'user_id' => $user->id,
                    'package_id' => $trialPackage->id,
                    'start_date' => now()->toDateString(),
                    'expire_date' => now()->addDays(15)->toDateString(),
                    'status' => 'Active',
                ]);
            }
            DB::commit();
            // Fire Laravel Registration Event
            event(new Registered($user));

            return redirect()->route('admin.login')->with('success', __('messages.registration_successful_please_login'));
        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);

            return back()->withInput()->with('error', __('messages.registration_failed_please_try_again'));
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Login
    |--------------------------------------------------------------------------
    */

    public function loginForm()
    {
        if (auth()->check()) {
            return redirect()->route('dashboard.index');
        }

        return view('BackEnd.Auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required',
            'password' => 'required',
        ]);

        $field = filter_var($request->login, FILTER_VALIDATE_EMAIL) ? 'email' : 'name';

        if (Auth::attempt([$field => $request->login, 'password' => $request->password])) {
            $request->session()->regenerate();

            return redirect()->route('dashboard.index');
        }

        return back()->with('error', __('common.invalid_credentials'));
    }

    /*
    |--------------------------------------------------------------------------
    | Logout
    |--------------------------------------------------------------------------
    */

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    /*
    |--------------------------------------------------------------------------
    | Forgot Password
    |--------------------------------------------------------------------------
    */

    public function forgotPasswordForm()
    {
        if (auth()->check()) {
            return redirect()->route('dashboard.index');
        }

        return view('BackEnd.Auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user) {
            return back()->with('error', __('messages.email_not_found'));
        }
        $token = Str::random(64);
        DB::table('password_reset_tokens')
            ->updateOrInsert(
                ['email' => $user->email],
                [
                    'token' => Hash::make($token),
                    'created_at' => now(),
                ]
            );

        $link = route('admin.password.reset', $token).'?email='.urlencode($user->email);

        Mail::raw(
            "Reset Password: $link",
            function ($message) use ($user) {
                $message->to($user->email)->subject('Reset Password');
            }
        );

        return back()->with('success', __('common.reset_link_sent'));
    }

    /*
    |--------------------------------------------------------------------------
    | Reset Password
    |--------------------------------------------------------------------------
    */

    public function resetPasswordForm(Request $request, $token)
    {
        if (auth()->check()) {
            return redirect()->route('dashboard.index');
        }

        return view(
            'BackEnd.Auth.reset-password',
            [
                'token' => $token,
                'email' => $request->email,
            ]
        );
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|confirmed|min:6',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();
                event(new PasswordReset($user));
            }
        );

        if ($status !== Password::PASSWORD_RESET) {
            return back()->withInput($request->only('email'))->with('error', __($status));
        }

        return redirect()->route('admin.login')->with('success', __('messages.password_reset_successfully'));
    }
}
