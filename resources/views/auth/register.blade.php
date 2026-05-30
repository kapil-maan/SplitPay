<x-layouts.app title="Register | SplitPay">
    <div class="card card-accent" style="max-width:520px; margin: 40px auto; padding: 32px;">
        <div class="text-center mb-4">
            <div class="d-inline-flex justify-content-center align-items-center mb-2" style="width: 48px; height: 48px; background-color: var(--primary-light); border-radius: 50%;">
                <i class="bi bi-person-plus-fill text-success fs-4"></i>
            </div>
            <h1>Create Account</h1>
            <p class="text-secondary">Join SplitPay to start splitting bills easily</p>
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div>
                <label for="name"><i class="bi bi-person"></i> Full name</label>
                <input id="name" name="name" value="{{ old('name') }}" placeholder="John Doe" required autofocus>
            </div>
            
            <div class="mt-2">
                <label for="email"><i class="bi bi-envelope"></i> Email address</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="john@example.com" required>
            </div>

            <div class="mt-2">
                <label for="upi_id"><i class="bi bi-qr-code-scan"></i> UPI ID (Optional)</label>
                <input id="upi_id" name="upi_id" value="{{ old('upi_id') }}" placeholder="john@paytm" title="Enter a valid UPI ID (e.g. user@bank)">
                <p class="muted mt-1"><i class="bi bi-info-circle"></i> Needed for friends to pay you back via UPI QR codes.</p>
            </div>

            <div class="mt-2">
                <label for="password"><i class="bi bi-key"></i> Password</label>
                <input type="password" id="password" name="password" placeholder="••••••••" required>
            </div>

            <div class="mt-2">
                <label for="password_confirmation"><i class="bi bi-shield-check"></i> Confirm password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" placeholder="••••••••" required>
            </div>

            <button type="submit" class="w-100 mt-4">
                <i class="bi bi-person-check-fill"></i> Create Account
            </button>
        </form>
        
        <div class="text-center mt-4 pt-3 border-top">
            <span class="text-secondary">Already have an account?</span>
            <a href="{{ route('login') }}" class="fw-bold ms-1 text-success">Sign In</a>
        </div>
    </div>
</x-layouts.app>
