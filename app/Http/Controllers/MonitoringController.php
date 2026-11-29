<?php

namespace App\Http\Controllers;

use App\Models\CustomerGroup;
use App\Models\FinancialDocument;
use App\Models\Meeting;
use App\Models\Project;
use App\Models\SalesOpportunity;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * مانیتورینگ — ۵ گزارش مدیریتی:
 * پروژه‌ها / وظایف / پرونده مشتریان / صورتجلسات / اعضای تیم.
 * داده‌ها به‌صورت JSON به Chart.js پاس می‌شوند.
 */
class MonitoringController extends Controller
{
    public function index(Request $request, string $tab = 'projects')
    {
        $user = Auth::user();
        $workspace = $user->workspace;

        $tabs = ['projects', 'tasks', 'customers', 'meetings', 'members'];
        abort_unless(in_array($tab, $tabs, true), 404);

        $data = match ($tab) {
            'projects' => $this->projectsReport($workspace),
            'tasks' => $this->tasksReport($workspace),
            'customers' => $this->customersReport($workspace),
            'meetings' => $this->meetingsReport($workspace),
            'members' => $this->membersReport($workspace),
        };

        return view('monitoring.index', array_merge([
            'tab' => $tab,
            'is_admin' => $user->isAdmin(),
        ], $data));
    }

    /* ============================ گزارش‌ها ============================ */

    private function projectsReport($workspace): array
    {
        $projects = $workspace->projects()->active()
            ->withCount([
                'tasks',
                'tasks as done_tasks_count' => fn ($q) => $q->where('status', 'done'),
                'tasks as late_tasks_count' => fn ($q) => $q->where('status', '!=', 'done')
                    ->whereDate('due_date', '<', now(config('app.timezone'))->toDateString()),
            ])
            ->orderBy('name')
            ->get();

        return [
            'projects' => $projects,
            'chart' => [
                'labels' => $projects->pluck('name'),
                'done' => $projects->pluck('done_tasks_count'),
                'open' => $projects->map(fn ($p) => $p->tasks_count - $p->done_tasks_count),
            ],
        ];
    }

    private function tasksReport($workspace): array
    {
        $tasks = Task::where('workspace_id', $workspace->id)->get();
        $today = now(config('app.timezone'))->toDateString();

        $stats = [
            'total' => $tasks->count(),
            'done' => $tasks->where('status', 'done')->count(),
            'doing' => $tasks->where('status', 'doing')->count(),
            'todo' => $tasks->where('status', 'todo')->count(),
            'late' => $tasks->where('status', '!=', 'done')->filter(
                fn ($t) => $t->due_date && $t->due_date->toDateString() < $today
            )->count(),
        ];

        // توزیع برچسب‌ها
        $labels = $workspace->labels()->withCount('tasks')->orderByDesc('tasks_count')->limit(8)->get();

        return [
            'stats' => $stats,
            'chart' => [
                'status' => ['done' => $stats['done'], 'doing' => $stats['doing'], 'todo' => $stats['todo']],
                'labelNames' => $labels->pluck('name'),
                'labelCounts' => $labels->pluck('tasks_count'),
                'labelColors' => $labels->pluck('color'),
            ],
        ];
    }

    private function customersReport($workspace): array
    {
        $groups = CustomerGroup::where('workspace_id', $workspace->id)
            ->withCount('customers')
            ->orderBy('name')
            ->get();

        $stages = SalesOpportunity::where('workspace_id', $workspace->id)
            ->selectRaw('stage, count(*) as total, coalesce(sum(amount),0) as amount')
            ->groupBy('stage')
            ->pluck('total', 'stage');

        $unpaid = (int) FinancialDocument::where('workspace_id', $workspace->id)
            ->where('status', 'unsettled')
            ->sum('amount');

        return [
            'groups' => $groups,
            'stageCounts' => $stages,
            'unpaidTotal' => $unpaid,
            'chart' => [
                'groupNames' => $groups->pluck('name'),
                'groupCounts' => $groups->pluck('customers_count'),
            ],
        ];
    }

    private function meetingsReport($workspace): array
    {
        $meetings = Meeting::where('workspace_id', $workspace->id)
            ->withCount(['attendees', 'attendees as signed_count' => fn ($q) => $q->whereNotNull('signed_at')])
            ->orderByDesc('meeting_date')
            ->limit(30)
            ->get();

        return [
            'meetings' => $meetings,
            'plannedCount' => $meetings->where('status', 'planned')->count(),
            'heldCount' => $meetings->where('status', 'held')->count(),
        ];
    }

    private function membersReport($workspace): array
    {
        $members = $workspace->users()
            ->where('is_active', true)
            ->get()
            ->map(function ($member) {
                $tasks = $member->tasks()->get();
                $today = now(config('app.timezone'))->toDateString();

                $member->open_count = $tasks->where('status', '!=', 'done')->count();
                $member->done_count = $tasks->where('status', 'done')->count();
                $member->late_count = $tasks->where('status', '!=', 'done')->filter(
                    fn ($t) => $t->due_date && $t->due_date->toDateString() < $today
                )->count();

                return $member;
            })
            ->sortByDesc('open_count')
            ->values();

        return [
            'members' => $members,
            'chart' => [
                'names' => $members->pluck('name'),
                'open' => $members->pluck('open_count'),
                'done' => $members->pluck('done_count'),
            ],
        ];
    }
}
