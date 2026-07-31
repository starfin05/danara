@extends('layouts.dashboard')

@section('title','Detail Pembayaran')

@section('content')

<div class="page-title">

    <h2>Detail Pembayaran</h2>

    <p>
        Informasi lengkap bukti pembayaran yang telah Anda kirim.
    </p>

</div>

<div class="payment-card">

    <div class="payment-info">

        <div class="info-item">

            <label>Nomor Angsuran</label>

            <p>

                Angsuran ke {{ $payment->installment->installment_number }}

            </p>

        </div>

        <div class="info-item">

            <label>Nominal</label>

            <p>

                <strong>

                    Rp {{ number_format($payment->installment->amount,0,',','.') }}

                </strong>

            </p>

        </div>

        <div class="info-item">

            <label>Bank Pengirim</label>

            <p>

                {{ $payment->sender_bank }}

            </p>

        </div>

        <div class="info-item">

            <label>Atas Nama</label>

            <p>

                {{ $payment->sender_name }}

            </p>

        </div>

        <div class="info-item">

            <label>Tanggal Transfer</label>

            <p>

                {{ \Carbon\Carbon::parse($payment->transfer_date)->translatedFormat('d F Y') }}

            </p>

        </div>

        <div class="info-item">

            <label>Catatan</label>

            <p>

                {{ $payment->note ?: '-' }}

            </p>

        </div>

        <div class="info-item">

            <label>Status Pembayaran</label>

            <p>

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

            </p>

        </div>

    </div>

    <hr>

    <h4>Bukti Transfer</h4>

    <div style="margin-top:20px;text-align:center;">

        <img
            src="{{ asset('storage/'.$payment->proof_photo) }}"
            alt="Bukti Transfer"
            style="
                max-width:100%;
                max-height:550px;
                border-radius:12px;
                border:1px solid #ddd;
            ">

    </div>

    <div class="payment-action" style="margin-top:30px;">

        <a
            href="{{ route('payments.index') }}"
            class="btn-cancel">

            Kembali

        </a>

    </div>

</div>

@endsection