<?php

namespace App\Http\Controllers;

use App\Models\ExpenseGroup;
use App\Services\BalanceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ExpenseGroupController extends Controller
{
    public function index(): View
    {
        $groups = Auth::user()->expenseGroups()->latest()->get();
        $groups->each(function ($group) {
            $group->members_count = $group->members()->count();
            $group->expenses_count = $group->expenses()->count();
        });

        return view('groups.index', compact('groups'));
    }

    public function create(): View
    {
        return view('groups.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $attributes = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $group = ExpenseGroup::create($attributes + ['admin_id' => Auth::id()]);
        $group->members()->attach(Auth::id());
        $group->activityLogs()->create([
            'user_id' => Auth::id(),
            'action' => 'Group Created',
            'description' => "{$group->name} was created.",
        ]);

        return redirect()->route('groups.show', $group)->with('status', 'Group created.');
    }

    public function show(ExpenseGroup $group, BalanceService $balanceService): View
    {
        $this->authorizeMember($group);

        $group->load([
            'members',
            'expenses' => fn ($query) => $query->with(['payer', 'participants'])->latest('expense_date'),
            'settlements.payer',
            'settlements.receiver',
            'activityLogs.user',
        ]);

        return view('groups.show', [
            'group' => $group,
            'balances' => $balanceService->balancesFor($group),
            'debts' => $balanceService->simplifiedDebts($group),
        ]);
    }

    public function edit(ExpenseGroup $group): View
    {
        $this->authorizeAdmin($group);

        return view('groups.edit', compact('group'));
    }

    public function update(Request $request, ExpenseGroup $group): RedirectResponse
    {
        $this->authorizeAdmin($group);
        $attributes = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $group->update($attributes);
        $this->log($group, 'Group Updated', "{$group->name} settings were updated.");

        return redirect()->route('groups.show', $group)->with('status', 'Group updated.');
    }

    public function destroy(ExpenseGroup $group): RedirectResponse
    {
        $this->authorizeAdmin($group);
        $group->delete();

        return redirect()->route('groups.index')->with('status', 'Group deleted.');
    }

    private function authorizeMember(ExpenseGroup $group): void
    {
        abort_unless($group->members()->whereKey(Auth::id())->exists(), 403);
    }

    private function authorizeAdmin(ExpenseGroup $group): void
    {
        abort_unless($group->isAdmin(Auth::user()), 403);
    }

    private function log(ExpenseGroup $group, string $action, string $description): void
    {
        $group->activityLogs()->create(['user_id' => Auth::id(), 'action' => $action, 'description' => $description]);
    }
}
