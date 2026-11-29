<?php

namespace App\Http\Controllers\Task;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Attachment;
use App\Models\ChecklistItem;
use App\Models\Project;
use App\Models\Task;
use App\Models\TaskComment;
use App\Models\User;
use App\Notifications\TaskAssigned;
use App\Notifications\TaskMentioned;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * ماژول وظایف — کامل‌ترین بخش پنل:
 * CRUD + جابه‌جایی کانبان + چک‌لیست + گزارش‌ها (کامنت) + پیوست فایل.
 */
class TaskController extends Controller
{
    /* ============================ CRUD ============================ */

    public function store(Request $request, Project $project)
    {
        $this->authorize('createIn', [Task::class, $project]);

        $data = $this->validated($request);

        $task = $project->tasks()->create([
            'workspace_id' => $project->workspace_id,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'status' => $data['status'] ?? 'todo',
            'priority' => $data['priority'] ?? 'medium',
            'start_date' => jalali_input($data['start_date_j'] ?? null),
            'due_date' => jalali_input($data['due_date_j'] ?? null),
            'recurring' => $data['recurring'] ?? 'none',
            'customer_id' => $data['customer_id'] ?? null,
            'sort' => $this->nextSort($data['status'] ?? 'todo', $project->id),
            'created_by' => Auth::id(),
            'completed_at' => ($data['status'] ?? 'todo') === 'done' ? now() : null,
        ]);

        $this->syncAssignees($task, $request->input('assignees', []));
        $this->syncLabels($task, $request->input('labels', []));

        // چک‌لیست اولیه
        foreach ((array) ($request->input('checklist') ?? []) as $i => $text) {
            $text = trim((string) $text);
            if ($text !== '') {
                $task->checklistItems()->create(['text' => $text, 'sort' => $i]);
            }
        }

        ActivityLog::record(Auth::user(), $task, 'created', 'وظیفه ساخته شد');

        return redirect()
            ->route($this->redirectRoute($request), $project)
            ->with('success', 'وظیفه ساخته شد.');
    }

    public function update(Request $request, Task $task)
    {
        $this->authorize('update', $task);

        $data = $this->validated($request);
        $old = $task->only(['title', 'status', 'priority', 'due_date', 'start_date']);

        $task->update([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'status' => $data['status'] ?? $task->status,
            'priority' => $data['priority'] ?? $task->priority,
            'start_date' => jalali_input($data['start_date_j'] ?? null),
            'due_date' => jalali_input($data['due_date_j'] ?? null),
            'recurring' => $data['recurring'] ?? $task->recurring,
            'customer_id' => $data['customer_id'] ?? null,
            'completed_at' => ($data['status'] ?? $task->status) === 'done'
                ? ($task->completed_at ?? now())
                : null,
        ]);

        // گزارش تغییرات
        if ($old['title'] !== $task->title) {
            ActivityLog::record(Auth::user(), $task, 'title_changed', 'عنوان تغییر کرد');
        }
        if ($old['status'] !== $task->status) {
            ActivityLog::record(Auth::user(), $task, 'status_changed',
                'وضعیت به «'.$this->statusLabel($task->status).'» تغییر کرد');
            $task->releaseDependents();
        }
        if ($old['priority'] !== $task->priority) {
            ActivityLog::record(Auth::user(), $task, 'priority_changed', 'وزن وظیفه تغییر کرد');
        }

        $this->syncAssignees($task, $request->input('assignees', []));
        $this->syncLabels($task, $request->input('labels', []));

        return redirect()
            ->route($this->redirectRoute($request), $task->project)
            ->with('success', 'وظیفه ذخیره شد.');
    }

    public function destroy(Task $task)
    {
        $this->authorize('delete', $task);

        $project = $task->project;
        ActivityLog::record(Auth::user(), $task, 'deleted', 'وظیفه حذف شد');
        $task->delete();

        return redirect()->route('projects.show', $project)->with('success', 'وظیفه حذف شد.');
    }

