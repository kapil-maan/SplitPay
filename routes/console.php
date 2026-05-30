<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('splitpay:sync-mongodb {--fresh : Clear existing SplitPay MongoDB collections before syncing}', function () {
    $mongo = DB::connection('mongodb');
    $collections = ['users', 'groups', 'expenses', 'settlements', 'activity_logs'];

    if ($this->option('fresh')) {
        foreach ($collections as $collection) {
            $mongo->table($collection)->delete();
        }
    }

    foreach (App\Models\User::query()->get() as $user) {
        $document = [
            '_id' => (string) $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'password' => $user->password,
            'upi_id' => $user->upi_id,
            'profile_image' => $user->profile_image,
            'created_at' => optional($user->created_at)->toISOString(),
            'updated_at' => optional($user->updated_at)->toISOString(),
        ];
        $mongo->table('users')->updateOrInsert(['_id' => $document['_id']], $document);
    }

    foreach (App\Models\ExpenseGroup::query()->with('members')->get() as $group) {
        $document = [
            '_id' => (string) $group->id,
            'name' => $group->name,
            'description' => $group->description,
            'admin_id' => (string) $group->admin_id,
            'members' => $group->members->pluck('id')->map(fn ($id) => (string) $id)->values()->all(),
            'created_at' => optional($group->created_at)->toISOString(),
            'updated_at' => optional($group->updated_at)->toISOString(),
        ];
        $mongo->table('groups')->updateOrInsert(['_id' => $document['_id']], $document);
    }

    foreach (App\Models\Expense::query()->with('participants')->get() as $expense) {
        $document = [
            '_id' => (string) $expense->id,
            'group_id' => (string) $expense->expense_group_id,
            'title' => $expense->title,
            'amount' => (float) $expense->amount,
            'paid_by' => (string) $expense->paid_by,
            'date' => optional($expense->expense_date)->toDateString(),
            'description' => $expense->description,
            'participants' => $expense->participants->pluck('id')->map(fn ($id) => (string) $id)->values()->all(),
            'share_amount' => (float) $expense->share_amount,
            'created_at' => optional($expense->created_at)->toISOString(),
            'updated_at' => optional($expense->updated_at)->toISOString(),
        ];
        $mongo->table('expenses')->updateOrInsert(['_id' => $document['_id']], $document);
    }

    foreach (App\Models\Settlement::query()->get() as $settlement) {
        $document = [
            '_id' => (string) $settlement->id,
            'group_id' => (string) $settlement->expense_group_id,
            'payer_id' => (string) $settlement->payer_id,
            'receiver_id' => (string) $settlement->receiver_id,
            'amount' => (float) $settlement->amount,
            'payment_method' => $settlement->payment_method,
            'status' => $settlement->status,
            'created_at' => optional($settlement->created_at)->toISOString(),
            'updated_at' => optional($settlement->updated_at)->toISOString(),
        ];
        $mongo->table('settlements')->updateOrInsert(['_id' => $document['_id']], $document);
    }

    foreach (App\Models\ActivityLog::query()->get() as $log) {
        $document = [
            '_id' => (string) $log->id,
            'group_id' => (string) $log->expense_group_id,
            'user_id' => (string) $log->user_id,
            'action' => $log->action,
            'description' => $log->description,
            'created_at' => optional($log->created_at)->toISOString(),
            'updated_at' => optional($log->updated_at)->toISOString(),
        ];
        $mongo->table('activity_logs')->updateOrInsert(['_id' => $document['_id']], $document);
    }

    $this->info('SplitPay MongoDB collections synced.');
})->purpose('Sync SplitPay data into MongoDB collections matching the PRD schema');
