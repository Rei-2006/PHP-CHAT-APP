<?php

namespace App\Http\Controllers;

use App\Models\ChatConversation;
use App\Models\ChatMessage;
use App\Models\User;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    private function guard(ChatConversation $c): void
    {
        abort_unless($c->includes(auth()->user()), 403);
    }

    public function start(User $user)
    {
        abort_if($user->id === auth()->id(), 404);
        return redirect()->route('chats.show', ChatConversation::between(auth()->user(), $user));
    }

    public function show(ChatConversation $conversation)
    {
        $this->guard($conversation);
        $other = $conversation->other(auth()->user());
        return view('chats.show', compact('conversation', 'other'));
    }

    public function index(ChatConversation $conversation)
    {
        $this->guard($conversation);
        $me = auth()->user();

        // Opening the chat = the other person's messages are now "seen"
        $conversation->messages()
            ->where('user_id', '!=', $me->id)->whereNull('read_at')
            ->update(['read_at' => now()]);

        $msgs = $conversation->messages()->with('user.profile')->orderByDesc('id')->limit(300)->get()
            ->reverse()->values()
            ->map(fn ($m) => $m->payload($me));

        return response()->json($msgs);
    }

    public function store(Request $request, ChatConversation $conversation)
    {
        $this->guard($conversation);
        $data = $request->validate(['body' => 'required|string|max:2000']);

        $conversation->messages()->create(['user_id' => $request->user()->id, 'body' => trim($data['body'])]);
        $conversation->touch();

        return response()->json(['ok' => true]);
    }

    public function destroy(Request $request, ChatConversation $conversation, ChatMessage $chatMessage)
    {
        $this->guard($conversation);
        abort_unless($chatMessage->conversation_id === $conversation->id, 404);
        abort_unless($chatMessage->user_id === $request->user()->id, 403); // own messages only

        $chatMessage->delete();
        return response()->json(['ok' => true]);
    }
}
