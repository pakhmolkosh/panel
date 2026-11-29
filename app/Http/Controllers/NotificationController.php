<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * اعلان‌ها (زنگ بالای پنل) — خواندن از کانال DatabaseNotification.
 */
class NotificationController extends Controller
{
    /** فهرست ۱۵ اعلان آخر + شمار نخوانده‌ها (JSON برای dropdown) */
    public function index()
    {
        $user = Auth::user();

        $notifications = $user->notifications()->take(15)->get()->map(fn ($n) => [
            'id' => $n->id,
            'unread' => $n->read_at === null,
            'kind' => $n->data['kind'] ?? 'info',
            'message' => $n->data['message'] ?? '',
            'link' => $this->linkFor($n->data ?? []),
            'time' => $n->created_at->locale('fa')->diffForHumans(),
        ]);

        return response()->json([
            'unread' => $user->unreadNotifications()->count(),
            'items' => $notifications,
        ]);
    }

    public function readAll()
    {
        Auth::user()->unreadNotifications->markAsRead();

        return response()->json(['ok' => true]);
    }

    public function markRead(Request $request, string $id)
    {
        $notification = Auth::user()->notifications()->where('id', $id)->firstOrFail();
        $notification->markAsRead();

        return response()->json(['ok' => true]);
    }

    private function linkFor(array $data): string
    {
        // مقصدهای مجاز فقط داخل پنل
        if (isset($data['task_id'], $data['project_id'])) {
            return route('projects.show', ['project' => (int) $data['project_id']]);
        }
        if (isset($data['meeting_id'])) {
            return route('meetings.show', ['meeting' => (int) $data['meeting_id']]);
        }

        return route('dashboard');
    }
}
