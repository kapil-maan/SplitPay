<x-layouts.app title="Add Expense | SplitPay">
    <div class="card card-accent" style="max-width: 680px; margin: 20px auto; padding: 32px;">
        <div class="d-flex align-items-center gap-3 mb-4 border-bottom pb-3">
            <div class="d-flex justify-content-center align-items-center" style="width: 48px; height: 48px; background-color: var(--primary-light); border-radius: var(--radius-md);">
                <i class="bi bi-receipt text-success fs-4"></i>
            </div>
            <div>
                <h1 class="mb-0" style="font-size: 24px;">Add Expense</h1>
                <p class="text-secondary mb-0">Record a new transaction inside <strong>{{ $group->name }}</strong>.</p>
            </div>
        </div>

        @include('expenses.form', ['action' => route('groups.expenses.store', $group), 'method' => 'POST', 'expense' => null])
    </div>
</x-layouts.app>
