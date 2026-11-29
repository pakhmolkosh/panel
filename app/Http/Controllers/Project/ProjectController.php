<?php

namespace App\Http\Controllers\Project;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Label;
use App\Models\Project;
use App\Models\User;
use App\Support\Jalali;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * ماژول پروژه‌ها — شامل ۶ سربرگ هر پروژه:
 * داشبورد (overview)، وظایف (tasks)، بورد کانبان (board)،
 * تقویم (calendar)، گانت چارت (gantt) و گروه گفتگو (chat).
 */
class ProjectController extends Controller
{
    /** لیست پروژه‌ها (فعال + آرشیو) */
    public function index()
    {
        $user = Auth::user();
        $workspace = $user->workspace;

        $query = $user->isAdmin()
            ? $workspace->projects()
            : $user->projects();

        if (request()->filled('q')) {
            $query->where('name', 'like', '%'.request()->string('q').'%');
        }

        $projects = $query
            ->withCount(['tasks', 'tasks as done_tasks_count' => fn ($q) => $q->where('status', 'done')])
            ->orderBy('name')
            ->get()
            ->partition(fn ($p) => $p->status === 'active');

        $members = $workspace->users()->where('is_active', true)->orderBy('name')->get();

        return view('projects.index', [
            'activeProjects' => $projects[0],
            'archivedProjects' => $projects[1],
            'members' => $members,
        ]);
    }

    /** ساخت پروژه جدید + اضافه‌کردن سازنده به‌عنوان مدیر پروژه + گروه گفتگوی خودکار */
    public function store(Request $request)
    {
        $this->authorize('create', Project::class);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:5000'],
            'color' => ['nullable', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'deadline_j' => ['nullable', 'string', 'max:12'],
            'members' => ['nullable', 'array'],
            'members.*' => ['integer'],
        ], [
            'name.required' => 'نام پروژه را وارد کنید.',
        ]);

        $project = Project::create([
            'workspace_id' => Auth::user()->workspace_id,
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'color' => $data['color'] ?? '#2563eb',
            'deadline' => jalali_input($data['deadline_j'] ?? null),
            'created_by' => Auth::id(),
        ]);

        // سازنده همیشه مدیر پروژه است
        $memberIds = collect($data['members'] ?? [])
            ->filter(fn ($id) => $id !== Auth::id())
            ->values();

        foreach ($memberIds as $id) {
            // فقط کاربرهای همین میزکار
            if (User::where('id', $id)->where('workspace_id', $project->workspace_id)->exists()) {
                $project->members()->attach($id, ['role' => 'member']);
            }
        }
        $project->members()->attach(Auth::id(), ['role' => 'manager']);

        $this->ensureGroupChat($project);

