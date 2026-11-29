<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;

/**
 * دسترسی پروژه — نکتهٔ امنیتی اصلی: اولین شرطِ همهٔ متدها تطابق
 * workspace_id است؛ دادهٔ یک میزکار هرگز به میزکار دیگر درز نمی‌کند.
 */
class ProjectPolicy
{
    /** دیدن پروژه: عضو پروژه یا مدیر/مالک میزکار */
    public function view(User $user, Project $project): bool
    {
        return $user->workspace_id === $project->workspace_id
            && ($user->isAdmin() || $project->hasMember($user));
    }

    /** ساخت پروژه: فقط مدیر و مالک میزکار (قابل تغییر در یک خط) */
    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    /** ویرایش/آرشیو/حذف: مدیر پروژه یا مدیر/مالک میزکار */
    public function manage(User $user, Project $project): bool
    {
        return $user->workspace_id === $project->workspace_id
            && $project->canManage($user);
    }
}
