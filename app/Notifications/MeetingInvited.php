<?php

namespace App\Notifications;

use App\Models\Meeting;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

/**
 * اعلان «به صورتجلسه‌ای دعوت شدید».
 */
class MeetingInvited extends Notification
{
    use Queueable;

    public function __construct(
        public Meeting $meeting,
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
            'kind' => 'meeting_invited',
            'meeting_id' => $this->meeting->id,
            'title' => $this->meeting->title,
            'message' => $this->message ?: 'به صورتجلسه دعوت شدید',
        ];
    }
}