    /* ============================ کانبان ============================ */

    /**
     * جابه‌جایی در بورد (درگ‌اند‌دراپ ماوس/تاچ): وضعیت جدید + ترتیب جدید.
     * برای امنیت ترتیب، صرفاً بعد از id وظیفهٔ مقصد ست می‌شود.
     */
    public function move(Request $request, Task $task)
    {
        $this->authorize('update', $task);

        $data = $request->validate([
            'status' => ['required', 'in:todo,doing,done'],
            'after_id' => ['nullable', 'integer'],
        ]);

        $oldStatus = $task->status;
        $newStatus = $data['status'];

        $sort = ($data['after_id'] ?? 0)
            ? ((int) Task::where('project_id', $task->project_id)
                ->where('status', $newStatus)
                ->where('id', $data['after_id'])
                ->value('sort')) + 1
            : $this->nextSort($newStatus, $task->project_id);

        $task->update([
            'status' => $newStatus,
            'sort' => $sort,
            'completed_at' => $newStatus === 'done' ? ($task->completed_at ?? now()) : null,
        ]);

        if ($oldStatus !== $newStatus) {
            ActivityLog::record(Auth::user(), $task, 'status_changed',
                'وضعیت به «'.$this->statusLabel($newStatus).'» تغییر کرد');
            $task->releaseDependents();
        }

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return redirect()->route('projects.board', $task->project);
    }

    /* ============================ چک‌لیست ============================ */

    public function addChecklistItem(Request $request, Task $task)
    {
        $this->authorize('update', $task);

        $data = $request->validate([
            'text' => ['required', 'string', 'max:200'],
        ], ['text.required' => 'متن ردیف را وارد کنید.']);

        $item = $task->checklistItems()->create([
            'text' => $data['text'],
            'sort' => $task->checklistItems()->max('sort') + 1,
        ]);

        if ($request->expectsJson()) {
            return response()->json(['id' => $item->id]);
        }

        return back();
    }

    public function toggleChecklistItem(Request $request, ChecklistItem $item)
    {
        $this->authorize('update', $item->task);

        $item->update(['is_done' => ! $item->is_done]);

        if ($request->expectsJson()) {
            return response()->json(['is_done' => $item->is_done]);
        }

        return back();
    }

    public function deleteChecklistItem(Request $request, ChecklistItem $item)
    {
        $this->authorize('update', $item->task);
        $item->delete();

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return back();
    }

    /* ============================ گزارش‌ها (کامنت) ============================ */

    public function addComment(Request $request, Task $task)
    {
        $this->authorize('update', $task);

        $data = $request->validate([
            'body' => ['required', 'string', 'max:3000'],
            'notify' => ['nullable', 'array'], // افرادی که باید خبر شوند (منشن)
            'notify.*' => ['integer'],
        ], ['body.required' => 'متن گزارش را وارد کنید.']);

        $comment = $task->comments()->create([
            'user_id' => Auth::id(),
            'body' => $data['body'],
        ]);

        // منشن: اعلان به انتخاب‌شده‌ها (اعضای پروژه)
        $notifyIds = collect($data['notify'] ?? [])
            ->unique()
            ->diff([Auth::id()]);

        foreach ($notifyIds as $id) {
            $target = User::find($id);
            if ($target && $task->project->hasMember($target)) {
                $target->notify(new TaskMentioned($task, 'در گزارش وظیفه از شما نام برده شد'));
            }
        }

        if ($request->expectsJson()) {
            return response()->json([
                'id' => $comment->id,
                'author' => Auth::user()->name,
                'body' => $comment->body,
                'created' => jdate($comment->created_at, 'Y/m/d H:i'),
            ]);
        }

        return back();
    }

    public function deleteComment(Request $request, TaskComment $comment)
    {
        $this->authorize('update', $comment->task);
        abort_unless($comment->user_id === Auth::id() || Auth::user()->isAdmin(), 403, 'اجازه حذف ندارید');

        $comment->delete();

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return back();
    }

