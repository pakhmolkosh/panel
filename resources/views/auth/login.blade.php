@extends('layouts.guest')
@section('title', 'ورود به پنل')

@section('content')
<div class="auth-wrap">
    <div class="auth-card">
        <div class="auth-brand">
            <span class="auth-logo">{{ config('app.name') }}</span>
            <p class="auth-sub">مدیریت پروژه، با یک حرکت!</p>
        </div>

        <form method="POST" action="{{ route('login.attempt') }}" class="auth-form" novalidate>
            @csrf

            <div class="field">
                <label class="label" for="mobile">شماره همراه</label>
                <input id="mobile" type="tel" name="mobile" value="{{ old('mobile') }}"
                       class="input ltr-input" inputmode="tel" autocomplete="username"
                       placeholder="09123456789" required autofocus>
                @error('mobile')<div class="field-error">{{ $message }}</div>@enderror
            </div>

            <div class="field">
                <label class="label" for="password">کلمه عبور</label>
                <div class="pass-wrap">
                    <input id="password" type="password" name="password" class="input" autocomplete="current-password" required>
                    <button type="button" class="pass-toggle" id="passToggle" aria-label="نمایش کلمه عبور" aria-pressed="false">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                </div>
                @error('password')<div class="field-error">{{ $message }}</div>@enderror
            </div>

            <label class="checkbox-row">
                <input type="checkbox" name="remember"> مرا به خاطر بسپار
            </label>

            <button type="submit" class="btn btn-primary btn-block">ورود</button>
        </form>

        <div class="auth-alt">
            حساب کاربری ندارید؟ <a href="{{ route('register') }}">ثبت‌نام</a>
        </div>
    </div>

    <div class="auth-demo">
        <strong>حساب‌های دمو</strong> (رمز همه: <code class="ltr-inline">password</code>)
        <span>مالک: <code class="ltr-inline">09120000001</code> · مدیر: <code class="ltr-inline">09120000002</code> · عضو: <code class="ltr-inline">09120000003</code></span>
    </div>
</div>

{{-- نمایش/مخفی کردن کلمه عبور --}}
<script>
    (function () {
        var input = document.getElementById('password');
        var toggle = document.getElementById('passToggle');
        if (!input || !toggle) return;
        toggle.addEventListener('click', function () {
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            toggle.setAttribute('aria-pressed', show ? 'true' : 'false');
            toggle.setAttribute('aria-label', show ? 'مخفی کردن کلمه عبور' : 'نمایش کلمه عبور');
            input.focus();
        });
    })();
</script>
@endsection
