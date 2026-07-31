@extends('layouts.admin')

@section('title', 'Jadwal Penagihan')

@section('content')

<div class="page-header">
    <h2>Jadwal Penagihan</h2>
    <p>Daftar cicilan yang harus ditagih Collector.</p>
</div>

<div class="dashboard-card">

    @if($installments->isEmpty())

        <div style="padding:60px;text-align:center;">

            <i class="fa-solid fa-calendar-check"
               style="font-size:60px;color:#0f7b3b;margin-bottom:20px;"></i>

            <h3>Tidak Ada Jadwal Penagihan</h3>

            <p>Semua cicilan sudah tertangani.</p>

        </div>

    @else

    <table class="table">

        <thead>

            <tr>
                <th>Nasabah</th>
                <th>Collector</th>
                <th>Angsuran</th>
                <th>Jatuh Tempo</th>
                <th>Status</th>
            </tr>

        </thead>

        <tbody>

        @foreach($installments as $item)

            <tr>

                <td>{{ $item->loan->user->name }}</td>

                <td>{{ $item->loan->collector->name }}</td>

                <td>Angsuran {{ $item->installment_number }}</td>

                <td>
                    {{ $item->due_date->format('d M Y') }}
                </td>

                <td>

                    @if($item->collection_status == 'visited')

                        <span class="badge badge-success">
                            Sudah Ditagih
                        </span>

                    @else

                        <span class="badge badge-danger">
                            Belum Ditagih
                        </span>

                    @endif

                </td>

            </tr>

        @endforeach

        </tbody>

    </table>

    @endif

</div>

@endsection