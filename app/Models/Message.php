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
}
