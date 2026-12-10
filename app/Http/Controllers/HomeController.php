<?php

namespace App\Http\Controllers;

use App\Models\ChatConversation;
use App\Models\User;

class HomeController extends Controller
{
    public function index()
    {
        $me = auth()->user();
        $q = trim((string) request('q'));

        $groups = $me->groups()->withCount('members')->orderBy('groups.name')->get();

        $chats = ChatConversation::where('user_one_id', $me->id)
            ->orWhere('user_two_id', $me->id)
            ->with(['userOne.profile', 'userTwo.profile'])
            ->latest('updated_at')->get();

        $users = User::with('profile')->where('id', '!=', $me->id)
            ->when($q !== '', fn ($x) => $x->where(fn ($w) => $w
                ->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%")))
            ->orderBy('name')->limit(30)->get();

        return view('home', compact('groups', 'chats', 'users', 'q', 'me'));
    }
}
