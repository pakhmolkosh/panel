@extends('layouts.app')
@section('title', $customer->name)

@section('content')
<div class="project-head">
    <a href="{{ route('crm.index') }}" class="icon-btn only-mobile" aria-label="بازگشت">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 19l-7-7 7-7M3 12h18"/></svg>
    </a>
    <span class="avatar" style="background: {{ $customer->group?->color ?? '#6b7280' }}22; color: {{ $customer->group?->color ?? '#6b7280' }}">
        {{ mb_substr($customer->name, 0, 1) }}
    </span>
    <div>
        <h1 class="page-title">{{ $customer->name }}</h1>
        <p class="page-sub">
            @if ($customer->company) {{ $customer->company }} · @endif
            @if ($customer->phone) <span class="ltr-inline">{{ $customer->phone }}</span> @endif
            @if ($customer->owner) · مسئول: {{ $customer->owner->name }} @endif
        </p>
    </div>
</div>

<div class="stat-row mb-3">
    <div class="stat-box">
        <div class="stat-num" style="color:#dc2626">{{ format_amount($unpaidTotal) }}</div>
        <div class="stat-cap">تومان معوق</div>
    </div>
    <div class="stat-box">
        <div class="stat-num" style="color:#16a34a">{{ format_amount($wonAmount) }}</div>
        <div class="stat-cap">تومان فرصت برد</div>
    </div>
    <div class="stat-box">
        <div class="stat-num">{{ fa_num($customer->documents->count()) }}</div>
        <div class="stat-cap">سند مالی</div>
    </div>
    <div class="stat-box">
        <div class="stat-num">{{ fa_num($customer->opportunities->count()) }}</div>
        <div class="stat-cap">فرصت فروش</div>
    </div>
</div>

