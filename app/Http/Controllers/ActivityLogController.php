<?php

namespace App\Http\Controllers;

use App\Models\ExpenseGroup;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    public function index(ExpenseGroup $group): View
    {
        abort_unless($group->members()->whereKey(Auth::id())->exists(), 403);

        return view('activity.index', [
            'group' => $group,
            'logs' => $group->activityLogs()->with('user')->latest()->paginate(30),
        ]);
    }
}
