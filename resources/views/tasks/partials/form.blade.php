{{-- فرم مشترک ساخت/ویرایش وظیفه — به $task و $project نیاز دارد --}}
@php
    $editTask = $task ?? null;
    $selectedAssignees = $editTask?->assignees->pluck('id')->all() ?? [];
    $selectedLabels = $editTask?->labels->pluck('id')->all() ?? [];
    $statusLabels = ['todo' => 'انجام‌نشده', 'doing' => 'در حال انجام', 'done' => 'انجام‌شده'];
    $priorityLabels = ['low' => 'کم', 'medium' => 'متوسط', 'high' => 'زیاد'];
    $recurringLabels = ['none' => 'بدون تکرار', 'daily' => 'روزانه', 'weekly' => 'هفتگی', 'monthly' => 'ماهانه'];
@endphp

<div class="field">
    <label class="label">عنوان وظیفه</label>
    <input type="text" name="title" class="input" value="{{ $editTask->title ?? old('title') }}" required maxlength="200">
</div>

<div class="field">
    <label class="label">توضیحات</label>
    <textarea name="description" class="textarea" rows="3" maxlength="5000">{{ $editTask->description ?? old('description') }}</textarea>
</div>

<div class="field-row">
    <div class="field">
        <label class="label">وضعیت</label>
        <select name="status" class="select">
            @foreach ($statusLabels as $key => $label)
                <option value="{{ $key }}" @selected(($editTask->status ?? 'todo') === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="field">
        <label class="label">وزن (اولویت)</label>
        <select name="priority" class="select">
            @foreach ($priorityLabels as $key => $label)
                <option value="{{ $key }}" @selected(($editTask->priority ?? 'medium') === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
</div>

<div class="field-row">
    <div class="field">
        <label class="label">تاریخ شروع (شمسی)</label>
        <input type="text" name="start_date_j" class="input ltr-input" placeholder="1405/08/25" dir="ltr"
               value="{{ $editTask?->start_date ? jdate($editTask->start_date) : old('start_date_j') }}">
    </div>
    <div class="field">
        <label class="label">مهلت انجام (شمسی)</label>
        <input type="text" name="due_date_j" class="input ltr-input" placeholder="1405/09/02" dir="ltr"
               value="{{ $editTask?->due_date ? jdate($editTask->due_date) : old('due_date_j') }}">
    </div>
</div>

<div class="field">
    <label class="label">تکرارشونده</label>
    <select name="recurring" class="select">
        @foreach ($recurringLabels as $key => $label)
            <option value="{{ $key }}" @selected(($editTask->recurring ?? 'none') === $key)>{{ $label }}</option>
        @endforeach
    </select>
    <div class="hint">وظیفهٔ تکرارشونده بعد از انجام، خودکار نسخهٔ بعدی می‌سازد.</div>
</div>

<div class="field">
    <label class="label">انجام‌دهنده‌ها (می‌توانید چند نفر انتخاب کنید)</label>
    <div class="checkbox-grid">
        @foreach ($projectMembers ?? [] as $pm)
            <label class="checkbox-row">
                <input type="checkbox" name="assignees[]" value="{{ $pm->id }}" @checked(in_array($pm->id, $selectedAssignees))>
                <span class="avatar avatar-xs" style="background: {{ $pm->avatar_color }}">{{ $pm->initials() }}</span>
                {{ $pm->name }}
            </label>
        @endforeach
    </div>
    <div class="hint">اگر هیچ‌کس انتخاب نشود، وظیفه «بدون انجام‌دهنده» می‌ماند.</div>
</div>

@if (($labels ?? collect())->isNotEmpty())
    <div class="field">
        <label class="label">برچسب‌ها</label>
        <div class="checkbox-grid">
            @foreach ($labels as $label)
                <label class="checkbox-row">
                    <input type="checkbox" name="labels[]" value="{{ $label->id }}" @checked(in_array($label->id, $selectedLabels))>
                    <span class="badge" style="background: {{ $label->color }}1a; color: {{ $label->color }}">{{ $label->name }}</span>
                </label>
            @endforeach
        </div>
    </div>
@endif

@if (($customers ?? collect())->isNotEmpty())
    <div class="field">
        <label class="label">مشتری مرتبط (اختیاری)</label>
        <select name="customer_id" class="select">
            <option value="">—</option>
            @foreach ($customers as $customer)
                <option value="{{ $customer->id }}" @selected(($editTask->customer_id ?? null) === $customer->id)>{{ $customer->name }}</option>
            @endforeach
        </select>
    </div>
@endif

@if (! $editTask)
    <div class="field">
        <label class="label">چک‌لیست اولیه (هر ردیف یک خط)</label>
        <textarea name="checklist[]" class="textarea" rows="2" placeholder="خط اول&#10;خط دوم"></textarea>
    </div>
@endif
