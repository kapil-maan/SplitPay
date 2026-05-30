<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\ExpenseGroup;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ExpenseController extends Controller
{
    public function create(ExpenseGroup $group): View
    {
        $this->authorizeMember($group);

        return view('expenses.create', ['group' => $group->load('members')]);
    }

    public function store(Request $request, ExpenseGroup $group): RedirectResponse
    {
        $this->authorizeMember($group);
        $attributes = $this->validated($request, $group);
        $participants = $attributes['participants'];
        unset($attributes['participants']);
        $attributes['share_amount'] = round($attributes['amount'] / count($participants), 2);

        $expense = $group->expenses()->create($attributes);
        $expense->participants()->sync(collect($participants)->mapWithKeys(
            fn ($id) => [$id => ['share_amount' => $attributes['share_amount']]]
        )->all());

        $this->log($group, 'Expense Added', "{$expense->title} expense was added.");

        return redirect()->route('groups.show', $group)->with('status', 'Expense added.');
    }

    public function edit(ExpenseGroup $group, Expense $expense): View
    {
        $this->authorizeExpense($group, $expense);

        return view('expenses.edit', [
            'group' => $group->load('members'),
            'expense' => $expense->load('participants'),
        ]);
    }

    public function update(Request $request, ExpenseGroup $group, Expense $expense): RedirectResponse
    {
        $this->authorizeExpense($group, $expense);
        $attributes = $this->validated($request, $group);
        $participants = $attributes['participants'];
        unset($attributes['participants']);
        $attributes['share_amount'] = round($attributes['amount'] / count($participants), 2);

        $expense->update($attributes);
        $expense->participants()->sync(collect($participants)->mapWithKeys(
            fn ($id) => [$id => ['share_amount' => $attributes['share_amount']]]
        )->all());

        $this->log($group, 'Expense Updated', "{$expense->title} expense was updated.");

        return redirect()->route('groups.show', $group)->with('status', 'Expense updated.');
    }

    public function destroy(ExpenseGroup $group, Expense $expense): RedirectResponse
    {
        $this->authorizeExpense($group, $expense);
        $title = $expense->title;
        $expense->delete();
        $this->log($group, 'Expense Deleted', "{$title} expense was deleted.");

        return redirect()->route('groups.show', $group)->with('status', 'Expense deleted.');
    }

    private function validated(Request $request, ExpenseGroup $group): array
    {
        $memberIds = $group->members()->pluck('id')->implode(',');

        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'gt:0'],
            'paid_by' => ['required', "in:{$memberIds}"],
            'expense_date' => ['required', 'date'],
            'description' => ['nullable', 'string', 'max:2000'],
            'participants' => ['required', 'array', 'min:1'],
            'participants.*' => ['required', "in:{$memberIds}"],
        ]);
    }

    private function authorizeMember(ExpenseGroup $group): void
    {
        abort_unless($group->members()->whereKey(Auth::id())->exists(), 403);
    }

    private function authorizeExpense(ExpenseGroup $group, Expense $expense): void
    {
        $this->authorizeMember($group);
        abort_unless($expense->expense_group_id === $group->id, 404);
    }

    private function log(ExpenseGroup $group, string $action, string $description): void
    {
        $group->activityLogs()->create(['user_id' => Auth::id(), 'action' => $action, 'description' => $description]);
    }
}
