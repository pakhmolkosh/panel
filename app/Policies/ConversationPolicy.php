<?php

namespace App\Policies;

use App\Models\Conversation;
use App\Models\User;

/**
 * دسترسی گفتگو.
 * حریم خصوصی: حتی مدیر میزکار به چت شخصی دیگران راه ندارد —
 * فقط شرکت‌کنندگانِ خود گفتگو.
 */
class ConversationPolicy
{
    /** دیدن گفتگو: فقط عضو گفتگو */
    public function view(User $user, Conversation $conversation): bool
    {
        return $user->workspace_id === $conversation->workspace_id
            && $conversation->participants()->where('users.id', $user->id)->exists();
    }

    /** ارسال پیام: فقط عضو گفتگو */
    public function send(User $user, Conversation $conversation): bool
    {
        return $this->view($user, $conversation);
    }

    /** مدیریت گروه (تغییر نام، افزودن عضو): سازنده یا مدیر/مالک میزکار */
    public function manage(User $user, Conversation $conversation): bool
    {
        return $user->workspace_id === $conversation->workspace_id
            && $conversation->type === 'group'
            && ($user->isAdmin() || $conversation->created_by === $user->id);
    }
}
