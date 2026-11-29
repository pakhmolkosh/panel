{{-- کارت وظیفه در بورد کانبان (و قابل استفاده در لیست) --}}
<div class="task-card" data-task-id="{{ $t->id }}" draggable="false">
    <button type="button" class="task-card-body" data-task-detail="{{ $t->id }}">
        <div class="task-card-title {{ $t->status === 'done' ? 'line-through' : '' }}">{{ $t->title }}</div>

        @if ($t->labels->count())
            <div class="task-card-labels">
                @foreach ($t->labels->take(3) as $label)
                    <span class="badge" style="background: {{ $label->color }}1a; color: {{ $label->color }}">{{ $label->name }}</span>
                @endforeach
            </div>
        @endif

        @if ($t->checklistItems->count())
            @php $doneCount = $t->checklistItems->where('is_done', true)->count(); @endphp
            <div class="checklist-progress">
                <div class="progress-bar progress-thin">
                    <div class="progress-fill" style="width: {{ $t->checklistItems->count() ? round($doneCount * 100 / $t->checklistItems->count()) : 0 }}%"></div>
                </div>
                <span class="checklist-count">{{ fa_num($doneCount) }}/{{ fa_num($t->checklistItems->count()) }}</span>
            </div>
        @endif

        <div class="task-card-foot">
            @if ($t->due_date)
                <span class="badge {{ $t->isLate() ? 'badge-danger' : 'badge-soft' }}">{{ jdate($t->due_date, 'j F') }}</span>
            @endif
            @if ($t->priority === 'high')
                <span class="badge badge-danger">!</span>
            @endif
            @if ($t->recurring !== 'none')
                <span class="badge badge-soft">↻</span>
            @endif
            <div class="avatar-stack">
                @foreach ($t->assignees->take(3) as $a)
                    @include('components.avatar', ['user' => $a, 'size' => 'avatar-xs'])
                @endforeach
            </div>
        </div>
    </button>
</div>
