<x-layouts.app title="Create Group | SplitPay">
    <div class="card card-accent" style="max-width: 640px; margin: 20px auto; padding: 32px;">
        <div class="d-flex align-items-center gap-3 mb-4 border-bottom pb-3">
            <div class="d-flex justify-content-center align-items-center" style="width: 48px; height: 48px; background-color: var(--primary-light); border-radius: var(--radius-md);">
                <i class="bi bi-people-fill text-success fs-4"></i>
            </div>
            <div>
                <h1 class="mb-0" style="font-size: 24px;">Create Group</h1>
                <p class="text-secondary mb-0">Set up a new space to split expenses with friends or roommates.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('groups.store') }}">
            @csrf
            <div>
                <label for="name"><i class="bi bi-tag"></i> Group name</label>
                <input id="name" name="name" value="{{ old('name') }}" placeholder="e.g. Summer Trip 2026, Flat 402, Birthday Party" required autofocus>
            </div>

            <div class="mt-2">
                <label for="description"><i class="bi bi-file-text"></i> Description (Optional)</label>
                <textarea id="description" name="description" placeholder="Describe the purpose of this group..." style="min-height: 96px;">{{ old('description') }}</textarea>
            </div>

            <div class="d-flex align-items-center gap-3 mt-4">
                <button type="submit">
                    <i class="bi bi-plus-lg"></i> Create Group
                </button>
                <a class="btn secondary" href="{{ route('groups.index') }}">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</x-layouts.app>
