<?php

namespace App\Notifications;

use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

/**
 * اعلان «در وظیفه‌ای منشن شدید» — در متن گزارش وظیفه @نام شما آمده.
 */
class TaskMentioned extends Notification
{
    use Queueable;

    public function __construct(
        public Task $task,
        public string $message = ''
    ) {
    }

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toArray($notifiable): array
    {
        return [
            'kind' => 'task_mentioned',
            'task_id' => $this->task->id,
            'project_id' => $this->task->project_id,
            'title' => $this->task->title,
            'message' => $this->message ?: 'در یک وظیفه از شما نام برده شد',
        ];
    }
}
