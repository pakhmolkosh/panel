@extends('layouts.app')
@section('title', 'مدیریت اعضا')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">اعضای میزکار</h1>
        <p class="page-sub">{{ fa_num($members->count()) }} عضو · کد دعوت: <code class="ltr-inline">{{ auth()->user()->workspace->join_code }}</code></p>
    </div>
    <button type="button" class="btn btn-primary" data-modal-open="memberModal">+ عضو جدید</button>
</div>

<div class="card">
    <div class="task-table">
        @foreach ($members as $member)
            <div class="task-table-row">
                @include('components.avatar', ['user' => $member])
                <div class="task-table-main">
                    <div class="task-row-title">
                        {{ $member->name }}
                        @if ($member->isOwner()) <span class="badge badge-info">مالک</span>
                        @elseif ($member->isAdmin()) <span class="badge badge-soft">مدیر</span>
                        @else <span class="badge badge-soft">عضو</span> @endif
                        @if (! $member->is_active) <span class="badge badge-danger">غیرفعال</span> @endif
                    </div>
                    <div class="task-table-meta">
                        <span class="ltr-inline">{{ $member->mobile }}</span>
                        @if ($member->job_title) · {{ $member->job_title }} @endif
                    </div>
                </div>
                <div class="btn-row">
                    @if (auth()->user()->isOwner() && $member->id !== auth()->id())
                        <form method="POST" action="{{ route('settings.members.role', $member) }}" class="stage-form">
                            @csrf
                            <select name="role" class="select select-sm" onchange="this.form.submit()">
                                <option value="member" @selected($member->role === 'member')>عضو</option>
                                <option value="admin" @selected($member->role === 'admin')>مدیر</option>
                            </select>
                        </form>
                    @endif
                    @if (! $member->isOwner() && $member->id !== auth()->id() && (auth()->user()->isOwner() || ! $member->isAdmin()))
                        <form method="POST" action="{{ route('settings.members.reset', $member) }}"
                              onsubmit="return confirm('رمز این عضو بازنشانی شود؟')">
                            @csrf
                            <button class="btn btn-ghost btn-sm">ریست رمز</button>
                        </form>
                        <form method="POST" action="{{ route('settings.members.toggle', $member) }}">
                            @csrf
                            <button class="btn btn-ghost btn-sm">{{ $member->is_active ? 'غیرفعال' : 'فعال' }}</button>
                        </form>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>

{{-- مودال عضو جدید --}}
<div class="modal-backdrop" id="memberModal" hidden>
    <div class="modal" role="dialog" aria-modal="true" aria-label="عضو جدید">
        <div class="modal-head">
            <h3>افزودن عضو جدید</h3>
            <button type="button" class="icon-btn" data-modal-close aria-label="بستن">✕</button>
        </div>
        <form method="POST" action="{{ route('settings.members.store') }}">
            @csrf
            <div class="field">
                <label class="label">نام</label>
                <input type="text" name="name" class="input" required maxlength="100">
            </div>
            <div class="field">
                <label class="label">شماره همراه</label>
                <input type="tel" name="mobile" class="input ltr-input" placeholder="09123456789" dir="ltr" required>
            </div>
            <div class="field">
                <label class="label">سِمت (اختیاری)</label>
                <input type="text" name="job_title" class="input" maxlength="100">
            </div>
            <div class="field">
                <label class="label">رمز اولیه</label>
                <input type="text" name="password" class="input ltr-input" dir="ltr" required minlength="8" value="">
                <div class="hint">حداقل ۸ کاراکتر — بعداً خودش می‌تواند عوض کند.</div>
            </div>
            <div class="modal-foot">
                <button type="button" class="btn btn-ghost" data-modal-close>انصراف</button>
                <button type="submit" class="btn btn-primary">افزودن عضو</button>
            </div>
        </form>
    </div>
</div>
@endsection
