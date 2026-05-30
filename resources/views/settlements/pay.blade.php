<x-layouts.app title="UPI Payment | SplitPay">
    <div class="page-head align-items-center mb-4">
        <div class="page-head-title">
            <h1>UPI Payment & Settlement</h1>
            <p>Scan and transfer funds securely via UPI, then record the settlement instantly.</p>
        </div>
        <a class="btn secondary" href="{{ route('groups.show', $group) }}">
            <i class="bi bi-arrow-left"></i> Back to Group
        </a>
    </div>

    <div class="grid two">
        <!-- Digital Invoice Receipt Card -->
        <div class="card card-accent" style="display: flex; flex-direction: column; justify-content: space-between;">
            <div>
                <h2 class="border-bottom pb-2 mb-3"><i class="bi bi-receipt text-success"></i> Payment Receipt</h2>
                <div class="d-flex flex-column gap-3 mb-4">
                    <div class="d-flex justify-content-between border-bottom pb-2">
                        <span class="text-secondary fw-semibold">Payer (From)</span>
                        <span class="fw-bold">{{ $payer->name }}</span>
                    </div>
                    <div class="d-flex justify-content-between border-bottom pb-2">
                        <span class="text-secondary fw-semibold">Receiver (To)</span>
                        <span class="fw-bold">{{ $receiver->name }}</span>
                    </div>
                    <div class="d-flex justify-content-between border-bottom pb-2">
                        <span class="text-secondary fw-semibold">UPI Address</span>
                        <span class="fw-bold text-primary">{{ $receiver->upi_id ?: 'Not Set' }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-2 p-3 bg-light rounded-3">
                        <span class="text-secondary fw-bold fs-5">Amount Due</span>
                        <span class="badge-amount positive fs-4">Rs {{ number_format($amount, 2) }}</span>
                    </div>
                </div>
            </div>

            <div>
                @if ($receiver->upi_id)
                    <div class="p-3 bg-info-subtle border border-info-subtle rounded-3 text-info-emphasis mb-3" style="font-size: 13px;">
                        <i class="bi bi-info-circle-fill"></i> Tapping the button below will open your device's default UPI client with the amount pre-filled.
                    </div>
                    <a class="btn w-100 py-3 mb-2" href="{{ $upiUrl }}">
                        <i class="bi bi-phone-vibrate"></i> Open in UPI App
                    </a>
                    <p class="muted text-center" style="font-size: 11px; word-break: break-all;">Link: {{ $upiUrl }}</p>
                @else
                    <div class="p-3 bg-danger-subtle border border-danger-subtle rounded-3 text-danger-emphasis text-center fw-bold">
                        <i class="bi bi-exclamation-triangle-fill"></i> UPI ID is missing. The receiver needs to add their UPI ID in their profile to activate QR & link payments.
                    </div>
                @endif
            </div>
        </div>

        <!-- Scan and Settle Box -->
        <div class="card text-center" style="display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 400px;">
            <h2 class="mb-2"><i class="bi bi-qr-code-scan text-success"></i> Scan QR Code</h2>
            <p class="text-secondary mb-4" style="font-size: 13px;">Use Google Pay, PhonePe, Paytm, or any BHIM UPI app to scan and pay.</p>
            
            @if ($qrSvg)
                <div class="qr-container p-3 bg-white mb-4" style="max-width: 240px; border-radius: var(--radius-lg); border: 2px dashed var(--primary); box-shadow: var(--shadow-md);">
                    {!! $qrSvg !!}
                </div>
                
                <form method="POST" action="{{ route('groups.settlements.store', $group) }}" class="w-100 mt-2">
                    @csrf
                    <input type="hidden" name="payer_id" value="{{ $payer->id }}">
                    <input type="hidden" name="receiver_id" value="{{ $receiver->id }}">
                    <input type="hidden" name="amount" value="{{ $amount }}">
                    <button type="submit" class="btn w-100 py-3 success">
                        <i class="bi bi-check2-circle"></i> Mark Settlement Complete
                    </button>
                </form>
                <p class="muted mt-2 mb-0"><i class="bi bi-shield-lock-fill"></i> Paid successfully? Click the button above to log it in history.</p>
            @else
                <div class="d-flex flex-column align-items-center justify-content-center py-5 text-muted">
                    <i class="bi bi-qr-code fs-1 mb-2"></i>
                    <div>QR code unavailable.</div>
                </div>
            @endif
        </div>
    </div>
</x-layouts.app>
