<x-layouts.app title="Profile | SplitPay">
    <div class="card card-accent" style="max-width: 640px; margin: 20px auto; padding: 32px;">
        <div class="d-flex align-items-center gap-3 mb-4 border-bottom pb-3">
            <div class="d-flex justify-content-center align-items-center" style="width: 48px; height: 48px; background-color: var(--primary-light); border-radius: var(--radius-md);">
                <i class="bi bi-person-gear text-success fs-4"></i>
            </div>
            <div>
                <h1 class="mb-0" style="font-size: 24px;">Your Profile</h1>
                <p class="text-secondary mb-0">Update your account details, UPI ID, and profile picture.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            
            <!-- Profile Avatar Preview Section -->
            <div class="d-flex align-items-center gap-3 p-3 bg-light rounded-3 mb-4">
                @if ($user->profile_image)
                    <img src="{{ asset('storage/' . $user->profile_image) }}" alt="Profile Photo" class="profile-image-large">
                @else
                    <div class="avatar-circle profile-image-large d-flex align-items-center justify-content-center" style="font-size: 28px; width: 80px; height: 80px;">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @endif
                <div>
                    <h5 class="fw-bold mb-1">{{ $user->name }}</h5>
                    <p class="muted mb-0"><i class="bi bi-shield-check"></i> Registered Account Holder</p>
                </div>
            </div>

            <div>
                <label for="name"><i class="bi bi-person"></i> Full name</label>
                <input id="name" name="name" value="{{ old('name', $user->name) }}" required>
            </div>

            <div class="mt-2">
                <label for="email"><i class="bi bi-envelope"></i> Email address</label>
                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required>
            </div>

            <div class="mt-2">
                <label for="upi_id"><i class="bi bi-qr-code-scan"></i> UPI ID</label>
                <input id="upi_id" name="upi_id" value="{{ old('upi_id', $user->upi_id) }}" placeholder="name@bank">
                <p class="muted mt-1"><i class="bi bi-info-circle"></i> Other group members will scan/use this ID to pay you back directly.</p>
            </div>

            <div class="mt-2">
                <label for="profile_image"><i class="bi bi-image"></i> Change profile picture</label>
                <input type="file" id="profile_image" name="profile_image" accept="image/*" style="padding: 8px 12px; background: #fafafa;">
                <p class="muted mt-1"><i class="bi bi-card-image"></i> Max size 2MB. Format: JPG, PNG, GIF.</p>
            </div>

            <div class="d-flex align-items-center gap-3 mt-4">
                <button type="submit">
                    <i class="bi bi-save"></i> Save Changes
                </button>
                <a class="btn secondary" href="{{ route('dashboard') }}">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</x-layouts.app>