<div class="grid-dashboard">

    {{-- اطلاعات پرونده --}}
    <section class="card">
        <div class="card-header">
            <h2 class="card-title">اطلاعات پرونده</h2>
            @can('update', $customer)
                <button type="button" class="btn btn-ghost btn-sm" data-modal-open="editModal">ویرایش</button>
            @endcan
        </div>
        <div class="card-body meta-grid">
            <div><span class="meta-cap">ایمیل:</span> <span class="ltr-inline">{{ $customer->email ?: '—' }}</span></div>
            <div><span class="meta-cap">گروه:</span> {{ $customer->group?->name ?: '—' }}</div>
            <div><span class="meta-cap">آدرس:</span> {{ $customer->address ?: '—' }}</div>
            @if ($customer->notes)
                <div class="span-2"><span class="meta-cap">یادداشت:</span><br>{{ nl2br(e($customer->notes)) }}</div>
            @endif
        </div>
    </section>

    {{-- اسناد مالی --}}
    <section class="card">
        <div class="card-header">
            <h2 class="card-title">اسناد مالی</h2>
            @can('create', [\App\Models\FinancialDocument::class, $customer])
                <button type="button" class="btn btn-ghost btn-sm" data-modal-open="docModal">+ سند جدید</button>
            @endcan
        </div>
        <div class="task-table">
            @forelse ($customer->documents as $doc)
                <div class="task-table-row">
                    <div class="task-table-main">
                        <div class="task-row-title">
                            {{ $doc->typeLabel() }} — {{ format_amount($doc->amount) }} تومان
                        </div>
                        <div class="task-table-meta">
                            <span class="badge {{ $doc->status === 'settled' ? 'badge-success' : 'badge-danger' }}">
                                {{ $doc->status === 'settled' ? 'تسویه‌شده' : 'معوق' }}
                            </span>
                            @if ($doc->document_date) {{ jdate($doc->document_date) }} @endif
                        </div>
                    </div>
                    @can('update', $doc)
                        <form method="POST" action="{{ route('crm.documents.toggle', $doc) }}">
                            @csrf
                            <button class="btn btn-ghost btn-sm">تغییر وضعیت</button>
                        </form>
                    @endcan
                </div>
            @empty
                <div class="empty p-3">سندی ثبت نشده است.</div>
            @endforelse
        </div>
    </section>

    {{-- فرصت‌های فروش --}}
    <section class="card">
        <div class="card-header">
            <h2 class="card-title">فرصت‌های فروش</h2>
            @can('create', [\App\Models\SalesOpportunity::class, $customer])
                <button type="button" class="btn btn-ghost btn-sm" data-modal-open="oppModal">+ فرصت جدید</button>
            @endcan
        </div>
        <div class="task-table">
            @forelse ($customer->opportunities as $opp)
                <div class="task-table-row">
                    <div class="task-table-main">
                        <div class="task-row-title">{{ $opp->title }}</div>
                        <div class="task-table-meta">
                            <span class="badge" style="background: {{ $opp->stageColor() }}1a; color: {{ $opp->stageColor() }}">{{ $opp->stageLabel() }}</span>
                            @if ($opp->amount) {{ format_amount($opp->amount) }} تومان @endif
                            @if ($opp->expected_close_date) · تا {{ jdate($opp->expected_close_date, 'j F') }} @endif
                        </div>
                    </div>
                    @can('update', $opp)
                        <form method="POST" action="{{ route('crm.opportunities.stage', $opp) }}" class="stage-form">
                            @csrf
                            <select name="stage" class="select select-sm" onchange="this.form.submit()">
                                @foreach (['new' => 'جدید', 'contacted' => 'تماس', 'negotiating' => 'مذاکره', 'won' => 'برد', 'lost' => 'باخت'] as $key => $label)
                                    <option value="{{ $key }}" @selected($opp->stage === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </form>
                    @endcan
                </div>
            @empty
                <div class="empty p-3">فرصتی ثبت نشده است.</div>
            @endforelse
        </div>
    </section>

    {{-- وظایف مرتبط --}}
    <section class="card">
        <div class="card-header"><h2 class="card-title">وظایف مرتبط با این مشتری</h2></div>
        <div class="card-body task-list">
            @forelse ($relatedTasks as $t)
                <button type="button" class="task-row" data-task-detail="{{ $t->id }}">
                    <span class="status-dot status-{{ $t->status }}"></span>
                    <div class="task-row-main">
                        <div class="task-row-title">{{ $t->title }}</div>
                        <div class="task-row-sub">
                            {{ $t->project->name }} @if($t->due_date) · {{ jdate($t->due_date, 'j F') }} @endif
                        </div>
                    </div>
                </button>
            @empty
                <div class="empty">وظیفه‌ای متصل به این مشتری نیست. در وظیفه‌ها فیلد «مشتری مرتبط» را پر کنید.</div>
            @endforelse
        </div>
    </section>

</div>

{{-- مودال ویرایش مشتری --}}
<div class="modal-backdrop" id="editModal" hidden>
    <div class="modal modal-lg" role="dialog" aria-modal="true" aria-label="ویرایش مشتری">
        <div class="modal-head">
            <h3>ویرایش مشتری</h3>
            <button type="button" class="icon-btn" data-modal-close aria-label="بستن">✕</button>
        </div>
        <form method="POST" action="{{ route('crm.update', $customer) }}">
            @csrf
            @method('PUT')
            @include('crm.partials.customer-form', ['editCustomer' => $customer])
            <div class="modal-foot">
                <button type="button" class="btn btn-ghost" data-modal-close>انصراف</button>
                <button type="submit" class="btn btn-primary">ذخیره</button>
            </div>
        </form>
    </div>
</div>

{{-- مودال سند مالی --}}
<div class="modal-backdrop" id="docModal" hidden>
    <div class="modal" role="dialog" aria-modal="true" aria-label="سند مالی جدید">
        <div class="modal-head">
            <h3>سند مالی جدید</h3>
            <button type="button" class="icon-btn" data-modal-close aria-label="بستن">✕</button>
        </div>
        <form method="POST" action="{{ route('crm.documents.store', $customer) }}">
            @csrf
            <div class="field-row">
                <div class="field">
                    <label class="label">نوع سند</label>
                    <select name="type" class="select">
                        <option value="invoice">فاکتور فروش</option>
                        <option value="payment">پرداخت مشتری</option>
                        <option value="receipt">رسید</option>
                        <option value="other">سند دیگر</option>
                    </select>
                </div>
                <div class="field">
                    <label class="label">مبلغ (تومان)</label>
                    <input type="number" name="amount" class="input" min="1" required>
                </div>
            </div>
            <div class="field-row">
                <div class="field">
                    <label class="label">وضعیت</label>
                    <select name="status" class="select">
                        <option value="unsettled">معوق</option>
                        <option value="settled">تسویه‌شده</option>
                    </select>
                </div>
                <div class="field">
                    <label class="label">تاریخ سند (شمسی)</label>
                    <input type="text" name="document_date_j" class="input ltr-input" placeholder="1405/08/25" dir="ltr">
                </div>
            </div>
            <div class="field">
                <label class="label">توضیحات</label>
                <textarea name="description" class="textarea" rows="2" maxlength="2000"></textarea>
            </div>
            <div class="modal-foot">
                <button type="button" class="btn btn-ghost" data-modal-close>انصراف</button>
                <button type="submit" class="btn btn-primary">ثبت سند</button>
            </div>
        </form>
    </div>
</div>

{{-- مودال فرصت فروش --}}
<div class="modal-backdrop" id="oppModal" hidden>
    <div class="modal" role="dialog" aria-modal="true" aria-label="فرصت فروش جدید">
        <div class="modal-head">
            <h3>فرصت فروش جدید</h3>
            <button type="button" class="icon-btn" data-modal-close aria-label="بستن">✕</button>
        </div>
        <form method="POST" action="{{ route('crm.opportunities.store', $customer) }}">
            @csrf
            <div class="field">
                <label class="label">عنوان فرصت</label>
                <input type="text" name="title" class="input" required maxlength="150">
            </div>
            <div class="field-row">
                <div class="field">
                    <label class="label">مبلغ احتمالی (تومان)</label>
                    <input type="number" name="amount" class="input" min="0">
                </div>
                <div class="field">
                    <label class="label">مرحله</label>
                    <select name="stage" class="select">
                        <option value="new">جدید</option>
                        <option value="contacted">تماس گرفته‌شده</option>
                        <option value="negotiating">در مذاکره</option>
                        <option value="won">برد</option>
                        <option value="lost">باخت</option>
                    </select>
                </div>
            </div>
            <div class="field">
                <label class="label">بستن احتمالی تا (شمسی)</label>
                <input type="text" name="expected_close_date_j" class="input ltr-input" placeholder="1405/09/15" dir="ltr">
            </div>
            <div class="field">
                <label class="label">توضیحات</label>
                <textarea name="description" class="textarea" rows="2" maxlength="2000"></textarea>
            </div>
            <div class="modal-foot">
                <button type="button" class="btn btn-ghost" data-modal-close>انصراف</button>
                <button type="submit" class="btn btn-primary">ثبت فرصت</button>
            </div>
        </form>
    </div>
</div>

@endsection
