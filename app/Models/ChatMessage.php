<?php

namespace App\Models;

use App\Models\Concerns\FormatsMessage;
use Illuminate\Database\Eloquent\Model;

class ChatMessage extends Model
{
    use FormatsMessage;

    protected $table = 'chat_messages';
    protected $fillable = ['conversation_id', 'user_id', 'body', 'read_at'];
    protected $casts = ['read_at' => 'datetime'];

    public function user() { return $this->belongsTo(User::class); }
    public function conversation() { return $this->belongsTo(ChatConversation::class, 'conversation_id'); }

    public function deliveryStatus(): array
    {
        return $this->read_at
            ? ['✓✓ Seen ' . $this->read_at->format('H:i'), true]
            : ['✓ Sent', false];
    }
}
