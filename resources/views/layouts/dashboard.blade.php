<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title','DANARA')</title>

   @vite([
    'resources/css/dashboard.css',
    'resources/css/loan.css',
    'resources/css/payment-upload.css',
    'resources/js/app.js'
])

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

</head>

<body>

<div class="dashboard">

    {{-- Sidebar Nasabah --}}
    @include('dashboard.partials.sidebar')

    <div class="main">

        {{-- Header --}}
        @include('dashboard.partials.header')

        {{-- Content --}}
        <main class="content">

            @yield('content')

        </main>

        {{-- Bottom Navigation --}}
        @include('dashboard.partials.bottom-nav')

    </div>

</div>

</body>
</html>