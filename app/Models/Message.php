<?php

namespace App\Models;

use App\Models\Concerns\FormatsMessage;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use FormatsMessage;

    protected $fillable = ['group_id', 'user_id', 'body'];

    public function user() { return $this->belongsTo(User::class); }
    public function group() { return $this->belongsTo(Group::class); }

    public function readers()
    {
        return $this->belongsToMany(User::class, 'message_reads', 'message_id', 'user_id')->withTimestamps();
    }

    public function deliveryStatus(): array
    {
        $n = $this->readers_count ?? $this->readers()->count();
        return $n > 0 ? ["✓✓ Seen by {$n}", true] : ['✓ Sent', false];
    }
}
