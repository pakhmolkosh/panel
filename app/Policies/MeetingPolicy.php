<?php

namespace App\Policies;

use App\Models\Meeting;
use App\Models\User;

class MeetingPolicy
{
    /** دیدن صورتجلسه: همهٔ اعضای میزکار */
    public function view(User $user, Meeting $meeting): bool
    {
        return $user->workspace_id === $meeting->workspace_id;
    }

    /** ثبت صورتجلسه: هر عضو میزکار */
    public function create(User $user): bool
    {
        return $user->workspace_id !== null;
    }

    /** ویرایش/تغییر مصوبات: سازنده یا مدیر/مالک میزکار */
    public function manage(User $user, Meeting $meeting): bool
    {
        return $user->workspace_id === $meeting->workspace_id
            && ($user->isAdmin() || $meeting->created_by === $user->id);
    }

    /** امضا: فقط از حاضران دعوت‌شده */
    public function sign(User $user, Meeting $meeting): bool
    {
        return $user->workspace_id === $meeting->workspace_id
            && $meeting->attendees()->where('users.id', $user->id)->exists();
    }
}
