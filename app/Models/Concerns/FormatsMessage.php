<?php

namespace App\Models\Concerns;

use App\Models\User;

trait FormatsMessage
{
    public function payload(User $viewer, bool $canModerate = false): array
    {
        $mine = $this->user_id === $viewer->id;

        return [
            'id'         => $this->id,
            'sender'     => $this->user->name,
            'body'       => $this->body,
            'time'       => $this->created_at->format('d M Y, H:i'),
            'mine'       => $mine,
            'can_delete' => $mine || $canModerate,
        ];
    }
}
