@extends('layouts.collector')

@section('title', 'Profil Collector')

@section('content')

<h2>Profil Collector</h2>

<div class="loan-card">

    <h3>{{ auth()->user()->name }}</h3>

    <p>Email</p>
    <strong>{{ auth()->user()->email }}</strong>

    <br><br>

    <p>Role</p>
    <strong>{{ ucfirst(auth()->user()->role) }}</strong>

    <br><br>

    <button class="submit-loan">
        Edit Profil
    </button>

</div>

@endsection