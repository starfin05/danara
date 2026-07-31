@extends('layouts.admin')

@section('title','Detail Nasabah')

@section('content')

<div class="page-title">

    <h1>Detail Nasabah</h1>

    <p>Informasi lengkap nasabah dan riwayat pinjamannya.</p>

</div>

@include('admin.partials.user-profile')

@include('admin.partials.active-loan')

@include('admin.partials.loan-history')

@endsection