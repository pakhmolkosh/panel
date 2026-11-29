<?php

namespace App\Http\Controllers;

use App\Models\FinancialDocument;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;

/**
 * داشبورد اصلی (اولین صفحه بعد از ورود):
 * - «کارهای من»: وظایف باز که انجام‌دهنده‌ام
 * - «پیگیری از دیگران»: وظایفی که من ساخته‌ام و انجام‌دهنده‌اش کس دیگری است
 * - «همکارانم»: اعضای میزکار + تعداد کار باز هر نفر + تولدها
 * - مدیران: کارت‌های پیشرفت پروژه‌ها + درآمد معوقه
 */
class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $workspace = $user->workspace;

        $myTasks = Task::query()
            ->where('workspace_id', $workspace->id)
            ->where('status', '!=', 'done')
            ->whereHas('assignees', fn ($q) => $q->where('users.id', $user->id))
            ->with(['project:id,name,color', 'assignees:id,name,avatar_color'])
            ->orderByRaw('due_date IS NULL, due_date ASC')
            ->limit(7)
            ->get();

        $followingTasks = Task::query()
            ->where('workspace_id', $workspace->id)
            ->where('status', '!=', 'done')
            ->where('created_by', $user->id)
            ->whereDoesntHave('assignees', fn ($q) => $q->where('users.id', $user->id))
            ->with(['project:id,name,color', 'assignees:id,name,avatar_color'])
            ->orderByRaw('due_date IS NULL, due_date ASC')
            ->limit(7)
            ->get();

        $doneCountToday = Task::query()
            ->where('workspace_id', $workspace->id)
            ->where('status', 'done')
            ->whereDate('completed_at', today(config('app.timezone')))
            ->whereHas('assignees', fn ($q) => $q->where('users.id', $user->id))
            ->count();

        $colleagues = $workspace->users()
            ->where('users.id', '!=', $user->id)
            ->where('is_active', true)
            ->get()
            ->map(function ($colleague) {
                $colleague->open_tasks = $colleague->tasks()->where('status', '!=', 'done')->count();
                $colleague->is_birthday = $colleague->birth_date
                    && $colleague->birth_date->isBirthday();

                return $colleague;
            });

        $admins = collect();
        $projectProgress = collect();
        $unpaidTotal = 0;

        if ($user->isAdmin()) {
            $projectProgress = $workspace->projects()
                ->active()
                ->withCount(['tasks', 'tasks as done_tasks_count' => fn ($q) => $q->where('status', 'done')])
                ->orderByDesc('created_at')
                ->limit(6)
                ->get();

            $unpaidTotal = (int) FinancialDocument::query()
                ->where('workspace_id', $workspace->id)
                ->where('status', 'unsettled')
                ->sum('amount');
        }

        return view('dashboard.index', [
            'myTasks' => $myTasks,
            'followingTasks' => $followingTasks,
            'doneCountToday' => $doneCountToday,
            'colleagues' => $colleagues,
            'projectProgress' => $projectProgress,
            'unpaidTotal' => $unpaidTotal,
        ]);
    }
}
