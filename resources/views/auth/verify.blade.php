<x-layouts.app title="Verify Email | SplitPay">
    <div class="card card-accent" style="max-width:480px; margin: 40px auto; padding: 32px;">
        <div class="text-center mb-4">
            <div class="d-inline-flex justify-content-center align-items-center mb-2" style="width: 48px; height: 48px; background-color: var(--primary-light); border-radius: 50%;">
                <i class="bi bi-shield-check text-success fs-4"></i>
            </div>
            <h1>Verify Your Email</h1>
            <p class="text-secondary">We have sent a 6-digit OTP verification code to your email address.</p>
        </div>

        <form method="POST" action="{{ url('/register/verify') }}">
            @csrf
            <div>
                <label for="otp" class="text-center d-block"><i class="bi bi-key"></i> Enter 6-digit verification code</label>
                <input id="otp" name="otp" placeholder="123456" class="text-center fw-bold fs-4 tracking-widest" style="letter-spacing: 6px;" required autocomplete="one-time-code" autofocus>
            </div>

            <button type="submit" class="w-100 mt-4">
                <i class="bi bi-check2-circle"></i> Verify Code
            </button>
        </form>

        <div class="text-center mt-4 pt-3 border-top">
            <p class="muted mb-2"><i class="bi bi-info-circle"></i> Didn't receive the email code?</p>
            <form method="POST" action="{{ route('register.resend_otp') }}">
                @csrf
                <button type="submit" class="btn secondary py-2 w-100" style="min-height: 38px; font-size: 13px;">
                    <i class="bi bi-arrow-clockwise"></i> Resend Verification Code
                </button>
            </form>
        </div>
    </div>
</x-layouts.app>
