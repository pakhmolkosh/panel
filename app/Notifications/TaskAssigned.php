<?php

namespace App\Notifications;

use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

/**
 * اعلان «وظیفه‌ای به تو ارجاع شد».
 * کانال: دیتابیس (زنگ اعلان‌های بالای پنل). ایمیل فعال نیست.
 */
class TaskAssigned extends Notification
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
            'kind' => 'task_assigned',
            'task_id' => $this->task->id,
            'project_id' => $this->task->project_id,
            'title' => $this->task->title,
            'message' => $this->message ?: 'وظیفه‌ای به شما ارجاع شد',
        ];
    }
}
