<form method="POST" action="{{ $action }}">
    @csrf
    @if ($method !== 'POST') @method($method) @endif
    
    <div>
        <label for="title"><i class="bi bi-card-text"></i> Title / Description</label>
        <input id="title" name="title" value="{{ old('title', $expense->title ?? '') }}" placeholder="e.g. Dinner, Cab fare, Groceries" required autofocus>
    </div>

    <div class="grid two mt-2">
        <div>
            <label for="amount"><i class="bi bi-currency-rupee"></i> Amount (INR)</label>
            <div class="position-relative">
                <input type="number" id="amount" name="amount" step="0.01" min="0.01" value="{{ old('amount', $expense->amount ?? '') }}" placeholder="0.00" required>
            </div>
        </div>
        <div>
            <label for="expense_date"><i class="bi bi-calendar-event"></i> Date</label>
            <input type="date" id="expense_date" name="expense_date" value="{{ old('expense_date', isset($expense) ? $expense->expense_date->format('Y-m-d') : now()->format('Y-m-d')) }}" required>
        </div>
    </div>

    <div class="mt-2">
        <label for="paid_by"><i class="bi bi-person-fill-check"></i> Paid by</label>
        <select id="paid_by" name="paid_by" required>
            @foreach ($group->members as $member)
                <option value="{{ $member->id }}" @selected((string) old('paid_by', $expense->paid_by ?? auth()->id()) === (string) $member->id)>{{ $member->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="mt-2">
        <label for="description"><i class="bi bi-chat-left-text"></i> Notes (Optional)</label>
        <textarea id="description" name="description" placeholder="Add any extra details or comments..." style="min-height: 80px;">{{ old('description', $expense->description ?? '') }}</textarea>
    </div>

    <div class="mt-3">
        <label><i class="bi bi-people"></i> Split participants</label>
        <p class="muted mt-0 mb-2"><i class="bi bi-info-circle"></i> Select the members who share this expense. The amount will be split equally among them.</p>
        <div class="check-list">
            @php $selected = collect(old('participants', isset($expense) ? $expense->participants->pluck('id')->all() : $group->members->pluck('id')->all()))->map(fn($id) => (string) $id); @endphp
            @foreach ($group->members as $member)
                <label>
                    <input type="checkbox" name="participants[]" value="{{ $member->id }}" @checked($selected->contains((string) $member->id))> 
                    <span class="fw-semibold">{{ $member->name }}</span>
                </label>
            @endforeach
        </div>
    </div>

    <div class="d-flex align-items-center gap-3 mt-4">
        <button type="submit">
            <i class="bi bi-check-lg"></i> Save Expense
        </button>
        <a class="btn secondary" href="{{ route('groups.show', $group) }}">
            Cancel
        </a>
    </div>
</form>
