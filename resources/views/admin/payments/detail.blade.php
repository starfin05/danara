@extends('layouts.admin')

@section('title', 'Detail Bukti Pembayaran')

@section('content')

<div class="admin-detail">

    {{-- ==========================================================
        HEADER
    =========================================================== --}}
    <div class="detail-header">

        <div>

            <h1>Detail Bukti Pembayaran</h1>

            <p>
                Periksa bukti transfer sebelum melakukan verifikasi pembayaran.
            </p>

            <span class="loan-status status-{{ $payment->status }}">
                {{ strtoupper($payment->status) }}
            </span>

        </div>

        <a href="{{ route('admin.payments') }}" class="btn-back">
            ← Kembali
        </a>

    </div>

    {{-- ==========================================================
        DATA NASABAH
    =========================================================== --}}
    <div class="detail-card">

        <h2>Data Nasabah</h2>

        <div class="detail-grid">

            <div>
                <label>Nama Lengkap</label>
                <p>{{ $payment->loan->full_name }}</p>
            </div>

            <div>
                <label>No. HP</label>
                <p>{{ $payment->loan->phone }}</p>
            </div>

            <div>
                <label>Jumlah Pinjaman</label>
                <p>
                    Rp {{ number_format($payment->loan->amount, 0, ',', '.') }}
                </p>
            </div>

            <div>
                <label>Cicilan Ke</label>
                <p>#{{ $payment->installment->installment_number }}</p>
            </div>

        </div>

    </div>

    {{-- ==========================================================
        INFORMASI TRANSFER
    =========================================================== --}}
    <div class="detail-card">

        <h2>Informasi Transfer</h2>

        <div class="detail-grid">

            <div>

                <label>Nama Pengirim</label>

                <p>{{ $payment->sender_name }}</p>

            </div>

            <div>

                <label>Bank Pengirim</label>

                <p>{{ $payment->sender_bank }}</p>

            </div>

            <div>

                <label>Tanggal Transfer</label>

                <p>

                    {{ $payment->transfer_date->format('d M Y') }}

                </p>

            </div>

            <div>

                <label>Nominal Angsuran</label>

                <p>

                    Rp {{ number_format($payment->installment->amount, 0, ',', '.') }}

                </p>

            </div>

        </div>

    </div>

    {{-- ==========================================================
        BUKTI TRANSFER
    =========================================================== --}}

        <div class="detail-card">

        <h2>Bukti Transfer</h2>

        @if($payment->proof_photo)

            <div style="text-align:center;">

                <a
                    href="{{ asset('storage/' . $payment->proof_photo) }}"
                    target="_blank">

                    <img
                        src="{{ asset('storage/' . $payment->proof_photo) }}"
                        alt="Bukti Transfer"
                        class="proof-image"
                        style="
                            width:100%;
                            max-width:600px;
                            border-radius:12px;
                            border:1px solid #ddd;
                            cursor:pointer;
                            transition:.3s;
                        "
                        onmouseover="this.style.opacity='0.9'"
                        onmouseout="this.style.opacity='1'">

                </a>

                <p
                    style="
                        margin-top:10px;
                        color:#666;
                        font-size:14px;
                    ">

                    Klik gambar untuk melihat ukuran penuh.

                </p>

            </div>

        @else

            <div
                style="
                    padding:30px;
                    text-align:center;
                    color:#999;
                ">

                <i
                    class="fa-solid fa-image"
                    style="font-size:40px;"></i>

                <p style="margin-top:10px;">
                    Bukti transfer tidak tersedia.
                </p>

            </div>

        @endif

    </div>

    {{-- ==========================================================
        CATATAN NASABAH
    =========================================================== --}}

    @if(!empty($payment->note))

        <div class="detail-card">

            <h2>Catatan Nasabah</h2>

            <p>{{ $payment->note }}</p>

        </div>

    @endif

    {{-- ==========================================================
        AKSI ADMIN
    =========================================================== --}}

        @if($payment->status == 'pending')

        <div class="detail-action">

            <form
                action="{{ route('admin.payments.verify', $payment->id) }}"
                method="POST"
                onsubmit="return confirm('Yakin ingin memverifikasi pembayaran ini?')">

                @csrf
                @method('PATCH')

                <button
                    type="submit"
                    class="btn-approve">

                    <i class="fa-solid fa-circle-check"></i>

                    Verifikasi Pembayaran

                </button>

            </form>

            <form
                action="{{ route('admin.payments.reject', $payment->id) }}"
                method="POST"
                onsubmit="return confirm('Yakin ingin menolak pembayaran ini?')">

                @csrf
                @method('PATCH')

                <button
                    type="submit"
                    class="btn-reject">

                    <i class="fa-solid fa-circle-xmark"></i>

                    Tolak Pembayaran

                </button>

            </form>

        </div>

    @else

        <div class="detail-card">

            <h2>Status Pembayaran</h2>

            <div
                style="
                    display:flex;
                    align-items:center;
                    gap:12px;
                    padding:18px;
                    border-radius:10px;
                    background:#f8f9fa;
                ">

                @if($payment->status == 'verified')

                    <i
                        class="fa-solid fa-circle-check"
                        style="
                            color:#16a34a;
                            font-size:26px;
                        "></i>

                    <div>

                        <strong style="color:#16a34a;">
                            Pembayaran Telah Diverifikasi
                        </strong>

                        <p style="margin-top:5px;color:#666;">

                            Pembayaran berhasil diverifikasi
                            dan cicilan telah diproses.

                        </p>

                    </div>

                @elseif($payment->status == 'rejected')

                    <i
                        class="fa-solid fa-circle-xmark"
                        style="
                            color:#dc2626;
                            font-size:26px;
                        "></i>

                    <div>

                        <strong style="color:#dc2626;">
                            Pembayaran Ditolak
                        </strong>

                        <p style="margin-top:5px;color:#666;">

                            Nasabah dapat mengirim ulang
                            bukti pembayaran.

                        </p>

                    </div>

                @else

                    <i
                        class="fa-solid fa-clock"
                        style="
                            color:#f59e0b;
                            font-size:26px;
                        "></i>

                    <div>

                        <strong style="color:#f59e0b;">
                            Menunggu Verifikasi
                        </strong>

                    </div>

                @endif

            </div>

        </div>

    @endif

</div>

@endsection