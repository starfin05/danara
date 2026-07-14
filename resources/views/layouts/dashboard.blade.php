<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard DANARA')</title>

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    @vite([
        'resources/css/app.css',
        'resources/css/dashboard.css',
        'resources/js/app.js'
    ])
</head>

<body>

<div class="dashboard">

    {{-- Sidebar Desktop --}}
    @include('dashboard.partials.sidebar')

    <div class="main">

        {{-- Header --}}
        @include('dashboard.partials.header')

        {{-- Isi Dashboard --}}
        <main class="content">
            @yield('content')
        </main>

        {{-- Bottom Navigation --}}
        @include('dashboard.partials.bottom-nav')

    </div>

</div>

</body>
</html>