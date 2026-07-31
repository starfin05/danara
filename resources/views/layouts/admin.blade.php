<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard DANARA')</title>

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

   @vite([
    'resources/css/dashboard.css',
    'resources/css/loan.css',
    'resources/css/admin.css',
    'resources/js/app.js'
])
</head>

<body>

<div class="dashboard">
{{-- Sidebar Desktop --}}
@if(auth()->user()->role == 'admin')

    @include('layouts.admin.sidebar')
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

@elseif(auth()->user()->role == 'collector')

    @include('layouts.collector.sidebar')

@else

    @include('dashboard.partials.sidebar')

@endif

    <div class="main">

        {{-- Header --}}
        @if(auth()->user()->role == 'admin')

    @include('layouts.admin.header')

@elseif(auth()->user()->role == 'collector')

    @include('layouts.collector.header')

@else

    @include('dashboard.partials.header')

@endif

        {{-- Isi Dashboard --}}
        <main class="content">
            @yield('content')
        </main>

        {{-- Bottom Navigation --}}
        @if(auth()->user()->role == 'user')

    @include('dashboard.partials.bottom-nav')

@endif

    </div>

</div>
@stack('scripts')
</body>
</html>