<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Group extends Model
{
    public const MAX_MEMBERS = 100;

    protected $table = 'groups';
    protected $fillable = ['name', 'description', 'created_by'];

    public function members()
    {
        return $this->belongsToMany(User::class, 'group_members')->withPivot('role')->withTimestamps();
    }

    public function messages() { return $this->hasMany(Message::class); }

    public function hasMember(User $u): bool
    {
        return $this->members()->where('users.id', $u->id)->exists();
    }

    public function isAdmin(User $u): bool
    {
        return $this->members()->where('users.id', $u->id)->wherePivot('role', 'admin')->exists();
    }
}
