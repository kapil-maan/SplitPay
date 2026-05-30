<x-layouts.app title="Edit Group | SplitPay">
    <div class="card card-accent" style="max-width: 640px; margin: 20px auto; padding: 32px;">
        <div class="d-flex align-items-center gap-3 mb-4 border-bottom pb-3">
            <div class="d-flex justify-content-center align-items-center" style="width: 48px; height: 48px; background-color: var(--primary-light); border-radius: var(--radius-md);">
                <i class="bi bi-pencil-square text-success fs-4"></i>
            </div>
            <div>
                <h1 class="mb-0" style="font-size: 24px;">Edit Group</h1>
                <p class="text-secondary mb-0">Update your group settings and description details.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('groups.update', $group) }}">
            @csrf @method('PUT')
            <div>
                <label for="name"><i class="bi bi-tag"></i> Group name</label>
                <input id="name" name="name" value="{{ old('name', $group->name) }}" placeholder="e.g. Summer Trip 2026, Flat 402, Birthday Party" required>
            </div>

            <div class="mt-2">
                <label for="description"><i class="bi bi-file-text"></i> Description (Optional)</label>
                <textarea id="description" name="description" placeholder="Describe the purpose of this group..." style="min-height: 96px;">{{ old('description', $group->description) }}</textarea>
            </div>

            <div class="d-flex align-items-center gap-3 mt-4">
                <button type="submit">
                    <i class="bi bi-check-lg"></i> Save Changes
                </button>
                <a class="btn secondary" href="{{ route('groups.show', $group) }}">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</x-layouts.app>
