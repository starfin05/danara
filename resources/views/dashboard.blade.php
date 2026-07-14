@extends('layouts.dashboard')

@section('title','Dashboard')

@section('content')

<h1>Selamat Datang di DANARA 👋</h1>

<p>
Halo, {{ Auth::user()->name }}
</p>

@endsection