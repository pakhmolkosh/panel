@extends('layouts.app')
@section('title', 'پرونده مشتریان')

@section('content')
<div class="page-head">
    <div>
        <h1 class="page-title">پرونده مشتریان (CRM)</h1>
        <p class="page-sub">{{ fa_num($customers->count()) }} مشتری</p>
    </div>
    <div class="btn-row">
        <button type="button" class="btn btn-ghost" data-modal-open="groupModal">+ گروه مشتریان</button>
        <button type="button" class="btn btn-primary" data-modal-open="customerModal">+ مشتری جدید</button>
    </div>
</div>

<div class="toolbar">
    <form class="topbar-search" method="GET" action="{{ route('crm.index') }}">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
        <input type="search" name="q" class="search-input" placeholder="جستجوی نام/شرکت/تلفن…" value="{{ request('q') }}">
        @if (request('group'))
            <input type="hidden" name="group" value="{{ request('group') }}">
        @endif
    </form>
    <div class="filter-chips">
        <a href="{{ route('crm.index', array_filter(request()->query(), fn ($v, $k) => $k !== 'group', ARRAY_FILTER_USE_BOTH)) }}"
           class="chip {{ ! request('group') ? 'chip-active' : '' }}">همه</a>
        @foreach ($groups as $group)
            <a href="{{ route('crm.index', array_merge(request()->query(), ['group' => $group->id])) }}"
               class="chip {{ request('group') == $group->id ? 'chip-active' : '' }}">{{ $group->name }}</a>
        @endforeach
    </div>
</div>

<div class="card">
    <div class="task-table">
        @forelse ($customers as $customer)
            <a href="{{ route('crm.show', $customer) }}" class="task-table-row">
                <span class="avatar" style="background: {{ $customer->group?->color ?? '#6b7280' }}22; color: {{ $customer->group?->color ?? '#6b7280' }}">
                    {{ mb_substr($customer->name, 0, 1) }}
                </span>
                <div class="task-table-main">
                    <div class="task-row-title">{{ $customer->name }} @if($customer->company) <span class="text-muted">({{ $customer->company }})</span> @endif</div>
                    <div class="task-table-meta">
                        @if ($customer->phone) <span class="ltr-inline">{{ $customer->phone }}</span> @endif
                        @if ($customer->group) <span class="badge badge-soft">{{ $customer->group->name }}</span> @endif
                        @if ($customer->owner) <span class="text-muted">مسئول: {{ $customer->owner->name }}</span> @endif
                    </div>
                </div>
                @if ($customer->unpaid_count)
                    <span class="badge badge-danger">{{ fa_num($customer->unpaid_count) }} سند معوق</span>
                @endif
            </a>
        @empty
            <div class="empty p-4">مشتری‌ای یافت نشد.</div>
        @endforelse
    </div>
</div>

{{-- مودال مشتری جدید --}}
<div class="modal-backdrop" id="customerModal" hidden>
    <div class="modal modal-lg" role="dialog" aria-modal="true" aria-label="مشتری جدید">
        <div class="modal-head">
            <h3>مشتری جدید</h3>
            <button type="button" class="icon-btn" data-modal-close aria-label="بستن">✕</button>
        </div>
        <form method="POST" action="{{ route('crm.store') }}">
            @csrf
            @include('crm.partials.customer-form')
            <div class="modal-foot">
                <button type="button" class="btn btn-ghost" data-modal-close>انصراف</button>
                <button type="submit" class="btn btn-primary">ثبت مشتری</button>
            </div>
        </form>
    </div>
</div>

{{-- مودال گروه --}}
<div class="modal-backdrop" id="groupModal" hidden>
    <div class="modal" role="dialog" aria-modal="true" aria-label="گروه مشتریان">
        <div class="modal-head">
            <h3>گروه مشتریان جدید</h3>
            <button type="button" class="icon-btn" data-modal-close aria-label="بستن">✕</button>
        </div>
        <form method="POST" action="{{ route('crm.groups.store') }}">
            @csrf
            <div class="field">
                <label class="label">نام گروه</label>
                <input type="text" name="name" class="input" required maxlength="80">
            </div>
            <div class="modal-foot">
                <button type="button" class="btn btn-ghost" data-modal-close>انصراف</button>
                <button type="submit" class="btn btn-primary">ثبت گروه</button>
            </div>
        </form>
    </div>
</div>
@endsection
