<x-layouts.app title="Dashboard | SplitPay">
    <div class="page-head align-items-center mb-4">
        <div class="page-head-title">
            <h1>Dashboard</h1>
            <p>Welcome, <strong>{{ auth()->user()->name }}</strong>! Manage your shared expense groups and settlements.</p>
        </div>
        <a class="btn" href="{{ route('groups.create') }}">
            <i class="bi bi-plus-lg"></i> Create Group
        </a>
    </div>

    <!-- Quick Stats -->
    <div class="grid three mb-4">
        <div class="card d-flex align-items-center justify-content-between p-4">
            <div>
                <span class="text-secondary fw-semibold">Active Groups</span>
                <div class="stat-value">{{ $groups->count() }}</div>
            </div>
            <div class="d-flex justify-content-center align-items-center" style="width: 56px; height: 56px; background-color: var(--primary-light); border-radius: var(--radius-md);">
                <i class="bi bi-people text-success fs-3"></i>
            </div>
        </div>
        
        <div class="card d-flex align-items-center justify-content-between p-4">
            <div>
                <span class="text-secondary fw-semibold">Recent Expenses</span>
                <div class="stat-value">{{ $recentExpenses->count() }}</div>
            </div>
            <div class="d-flex justify-content-center align-items-center" style="width: 56px; height: 56px; background-color: var(--accent-blue-light, #eff6ff); border-radius: var(--radius-md);">
                <i class="bi bi-receipt text-primary fs-3"></i>
            </div>
        </div>

        <div class="card d-flex align-items-center justify-content-between p-4">
            <div>
                <span class="text-secondary fw-semibold">Pending Balances</span>
                <div class="stat-value">{{ $pendingDebts->count() }}</div>
            </div>
            <div class="d-flex justify-content-center align-items-center" style="width: 56px; height: 56px; background-color: var(--warning-light); border-radius: var(--radius-md);">
                <i class="bi bi-cash-coin text-warning fs-3"></i>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid two mb-4">
        <!-- Groups Section -->
        <div class="card">
            <h2 class="border-bottom pb-2 mb-3"><i class="bi bi-folder-fill text-success"></i> Your Groups</h2>
            <div class="d-flex flex-column gap-3">
                @forelse ($groups as $group)
                    <div class="p-3 border rounded-3 d-flex align-items-center justify-content-between hover-bg-light" style="transition: var(--transition);">
                        <div class="d-flex align-items-center gap-3">
                            <div class="d-flex justify-content-center align-items-center" style="width: 42px; height: 42px; background-color: var(--primary-light); border-radius: 50%;">
                                <i class="bi bi-people-fill text-success"></i>
                            </div>
                            <div>
                                <a href="{{ route('groups.show', $group) }}" class="fw-bold text-dark text-decoration-none hover-text-primary">
                                    {{ $group->name }}
                                </a>
                                <p class="muted mb-0" style="font-size: 12px;">
                                    {{ $group->description ?: 'No description' }}
                                </p>
                            </div>
                        </div>
                        <div class="text-end">
                            <span class="badge bg-secondary-subtle text-secondary-emphasis rounded-pill px-2.5 py-1 text-xs" style="font-size: 11px; font-weight: 600;">
                                {{ $group->members_count }} members
                            </span>
                            <div class="muted mt-1" style="font-size: 11px;">
                                {{ $group->expenses_count }} expenses
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4">
                        <i class="bi bi-folder2-open text-muted fs-1 mb-2"></i>
                        <p class="mb-3">You don't belong to any groups yet.</p>
                        <a class="btn secondary btn-sm" href="{{ route('groups.create') }}">Create Group</a>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Pending Settlements Summary -->
        <div class="card">
            <h2 class="border-bottom pb-2 mb-3"><i class="bi bi-cash-stack text-warning"></i> Pending Settlement Summary</h2>
            <div class="d-flex flex-column gap-3">
                @forelse ($pendingDebts as $debt)
                    <div class="p-3 border rounded-3 d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-3">
                            @if ($debt['payer']->is(auth()->user()))
                                <div class="d-flex justify-content-center align-items-center text-danger" style="width: 42px; height: 42px; background-color: var(--danger-light); border-radius: 50%;">
                                    <i class="bi bi-arrow-up-right-circle-fill"></i>
                                </div>
                                <div>
                                    <div class="fw-semibold">You owe <strong>{{ $debt['receiver']->name }}</strong></div>
                                    <div class="muted" style="font-size: 12px;">in <a href="{{ route('groups.show', $debt['group']) }}">{{ $debt['group']->name }}</a></div>
                                </div>
                            @else
                                <div class="d-flex justify-content-center align-items-center text-success" style="width: 42px; height: 42px; background-color: var(--primary-light); border-radius: 50%;">
                                    <i class="bi bi-arrow-down-left-circle-fill"></i>
                                </div>
                                <div>
                                    <div class="fw-semibold"><strong>{{ $debt['payer']->name }}</strong> owes you</div>
                                    <div class="muted" style="font-size: 12px;">in <a href="{{ route('groups.show', $debt['group']) }}">{{ $debt['group']->name }}</a></div>
                                </div>
                            @endif
                        </div>
                        <div class="text-end">
                            <span class="badge-amount {{ $debt['payer']->is(auth()->user()) ? 'negative' : 'positive' }}">
                                Rs {{ number_format($debt['amount'], 2) }}
                            </span>
                            @if ($debt['payer']->is(auth()->user()) && $debt['receiver']->upi_id)
                                <div class="mt-1">
                                    <a class="btn secondary py-1 px-2 btn-sm" style="min-height: 28px; font-size: 11px;" href="{{ route('groups.settlements.pay', ['group' => $debt['group'], 'payer_id' => $debt['payer']->id, 'receiver_id' => $debt['receiver']->id, 'amount' => $debt['amount']]) }}">
                                        <i class="bi bi-qr-code"></i> Pay UPI
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4">
                        <i class="bi bi-check-circle text-success fs-1 mb-2"></i>
                        <p class="text-success fw-semibold">All clear! No pending settlements.</p>
                        <p class="muted">You are completely settled up in all groups.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Group Metrics (Sleek Secondary Panel) -->
    <div class="card card-accent mb-4">
        <h2 class="border-bottom pb-2 mb-3"><i class="bi bi-bar-chart-line-fill text-success"></i> Group Metrics & Usage</h2>
        <div class="grid @if(empty($metrics)) one @else three @endif">
            <div class="p-3 border rounded-3 text-center">
                <div class="muted text-uppercase fw-semibold mb-1" style="font-size: 11px;">Group Members</div>
                <h3 class="fw-extrabold text-dark mb-0">{{ $metrics['registered_users'] ?? 0 }}</h3>
            </div>
            <div class="p-3 border rounded-3 text-center">
                <div class="muted text-uppercase fw-semibold mb-1" style="font-size: 11px;">Active Groups</div>
                <h3 class="fw-extrabold text-dark mb-0">{{ $metrics['active_groups'] ?? 0 }}</h3>
            </div>
            <div class="p-3 border rounded-3 text-center">
                <div class="muted text-uppercase fw-semibold mb-1" style="font-size: 11px;">Expenses Logged</div>
                <h3 class="fw-extrabold text-dark mb-0">{{ $metrics['expenses_added'] ?? 0 }}</h3>
            </div>
            <div class="p-3 border rounded-3 text-center">
                <div class="muted text-uppercase fw-semibold mb-1" style="font-size: 11px;">Settlements Recorded</div>
                <h3 class="fw-extrabold text-dark mb-0">{{ $metrics['settlements_completed'] ?? 0 }}</h3>
            </div>
            <div class="p-3 border rounded-3 text-center">
                <div class="muted text-uppercase fw-semibold mb-1" style="font-size: 11px;">Active Members</div>
                <h3 class="fw-extrabold text-dark mb-0">{{ $metrics['monthly_active_users'] ?? 0 }}</h3>
            </div>
            <div class="p-3 border rounded-3 text-center">
                <div class="muted text-uppercase fw-semibold mb-1" style="font-size: 11px;">Settlement Rate</div>
                <h3 class="fw-extrabold text-success mb-0">{{ $metrics['settlement_completion_rate'] ?? 0 }}%</h3>
            </div>
        </div>
    </div>
</x-layouts.app>
