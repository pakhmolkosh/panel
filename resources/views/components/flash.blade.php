{{-- پیام‌های فلش + خطاهای اعتبارسنجی --}}
<div class="toast-stack" id="toastStack" aria-live="polite">
    @if (session('success'))
        <div class="toast toast-success" data-autohide="1">{{ session('success') }}</div>
    @endif
    @if (session('reset_password'))
        <div class="toast toast-warning" data-nohide="1">
            رمز جدید برای {{ session('reset_user') }}:
            <strong class="ltr-inline">{{ session('reset_password') }}</strong>
            <button type="button" class="toast-copy" onclick="navigator.clipboard.writeText('{{ session('reset_password') }}')">کپی</button>
        </div>
    @endif
    @if ($errors->any())
        <div class="toast toast-danger" data-autohide="1">
            @foreach ($errors->all() as $error)
                {{ $error }}<br>
            @endforeach
        </div>
    @endif
</div>