        return redirect()
            ->route('projects.show', $project)
            ->with('success', 'پروژه ساخته شد.');
    }

    /* ============================ سربرگ‌های پروژه ============================ */

    /** سربرگ داشبورد پروژه (پیش‌فرض) — نمودار وضعیت + پیشرفت اعضا */
    public function show(Project $project)
    {
        $this->authorize('view', $project);

        $tasks = $project->tasks()->with('assignees:id,name,avatar_color')->get();

        $stats = [
            'done' => $tasks->where('status', 'done')->count(),
            'late' => $tasks->filter(fn ($t) => $t->isLate())->count(),
            'onTime' => $tasks->where('status', '!=', 'done')->filter(fn ($t) => $t->due_date !== null)->count(),
            'unscheduled' => $tasks->where('status', '!=', 'done')->filter(fn ($t) => $t->due_date === null)->count(),
        ];

        return view('projects.show.overview', array_merge([
            'project' => $project,
            'tab' => 'overview',
            'stats' => $stats,
            'memberProgress' => $project->memberBoardProgress(),
        ], $this->tabData($project)));
    }

    /** سربرگ لیست وظایف */
    public function tasks(Project $project, Request $request)
    {
        $this->authorize('view', $project);

        $tasks = $project->tasks()
            ->with(['assignees:id,name,avatar_color', 'labels', 'checklistItems'])
            ->orderByRaw('due_date IS NULL, due_date ASC')
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->when($request->filled('assignee'), fn ($q) => $q->whereHas(
                'assignees', fn ($q2) => $q2->where('users.id', (int) $request->input('assignee'))
            ))
            ->get();

        return view('projects.show.tasks', array_merge([
            'project' => $project,
            'tab' => 'tasks',
            'tasks' => $tasks,
        ], $this->tabData($project)));
    }

    /** سربرگ بورد کانبان — وظایف گروه‌شده بر اساس وضعیت */
    public function board(Project $project)
    {
        $this->authorize('view', $project);

        $tasks = $project->tasks()
            ->with(['assignees:id,name,avatar_color', 'labels', 'checklistItems'])
            ->orderBy('sort')
            ->get()
            ->groupBy('status');

        return view('projects.show.board', array_merge([
            'project' => $project,
            'tab' => 'board',
            'todo' => $tasks->get('todo', collect()),
            'doing' => $tasks->get('doing', collect()),
            'done' => $tasks->get('done', collect()),
        ], $this->tabData($project)));
    }

    /** سربرگ تقویم — ماه شمسی با وظایف روی هر روز */
    public function calendar(Project $project, Request $request)
    {
        $this->authorize('view', $project);

        [$jy, $jm] = $this->resolveJalaliMonth($request);
        $daysInMonth = Jalali::daysInMonth($jy, $jm);

        // بازهٔ میلادی این ماه شمسی
        $monthStart = Jalali::toGregorian($jy, $jm, 1);
        $monthEnd = Jalali::toGregorian($jy, $jm, $daysInMonth);

        $tasks = $project->tasks()
            ->whereBetween('due_date', [$monthStart, $monthEnd])
            ->with('assignees:id,name,avatar_color')
            ->get();

        // اولین روز هفتهٔ ماه (0=شنبه ... 6=جمعه برای شبکهٔ فارسی)
        $firstWeekday = ($monthStart->dayOfWeek + 1) % 7;

        return view('projects.show.calendar', array_merge([
            'project' => $project,
            'tab' => 'calendar',
            'jy' => $jy,
            'jm' => $jm,
            'monthName' => Jalali::MONTHS[$jm],
            'daysInMonth' => $daysInMonth,
            'firstWeekday' => $firstWeekday,
            'tasks' => $tasks->groupBy(fn ($t) => $t->due_date?->format('Y-m-d')),
            'todayJ' => implode('/', jago()),
        ], $this->tabData($project)));
    }

    /** سربرگ گانت چارت — فازها، وظیفه‌های مستقل و وابستگی‌ها (فقط مدیر پروژه) */
    public function gantt(Project $project)
    {
        $this->authorize('view', $project);
        $this->authorize('manage', $project);

        $allTasks = $project->tasks()
            ->with(['dependsOn:id,title', 'assignees:id,name'])
            ->whereNotNull('start_date')
            ->whereNotNull('due_date')
            ->get();

        $dependencies = $project->tasks()
            ->with(['dependsOn:id'])
            ->get()
            ->flatMap(fn ($t) => $t->dependsOn->map(fn ($d) => ['from' => $d->id, 'to' => $t->id]))
            ->values();

        return view('projects.show.gantt', array_merge([
            'project' => $project,
            'tab' => 'gantt',
            'phases' => $project->phases()->with('tasks')->get(),
            'independentTasks' => $allTasks->whereNull('phase_id')->values(),
            'dependencies' => $dependencies,
        ], $this->tabData($project)));
    }

    /** سربرگ گروه پروژه — چت اختصاصی پروژه */
    public function groupChat(Project $project)
    {
        $this->authorize('view', $project);

        $conversation = $this->ensureGroupChat($project);

        return redirect()->route('chat.show', $conversation);
    }

    /* ============================ مدیریت پروژه ============================ */

    /** ویرایش مشخصات + اعضای پروژه */
    public function update(Request $request, Project $project)
    {
        $this->authorize('manage', $project);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:5000'],
            'color' => ['nullable', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'deadline_j' => ['nullable', 'string', 'max:12'],
            'members' => ['nullable', 'array'],
            'members.*' => ['integer'],
        ], [
            'name.required' => 'نام پروژه را وارد کنید.',
        ]);

        $project->update([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'color' => $data['color'] ?? $project->color,
            'deadline' => jalali_input($data['deadline_j'] ?? null),
        ]);

        if ($request->has('members')) {
            $validIds = User::where('workspace_id', $project->workspace_id)
                ->whereIn('id', $request->input('members', []))
                ->pluck('id');

            // سازندهٔ پروژه همیشه عضو می‌ماند
            $validIds = $validIds->push($project->created_by)->unique()->values();

            // سازنده مدیر است؛ بقیه عضو
            $sync = [];
            foreach ($validIds as $id) {
                $sync[$id] = ['role' => ($id === $project->created_by) ? 'manager' : 'member'];
            }
            $project->members()->sync($sync);

            // همگام‌سازی اعضا با گروه گفتگوی پروژه
            $conversation = $this->ensureGroupChat($project);
            $conversation->participants()->sync($validIds);
        }

        return redirect()
            ->route('projects.show', $project)
            ->with('success', 'تنظیمات پروژه ذخیره شد.');
    }

    public function archive(Project $project)
    {
        $this->authorize('manage', $project);
        $project->update(['status' => 'archived']);

        return redirect()->route('projects.index')->with('success', 'پروژه به آرشیو منتقل شد.');
    }

    public function restore(Project $project)
    {
        $this->authorize('manage', $project);
        $project->update(['status' => 'active']);

        return redirect()->route('projects.index')->with('success', 'پروژه از آرشیو خارج شد.');
    }

    public function destroy(Project $project)
    {
        $this->authorize('manage', $project);
        $project->delete();

        return redirect()->route('projects.index')->with('success', 'پروژه حذف شد.');
    }

    /**
     * گروه گفتگوی پروژه را می‌سازد (اگر نیست) و همهٔ اعضا را عضو می‌کند.
     */
    protected function ensureGroupChat(Project $project): Conversation
    {
        $conversation = $project->groupChat()->first();

        if (! $conversation) {
            $conversation = Conversation::create([
                'workspace_id' => $project->workspace_id,
                'type' => 'group',
                'name' => 'گروه '.$project->name,
                'project_id' => $project->id,
                'created_by' => $project->created_by,
            ]);
        }

        $conversation->participants()->syncWithoutDetaching(
            $project->members()->pluck('users.id')->toArray()
        );

        return $conversation;
    }

    /** داده‌های مشترک همهٔ سربرگ‌های پروژه (برچسب‌ها، مشتری‌ها، اعضا) */
    protected function tabData(Project $project): array
    {
        return [
            'labels' => Label::where('workspace_id', $project->workspace_id)->orderBy('name')->get(),
            'customers' => \App\Models\Customer::where('workspace_id', $project->workspace_id)
                ->orderBy('name')->get(['id', 'name']),
            'projectMembers' => $project->members()->orderBy('name')->get(),
            'canManage' => $project->canManage(Auth::user()),
        ];
    }

    /** ماه جاری شمسی یا ماه انتخابی در query string (jy/jm) */
    protected function resolveJalaliMonth(Request $request): array
    {
        $jy = (int) $request->query('jy', 0);
        $jm = (int) $request->query('jm', 0);

        if ($jy >= 1300 && $jy <= 1500 && $jm >= 1 && $jm <= 12) {
            return [$jy, $jm];
        }

        return jago();
    }
}
