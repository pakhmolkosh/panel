{{-- فرم مشترک ساخت/ویرایش پروژه — فیلدها از $project اگر موجود باشد --}}
@php
    $formProject = $formProject ?? null;
    $formMembers = $formProject?->members->pluck('users.id')->all() ?? [];
    $workspaceMembers = $workspaceMembers ?? ($members ?? collect());
@endphp

<div class="field">
    <label class="label">نام پروژه</label>
    <input type="text" name="name" class="input" value="{{ $formProject->name ?? old('name') }}" required maxlength="120">
</div>

<div class="field">
    <label class="label">توضیحات</label>
    <textarea name="description" class="textarea" rows="3" maxlength="5000">{{ $formProject->description ?? old('description') }}</textarea>
</div>

<div class="field-row">
    <div class="field">
        <label class="label">رنگ پروژه</label>
        <input type="color" name="color" class="color-input" value="{{ $formProject->color ?? '#2563eb' }}">
    </div>
    <div class="field">
        <label class="label">مهلت کل پروژه (شمسی)</label>
        <input type="text" name="deadline_j" class="input ltr-input" placeholder="۱۴۰۵/۰۹/۰۱"
               value="{{ $formProject?->deadline ? jdate($formProject->deadline) : old('deadline_j') }}" dir="ltr">
        <div class="hint">مثال: 1405/09/01</div>
    </div>
</div>

<div class="field">
    <label class="label">اعضای پروژه</label>
    <div class="checkbox-grid">
        @foreach ($workspaceMembers as $wm)
            @php $in = in_array($wm->id, $formMembers); @endphp
            @unless ($formProject && $wm->id === $formProject->created_by)
                <label class="checkbox-row">
                    <input type="checkbox" name="members[]" value="{{ $wm->id }}" {{ $in ? 'checked' : '' }}>
                    <span class="avatar avatar-xs" style="background: {{ $wm->avatar_color }}">{{ $wm->initials() }}</span>
                    {{ $wm->name }}
                </label>
            @endunless
        @endforeach
    </div>
    @if ($formProject)
        <div class="hint">سازندهٔ پروژه همیشه عضو و مدیر پروژه است.</div>
    @endif
</div>
