<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Mail\OtpVerificationMail;
use App\Mail\ForgotPasswordMail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $attributes = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', 'min:8'],
            'upi_id' => ['nullable', 'regex:/^[a-zA-Z0-9.\-_]{2,256}@[a-zA-Z]{2,64}$/'],
        ]);

        $otp = rand(100000, 999999);

        // Store registration info in session
        session([
            'pending_registration' => [
                'name' => $attributes['name'],
                'email' => $attributes['email'],
                'password' => Hash::make($attributes['password']),
                'upi_id' => $attributes['upi_id'] ?? null,
            ],
            'registration_otp' => $otp,
            'registration_otp_expires_at' => now()->addMinutes(10)->timestamp,
        ]);

        try {
            Mail::to($attributes['email'])->send(new OtpVerificationMail($otp));
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['email' => 'Failed to send verification email. Please check your SMTP settings. Details: ' . $e->getMessage()]);
        }

        return redirect()->route('register.verify')->with('status', 'Verification code sent to your email.');
    }

    public function showVerifyOtp(): View|RedirectResponse
    {
        if (! session()->has('pending_registration')) {
            return redirect()->route('register');
        }

        return view('auth.verify');
    }

    public function verifyOtp(Request $request): RedirectResponse
    {
        if (! session()->has('pending_registration')) {
            return redirect()->route('register');
        }

        $request->validate([
            'otp' => ['required', 'string', 'size:6'],
        ]);

        $savedOtp = session('registration_otp');
        $expiresAt = session('registration_otp_expires_at');

        if ($request->otp !== (string) $savedOtp || now()->timestamp > $expiresAt) {
            return back()->withErrors(['otp' => 'The entered OTP is incorrect or has expired.']);
        }

        $pending = session('pending_registration');

        $user = User::create([
            'name' => $pending['name'],
            'email' => $pending['email'],
            'password' => $pending['password'],
            'upi_id' => $pending['upi_id'],
        ]);

        // Clean session
        session()->forget(['pending_registration', 'registration_otp', 'registration_otp_expires_at']);

        Auth::login($user);

        return redirect()->route('dashboard')->with('status', 'Account created and verified successfully!');
    }

    public function resendRegistrationOtp(): RedirectResponse
    {
        if (! session()->has('pending_registration')) {
            return redirect()->route('register');
        }

        $pending = session('pending_registration');
        $otp = rand(100000, 999999);

        session([
            'registration_otp' => $otp,
            'registration_otp_expires_at' => now()->addMinutes(10)->timestamp,
        ]);

        try {
            Mail::to($pending['email'])->send(new OtpVerificationMail($otp));
        } catch (\Exception $e) {
            return back()->withErrors(['otp' => 'Failed to resend email. Please try again.']);
        }

        return back()->with('status', 'A new verification code has been sent to your email.');
    }

    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'The provided credentials do not match our records.'])->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'))->with('status', 'Logged in successfully.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing');
    }

    // Forgot Password
    public function showForgotPassword(): View
    {
        return view('auth.forgot-password');
    }

    public function sendForgotPasswordOtp(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
        ], [
            'email.exists' => 'We could not find a user with that email address.'
        ]);

        $user = User::where('email', $request->email)->firstOrFail();
        $otp = rand(100000, 999999);

        $user->update([
            'reset_otp' => $otp,
            'reset_otp_expires_at' => now()->addMinutes(15),
        ]);

        try {
            Mail::to($user->email)->send(new ForgotPasswordMail($otp));
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['email' => 'Failed to send OTP email. Details: ' . $e->getMessage()]);
        }

        session(['reset_password_email' => $user->email]);

        return redirect()->route('password.reset')->with('status', 'We have emailed your password reset OTP code.');
    }

    public function showResetPassword(): View|RedirectResponse
    {
        return view('auth.reset-password', [
            'email' => session('reset_password_email')
        ]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
            'otp' => ['required', 'string', 'size:6'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        $user = User::where('email', $request->email)->firstOrFail();

        if ($request->otp !== (string) $user->reset_otp || !$user->reset_otp_expires_at || $user->reset_otp_expires_at->isPast()) {
            return back()->withInput()->withErrors(['otp' => 'The entered OTP code is invalid or has expired.']);
        }

        $user->update([
            'password' => Hash::make($request->password),
            'reset_otp' => null,
            'reset_otp_expires_at' => null,
        ]);

        session()->forget('reset_password_email');

        return redirect()->route('login')->with('status', 'Your password has been reset successfully! You can now log in.');
    }
}
