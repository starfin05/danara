@extends('layouts.collector')

@section('title','Penagihan Hari Ini')

@section('content')

<h2>Penagihan Hari Ini</h2>

@if($installments->isEmpty())

    <div class="collection-item">
        Tidak ada nasabah yang harus ditagih hari ini.
    </div>

@else

    @foreach($installments as $item)

        <div class="collection-item">

            <h3>{{ $item->loan->user->name }}</h3>

            <p>Jatuh Tempo</p>
            <strong>{{ $item->due_date }}</strong>

            <br><br>

            <p>Nominal</p>
            <strong>Rp {{ number_format($item->amount,0,',','.') }}</strong>

        </div>

    @endforeach

@endif

@endsection