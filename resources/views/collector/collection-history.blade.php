@extends('layouts.collector')

@section('title','Riwayat Penagihan')

@section('content')

<h2>Riwayat Penagihan</h2>

@if($installments->isEmpty())

    <div class="collection-item">
        Belum ada riwayat penagihan.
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

            <br><br>

            <p>Status Penagihan</p>
            <strong>{{ ucfirst($item->collection_status) }}</strong>

        </div>

    @endforeach

@endif

@endsection