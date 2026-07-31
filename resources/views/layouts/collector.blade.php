<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>@yield('title') | DANARA</title>

 @vite([
    'resources/css/dashboard.css',
    'resources/css/loan.css',
    'resources/css/collector.css',
    'resources/js/app.js'
])

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<div class="dashboard-layout">

    @include('layouts.collector.sidebar')

    <main class="dashboard-content">

        @include('layouts.collector.header')

        @yield('content')

    </main>

</div>

</body>

</html>