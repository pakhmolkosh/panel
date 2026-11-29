{{-- آواتار دایره‌ای متنی با رنگ اختصاصی کاربر --}}
<span class="avatar {{ $size ?? '' }}" style="background: {{ $user->avatar_color }};">
    {{ $user->initials() }}
</span>
