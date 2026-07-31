@extends('layouts.collector')

@section('title','Dashboard Collector')

@section('content')

<div class="collector-dashboard">

    {{-- Header --}}
    @include('collector.partials.hero')

    {{-- Statistik --}}
    @include('collector.partials.stats')

    {{-- Penagihan Hari Ini --}}
    @include('collector.partials.today-bills')

    {{-- Pinjaman --}}
    @include('collector.partials.loan-list')

</div>

@endsection