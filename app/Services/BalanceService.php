<?php

namespace App\Services;

use App\Models\ExpenseGroup;
use App\Models\User;
use Illuminate\Support\Collection;

class BalanceService
{
    public function balancesFor(ExpenseGroup $group): Collection
    {
        $members = $group->members()->orderBy('name')->get();
        $balances = [];

        foreach ($members as $member) {
            $this->ensureBalanceRow($balances, $member);
        }

        $group->expenses()->with('participants')->get()->each(function ($expense) use (&$balances) {
            $this->ensureBalanceRow($balances, $expense->payer);
            $balances[$expense->paid_by]['paid'] += (float) $expense->amount;

            foreach ($expense->participants as $participant) {
                $this->ensureBalanceRow($balances, $participant);
                $balances[$participant->id]['owed'] += (float) $expense->share_amount;
            }
        });

        $group->settlements()->with(['payer', 'receiver'])->get()->each(function ($settlement) use (&$balances) {
            $this->ensureBalanceRow($balances, $settlement->payer);
            $this->ensureBalanceRow($balances, $settlement->receiver);
            $balances[$settlement->payer_id]['settled_paid'] += (float) $settlement->amount;
            $balances[$settlement->receiver_id]['settled_received'] += (float) $settlement->amount;
        });

        return collect($balances)->map(function (array $row) {
            $row['net'] = round($row['paid'] - $row['owed'] - $row['settled_received'] + $row['settled_paid'], 2);

            return $row;
        });
    }

    public function simplifiedDebts(ExpenseGroup $group): Collection
    {
        $balances = $this->balancesFor($group);
        $debtors = $balances->filter(fn ($row) => $row['net'] < -0.009)->values()->all();
        $creditors = $balances->filter(fn ($row) => $row['net'] > 0.009)->values()->all();
        $debts = collect();
        $creditorIndex = 0;

        foreach ($debtors as $debtor) {
            $amountOwed = abs($debtor['net']);

            while ($amountOwed > 0.009 && isset($creditors[$creditorIndex])) {
                $creditor = $creditors[$creditorIndex];
                $available = $creditor['net'];
                $amount = round(min($amountOwed, $available), 2);

                if ($amount > 0) {
                    $debts->push([
                        'payer' => $debtor['user'],
                        'receiver' => $creditor['user'],
                        'amount' => $amount,
                    ]);
                }

                $amountOwed = round($amountOwed - $amount, 2);
                $creditors[$creditorIndex]['net'] = round($available - $amount, 2);

                if ($creditors[$creditorIndex]['net'] <= 0.009) {
                    $creditorIndex++;
                }
            }
        }

        return $debts;
    }

    private function ensureBalanceRow(array &$balances, ?User $user): void
    {
        if (! $user || isset($balances[$user->id])) {
            return;
        }

        $balances[$user->id] = [
            'user' => $user,
            'paid' => 0.0,
            'owed' => 0.0,
            'settled_paid' => 0.0,
            'settled_received' => 0.0,
            'net' => 0.0,
        ];
    }
}
