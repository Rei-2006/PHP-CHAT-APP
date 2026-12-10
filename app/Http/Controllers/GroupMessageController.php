<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GroupMessageController extends Controller
{
    public function index(Group $group)
    {
        $me = auth()->user();
        abort_unless($group->hasMember($me), 403);
        $mod = $group->isAdmin($me);

        // Opening the group = mark other members' messages as seen by me
        $unseen = $group->messages()
            ->where('user_id', '!=', $me->id)
            ->whereDoesntHave('readers', fn ($q) => $q->where('users.id', $me->id))
            ->pluck('id');
        if ($unseen->isNotEmpty()) {
            $now = now();
            DB::table('message_reads')->insertOrIgnore(
                $unseen->map(fn ($id) => ['message_id' => $id, 'user_id' => $me->id, 'created_at' => $now, 'updated_at' => $now])->all()
            );
        }

        $msgs = $group->messages()->with('user.profile')->withCount('readers')->orderByDesc('id')->limit(300)->get()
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
