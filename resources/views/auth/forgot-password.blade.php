<x-layouts.app title="Forgot Password | SplitPay">
    <div class="card card-accent" style="max-width:480px; margin: 40px auto; padding: 32px;">
        <div class="text-center mb-4">
            <div class="d-inline-flex justify-content-center align-items-center mb-2" style="width: 48px; height: 48px; background-color: var(--warning-light); border-radius: 50%;">
                <i class="bi bi-question-circle text-warning fs-4"></i>
            </div>
            <h1>Forgot Password?</h1>
            <p class="text-secondary">Enter your registered email address and we'll send you an OTP to reset your password.</p>
        </div>

        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            <div>
                <label for="email"><i class="bi bi-envelope"></i> Email address</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" required autofocus>
            </div>

            <button type="submit" class="w-100 mt-4">
                <i class="bi bi-send"></i> Send Reset OTP
            </button>
        </form>

        <div class="text-center mt-4 pt-3 border-top">
            <a href="{{ route('login') }}" class="fw-bold text-success text-decoration-none"><i class="bi bi-arrow-left"></i> Back to Sign In</a>
        </div>
    </div>
</x-layouts.app>
