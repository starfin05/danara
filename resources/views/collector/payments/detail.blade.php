@extends('layouts.collector')

@section('title','Detail Pembayaran')

@section('content')

<div class="collector-payment-detail">

    <div class="page-header">

        <a
            href="{{ route('collector.payments') }}"
            class="back-btn">

            <i class="fa-solid fa-arrow-left"></i>

        </a>

        <div>

            <h1>Detail Pembayaran</h1>

            <p>
                Verifikasi bukti pembayaran dari nasabah.
            </p>

        </div>

    </div>

    <div class="detail-grid">

        {{-- ===========================
            INFORMASI NASABAH
        ============================ --}}
        <div class="detail-card">

            <h3>Informasi Nasabah</h3>

            <table>

                <tr>
                    <td>Nama</td>
                    <td>{{ $payment->loan->full_name }}</td>
                </tr>

                <tr>
                    <td>No HP</td>
                    <td>{{ $payment->loan->phone }}</td>
                </tr>

                <tr>
                    <td>Angsuran Ke</td>
                    <td>
                        {{ $payment->installment->installment_number }}
                    </td>
                </tr>

                <tr>
                    <td>Nominal</td>
                    <td>
                        Rp {{ number_format($payment->installment->amount,0,',','.') }}
                    </td>
                </tr>

            </table>

        </div>

        {{-- ===========================
            INFORMASI TRANSFER
        ============================ --}}
        <div class="detail-card">

            <h3>Informasi Transfer</h3>

            <table>

                <tr>
                    <td>Pengirim</td>
                    <td>{{ $payment->sender_name }}</td>
                </tr>

                <tr>
                    <td>Bank</td>
                    <td>{{ $payment->sender_bank }}</td>
                </tr>

                <tr>
                    <td>Tanggal Transfer</td>
                    <td>
                        {{ \Carbon\Carbon::parse($payment->transfer_date)->format('d M Y') }}
                    </td>
                </tr>

                <tr>
                    <td>Status</td>
                    <td>

                        @if($payment->status == 'pending')

                            <span class="badge warning">
                                Pending
                            </span>

                        @elseif($payment->status == 'verified')

                            <span class="badge success">
                                Diverifikasi
                            </span>

                        @else

                            <span class="badge danger">
                                Ditolak
                            </span>

                        @endif

                    </td>
                </tr>

            </table>

        </div>

    </div>

    {{-- ===========================================================
    BUKTI TRANSFER
=========================================================== --}}

<div class="detail-card">

    <h3>Bukti Transfer</h3>

    @if($payment->proof_photo)

        <a
            href="{{ asset('storage/'.$payment->proof_photo) }}"
            target="_blank"
            title="Klik untuk memperbesar">

            <img
                src="{{ asset('storage/'.$payment->proof_photo) }}"
                class="proof-image"
                alt="Bukti Transfer">

        </a>

        <small
            style="
                display:block;
                margin-top:10px;
                color:#6B7280;
            ">

            Klik gambar untuk melihat ukuran penuh.

        </small>

    @else

        <div class="alert warning">

            <i class="fa-solid fa-circle-exclamation"></i>

            Bukti pembayaran tidak ditemukan.

        </div>

    @endif

</div>

{{-- ===========================================================
    CATATAN NASABAH
=========================================================== --}}

@if($payment->note)

<div class="detail-card">

    <h3>Catatan Nasabah</h3>

    <p>

        {{ $payment->note }}

    </p>

</div>

@endif

{{-- ===========================================================
    AKSI COLLECTOR
=========================================================== --}}

@if($payment->status == 'pending')

<div class="detail-card">

    <h3>Aksi Collector</h3>

    @if($payment->installment->collection_status == 'visited')

        <div class="payment-action">

            <form
                action="{{ route('collector.payment.verify', $payment->id) }}"
                method="POST">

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
                action="{{ route('collector.payment.reject', $payment->id) }}"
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

        <div class="alert warning">

            <i class="fa-solid fa-circle-info"></i>

            Collector harus melakukan penagihan terlebih dahulu
            sebelum pembayaran dapat diverifikasi.

        </div>

    @endif

</div>

@elseif($payment->status == 'verified')

<div class="detail-card">

    <div class="alert success">

        <i class="fa-solid fa-circle-check"></i>

        Pembayaran sudah diverifikasi Collector dan sedang menunggu finalisasi Admin.

    </div>

</div>

@elseif($payment->status == 'rejected')

<div class="detail-card">

    <div class="alert danger">

        <i class="fa-solid fa-circle-xmark"></i>

        Pembayaran telah ditolak.

    </div>

</div>

@endif

</div>

@endsection