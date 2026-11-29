<?php

namespace App\Policies;

use App\Models\Attachment;
use App\Models\User;

/**
 * پیوست وظیفه — دیدن مثل خود وظیفه؛ حذف توسط آپلودکننده یا مدیر پروژه.
 */
class AttachmentPolicy
{
    public function view(User $user, Attachment $attachment): bool
    {
        return $user->can('view', $attachment->task);
    }

    public function delete(User $user, Attachment $attachment): bool
    {
        return $attachment->user_id === $user->id
            || $user->can('update', $attachment->task);
    }
}
