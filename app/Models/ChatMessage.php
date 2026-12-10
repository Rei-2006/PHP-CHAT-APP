<?php

namespace App\Models;

use App\Models\Concerns\FormatsMessage;
use Illuminate\Database\Eloquent\Model;

class ChatMessage extends Model
{
    use FormatsMessage;

    protected $table = 'chat_messages';
    protected $fillable = ['conversation_id', 'user_id', 'body'];

    public function user() { return $this->belongsTo(User::class); }
}
