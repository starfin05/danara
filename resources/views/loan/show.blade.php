@extends('layouts.dashboard')

@section('title', 'Detail Pinjaman')

@section('content')

<div class="loan-detail-page">

    <a href="{{ route('dashboard') }}" class="back-btn">
        ← Kembali ke Dashboard
    </a>

    <div class="detail-card">

        <div class="detail-header">

            <h2>Detail Pinjaman</h2>

            @if($loan->status == 'pending')

                <span class="status-badge warning">
                    Menunggu Persetujuan
                </span>

            @elseif($loan->status == 'approved')

                <span class="status-badge primary">
                    Sedang Berjalan
                </span>

            @elseif($loan->status == 'paid')

                <span class="status-badge success">
                    Pinjaman Lunas
                </span>

            @elseif($loan->status == 'rejected')

                <span class="status-badge danger">
                    Ditolak
                </span>

            @endif

        </div>

        <div class="amount-box">

            <small>Nominal Pinjaman</small>

            <h1>

                Rp {{ number_format($loan->amount,0,',','.') }}

            </h1>

        </div>

        <div class="detail-grid">

            <div class="item">
                <small>Tenor</small>
                <strong>{{ ucfirst($loan->tenor) }}</strong>
            </div>

            <div class="item">
                <small>Jumlah Cicilan</small>
                <strong>{{ $loan->installment }} Kali</strong>
            </div>

            <div class="item">
                <small>Tujuan</small>
                <strong>{{ $loan->purpose }}</strong>
            </div>

            <div class="item">
                <small>Catatan</small>
                <strong>{{ $loan->note ?? '-' }}</strong>
            </div>

            <div class="item">
                <small>Tanggal Pengajuan</small>
                <strong>
                    {{ $loan->created_at->format('d M Y') }}
                </strong>
            </div>

        </div>

        <hr>

        <div class="remaining-box">

            <small>Sisa Pinjaman</small>

            <h3>

                Rp {{ number_format($loan->remaining_amount,0,',','.') }}

            </h3>

        </div>

        <hr>

        <h3>Progress Pembayaran</h3>

        <p>

            {{ $paidInstallment }}

            /

            {{ $totalInstallment }}

            Cicilan Lunas

        </p>

        <div class="progress">

            <div
                class="progress-fill"
                style="width: {{ $progress }}%;">
            </div>

        </div>

        <p class="progress-text">

            {{ $progress }}%

        </p>

        <div class="loan-progress-info">

            @if($loan->status == 'paid')

                <span style="color:#16a34a;font-weight:600;">

                    Semua cicilan telah lunas.

                </span>

            @elseif($loan->status == 'approved')

                <span>

                    {{ $paidInstallment }}
                    dari
                    {{ $totalInstallment }}
                    cicilan telah dibayar.

                </span>

            @elseif($loan->status == 'pending')

                <span>

                    Pinjaman sedang menunggu persetujuan Admin.

                </span>

            @elseif($loan->status == 'rejected')

                <span style="color:#dc2626;">

                    Pengajuan pinjaman ditolak.

                </span>

            @endif

        </div>

        @if($loan->status == 'paid')

            <div class="success-card">

                <div class="success-icon">

                    <i class="fa-solid fa-circle-check"></i>

                </div>

                <div>

                    <h3>

                        🎉 Pinjaman Telah Lunas

                    </h3>

                    <p>

                        Terima kasih telah menyelesaikan seluruh kewajiban pembayaran.

                    </p>

                </div>

            </div>

        @elseif($loan->status == 'approved')

            <div class="info-card">

                <div class="success-icon">

                    <i class="fa-solid fa-wallet"></i>

                </div>

                <div>

                    <h3>

                        Pinjaman Sedang Berjalan

                    </h3>

                    <p>

                        Silakan lanjutkan pembayaran sesuai jadwal angsuran.

                    </p>

                </div>

            </div>

        @elseif($loan->status == 'pending')

            <div class="info-card">

                <div class="success-icon">

                    <i class="fa-solid fa-hourglass-half"></i>

                </div>

                <div>

                    <h3>

                        Menunggu Persetujuan

                    </h3>

                    <p>

                        Pengajuan Anda sedang diperiksa oleh Admin.

                    </p>

                </div>

            </div>

        @elseif($loan->status == 'rejected')

            <div class="danger-card">

                <div class="success-icon">

                    <i class="fa-solid fa-circle-xmark"></i>

                </div>

                <div>

                    <h3>

                        Pengajuan Ditolak

                    </h3>

                    <p>

                        Silakan hubungi Admin apabila membutuhkan informasi lebih lanjut.

                    </p>

                </div>

            </div>

        @endif

        <br>

        @if($loan->status != 'rejected')

            <a
                href="{{ route('installments.index') }}"
                class="pay-btn">

                Lihat Tagihan

            </a>

        @endif

    </div>

</div>

@endsection