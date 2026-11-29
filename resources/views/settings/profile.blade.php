@extends('layouts.app')
@section('title', 'پروفایل من')

@section('content')
<div class="page-head">
    <h1 class="page-title">پروفایل من</h1>
    <p class="page-sub">{{ auth()->user()->mobile }} · {{ auth()->user()->workspace->name }}</p>
</div>

<div class="grid-dashboard">
    <section class="card">
        <div class="card-header"><h2 class="card-title">اطلاعات شخصی</h2></div>
        <div class="card-body">
            <form method="POST" action="{{ route('settings.profile.update') }}">
                @csrf
                @method('PUT')
                <div class="field">
                    <label class="label">نام</label>
                    <input type="text" name="name" class="input" value="{{ $user->name }}" required maxlength="100">
                </div>
                <div class="field-row">
                    <div class="field">
                        <label class="label">سِمت شغلی</label>
                        <input type="text" name="job_title" class="input" value="{{ $user->job_title }}" maxlength="100">
                    </div>
                    <div class="field">
                        <label class="label">تاریخ تولد (شمسی)</label>
                        <input type="text" name="birth_date_j" class="input ltr-input" placeholder="1370/03/15" dir="ltr"
                               value="{{ $user->birth_date ? jdate($user->birth_date) : '' }}">
                        <div class="hint">تولد شما در داشبورد تیم جشن گرفته می‌شود 🎉</div>
                    </div>
                </div>
                <div class="field">
                    <label class="label">رنگ آواتار</label>
                    <div class="color-row">
                        @foreach (\App\Models\User::AVATAR_COLORS as $color)
                            <label class="color-swatch">
                                <input type="radio" name="avatar_color" value="{{ $color }}" @checked($user->avatar_color === $color)>
                                <span style="background: {{ $color }}"></span>
                            </label>
                        @endforeach
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">ذخیره</button>
            </form>
        </div>
    </section>

    <section class="card">
        <div class="card-header"><h2 class="card-title">تغییر کلمه عبور</h2></div>
        <div class="card-body">
            <form method="POST" action="{{ route('settings.profile.password') }}">
                @csrf
                @method('PUT')
                <div class="field">
                    <label class="label">کلمه عبور فعلی</label>
                    <input type="password" name="current_password" class="input" required autocomplete="current-password">
                </div>
                <div class="field-row">
                    <div class="field">
                        <label class="label">کلمه عبور جدید</label>
                        <input type="password" name="password" class="input" required minlength="8" autocomplete="new-password">
                    </div>
                    <div class="field">
                        <label class="label">تکرار جدید</label>
                        <input type="password" name="password_confirmation" class="input" required autocomplete="new-password">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">تغییر رمز</button>
            </form>
        </div>
    </section>
</div>
@endsection
