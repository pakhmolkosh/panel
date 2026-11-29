<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

/**
 * دسترسی وظیفه — همهٔ شرط‌ها از طریق پروژهٔ والد چک می‌شوند.
 */
class TaskPolicy
{
    /** دیدن وظیفه: عضو پروژهٔ والد یا مدیر/مالک میزکار */
    public function view(User $user, Task $task): bool
    {
        return $user->workspace_id === $task->workspace_id
            && ($user->isAdmin() || $task->project->hasMember($user));
    }

    /** ساخت وظیفه در پروژه: هر عضو پروژه (یا مدیر/مالک میزکار) */
    public function createIn(User $user, \App\Models\Project $project): bool
    {
        return $user->workspace_id === $project->workspace_id
            && ($user->isAdmin() || $project->hasMember($user));
    }

    /** ویرایش/جابه‌جایی/تکمیل: عضو پروژه (تمام اعضا می‌توانند وظیفه را پیش ببرند) */
    public function update(User $user, Task $task): bool
    {
        return $user->workspace_id === $task->workspace_id
            && ($user->isAdmin() || $task->project->hasMember($user));
    }

    /** حذف وظیفه: سازنده یا مدیر پروژه یا مدیر/مالک میزکار */
    public function delete(User $user, Task $task): bool
    {
        return $user->workspace_id === $task->workspace_id
            && (
                $task->created_by === $user->id
                || $task->project->canManage($user)
            );
    }
}