    /* ============================ پیوست‌ها ============================ */

    /** آپلود امن: فقط MIMEهای سفید‌لیست، حداکثر ۱۰ مگابایت، نام تصادفی */
    public function uploadAttachment(Request $request, Task $task)
    {
        $this->authorize('update', $task);

        $request->validate([
            'file' => ['required', 'file', 'max:10240', 'mimes:jpg,jpeg,png,gif,webp,pdf,doc,docx,xlsx,xls,zip,txt,mp3,m4a,ogg,webm'],
        ], [
            'file.max' => 'حجم فایل حداکثر ۱۰ مگابایت است.',
            'file.mimes' => 'این نوع فایل مجاز نیست.',
        ]);

        $file = $request->file('file');
        $ext = strtolower($file->getClientOriginalExtension() ?: 'bin');
        $path = 'uploads/'.now()->format('Y/m').'/'.Str::uuid().'.'.$ext;

        $file->storeAs('', $path, ['disk' => 'local']); // storage/app/uploads — خارج از public

        $attachment = $task->attachments()->create([
            'user_id' => Auth::id(),
            'path' => $path,
            'original_name' => mb_substr($file->getClientOriginalName(), 0, 200),
            'size' => $file->getSize() ?? 0,
            'mime' => $file->getMimeType() ?? 'application/octet-stream',
        ]);

        ActivityLog::record(Auth::user(), $task, 'attachment_added', 'پیوست اضافه شد');

        if ($request->expectsJson()) {
            return response()->json(['id' => $attachment->id]);
        }

        return back();
    }

    /** دانلود امن: فقط برای کسانی که به وظیفه دسترسی دارند */
    public function downloadAttachment(Attachment $attachment)
    {
        $this->authorize('view', $attachment->task);

        if (! Storage::disk('local')->exists($attachment->path)) {
            abort(404);
        }

        return Storage::disk('local')->download($attachment->path, $attachment->original_name);
    }

    public function deleteAttachment(Attachment $attachment)
    {
        $this->authorize('delete', $attachment);

        Storage::disk('local')->delete($attachment->path);
        $attachment->delete();

        return back();
    }

    /* ============================ گانت: فاز و وابستگی ============================ */

