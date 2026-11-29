<?php

namespace App\Notifications;

use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

/**
 * اعلان «زنجیرهٔ گانت آزاد شد» — وقتی وظیفهٔ قبلی انجام شد،
 * به انجام‌دهندهٔ وظیفهٔ وابستهٔ بعدی خبر می‌دهد.
 * (معادل رفتار «دستیار میزیتو»)
 */
class DependencyReleased extends Notification
{
    use Queueable;

    public function __construct(
        public Task $doneTask,
        public Task $dependentTask
    ) {
    }

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toArray($notifiable): array
    {
        return [
            'kind' => 'dependency_released',
            'task_id' => $this->dependentTask->id,
            'project_id' => $this->dependentTask->project_id,
            'title' => $this->dependentTask->title,
            'message' => 'وظیفهٔ «'.$this->doneTask->title.'» انجام شد؛ وظیفهٔ وابستهٔ شما آزاد شد',
        ];
    }
}
