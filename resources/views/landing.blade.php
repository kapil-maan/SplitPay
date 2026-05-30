<x-layouts.app title="SplitPay - Expense Splitting Simplified">
    <section class="hero-section">
        <h1 class="hero-title">Expense splitting, simplified.</h1>
        <p class="hero-subtitle">Track shared expenses, calculate balances, and settle instantly with integrated UPI payment links. Perfect for roommates, trips, and group events.</p>
        <div class="d-flex justify-content-center gap-3">
            @auth
                <a class="btn" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2"></i> Go to Dashboard</a>
            @else
                <a class="btn" href="{{ route('register') }}"><i class="bi bi-rocket-takeoff-fill"></i> Get Started Free</a>
                <a class="btn secondary" href="{{ route('login') }}"><i class="bi bi-box-arrow-in-right"></i> Sign In</a>
            @endauth
        </div>
    </section>

    <div class="text-center mb-5">
        <h2 class="justify-content-center"><i class="bi bi-stars text-success"></i> Key Features</h2>
        <p class="text-secondary max-width-md mx-auto">Everything you need to manage shared expenses without the awkward math.</p>
    </div>

    <div class="grid three mb-5">
        <div class="card card-accent text-center">
            <div class="d-flex justify-content-center align-items-center mx-auto mb-3" style="width: 56px; height: 56px; background-color: var(--primary-light); border-radius: 50%;">
                <i class="bi bi-people-fill text-success fs-4"></i>
            </div>
            <h2>Smart Groups</h2>
            <p>Create groups for trips, roommates, flats, or events. Add members easily via email and start splitting instantly.</p>
        </div>
        <div class="card card-accent text-center">
            <div class="d-flex justify-content-center align-items-center mx-auto mb-3" style="width: 56px; height: 56px; background-color: var(--primary-light); border-radius: 50%;">
                <i class="bi bi-calculator-fill text-success fs-4"></i>
            </div>
            <h2>Equal Splits</h2>
            <p>Input expenses, select participants, and let SplitPay do the division. We keep track of who paid and who owes what.</p>
        </div>
        <div class="card card-accent text-center">
            <div class="d-flex justify-content-center align-items-center mx-auto mb-3" style="width: 56px; height: 56px; background-color: var(--primary-light); border-radius: 50%;">
                <i class="bi bi-qr-code text-success fs-4"></i>
            </div>
            <h2>UPI Settlements</h2>
            <p>Generate secure UPI payment QR codes on the fly. Pay directly using your favorite UPI app and record settlements in one click.</p>
        </div>
    </div>
</x-layouts.app>
