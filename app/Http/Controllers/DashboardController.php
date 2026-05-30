<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\ExpenseGroup;
use App\Models\Settlement;
use App\Models\User;
use App\Services\BalanceService;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function landing(): View
    {
        return view('landing');
    }

    public function index(BalanceService $balanceService): View
    {
        $user = Auth::user();
        $groups = $user->expenseGroups()->with('members')->latest()->get();
        $groups->each(function ($group) {
            $group->members_count = $group->members->count();
            $group->expenses_count = $group->expenses()->count();
        });
        $recentExpenses = Expense::query()
            ->with(['group', 'payer'])
            ->whereIn('expense_group_id', $groups->pluck('id'))
            ->latest('expense_date')
            ->limit(8)
            ->get();

        $pendingDebts = $groups->flatMap(fn (ExpenseGroup $group) => $balanceService
            ->simplifiedDebts($group)
            ->map(fn ($debt) => $debt + ['group' => $group]))
            ->filter(fn ($debt) => $debt['payer']->is($user) || $debt['receiver']->is($user));

        $groupIds = $groups->pluck('id')->all();
        $groupMembers = $groups->flatMap(fn ($group) => $group->members)->unique('id');
        $groupMembersCount = $groupMembers->count();

        $activeGroupsCount = $groups->count();
        $expensesCount = Expense::whereIn('expense_group_id', $groupIds)->count();
        $settlementsCount = Settlement::whereIn('expense_group_id', $groupIds)->count();
        $activeMembersCount = $groupMembers->filter(fn ($member) => $member->updated_at >= now()->subMonth())->count();

        $userPendingSettlementsCount = $pendingDebts->count();
        $settlementRate = ($userPendingSettlementsCount + $settlementsCount) > 0
            ? round(($settlementsCount / ($userPendingSettlementsCount + $settlementsCount)) * 100, 1)
            : 100;

        $metrics = [
            'registered_users' => $groupMembersCount,
            'active_groups' => $activeGroupsCount,
            'expenses_added' => $expensesCount,
            'settlements_completed' => $settlementsCount,
            'monthly_active_users' => $activeMembersCount,
            'average_expenses_per_group' => $activeGroupsCount > 0 ? round($expensesCount / $activeGroupsCount, 2) : 0,
            'settlement_completion_rate' => $settlementRate,
        ];

        return view('dashboard', compact('groups', 'recentExpenses', 'pendingDebts', 'metrics'));
    }
}
