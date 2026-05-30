<x-layouts.app title="Groups | SplitPay">
    <div class="page-head align-items-center mb-4">
        <div class="page-head-title">
            <h1>Groups</h1>
            <p>Manage shared expense spaces, roommates, trips, and social circles.</p>
        </div>
        <a class="btn" href="{{ route('groups.create') }}">
            <i class="bi bi-plus-lg"></i> Create Group
        </a>
    </div>

    <div class="grid two">
        @forelse ($groups as $group)
            <div class="card card-accent">
                <div class="d-flex align-items-start justify-content-between mb-2">
                    <div class="d-flex align-items-center gap-3">
                        <div class="d-flex justify-content-center align-items-center" style="width: 48px; height: 48px; background-color: var(--primary-light); border-radius: var(--radius-md);">
                            <i class="bi bi-people-fill text-success fs-4"></i>
                        </div>
                        <div>
                            <h2 class="mb-1"><a href="{{ route('groups.show', $group) }}" class="text-dark text-decoration-none hover-text-primary">{{ $group->name }}</a></h2>
                            <p class="muted mb-0"><i class="bi bi-calendar3"></i> Created {{ $group->created_at->format('M Y') }}</p>
                        </div>
                    </div>
                </div>
                
                <p class="text-secondary mt-2 mb-3" style="min-height: 48px;">
                    {{ $group->description ?: 'No description added yet for this group.' }}
                </p>

                <div class="d-flex align-items-center justify-content-between pt-3 border-top mt-2">
                    <span class="badge bg-secondary-subtle text-secondary-emphasis rounded-pill px-3 py-1.5 fw-semibold" style="font-size: 12px;">
                        <i class="bi bi-person-fill"></i> {{ $group->members_count }} {{ Str::plural('member', $group->members_count) }}
                    </span>
                    <span class="badge bg-success-subtle text-success-emphasis rounded-pill px-3 py-1.5 fw-semibold" style="font-size: 12px;">
                        <i class="bi bi-receipt"></i> {{ $group->expenses_count }} {{ Str::plural('expense', $group->expenses_count) }}
                    </span>
                </div>
            </div>
        @empty
            <div class="card text-center py-5" style="grid-column: span 2;">
                <i class="bi bi-people text-muted fs-1 mb-3"></i>
                <h2>No groups found</h2>
                <p class="mb-4">Create a group to start splitting bills and tracking settlements with your friends.</p>
                <a class="btn" href="{{ route('groups.create') }}"><i class="bi bi-plus-lg"></i> Create Group</a>
            </div>
        @endforelse
    </div>
</x-layouts.app>
