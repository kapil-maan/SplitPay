<x-layouts.app title="Reset Password | SplitPay">
    <div class="card card-accent" style="max-width:480px; margin: 40px auto; padding: 32px;">
        <div class="text-center mb-4">
            <div class="d-inline-flex justify-content-center align-items-center mb-2" style="width: 48px; height: 48px; background-color: var(--primary-light); border-radius: 50%;">
                <i class="bi bi-shield-lock-fill text-success fs-4"></i>
            </div>
            <h1>Reset Password</h1>
            <p class="text-secondary">Enter your OTP verification code and input your new account password.</p>
        </div>

        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            
            <div>
                <label for="email"><i class="bi bi-envelope"></i> Email address</label>
                <input type="email" id="email" name="email" value="{{ old('email', $email ?? '') }}" placeholder="you@example.com" required>
            </div>

            <div class="mt-2">
                <label for="otp" class="text-center d-block"><i class="bi bi-key"></i> 6-digit Reset OTP</label>
                <input id="otp" name="otp" placeholder="123456" class="text-center fw-bold fs-5" style="letter-spacing: 4px;" required autocomplete="off" autofocus>
            </div>

            <div class="mt-2">
                <label for="password"><i class="bi bi-lock"></i> New Password</label>
                <input type="password" id="password" name="password" placeholder="••••••••" required>
            </div>

            <div class="mt-2">
                <label for="password_confirmation"><i class="bi bi-shield-check"></i> Confirm Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" placeholder="••••••••" required>
            </div>

            <button type="submit" class="w-100 mt-4">
                <i class="bi bi-arrow-repeat"></i> Update Password
            </button>
        </form>

        <div class="text-center mt-4 pt-3 border-top">
            <a href="{{ route('login') }}" class="fw-bold text-success text-decoration-none"><i class="bi bi-arrow-left"></i> Cancel and sign in</a>
        </div>
    </div>
</x-layouts.app>
