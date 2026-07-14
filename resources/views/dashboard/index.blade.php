@extends('layouts.dashboard')

@section('title', 'Dashboard')

@section('content')

<section class="welcome">

    <span class="welcome-badge">
        👋 Halo, {{ explode(' ', Auth::user()->name)[0] }}
    </span>

    <h1>
        Selamat Datang Kembali
    </h1>

    <p>
        Kelola pinjaman, pembayaran, dan riwayat transaksi Anda dengan mudah melalui Dashboard DANARA.
    </p>

</section>
@include('dashboard.partials.loan-card')

@include('dashboard.partials.quick-menu')

@include('dashboard.partials.status-card')

@include('dashboard.partials.chart')

@include('dashboard.partials.history')

@endsection