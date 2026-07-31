@extends('layouts.dashboard')

@section('title','Dashboard')

@section('content')

@include('dashboard.partials.greeting')

@if(!$hasLoan)

    @include('dashboard.partials.loan-card')

@else

    @include('dashboard.partials.active-loan')

@endif

@include('dashboard.partials.quick-menu')

@include('dashboard.partials.status-card')

@include('dashboard.partials.chart')

@endsection