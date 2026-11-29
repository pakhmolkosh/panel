{{-- کشوی جزئیات وظیفه — با fetch در مودال سمت راست/پایین لود می‌شود --}}
@php
    $canManageProject = $task->project->canManage(auth()->user());
    $canDelete = $task->created_by === auth()->id() || $canManageProject;
    $priorityLabels = ['low' => 'کم', 'medium' => 'متوسط', 'high' => 'زیاد'];
    $statusLabels = ['todo' => 'انجام‌نشده', 'doing' => 'در حال انجام', 'done' => 'انجام‌شده'];
    $recurringLabels = ['none' => 'بدون تکرار', 'daily' => 'روزانه', 'weekly' => 'هفتگی', 'monthly' => 'ماهانه'];
@endphp

<div class="drawer-head">
    <h2 class="drawer-title">{{ $task->title }}</h2>
    <button type="button" class="icon-btn" data-drawer-close aria-label="بستن">✕</button>
</div>

<div class="drawer-body">

    <div class="drawer-project">
        <a href="{{ route('projects.show', $task->project) }}">{{ $task->project->name }}</a>
        <span class="badge {{ ['todo' => 'badge-soft', 'doing' => 'badge-info', 'done' => 'badge-success'][$task->status] }}">
            {{ $statusLabels[$task->status] }}
        </span>
    </div>

    {{-- تغییر وضعیت سریع --}}
    <div class="status-switch">
        @foreach ($statusLabels as $key => $label)
            <button type="button" class="btn btn-sm {{ $task->status === $key ? 'btn-primary' : 'btn-ghost' }}"
                    data-status-change="{{ $key }}"> {{ $label }}</button>
        @endforeach
    </div>

    <div class="meta-grid">
        @if ($task->start_date)
            <div><span class="meta-cap">شروع:</span> {{ jdate($task->start_date, 'l j F') }}</div>
        @endif
        @if ($task->due_date)
            <div><span class="meta-cap">مهلت:</span>
                <span class="{{ $task->isLate() ? 'text-danger' : '' }}">{{ jdate($task->due_date, 'l j F') }}
                @if ($task->isLate()) (تأخیر) @endif</span>
            </div>
        @endif
        <div><span class="meta-cap">وزن:</span> {{ $priorityLabels[$task->priority] }}</div>
        @if ($task->recurring !== 'none')
            <div><span class="meta-cap">تکرار:</span> {{ $recurringLabels[$task->recurring] }}</div>
        @endif
        @if ($task->customer)
            <div><span class="meta-cap">مشتری:</span> <a href="{{ route('crm.show', $task->customer) }}">{{ $task->customer->name }}</a></div>
        @endif
        @if ($task->creator)
            <div><span class="meta-cap">سازنده:</span> {{ $task->creator->name }}</div>
        @endif
    </div>

    @if ($task->assignees->isNotEmpty())
        <div class="drawer-section">
            <h3 class="drawer-cap">انجام‌دهنده‌ها</h3>
            <div class="assignee-list">
                @foreach ($task->assignees as $a)
                    <span class="assignee-chip">
                        @include('components.avatar', ['user' => $a, 'size' => 'avatar-xs'])
                        {{ $a->name }}
                    </span>
                @endforeach
            </div>
        </div>
    @endif

    @if ($task->labels->isNotEmpty())
        <div class="drawer-section">
            <h3 class="drawer-cap">برچسب‌ها</h3>
            <div class="task-card-labels">
                @foreach ($task->labels as $label)
                    <span class="badge" style="background: {{ $label->color }}1a; color: {{ $label->color }}">{{ $label->name }}</span>
                @endforeach
            </div>
        </div>
    @endif

    @if ($task->description)
        <div class="drawer-section">
            <h3 class="drawer-cap">توضیحات</h3>
            <p class="pre-wrap">{{ $task->description }}</p>
        </div>
    @endif

    {{-- چک‌لیست --}}
    <div class="drawer-section">
        <div class="drawer-cap-row">
            <h3 class="drawer-cap">چک‌لیست</h3>
            @if ($task->checklistItems->count())
                <span class="text-muted">{{ fa_num($task->checklistItems->where('is_done', true)->count()) }}/{{ fa_num($task->checklistItems->count()) }}</span>
            @endif
        </div>
        <div class="checklist" data-task="{{ $task->id }}">
            @foreach ($task->checklistItems as $item)
                <div class="checklist-row">
                    <label class="checkbox-row">
                        <input type="checkbox" data-checklist-toggle="{{ $item->id }}" @checked($item->is_done)>
                        <span class="{{ $item->is_done ? 'line-through text-muted' : '' }}">{{ $item->text }}</span>
                    </label>
                    <button type="button" class="icon-btn icon-btn-xs" data-checklist-delete="{{ $item->id }}" aria-label="حذف">✕</button>
                </div>
            @endforeach
        </div>
        <form class="checklist-add" data-checklist-add="{{ $task->id }}">
            <input type="text" name="text" class="input input-sm" placeholder="افزودن ردیف…" maxlength="200">
            <button type="submit" class="btn btn-ghost btn-sm">افزودن</button>
        </form>
    </div>

    {{-- گزارش‌ها / کامنت‌ها --}}
    <div class="drawer-section">
        <h3 class="drawer-cap">گزارش‌ها</h3>
        <div class="comment-list">
            @forelse ($task->comments as $comment)
                <div class="comment">
                    @include('components.avatar', ['user' => $comment->user, 'size' => 'avatar-xs'])
                    <div class="comment-main">
                        <div class="comment-head">
                            <strong>{{ $comment->user->name }}</strong>
                            <span class="text-muted">{{ jdate($comment->created_at, 'Y/m/d H:i') }}</span>
                            @if ($comment->user_id === auth()->id())
                                <button type="button" class="link-btn link-danger" data-comment-delete="{{ $comment->id }}">حذف</button>
                            @endif
                        </div>
                        <div class="comment-body">{{ nl2br(e($comment->body)) }}</div>
                    </div>
                </div>
            @empty
                <div class="empty">هنوز گزارشی ثبت نشده است.</div>
            @endforelse
        </div>
        <form class="comment-form" data-comment-add="{{ $task->id }}">
            <textarea name="body" class="textarea" rows="2" placeholder="گزارش یا توضیح جدید…" maxlength="3000" required></textarea>
            <div class="comment-form-row">
                <select name="notify[]" class="select select-sm" multiple title="منشن: خبر کردن افراد">
                    @foreach ($projectMembers as $pm)
                        @unless ($pm->id === auth()->id())
                            <option value="{{ $pm->id }}">{{ $pm->name }}</option>
                        @endunless
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary btn-sm">ثبت گزارش</button>
            </div>
            <div class="hint">با انتخاب افراد از فهرست، اعلان منشن برایشان ارسال می‌شود (Ctrl+چندتایی).</div>
        </form>
    </div>

    {{-- پیوست‌ها --}}
    <div class="drawer-section">
        <h3 class="drawer-cap">پیوست‌ها</h3>
        <div class="attachment-list">
            @forelse ($task->attachments as $att)
                <div class="attachment-row">
                    <a class="attachment-name" href="{{ route('attachments.download', $att) }}">
                        📎 {{ $att->original_name }} <span class="text-muted">({{ $att->humanSize() }})</span>
                    </a>
                    @if ($att->user_id === auth()->id())
                        <form method="POST" action="{{ route('tasks.attachments.delete', $att) }}">
                            @csrf
                            @method('DELETE')
                            <button class="icon-btn icon-btn-xs" aria-label="حذف">✕</button>
                        </form>
                    @endif
                </div>
            @empty
                <div class="empty">پیوستی ندارد.</div>
            @endforelse
        </div>
        <form method="POST" action="{{ route('tasks.attachments.upload', $task) }}" enctype="multipart/form-data" class="attachment-form">
            @csrf
            <input type="file" name="file" accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.doc,.docx,.xlsx,.xls,.zip,.txt,.mp3,.m4a,.ogg,.webm" required>
            <button type="submit" class="btn btn-ghost btn-sm">آپلود (حداکثر ۱۰MB)</button>
        </form>
    </div>

    {{-- وابستگی‌ها (فقط مدیر پروژه) --}}
    @if ($canManageProject)
        <div class="drawer-section">
            <h3 class="drawer-cap">وابستگی‌های گانت</h3>
            @if ($task->dependsOn->isNotEmpty())
                <div class="checklist">
                    @foreach ($task->dependsOn as $dep)
                        <div class="checklist-row">
                            <span>⬅ {{ $dep->title }} <span class="text-muted">({{ $statusLabels[$dep->status] }})</span></span>
                            <form method="POST" action="{{ route('tasks.dependencies.remove', $task) }}">
                                @csrf
                                @method('DELETE')
                                <input type="hidden" name="depends_on" value="{{ $dep->id }}">
                                <button class="icon-btn icon-btn-xs" aria-label="حذف وابستگی">✕</button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty">به هیچ وظیفه‌ای وابسته نیست.</div>
            @endif
            <form method="POST" action="{{ route('tasks.dependencies.add', $task) }}" class="mt-2">
                @csrf
                <div class="comment-form-row">
                    <select name="depends_on" class="select select-sm" required>
                        <option value="">به این وظیفه وابسته است به…</option>
                        @foreach ($task->project->tasks()->where('tasks.id', '!=', $task->id)->get() as $other)
                            <option value="{{ $other->id }}">{{ $other->title }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-ghost btn-sm">افزودن</button>
                </div>
            </form>
        </div>
    @endif

    {{-- سابقهٔ تغییرات --}}
    <div class="drawer-section">
        <h3 class="drawer-cap">سابقهٔ تغییرات</h3>
        <div class="activity-list">
            @forelse ($task->activityLogs->take(10) as $log)
                <div class="activity-row">
                    <span class="text-muted">{{ jdate($log->created_at, 'm/d H:i') }}</span>
                    {{ $log->user->name }} — {{ $log->description }}
                </div>
            @empty
                <div class="empty">سابقه‌ای نیست.</div>
            @endforelse
        </div>
    </div>

    {{-- ویرایش کامل — هر عضو پروژه (مطابق TaskPolicy::update) --}}
    <details class="edit-details">
        <summary>ویرایش وظیفه</summary>
            <form method="POST" action="{{ route('tasks.update', $task) }}">
                @csrf
                @method('PUT')
                @include('tasks.partials.form')
                <div class="btn-row mt-2">
                    <button type="submit" class="btn btn-primary">ذخیره</button>
                </div>
            </form>
    </details>

    @if ($canDelete)
        <form method="POST" action="{{ route('tasks.destroy', $task) }}" class="mt-3"
              onsubmit="return confirm('حذف وظیفه؟')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm">حذف وظیفه</button>
        </form>
    @endif

</div>
