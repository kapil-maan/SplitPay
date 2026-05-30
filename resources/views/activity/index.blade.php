<x-layouts.app title="Activity Log | SplitPay">
    <div class="page-head align-items-center mb-4">
        <div class="page-head-title">
            <h1>Activity Log</h1>
            <p>Recent events and transactions logged in <strong>{{ $group->name }}</strong>.</p>
        </div>
        <a class="btn secondary" href="{{ route('groups.show', $group) }}">
            <i class="bi bi-arrow-left"></i> Back to Group
        </a>
    </div>

    <div class="card">
        <h2 class="border-bottom pb-2 mb-3"><i class="bi bi-clock-history text-success"></i> Audit Trail</h2>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Time</th>
                        <th>User</th>
                        <th>Action</th>
                        <th>Description</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logs as $log)
                        <tr>
                            <td class="text-secondary" style="font-size: 13px; white-space: nowrap;">
                                <i class="bi bi-calendar-event"></i> {{ $log->created_at->format('d M Y, h:i A') }}
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    @if ($log->user->profile_image)
                                        <img src="{{ asset('storage/' . $log->user->profile_image) }}" alt="Avatar" class="avatar-img" style="width: 24px; height: 24px;">
                                    @else
                                        <div class="avatar-circle" style="width: 24px; height: 24px; font-size: 10px;">
                                            {{ strtoupper(substr($log->user->name, 0, 1)) }}
                                        </div>
                                    @endif
                                    <span class="fw-semibold">{{ $log->user->name }}</span>
                                </div>
                            </td>
                            <td>
                                @php
                                    $actionClass = 'bg-secondary text-secondary-emphasis';
                                    $action = strtolower($log->action);
                                    if (str_contains($action, 'settle')) {
                                        $actionClass = 'bg-success-subtle text-success-emphasis';
                                    } elseif (str_contains($action, 'expense')) {
                                        $actionClass = 'bg-primary-subtle text-primary-emphasis';
                                    } elseif (str_contains($action, 'member') || str_contains($action, 'invite')) {
                                        $actionClass = 'bg-info-subtle text-info-emphasis';
                                    }
                                @endphp
                                <span class="badge {{ $actionClass }} px-2.5 py-1.5 fw-semibold" style="font-size: 11px;">
                                    {{ $log->action }}
                                </span>
                            </td>
                            <td>
                                <span class="text-dark">{{ $log->description }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-5 text-secondary">
                                <i class="bi bi-clock-history fs-2 mb-2"></i>
                                <div>No activity logged yet for this group.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if ($logs->hasPages())
            <div class="mt-4 pt-3 border-top d-flex justify-content-center">
                {{ $logs->links() }}
            </div>
        @endif
    </div>
</x-layouts.app>
