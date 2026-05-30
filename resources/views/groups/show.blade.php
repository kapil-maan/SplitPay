<x-layouts.app title="{{ $group->name }} | SplitPay">
    <div class="page-head align-items-center mb-4">
        <div class="page-head-title">
            <h1 class="mb-1">{{ $group->name }}</h1>
            <p class="text-secondary"><i class="bi bi-info-circle"></i> {{ $group->description ?: 'Track expenses, balances, and settlements for this group.' }}</p>
        </div>
        <div class="links">
            <a class="btn" href="{{ route('groups.expenses.create', $group) }}">
                <i class="bi bi-plus-lg"></i> Add Expense
            </a>
            <a class="btn secondary" href="{{ route('groups.settlements.create', $group) }}">
                <i class="bi bi-cash-coin"></i> Record Settlement
            </a>
            @if ($group->isAdmin(auth()->user())) 
                <a class="btn secondary text-secondary" href="{{ route('groups.edit', $group) }}">
                    <i class="bi bi-pencil-square"></i> Edit
                </a> 
            @endif
        </div>
    </div>

    <!-- Members and Balances Grid -->
    <div class="grid two mb-4">
        <!-- Members List Card -->
        <div class="card">
            <h2 class="border-bottom pb-2 mb-3"><i class="bi bi-people-fill text-success"></i> Group Members</h2>
            <div class="d-flex flex-column gap-3 mb-4" style="max-height: 320px; overflow-y: auto; padding-right: 8px;">
                @foreach ($group->members as $member)
                    <div class="d-flex align-items-center justify-content-between p-2 rounded hover-bg-light">
                        <div class="d-flex align-items-center gap-3">
                            @if ($member->profile_image)
                                <img src="{{ asset('storage/' . $member->profile_image) }}" alt="Avatar" class="avatar-img">
                            @else
                                <div class="avatar-circle">
                                    {{ strtoupper(substr($member->name, 0, 1)) }}
                                </div>
                            @endif
                            <div>
                                <div class="fw-bold">{{ $member->name }}</div>
                                <div class="muted" style="font-size: 11px;">
                                    {{ $member->email }} @if($member->upi_id) <span class="text-primary ms-1"><i class="bi bi-qr-code-scan"></i> {{ $member->upi_id }}</span> @endif
                                </div>
                            </div>
                        </div>
                        @if ($group->isAdmin(auth()->user()) && ! $member->is($group->admin))
                            <form class="inline-form" method="POST" action="{{ route('groups.members.destroy', [$group, $member]) }}">
                                @csrf @method('DELETE') 
                                <button class="btn danger py-1.5 px-2.5" style="min-height: 32px; font-size: 12px;" onclick="return confirm('Are you sure you want to remove this member?')">
                                    <i class="bi bi-person-x"></i> Remove
                                </button>
                            </form>
                        @endif
                    </div>
                @endforeach
            </div>

            @if ($group->isAdmin(auth()->user()))
                <div class="border-top pt-3">
                    <form method="POST" action="{{ route('groups.members.store', $group) }}">
                        @csrf
                        <label for="member_email" class="mt-0"><i class="bi bi-person-plus"></i> Add member by email</label>
                        <div class="d-flex gap-2">
                            <input type="email" id="member_email" name="email" value="{{ old('email') }}" placeholder="friend@example.com" required style="height: 42px;">
                            <button type="submit" style="min-height: 42px;">Add</button>
                        </div>
                        <p class="muted mt-1 mb-0"><i class="bi bi-lightbulb"></i> SplitPay will create an invited account if they are not registered yet.</p>
                    </form>
                </div>
            @endif
        </div>

        <!-- Balances Summary Table Card -->
        <div class="card">
            <h2 class="border-bottom pb-2 mb-3"><i class="bi bi-wallet2 text-success"></i> Balances Summary</h2>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Paid</th>
                            <th>Owed</th>
                            <th>Net Balance</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($balances as $row)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        @if ($row['user']->profile_image)
                                            <img src="{{ asset('storage/' . $row['user']->profile_image) }}" alt="Avatar" class="avatar-img" style="width: 24px; height: 24px;">
                                        @else
                                            <div class="avatar-circle" style="width: 24px; height: 24px; font-size: 10px;">
                                                {{ strtoupper(substr($row['user']->name, 0, 1)) }}
                                            </div>
                                        @endif
                                        <span class="fw-semibold">{{ $row['user']->name }}</span>
                                    </div>
                                </td>
                                <td>Rs {{ number_format($row['paid'], 2) }}</td>
                                <td>Rs {{ number_format($row['owed'], 2) }}</td>
                                <td>
                                    <span class="badge-amount {{ $row['net'] >= 0 ? 'positive' : 'negative' }}">
                                        {{ $row['net'] >= 0 ? '+' : '' }}Rs {{ number_format($row['net'], 2) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Simplified Debts (Who owes whom) Card -->
    <div class="card mb-4">
        <h2 class="border-bottom pb-2 mb-3"><i class="bi bi-arrow-right-left text-warning"></i> Simplified Debts (Who owes whom)</h2>
        <div class="d-flex flex-column gap-3">
            @forelse ($debts as $debt)
                <div class="p-3 border rounded-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div class="d-flex align-items-center gap-3">
                        <div class="d-flex align-items-center gap-2">
                            @if ($debt['payer']->profile_image)
                                <img src="{{ asset('storage/' . $debt['payer']->profile_image) }}" alt="Avatar" class="avatar-img" style="width: 32px; height: 32px;">
                            @else
                                <div class="avatar-circle" style="width: 32px; height: 32px; font-size: 12px;">
                                    {{ strtoupper(substr($debt['payer']->name, 0, 1)) }}
                                </div>
                            @endif
                            <span class="fw-bold">{{ $debt['payer']->name }}</span>
                        </div>
                        <i class="bi bi-arrow-right text-muted fs-4"></i>
                        <div class="d-flex align-items-center gap-2">
                            @if ($debt['receiver']->profile_image)
                                <img src="{{ asset('storage/' . $debt['receiver']->profile_image) }}" alt="Avatar" class="avatar-img" style="width: 32px; height: 32px;">
                            @else
                                <div class="avatar-circle" style="width: 32px; height: 32px; font-size: 12px;">
                                    {{ strtoupper(substr($debt['receiver']->name, 0, 1)) }}
                                </div>
                            @endif
                            <span class="fw-bold">{{ $debt['receiver']->name }}</span>
                        </div>
                    </div>
                    
                    <div class="d-flex align-items-center gap-3">
                        <span class="badge-amount negative fs-6">
                            Rs {{ number_format($debt['amount'], 2) }}
                        </span>
                        @if ($debt['receiver']->upi_id)
                            @if ($debt['payer']->is(auth()->user()))
                                <a class="btn py-1.5 px-3 btn-sm" style="min-height: 36px;" href="{{ route('groups.settlements.pay', ['group' => $group, 'payer_id' => $debt['payer']->id, 'receiver_id' => $debt['receiver']->id, 'amount' => $debt['amount']]) }}">
                                    <i class="bi bi-qr-code-scan"></i> Pay UPI
                                </a>
                            @else
                                <a class="btn secondary py-1.5 px-3 btn-sm" style="min-height: 36px;" href="{{ route('groups.settlements.pay', ['group' => $group, 'payer_id' => $debt['payer']->id, 'receiver_id' => $debt['receiver']->id, 'amount' => $debt['amount']]) }}">
                                    <i class="bi bi-qr-code-scan"></i> View UPI QR
                                </a>
                            @endif
                        @endif
                    </div>
                </div>
            @empty
                <div class="text-center py-3 text-success fw-semibold">
                    <i class="bi bi-check-circle-fill"></i> No outstanding balances in this group. All settled!
                </div>
            @endforelse
        </div>
    </div>

    <!-- Expense History and Settlements Grid -->
    <div class="grid two mb-4">
        <!-- Expense History Card -->
        <div class="card">
            <h2 class="border-bottom pb-2 mb-3"><i class="bi bi-receipt-cutoff text-success"></i> Expense History</h2>
            <div class="table-responsive" style="max-height: 420px; overflow-y: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Expense details</th>
                            <th>Amount</th>
                            <th>Paid By</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($group->expenses as $expense)
                            <tr>
                                <td>
                                    <div class="fw-bold">{{ $expense->title }}</div>
                                    <div class="text-secondary" style="font-size: 11px;">
                                        <i class="bi bi-calendar-event"></i> {{ $expense->expense_date->format('d M Y') }}
                                    </div>
                                    <div class="muted mt-1" style="font-size: 11px;">
                                        For: {{ $expense->participants->pluck('name')->join(', ') }}
                                    </div>
                                </td>
                                <td>
                                    <span class="fw-bold">Rs {{ number_format((float) $expense->amount, 2) }}</span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-1.5">
                                        <span class="text-secondary">{{ $expense->payer->name }}</span>
                                    </div>
                                </td>
                                <td>
                                    <a class="btn secondary py-1 px-2 btn-sm" style="min-height: 30px; font-size: 12px;" href="{{ route('groups.expenses.edit', [$group, $expense]) }}" title="Edit Expense">
                                        <i class="bi bi-pencil-fill" style="font-size: 10px;"></i> Edit
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-secondary">
                                    <i class="bi bi-receipt-cutoff fs-2 mb-2"></i>
                                    <div>No expenses logged yet.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Settlements Card -->
        <div class="card">
            <h2 class="border-bottom pb-2 mb-3"><i class="bi bi-check2-all text-success"></i> Logged Settlements</h2>
            <div class="d-flex flex-column gap-3 mb-4" style="max-height: 380px; overflow-y: auto; padding-right: 8px;">
                @forelse ($group->settlements as $settlement)
                    <div class="p-3 border rounded-3 d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-2">
                            <div class="d-flex justify-content-center align-items-center text-success" style="width: 32px; height: 32px; background-color: var(--primary-light); border-radius: 50%;">
                                <i class="bi bi-check-lg"></i>
                            </div>
                            <div>
                                <div class="fw-bold">{{ $settlement->payer->name }} paid {{ $settlement->receiver->name }}</div>
                                <div class="muted" style="font-size: 11px;">
                                    <i class="bi bi-clock-history"></i> {{ $settlement->created_at->format('d M Y, h:i A') }}
                                </div>
                            </div>
                        </div>
                        <span class="badge-amount positive">
                            Rs {{ number_format((float) $settlement->amount, 2) }}
                        </span>
                    </div>
                @empty
                    <div class="text-center py-5 text-secondary">
                        <i class="bi bi-cash fs-2 mb-2"></i>
                        <div>No settlements recorded yet.</div>
                    </div>
                @endforelse
            </div>
            
            <div class="border-top pt-3 text-center">
                <a href="{{ route('groups.activity', $group) }}" class="fw-semibold text-success text-decoration-none">
                    <i class="bi bi-clock-history"></i> View Full Group Activity Log
                </a>
            </div>
        </div>
    </div>
</x-layouts.app>
