<x-layouts.app title="Edit Expense | SplitPay">
    <div class="card card-accent" style="max-width: 680px; margin: 20px auto; padding: 32px;">
        <div class="d-flex align-items-center gap-3 mb-4 border-bottom pb-3">
            <div class="d-flex justify-content-center align-items-center" style="width: 48px; height: 48px; background-color: var(--primary-light); border-radius: var(--radius-md);">
                <i class="bi bi-pencil-square text-success fs-4"></i>
            </div>
            <div>
                <h1 class="mb-0" style="font-size: 24px;">Edit Expense</h1>
                <p class="text-secondary mb-0">Modify this transaction inside <strong>{{ $group->name }}</strong>.</p>
            </div>
        </div>

        @include('expenses.form', ['action' => route('groups.expenses.update', [$group, $expense]), 'method' => 'PUT'])
        
        <div class="border-top mt-4 pt-3 d-flex justify-content-between align-items-center">
            <span class="text-secondary" style="font-size: 13px;"><i class="bi bi-exclamation-triangle"></i> Danger zone: This action cannot be undone.</span>
            <form method="POST" action="{{ route('groups.expenses.destroy', [$group, $expense]) }}" class="inline-form" onsubmit="return confirm('Are you sure you want to delete this expense?')">
                @csrf @method('DELETE') 
                <button class="btn danger">
                    <i class="bi bi-trash"></i> Delete Expense
                </button>
            </form>
        </div>
    </div>
</x-layouts.app>
