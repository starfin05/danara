@extends('layouts.dashboard')

@section('title','Riwayat Pembayaran')

@section('content')

<div class="page-title">

    <h2>Riwayat Pembayaran</h2>

    <p>
        Pantau seluruh proses pembayaran cicilan Anda mulai dari upload bukti,
        verifikasi Collector hingga finalisasi Admin.
    </p>

</div>

@if($payments->isEmpty())

<div class="empty-card">

    <h3>Belum Ada Riwayat Pembayaran</h3>

    <p>
        Anda belum pernah mengirim bukti pembayaran.
    </p>

</div>

@else

@foreach($payments as $payment)

<div class="installment-card">

    <div class="installment-left">

        <h3>

            Angsuran ke {{ $payment->installment->installment_number }}

        </h3>

        <p>

            Nominal :

            <strong>

                Rp {{ number_format($payment->installment->amount,0,',','.') }}

            </strong>

        </p>

        <p>

            Bank Pengirim :

            <strong>

                {{ $payment->sender_bank }}

            </strong>

        </p>

        <p>

            Atas Nama :

            <strong>

                {{ $payment->sender_name }}

            </strong>

        </p>

        <p>

            Tanggal Transfer :

            <strong>

                {{ \Carbon\Carbon::parse($payment->transfer_date)->translatedFormat('d F Y') }}

            </strong>

        </p>

        <p>

            Upload Bukti :

            <strong>

                {{ $payment->created_at->translatedFormat('d F Y H:i') }}

            </strong>

        </p>

    </div>

    <div class="installment-right">

        @if($payment->status == 'pending')

            <span class="badge badge-warning">

                🟡 Menunggu Verifikasi Collector

            </span>

        @elseif($payment->status == 'verified')

            <span class="badge badge-info">

                🟠 Menunggu Finalisasi Admin

            </span>

        @elseif($payment->status == 'paid')

            <span class="badge badge-success">

                ✅ Pembayaran Berhasil

            </span>

        @elseif($payment->status == 'rejected')

            <span class="badge badge-danger">

                ❌ Bukti Pembayaran Ditolak

            </span>

        @endif

        <br><br>

        <a
            href="{{ route('payments.show', $payment) }}"
            class="submit-loan">

            Lihat Detail

        </a>

    </div>

</div>

@endforeach

@endif

@endsection