@extends('layouts.guest')
@section('title', 'ثبت‌نام')

@section('content')
<div class="auth-wrap">
    <div class="auth-card">
        <div class="auth-brand">
            <span class="auth-logo">{{ config('app.name') }}</span>
            <p class="auth-sub">میزکار تیم خود را بسازید</p>
        </div>

        <form method="POST" action="{{ route('register.store') }}" class="auth-form" novalidate>
            @csrf

            <div class="field">
                <label class="label" for="name">نام و نام خانوادگی</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" class="input" required autofocus>
                @error('name')<div class="field-error">{{ $message }}</div>@enderror
            </div>

            <div class="field">
                <label class="label" for="mobile">شماره همراه</label>
                <input id="mobile" type="tel" name="mobile" value="{{ old('mobile') }}"
                       class="input ltr-input" inputmode="tel" placeholder="09123456789" required>
                @error('mobile')<div class="field-error">{{ $message }}</div>@enderror
            </div>

            <div class="field">
                <label class="label" for="workspace_name">نام شرکت یا تیم (میزکار)</label>
                <input id="workspace_name" type="text" name="workspace_name" value="{{ old('workspace_name') }}" class="input" required>
                @error('workspace_name')<div class="field-error">{{ $message }}</div>@enderror
            </div>

            <div class="field">
                <label class="label" for="password">کلمه عبور (حداقل ۸ کاراکتر، شامل حرف و عدد)</label>
                <input id="password" type="password" name="password" class="input" autocomplete="new-password" required minlength="8">
                @error('password')<div class="field-error">{{ $message }}</div>@enderror
            </div>

            <button type="submit" class="btn btn-primary btn-block">ایجاد میزکار و ورود</button>
        </form>

        <div class="auth-alt">
            حساب دارید؟ <a href="{{ route('login') }}">ورود</a>
        </div>
    </div>
</div>
@endsection
