<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'پنل') — {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
    @stack('head')
</head>
<body class="@if(request()->routeIs('chat.show')) page-chat @endif">
<div class="app-shell">

    @include('components.sidebar')

    <div class="main-area">

        @include('components.topbar')

        <main class="content" id="content">
            @yield('content')
        </main>

    </div>

    @include('components.mobile-nav')
    @include('components.flash')

    {{-- کشوی جزئیات وظیفه (فetch با JS) --}}
    <div class="drawer-backdrop" id="taskDrawerBackdrop" hidden></div>
    <aside class="task-drawer" id="taskDrawer" aria-label="جزئیات وظیفه" hidden></aside>

</div>
<script src="{{ asset('assets/js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
