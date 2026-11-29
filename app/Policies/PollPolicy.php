<?php

namespace App\Policies;

use App\Models\Poll;
use App\Models\User;

class PollPolicy
{
    /** رأی دادن: فقط عضو گفتگویی که نظرسنجی در آن منتشر شده + نظرسنجی باز */
    public function vote(User $user, Poll $poll): bool
    {
        if (! $poll->isOpen()) {
            return false;
        }

        $isParticipant = \App\Models\Conversation::query()
            ->whereHas('messages', fn ($q) => $q->where('poll_id', $poll->id))
            ->whereHas('participants', fn ($q) => $q->where('users.id', $user->id))
            ->exists();

        return $isParticipant;
    }
}
