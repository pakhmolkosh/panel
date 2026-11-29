@extends('layouts.app')
@section('title', 'مانیتورینگ')

@push('head')
    <script src="{{ asset('assets/js/chart.umd.min.js') }}" defer></script>
@endpush

@section('content')
<div class="page-head">
    <h1 class="page-title">مانیتورینگ</h1>
    <p class="page-sub">نمای مدیریتی از وضعیت کل میزکار</p>
</div>

<nav class="tabs">
    <a href="{{ route('monitoring.index', 'projects') }}" class="tab {{ $tab === 'projects' ? 'active' : '' }}">پروژه‌ها</a>
    <a href="{{ route('monitoring.index', 'tasks') }}" class="tab {{ $tab === 'tasks' ? 'active' : '' }}">وظایف</a>
    <a href="{{ route('monitoring.index', 'customers') }}" class="tab {{ $tab === 'customers' ? 'active' : '' }}">مشتریان</a>
    <a href="{{ route('monitoring.index', 'meetings') }}" class="tab {{ $tab === 'meetings' ? 'active' : '' }}">صورتجلسات</a>
    <a href="{{ route('monitoring.index', 'members') }}" class="tab {{ $tab === 'members' ? 'active' : '' }}">اعضای تیم</a>
</nav>

{{-- ================= پروژه‌ها ================= --}}
@if ($tab === 'projects')
    <div class="chart-grid">
        <div class="card"><div class="card-body"><canvas id="projChart" height="220"></canvas></div></div>
        <div class="card">
            <div class="card-header"><h2 class="card-title">جزئیات پروژه‌ها</h2></div>
            <div class="card-body task-table">
                @foreach ($projects as $p)
                    <div class="task-table-row">
                        <div class="task-table-main">
                            <div class="task-row-title">{{ $p->name }}</div>
                            <div class="task-table-meta">
                                {{ fa_num($p->done_tasks_count) }}/{{ fa_num($p->tasks_count) }} انجام‌شده
                                @if ($p->late_tasks_count) · <span class="text-danger">{{ fa_num($p->late_tasks_count) }} تأخیردار</span> @endif
                            </div>
                        </div>
                        <span class="badge badge-soft">{{ fa_num($p->tasks_count ? round($p->done_tasks_count * 100 / $p->tasks_count) : 0) }}٪</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <script id="projChart" data-chart type="application/json">{!! json_script(['labels' => $chart['labels'], 'done' => $chart['done'], 'open' => $chart['open']]) !!}</script>

{{-- ================= وظایف ================= --}}
@elseif ($tab === 'tasks')
    <div class="stat-row mb-3">
        <div class="stat-box"><div class="stat-num">{{ fa_num($stats['total']) }}</div><div class="stat-cap">کل وظایف</div></div>
        <div class="stat-box"><div class="stat-num" style="color:#16a34a">{{ fa_num($stats['done']) }}</div><div class="stat-cap">انجام‌شده</div></div>
        <div class="stat-box"><div class="stat-num" style="color:#2563eb">{{ fa_num($stats['doing']) }}</div><div class="stat-cap">در حال انجام</div></div>
        <div class="stat-box"><div class="stat-num" style="color:#d97706">{{ fa_num($stats['todo']) }}</div><div class="stat-cap">انجام‌نشده</div></div>
        <div class="stat-box"><div class="stat-num" style="color:#dc2626">{{ fa_num($stats['late']) }}</div><div class="stat-cap">تأخیردار</div></div>
    </div>
    <div class="chart-grid">
        <div class="card"><div class="card-body"><canvas id="taskChart" height="220"></canvas></div></div>
        <div class="card"><div class="card-body"><canvas id="labelChart" height="220"></canvas></div></div>
    </div>
    <script id="taskChart" data-chart type="application/json">{!! json_script(['status' => $chart['status']]) !!}</script>
    <script id="labelChart" data-chart type="application/json">{!! json_script(['labels' => $chart['labelNames'], 'counts' => $chart['labelCounts'], 'colors' => $chart['labelColors']]) !!}</script>

{{-- ================= مشتریان ================= --}}
@elseif ($tab === 'customers')
    <div class="stat-row mb-3">
        <div class="stat-box"><div class="stat-num" style="color:#dc2626">{{ format_amount($unpaidTotal) }}</div><div class="stat-cap">تومان معوق</div></div>
    </div>
    <div class="chart-grid">
        <div class="card"><div class="card-body"><canvas id="groupChart" height="220"></canvas></div></div>
        <div class="card"><div class="card-body"><canvas id="oppChart" height="220"></canvas></div></div>
    </div>
    <script id="groupChart" data-chart type="application/json">{!! json_script(['labels' => $chart['groupNames'], 'counts' => $chart['groupCounts']]) !!}</script>
    <script id="oppChart" data-chart type="application/json">{!! json_script(['stages' => $stageCounts]) !!}</script>

{{-- ================= صورتجلسات ================= --}}
@elseif ($tab === 'meetings')
    <div class="stat-row mb-3">
        <div class="stat-box"><div class="stat-num" style="color:#2563eb">{{ fa_num($plannedCount) }}</div><div class="stat-cap">برنامه‌ریزی‌شده</div></div>
        <div class="stat-box"><div class="stat-num" style="color:#16a34a">{{ fa_num($heldCount) }}</div><div class="stat-cap">برگزارشده</div></div>
    </div>
    <div class="card">
        <div class="card-header"><h2 class="card-title">آخرین جلسات و وضعیت امضا</h2></div>
        <div class="card-body task-table">
            @foreach ($meetings as $m)
                <div class="task-table-row">
                    <div class="task-table-main">
                        <div class="task-row-title">{{ $m->title }}</div>
                        <div class="task-table-meta">{{ jdate($m->meeting_date, 'j F') }} @if($m->project) · {{ $m->project->name }} @endif</div>
                    </div>
                    <span class="badge {{ $m->signed_count === $m->attendees_count && $m->attendees_count > 0 ? 'badge-success' : 'badge-soft' }}">
                        {{ fa_num($m->signed_count) }}/{{ fa_num($m->attendees_count) }} امضا
                    </span>
                </div>
            @endforeach
        </div>
    </div>

{{-- ================= اعضای تیم ================= --}}
@elseif ($tab === 'members')
    <div class="chart-grid">
        <div class="card"><div class="card-body"><canvas id="memberChart" height="220"></canvas></div></div>
        <div class="card">
            <div class="card-header"><h2 class="card-title">عملکرد اعضا</h2></div>
            <div class="card-body task-table">
                @foreach ($members as $member)
                    <div class="task-table-row">
                        <div class="task-table-main">
                            <div class="task-row-title">{{ $member->name }}</div>
                            <div class="task-table-meta">
                                {{ fa_num($member->open_count) }} کار باز
                                @if ($member->late_count) · <span class="text-danger">{{ fa_num($member->late_count) }} تأخیردار</span> @endif
                            </div>
                        </div>
                        <span class="badge badge-soft">{{ fa_num($member->done_count) }} انجام‌شده</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <script id="memberChart" data-chart type="application/json">{!! json_script(['labels' => $chart['names'], 'open' => $chart['open'], 'done' => $chart['done']]) !!}</script>
@endif
@endsection

@push('scripts')
<script src="{{ asset('assets/js/monitoring.js') }}?v=2"></script>
@endpush
