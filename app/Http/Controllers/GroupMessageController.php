<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\Message;
use Illuminate\Http\Request;

class GroupMessageController extends Controller
{
    public function index(Group $group)
    {
        $me = auth()->user();
        abort_unless($group->hasMember($me), 403);
        $mod = $group->isAdmin($me);

        $msgs = $group->messages()->with('user')->orderByDesc('id')->limit(300)->get()
            ->reverse()->values()
            ->map(fn ($m) => $m->payload($me, $mod));

        return response()->json($msgs);
    }

    public function store(Request $request, Group $group)
    {
        abort_unless($group->hasMember($request->user()), 403);
        $data = $request->validate(['body' => 'required|string|max:2000']);

        $group->messages()->create(['user_id' => $request->user()->id, 'body' => trim($data['body'])]);
        return response()->json(['ok' => true]);
    }

    public function destroy(Request $request, Group $group, Message $message)
    {
        $me = $request->user();
        abort_unless($group->hasMember($me), 403);
        abort_unless($message->group_id === $group->id, 404);
        abort_unless($message->user_id === $me->id || $group->isAdmin($me), 403);

        $message->delete();
        return response()->json(['ok' => true]);
    }
}
