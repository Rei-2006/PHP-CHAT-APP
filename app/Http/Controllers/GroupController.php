<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GroupController extends Controller
{
    public function create() { return view('groups.create'); }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:100',
            'description' => 'nullable|string|max:255',
        ]);

        $group = DB::transaction(function () use ($data, $request) {
            $group = Group::create($data + ['created_by' => $request->user()->id]);
            $group->members()->attach($request->user()->id, ['role' => 'admin']); // creator = admin
            return $group;
        });

        return redirect()->route('groups.show', $group);
    }

    public function show(Group $group)
    {
        $me = auth()->user();
        abort_unless($group->hasMember($me), 403);

        $members = $group->members()->with('profile')->orderBy('name')->get();
        $isAdmin = $group->isAdmin($me);

        return view('groups.show', compact('group', 'members', 'isAdmin', 'me'));
    }

    public function addMember(Request $request, Group $group)
    {
        abort_unless($group->isAdmin($request->user()), 403);
        $data = $request->validate(['email' => 'required|email']);

        $user = User::where('email', $data['email'])->first();
        if (!$user) {
            return back()->withErrors(['email' => 'No user found with that email.']);
        }
        if ($group->hasMember($user)) {
            return back()->withErrors(['email' => 'That user is already in the group.']);
        }
        if ($group->members()->count() >= Group::MAX_MEMBERS) {
            return back()->withErrors(['email' => 'This group is full (max ' . Group::MAX_MEMBERS . ' members).']);
        }

        $group->members()->attach($user->id, ['role' => 'member']);
        return back()->with('status', "{$user->name} added.");
    }

    public function removeMember(Request $request, Group $group, User $user)
    {
        abort_unless($group->isAdmin($request->user()), 403);
        abort_if($user->id === $request->user()->id, 422, 'Use "Leave group" instead.');
        abort_unless($group->hasMember($user), 404);

        $group->members()->detach($user->id);
        return back()->with('status', "{$user->name} removed.");
    }

    public function leave(Request $request, Group $group)
    {
        $me = $request->user();
        abort_unless($group->hasMember($me), 403);

        $wasAdmin = $group->isAdmin($me);
        $group->members()->detach($me->id);

        $next = $group->members()->orderBy('group_members.created_at')->first();
        if (!$next) {
            $group->delete(); // last member left: group (1-100 rule) no longer exists
        } elseif ($wasAdmin && !$group->members()->wherePivot('role', 'admin')->exists()) {
            $group->members()->updateExistingPivot($next->id, ['role' => 'admin']);
        }

        return redirect()->route('home')->with('status', 'You left the group.');
    }
}
