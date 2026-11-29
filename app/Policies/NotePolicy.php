<?php

namespace App\Policies;

use App\Models\Note;
use App\Models\User;

/**
 * یادداشت شخصی — حریم کامل. فقط سازندهٔ یادداشت (حتی نه مدیر میزکار).
 */
class NotePolicy
{
    public function view(User $user, Note $note): bool
    {
        return $note->user_id === $user->id;
    }

    public function update(User $user, Note $note): bool
    {
        return $note->user_id === $user->id;
    }

    public function delete(User $user, Note $note): bool
    {
        return $note->user_id === $user->id;
    }
}
