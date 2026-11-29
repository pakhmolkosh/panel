{{-- یک پیام چت — به دو صورت صفحهٔ کامل و partial fetch استفاده می‌شود --}}
@php $mine = $message->user_id === auth()->id(); @endphp

<div class="msg {{ $mine ? 'msg-me' : '' }}" data-msg-id="{{ $message->id }}">
    <div class="msg-avatar">
        @if (! $mine)
            @include('components.avatar', ['user' => $message->user, 'size' => 'avatar-xs'])
        @endif
    </div>

    <div class="msg-bubble">
        @if (! $mine)
            <div class="msg-author">{{ $message->user?->name ?? 'کاربر' }}</div>
        @endif

        @if ($message->type === 'file')
            @if ($message->file_mime && str_starts_with($message->file_mime, 'image/'))
                <a href="{{ route('chat.download', $message) }}" target="_blank">
                    <img class="msg-image" src="{{ route('chat.download', $message) }}" alt="{{ $message->file_name }}">
                </a>
            @elseif ($message->file_mime && str_starts_with($message->file_mime, 'audio/'))
                <audio class="msg-audio" controls preload="none" src="{{ route('chat.download', $message) }}"></audio>
            @else
                <a class="msg-file" href="{{ route('chat.download', $message) }}">
                    📎 {{ $message->file_name }} <span class="text-muted">({{ fa_num(max(1, round($message->file_size / 1024))) }} KB)</span>
                </a>
            @endif
            @if ($message->body)
                <div class="msg-text">{{ nl2br(e($message->body)) }}</div>
            @endif
        @elseif ($message->type === 'poll' && $message->poll)
            <div class="msg-poll" data-poll="{{ $message->poll->id }}">
                <div class="msg-poll-q">📊 {{ $message->poll->question }}</div>
                <div class="msg-poll-options">
                    @foreach ($message->poll->options ?? [] as $i => $option)
                        @php
                            $count = $message->poll->votes->where('option_index', $i)->count();
                            $total = max(1, $message->poll->votes->count());
                            $mineVote = $message->poll->votes->firstWhere('user_id', auth()->id());
                        @endphp
                        <button type="button" class="poll-option {{ ($mineVote?->option_index === $i) ? 'poll-mine' : '' }}"
                                data-poll-vote="{{ $i }}">
                            <span class="poll-fill" style="width: {{ round($count * 100 / $total) }}%"></span>
                            <span class="poll-label">{{ $option }} <strong>({{ fa_num($count) }})</strong></span>
                        </button>
                    @endforeach
                </div>
                <div class="msg-poll-meta">{{ fa_num($message->poll->votes->count()) }} رأی · {{ $message->poll->isOpen() ? 'باز' : 'بسته' }}</div>
            </div>
        @else
            <div class="msg-text">{{ nl2br(e($message->body)) }}</div>
        @endif

        <div class="msg-time">{{ jdate($message->created_at, 'H:i') }}</div>
    </div>
</div>
