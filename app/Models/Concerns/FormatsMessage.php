<?php

namespace App\Models\Concerns;

use App\Models\User;

trait FormatsMessage
{
    public function payload(User $viewer, bool $canModerate = false): array
    {
        $mine = $this->user_id === $viewer->id;
        [$status, $seen] = $mine ? $this->deliveryStatus() : [null, false];

        return [
            'id'         => $this->id,
            'sender'     => $this->user->name,
            'avatar'     => $this->user->avatarUrl(),
            'initial'    => $this->user->initial(),
            'body'       => $this->body,
            'time'       => $this->created_at->format('d M Y, H:i'),
            'created_at' => $this->created_at->toIso8601String(), // NEW
            'mine'       => $mine,
            'can_delete' => $mine || $canModerate,
            'status'     => $status,   // "✓ Sent" / "✓✓ Seen ..."
            'seen'       => $seen,
        ];
    }
}