<x-layouts.app title="Login | SplitPay">
    <div class="card card-accent" style="max-width:480px; margin: 40px auto; padding: 32px;">
        <div class="text-center mb-4">
            <div class="d-inline-flex justify-content-center align-items-center mb-2" style="width: 48px; height: 48px; background-color: var(--primary-light); border-radius: 50%;">
                <i class="bi bi-lock-fill text-success fs-4"></i>
            </div>
            <h1>Welcome Back</h1>
            <p class="text-secondary">Sign in to manage your shared expenses</p>
        </div>

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div>
                <label for="email"><i class="bi bi-envelope"></i> Email address</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" required autofocus>
            </div>
            
            <div class="mt-2">
                <div class="d-flex justify-content-between align-items-center">
                    <label for="password" style="margin: 0;"><i class="bi bi-key"></i> Password</label>
                    <a href="{{ route('password.request') }}" class="text-success fw-bold" style="font-size: 13px;">Forgot password?</a>
                </div>
                <input type="password" id="password" name="password" placeholder="••••••••" required style="margin-top: 6px;">
            </div>



            <button type="submit" class="w-100 mt-4">
                <i class="bi bi-box-arrow-in-right"></i> Sign In
            </button>
        </form>
        
        <div class="text-center mt-4 pt-3 border-top">
            <span class="text-secondary">New to SplitPay?</span>
            <a href="{{ route('register') }}" class="fw-bold ms-1 text-success">Create an account</a>
        </div>
    </div>
</x-layouts.app>
