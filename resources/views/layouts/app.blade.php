<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'SplitPay' }}</title>
    <!-- Bootstrap CSS for grid utilities/compatibility -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- SplitPay Custom Premium Design System CSS -->
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <!-- Theme Detection & Apply -->
    <script>
        (function () {
            const theme = localStorage.getItem('theme');
            if (theme === 'dark' || (!theme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        })();
    </script>
</head>
<body>
<nav class="nav">
    <div class="nav-inner">
        <a class="brand" href="{{ auth()->check() ? route('dashboard') : route('landing') }}">
            <i class="bi bi-wallet2 text-success"></i> SplitPay<span class="brand-dot"></span>
        </a>
        <div class="links">
            @auth
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill"></i> Dashboard
                </a>
                <a href="{{ route('groups.index') }}" class="{{ request()->routeIs('groups.*') ? 'active' : '' }}">
                    <i class="bi bi-people-fill"></i> Groups
                </a>
                <a href="{{ route('profile.edit') }}" class="{{ request()->routeIs('profile.*') ? 'active' : '' }}">
                    <i class="bi bi-person-fill"></i> Profile
                </a>
            @else
                <a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'active' : '' }}">Login</a>
                <a class="btn" href="{{ route('register') }}">Register</a>
            @endauth

            <button id="theme-toggle" class="theme-toggle-btn" title="Toggle Theme" aria-label="Toggle Theme">
                <i class="bi bi-sun-fill sun-icon"></i>
                <i class="bi bi-moon-fill moon-icon"></i>
            </button>

            @auth
                <form class="inline-form" method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn secondary">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
                <div class="avatar-container ms-2">
                    <a href="{{ route('profile.edit') }}" title="Edit Profile">
                        @if (auth()->user()->profile_image)
                            <img src="{{ asset('storage/' . auth()->user()->profile_image) }}" alt="Avatar" class="avatar-img nav-avatar-img">
                        @else
                            <div class="avatar-circle nav-avatar">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                        @endif
                    </a>
                </div>
            @endauth
        </div>
    </div>
</nav>
<main class="shell">
    @if (session('status')) 
        <div class="status">
            <i class="bi bi-check-circle-fill"></i> 
            <div>{{ session('status') }}</div>
        </div> 
    @endif
    @if ($errors->any())
        <div class="errors">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <div>
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        </div>
    @endif
    {{ $slot }}
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const toggleBtn = document.getElementById('theme-toggle');
        if (!toggleBtn) return;
        
        toggleBtn.addEventListener('click', () => {
            const isDark = document.documentElement.classList.toggle('dark');
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
        });
    });
</script>
</body>
</html>
