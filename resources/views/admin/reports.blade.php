@extends('layouts.admin')

@section('title', 'Laporan')

@section('content')

<div class="page-header">
    <h2>Laporan</h2>
    <p>Ringkasan data sistem DANARA.</p>
</div>

<div class="loan-summary">

    <div class="summary-card">
        <span>Total Nasabah</span>
        <h3>{{ $totalUsers }}</h3>
    </div>

    <div class="summary-card">
        <span>Total Collector</span>
        <h3>{{ $totalCollectors }}</h3>
    </div>

    <div class="summary-card">
        <span>Total Pinjaman</span>
        <h3>{{ $totalLoans }}</h3>
    </div>

    <div class="summary-card">
        <span>Pinjaman Aktif</span>
        <h3>{{ $activeLoans }}</h3>
    </div>

    <div class="summary-card">
        <span>Pinjaman Lunas</span>
        <h3>{{ $paidLoans }}</h3>
    </div>

    <div class="summary-card">
        <span>Total Pembayaran</span>
        <h3>Rp {{ number_format($totalPaid,0,',','.') }}</h3>
    </div>

</div>

<div class="dashboard-card" style="margin-top:25px;">

    <h3 style="margin-bottom:20px;">
        Riwayat Pembayaran Terbaru
    </h3>

    @if($histories->isEmpty())

        <p>Belum ada riwayat pembayaran.</p>

    @else

    <table class="table">

        <thead>

        <tr>

            <th>Nasabah</th>

            <th>Angsuran</th>

            <th>Nominal</th>

            <th>Tanggal</th>

        </tr>

        </thead>

        <tbody>

        @foreach($histories as $history)

        <tr>

            <td>{{ $history->user->name }}</td>

            <td>
                Angsuran {{ $history->installment->installment_number }}
            </td>

            <td>
                Rp {{ number_format($history->amount,0,',','.') }}
            </td>

            <td>
                {{ \Carbon\Carbon::parse($history->paid_at)->format('d M Y H:i') }}
            </td>

        </tr>

        @endforeach

        </tbody>

    </table>

    @endif

</div>

@endsection