    public function addPhase(Request $request, Project $project)
    {
        $this->authorize('manage', $project);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
        ], ['name.required' => 'نام فاز را وارد کنید.']);

        $phase = $project->phases()->create([
            'name' => $data['name'],
            'sort' => $project->phases()->max('sort') + 1,
        ]);

        if ($request->expectsJson()) {
            return response()->json(['id' => $phase->id]);
        }

        return redirect()->route('projects.gantt', $project);
    }

    public function deletePhase(\App\Models\GanttPhase $phase)
    {
        $this->authorize('manage', $phase->project);

        // وظیفه‌ها حذف نمی‌شوند؛ فقط از فاز خارج می‌شوند (مطابق رفتار میزیتو)
        $phase->tasks()->update(['phase_id' => null]);
        $phase->delete();

        return redirect()->route('projects.gantt', $phase->project);
    }

    /** تعریف وابستگی گانت: task وابسته به dependsOn است */
    public function addDependency(Request $request, Task $task)
    {
        $this->authorize('update', $task);

        $data = $request->validate([
            'depends_on' => ['required', 'integer', 'exists:tasks,id'],
        ]);

        $other = Task::where('id', $data['depends_on'])
            ->where('project_id', $task->project_id)
            ->firstOrFail();

        // جلوگیری از حلقه: مستقیم و غیرمستقیم
        if ($this->createsCycle($task, $other)) {
            return back()->withErrors(['depends_on' => 'این وابستگی یک حلقه می‌سازد.']);
        }

        $task->dependsOn()->syncWithoutDetaching([$other->id]);

        return redirect()->route('projects.gantt', $task->project);
    }

    public function removeDependency(Request $request, Task $task)
    {
        $this->authorize('update', $task);

        $data = $request->validate([
            'depends_on' => ['required', 'integer'],
        ]);

        $task->dependsOn()->detach($data['depends_on']);

        return redirect()->route('projects.gantt', $task->project);
    }

    /* ============================ جزئیات (drawer) ============================ */

    /** HTML جزئیات وظیفه برای کشوی موبایل/دسکتاپ */
    public function detail(Task $task)
    {
        $this->authorize('view', $task);

        $task->load([
            'assignees:id,name,avatar_color,job_title',
            'labels',
            'checklistItems',
            'comments.user:id,name,avatar_color',
            'attachments',
            'activityLogs.user:id,name',
            'dependsOn:id,title,status',
            'project:id,name',
        ]);

        $projectMembers = $task->project->members()->orderBy('name')->get();

        return view('tasks.detail', [
            'task' => $task,
            'projectMembers' => $projectMembers,
        ]);
    }

    /* ============================ helpers ============================ */

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:5000'],
            'status' => ['nullable', 'in:todo,doing,done'],
            'priority' => ['nullable', 'in:low,medium,high'],
            'start_date_j' => ['nullable', 'string', 'max:12'],
            'due_date_j' => ['nullable', 'string', 'max:12'],
            'recurring' => ['nullable', 'in:none,daily,weekly,monthly'],
            'customer_id' => ['nullable', 'integer', 'exists:customers,id'],
        ], [
            'title.required' => 'عنوان وظیفه را وارد کنید.',
        ]);
    }

    private function nextSort(string $status, int $projectId): int
    {
        return (int) Task::where('project_id', $projectId)
            ->where('status', $status)
            ->max('sort') + 1;
    }

    private function syncAssignees(Task $task, array $ids): void
    {
        $validIds = User::where('workspace_id', $task->workspace_id)
            ->whereIn('id', $ids)
            ->where('is_active', true)
            ->pluck('id');

        $current = $task->assignees()->pluck('users.id');

        $added = $validIds->diff($current);
        $task->assignees()->sync($validIds);

        foreach ($added as $id) {
            $user = User::find($id);
            $user?->notify(new TaskAssigned($task, 'وظیفه «'.$task->title.'» به شما ارجاع شد'));
        }

        if ($added->isNotEmpty()) {
            ActivityLog::record(Auth::user(), $task, 'assigned', 'انجام‌دهنده‌های وظیفه تعیین شد');
        }
    }

    private function syncLabels(Task $task, array $ids): void
    {
        $validIds = Auth::user()->workspace->labels()
            ->whereIn('id', $ids)
            ->pluck('id');

        $task->labels()->sync($validIds);
    }

    /** فقط نام‌های مسیر مجاز پذیرفته می‌شوند (ضد سوءاستفاده از پارامتر) */
    private function redirectRoute(Request $request): string
    {
        $route = $request->input('redirect', 'projects.show');

        return in_array($route, ['projects.show', 'projects.tasks', 'projects.board', 'projects.calendar', 'projects.gantt'], true)
            ? $route
            : 'projects.show';
    }

    private function statusLabel(string $status): string
    {
        return match ($status) {
            'todo' => 'انجام‌نشده',
            'doing' => 'در حال انجام',
            'done' => 'انجام‌شده',
            default => $status,
        };
    }

    /** DFS کوچک برای تشخیص حلقه در وابستگی‌ها */
    private function createsCycle(Task $target, Task $candidate): bool
    {
        $visited = [];
        $stack = [$candidate->id];

        while ($stack) {
            $id = array_pop($stack);
            if ($id === $target->id) {
                return true;
            }
            if (isset($visited[$id])) {
                continue;
            }
            $visited[$id] = true;
            $t = Task::find($id);
            foreach ($t?->dependsOn()->pluck('tasks.id') ?? [] as $next) {
                $stack[] = $next;
            }
        }

        return false;
    }
}
