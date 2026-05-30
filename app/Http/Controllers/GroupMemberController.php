<?php

namespace App\Http\Controllers;

use App\Models\ExpenseGroup;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class GroupMemberController extends Controller
{
    public function store(Request $request, ExpenseGroup $group): RedirectResponse
    {
        abort_unless($group->isAdmin(Auth::user()), 403);

        $attributes = $request->validate(['email' => ['required', 'email', 'max:255']]);
        $email = Str::lower($attributes['email']);
        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => Str::of($email)->before('@')->replace(['.', '_', '-'], ' ')->title(),
                'password' => Hash::make(Str::random(32)),
            ]
        );

        if ($group->members()->whereKey($user->id)->exists()) {
            return back()->withErrors(['email' => 'This user is already a member.']);
        }

        $group->members()->attach($user->id);
        $group->activityLogs()->create([
            'user_id' => Auth::id(),
            'action' => 'Member Added',
            'description' => "{$user->name} was added to the group.",
        ]);

        return back()->with('status', $user->wasRecentlyCreated ? 'Member added. They can register later with the same email.' : 'Member added.');
    }

    public function destroy(ExpenseGroup $group, User $user): RedirectResponse
    {
        abort_unless($group->isAdmin(Auth::user()), 403);
        abort_if($user->is($group->admin), 422, 'The group admin cannot be removed.');

        $group->members()->detach($user->id);
        $group->activityLogs()->create([
            'user_id' => Auth::id(),
            'action' => 'Member Removed',
            'description' => "{$user->name} was removed from the group.",
        ]);

        return back()->with('status', 'Member removed.');
    }
}
