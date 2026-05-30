<x-layouts.app title="Record Settlement | SplitPay">
    <div class="card card-accent" style="max-width: 640px; margin: 20px auto; padding: 32px;">
        <div class="d-flex align-items-center gap-3 mb-4 border-bottom pb-3">
            <div class="d-flex justify-content-center align-items-center" style="width: 48px; height: 48px; background-color: var(--primary-light); border-radius: var(--radius-md);">
                <i class="bi bi-cash-coin text-success fs-4"></i>
            </div>
            <div>
                <h1 class="mb-0" style="font-size: 24px;">Record Settlement</h1>
                <p class="text-secondary mb-0">Manually record a payment made outside the application for <strong>{{ $group->name }}</strong>.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('groups.settlements.store', $group) }}">
            @csrf
            
            <div class="grid two">
                <div>
                    <label for="payer_id"><i class="bi bi-person-fill-up text-danger"></i> Who paid?</label>
                    <select id="payer_id" name="payer_id" required>
                        <option value="" disabled selected>Select Payer</option>
                        @foreach ($group->members as $member)
                            <option value="{{ $member->id }}" @selected(old('payer_id') == $member->id)>{{ $member->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="receiver_id"><i class="bi bi-person-fill-down text-success"></i> Who received?</label>
                    <select id="receiver_id" name="receiver_id" required>
                        <option value="" disabled selected>Select Receiver</option>
                        @foreach ($group->members as $member)
                            <option value="{{ $member->id }}" @selected(old('receiver_id') == $member->id)>{{ $member->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mt-2">
                <label for="amount"><i class="bi bi-currency-rupee"></i> Amount (INR)</label>
                <input type="number" id="amount" name="amount" step="0.01" min="0.01" value="{{ old('amount') }}" placeholder="0.00" required>
            </div>

            <div class="d-flex align-items-center gap-3 mt-4">
                <button type="submit">
                    <i class="bi bi-check-lg"></i> Record Settlement
                </button>
                <a class="btn secondary" href="{{ route('groups.show', $group) }}">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</x-layouts.app>
