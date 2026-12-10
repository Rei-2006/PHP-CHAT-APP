<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatConversation extends Model
{
    protected $table = 'chat_conversations';
    protected $fillable = ['user_one_id', 'user_two_id'];

    public function userOne() { return $this->belongsTo(User::class, 'user_one_id'); }
    public function userTwo() { return $this->belongsTo(User::class, 'user_two_id'); }
    public function messages() { return $this->hasMany(ChatMessage::class, 'conversation_id'); }

    public static function between(User $a, User $b): self
    {
        [$one, $two] = $a->id < $b->id ? [$a->id, $b->id] : [$b->id, $a->id];
        return static::firstOrCreate(['user_one_id' => $one, 'user_two_id' => $two]);
    }

    public function includes(User $u): bool
    {
        return in_array($u->id, [$this->user_one_id, $this->user_two_id], true);
    }

    public function other(User $me): User
    {
        return $this->user_one_id === $me->id ? $this->userTwo : $this->userOne;
    }
}
