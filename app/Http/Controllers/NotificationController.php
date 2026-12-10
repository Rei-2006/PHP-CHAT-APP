<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Models\Message;
use Illuminate\Support\Str;

class NotificationController extends Controller
{
    /** Polled by JS every few seconds: unread counts + newest unread message per chat/group. */
    public function poll()
    {
        $me = auth()->user();
        $items = [];

        // 1-to-1 chats
        $chatUnread = ChatMessage::with('user')
            ->whereNull('read_at')->where('user_id', '!=', $me->id)
            ->whereHas('conversation', fn ($q) => $q->where('user_one_id', $me->id)->orWhere('user_two_id', $me->id))
            ->orderByDesc('id')->limit(200)->get()->groupBy('conversation_id');

        foreach ($chatUnread as $cid => $msgs) {
            $last = $msgs->first();
            $items[] = [
                'key' => 'c' . $cid, 'type' => 'chat', 'title' => $last->user->name,
                'count' => $msgs->count(), 'last_id' => $last->id,
                'preview' => Str::limit($last->body, 70), 'url' => route('chats.show', $cid, false),
            ];
        }

        // Groups (only messages sent after I joined)
        $joined = $me->groups()->get()->mapWithKeys(fn ($g) => [$g->id => $g->pivot->created_at]);
        if ($joined->isNotEmpty()) {
            $groupUnread = Message::with(['user', 'group'])
                ->whereIn('group_id', $joined->keys())->where('user_id', '!=', $me->id)
                ->whereDoesntHave('readers', fn ($q) => $q->where('users.id', $me->id))
                ->orderByDesc('id')->limit(300)->get()
                ->filter(fn ($m) => $m->created_at >= $joined[$m->group_id])
                ->groupBy('group_id');

            foreach ($groupUnread as $gid => $msgs) {
                $last = $msgs->first();
                $items[] = [
                    'key' => 'g' . $gid, 'type' => 'group', 'title' => $last->group->name . ' · ' . $last->user->name,
                    'count' => $msgs->count(), 'last_id' => $last->id,
                    'preview' => Str::limit($last->body, 70), 'url' => route('groups.show', $gid, false),
                ];
            }
        }

        return response()->json(['total' => collect($items)->sum('count'), 'items' => $items]);
    }
}
