@extends('layouts.app')
@section('title', 'یادداشت‌ها')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">یادداشت‌های شخصی</h1>
        <p class="page-sub">فقط خودتان به یادداشت‌هایتان دسترسی دارید.</p>
    </div>
    <div class="btn-row">
        <a href="{{ route('notes.index', ['archived' => '1']) }}" class="btn btn-ghost {{ $showArchived ? '' : '' }}">آرشیو</a>
        <a href="{{ route('notes.index') }}" class="btn btn-ghost {{ ! $showArchived ? '' : '' }}">فعال</a>
        <button type="button" class="btn btn-primary" data-modal-open="noteModal">+ یادداشت</button>
    </div>
</div>

@if ($notes->isEmpty())
    <div class="card"><div class="card-body empty">
        {{ $showArchived ? 'آرشیو خالی است.' : 'هنوز یادداشتی ندارید.' }}
    </div></div>
@endif

<div class="notes-grid">
    @foreach ($notes as $note)
        <div class="note-card card">
            <div class="card-header">
                <h3 class="card-title">{{ $note->title ?: 'بدون عنوان' }}</h3>
                <span class="text-muted">{{ jdate($note->updated_at, 'Y/m/d') }}</span>
            </div>
            <div class="card-body">
                <p class="pre-wrap">{{ $note->body }}</p>
            </div>
            <div class="note-foot">
                <button type="button" class="btn btn-ghost btn-sm" data-modal-open="noteEdit-{{ $note->id }}">ویرایش</button>
                <form method="POST" action="{{ route('notes.archive', $note) }}">
                    @csrf
                    <button class="btn btn-ghost btn-sm">{{ $note->is_archived ? 'بازگردانی' : 'آرشیو' }}</button>
                </form>
                <form method="POST" action="{{ route('notes.destroy', $note) }}" onsubmit="return confirm('حذف یادداشت؟')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">حذف</button>
                </form>
            </div>

            {{-- مودال ویرایش --}}
            <div class="modal-backdrop" id="noteEdit-{{ $note->id }}" hidden>
                <div class="modal" role="dialog" aria-modal="true" aria-label="ویرایش یادداشت">
                    <div class="modal-head">
                        <h3>ویرایش یادداشت</h3>
                        <button type="button" class="icon-btn" data-modal-close aria-label="بستن">✕</button>
                    </div>
                    <form method="POST" action="{{ route('notes.update', $note) }}">
                        @csrf
                        @method('PUT')
                        <div class="field">
                            <label class="label">عنوان</label>
                            <input type="text" name="title" class="input" value="{{ $note->title }}" maxlength="150">
                        </div>
                        <div class="field">
                            <label class="label">متن</label>
                            <textarea name="body" class="textarea" rows="6" required>{{ $note->body }}</textarea>
                        </div>
                        <div class="modal-foot">
                            <button type="button" class="btn btn-ghost" data-modal-close>انصراف</button>
                            <button type="submit" class="btn btn-primary">ذخیره</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
</div>

{{-- مودال یادداشت جدید --}}
<div class="modal-backdrop" id="noteModal" hidden>
    <div class="modal" role="dialog" aria-modal="true" aria-label="یادداشت جدید">
        <div class="modal-head">
            <h3>یادداشت جدید</h3>
            <button type="button" class="icon-btn" data-modal-close aria-label="بستن">✕</button>
        </div>
        <form method="POST" action="{{ route('notes.store') }}">
            @csrf
            <div class="field">
                <label class="label">عنوان (اختیاری)</label>
                <input type="text" name="title" class="input" maxlength="150">
            </div>
            <div class="field">
                <label class="label">متن</label>
                <textarea name="body" class="textarea" rows="6" required></textarea>
            </div>
            <div class="modal-foot">
                <button type="button" class="btn btn-ghost" data-modal-close>انصراف</button>
                <button type="submit" class="btn btn-primary">ثبت</button>
            </div>
        </form>
    </div>
</div>
@endsection
