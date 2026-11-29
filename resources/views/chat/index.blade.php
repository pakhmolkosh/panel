@extends('layouts.app')
@section('title', 'گفتگو')

@section('content')
<div class="page-head">
    <h1 class="page-title">گفتگو</h1>
    <div class="btn-row">
        <button type="button" class="btn btn-primary" data-modal-open="groupModal">+ گروه جدید</button>
    </div>
</div>

<div class="chat-list-card card">
    <div class="task-table">
        @forelse ($conversations as $conversation)
            <a href="{{ route('chat.show', $conversation) }}" class="chat-list-row {{ $conversation->unread ? 'chat-unread' : '' }}">
                @if ($conversation->type === 'private')
                    <span class="avatar" style="background: {{ $conversation->display_color }}">{{ mb_substr($conversation->display_name, 0, 1) }}</span>
                    <span class="chat-list-icon" title="گفتگوی شخصی">👤</span>
                @else
                    <span class="avatar avatar-group">#</span>
                @endif
                <div class="task-row-main">
                    <div class="task-row-title">
                        {{ $conversation->display_name }}
                        @if ($conversation->project_id) <span class="badge badge-soft">پروژه</span> @endif
                    </div>
                    <div class="task-row-sub">
                        {{ $conversation->latestMessage?->user?->name ? $conversation->latestMessage->user->name.': ' : '' }}
                        {{ $conversation->latestMessage?->body ?? ($conversation->latestMessage?->type === 'file' ? '📎 فایل' : ($conversation->latestMessage?->type === 'poll' ? '📊 نظرسنجی' : 'بدون پیام')) }}
                    </div>
                </div>
                @if ($conversation->unread)
                    <span class="unread-badge">{{ fa_num($conversation->unread) }}</span>
                @endif
            </a>
        @empty
            <div class="empty p-4">
                هنوز گفتگویی ندارید. از دکمهٔ «گروه جدید» شروع کنید یا از داشبورد با همکارها چت کنید.
            </div>
        @endforelse
    </div>
</div>

<div class="field mt-3">
    <label class="label">شروع گفتگوی شخصی با همکار</label>
    <div class="checkbox-grid">
        @foreach ($members as $member)
            <form method="POST" action="{{ route('chat.private', $member) }}">
                @csrf
                <button type="submit" class="member-pick">
                    <span class="avatar avatar-xs" style="background: {{ $member->avatar_color }}">{{ $member->initials() }}</span>
                    {{ $member->name }}
                </button>
            </form>
        @endforeach
    </div>
</div>

{{-- مودال گروه جدید --}}
<div class="modal-backdrop" id="groupModal" hidden>
    <div class="modal" role="dialog" aria-modal="true" aria-label="گروه جدید">
        <div class="modal-head">
            <h3>گروه گفتگوی جدید</h3>
            <button type="button" class="icon-btn" data-modal-close aria-label="بستن">✕</button>
        </div>
        <form method="POST" action="{{ route('chat.groups.store') }}">
            @csrf
            <div class="field">
                <label class="label">نام گروه</label>
                <input type="text" name="name" class="input" required maxlength="120">
            </div>
            <div class="field">
                <label class="label">اعضا (حداقل یک نفر)</label>
                <div class="checkbox-grid">
                    @foreach ($members as $member)
                        <label class="checkbox-row">
                            <input type="checkbox" name="participants[]" value="{{ $member->id }}">
                            <span class="avatar avatar-xs" style="background: {{ $member->avatar_color }}">{{ $member->initials() }}</span>
                            {{ $member->name }}
                        </label>
                    @endforeach
                </div>
            </div>
            <div class="modal-foot">
                <button type="button" class="btn btn-ghost" data-modal-close>انصراف</button>
                <button type="submit" class="btn btn-primary">ساخت گروه</button>
            </div>
        </form>
    </div>
</div>
@endsection
