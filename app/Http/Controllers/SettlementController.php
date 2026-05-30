<?php

namespace App\Http\Controllers;

use App\Models\ExpenseGroup;
use App\Models\User;
use App\Services\QrCodeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SettlementController extends Controller
{
    public function create(ExpenseGroup $group): View
    {
        $this->authorizeMember($group);

        return view('settlements.create', ['group' => $group->load('members')]);
    }

    public function pay(Request $request, ExpenseGroup $group, QrCodeService $qrCodeService): View
    {
        $this->authorizeMember($group);
        $attributes = $request->validate([
            'payer_id' => ['required', 'exists:users,id'],
            'receiver_id' => ['required', 'exists:users,id', 'different:payer_id'],
            'amount' => ['required', 'numeric', 'gt:0'],
        ]);

        $payer = User::findOrFail($attributes['payer_id']);
        $receiver = User::findOrFail($attributes['receiver_id']);
        abort_unless($group->members()->whereKey($payer->id)->exists(), 403);
        abort_unless($group->members()->whereKey($receiver->id)->exists(), 403);

        $upiUrl = 'upi://pay?'.http_build_query([
            'pa' => $receiver->upi_id,
            'pn' => $receiver->name,
            'am' => number_format((float) $attributes['amount'], 2, '.', ''),
            'cu' => 'INR',
        ]);

        return view('settlements.pay', [
            'group' => $group,
            'payer' => $payer,
            'receiver' => $receiver,
            'amount' => (float) $attributes['amount'],
            'upiUrl' => $upiUrl,
            'qrSvg' => $receiver->upi_id ? $qrCodeService->svg($upiUrl) : null,
        ]);
    }

    public function store(Request $request, ExpenseGroup $group): RedirectResponse
    {
        $this->authorizeMember($group);
        $memberIds = $group->members()->pluck('id')->implode(',');
        $attributes = $request->validate([
            'payer_id' => ['required', "in:{$memberIds}"],
            'receiver_id' => ['required', "in:{$memberIds}", 'different:payer_id'],
            'amount' => ['required', 'numeric', 'gt:0'],
        ]);

        $settlement = $group->settlements()->create($attributes + [
            'payment_method' => 'UPI',
            'status' => 'Completed',
        ]);

        $settlement->load(['payer', 'receiver']);
        $group->activityLogs()->create([
            'user_id' => Auth::id(),
            'action' => 'Settlement Completed',
            'description' => "{$settlement->payer->name} paid {$settlement->receiver->name}.",
        ]);

        return redirect()->route('groups.show', $group)->with('status', 'Settlement recorded.');
    }

    private function authorizeMember(ExpenseGroup $group): void
    {
        abort_unless($group->members()->whereKey(Auth::id())->exists(), 403);
    }
}
