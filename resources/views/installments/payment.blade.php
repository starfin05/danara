@extends('layouts.dashboard')

@section('title', 'Upload Bukti Pembayaran')

@section('content')

<div class="payment-upload-page">

    {{-- =========================================
        HERO
    ========================================== --}}
    <section class="payment-upload-hero">

        <div class="payment-upload-hero-left">

            <span class="payment-upload-badge">
                <i class="fa-solid fa-receipt"></i>
                Upload Bukti Pembayaran
            </span>

            <h1>
                Konfirmasi Pembayaran Angsuran
            </h1>

            <p>
                Silakan lengkapi data transfer dan unggah bukti pembayaran.
                Setelah dikirim, pembayaran akan diverifikasi terlebih dahulu
                oleh Collector kemudian diproses oleh Admin.
            </p>

        </div>

        <div class="payment-upload-hero-right">

            <i class="fa-solid fa-money-check-dollar payment-upload-hero-icon"></i>

        </div>

    </section>

    {{-- =========================================
        CONTENT
    ========================================== --}}
    <div class="payment-upload-grid">

        {{-- =====================================
            RINGKASAN ANGSURAN
        ====================================== --}}
        <aside class="payment-upload-summary">

            <h2>
                Ringkasan Angsuran
            </h2>

            <div class="summary-item">

                <span>Nomor Angsuran</span>

                <strong>
                    Angsuran ke {{ $installment->installment_number }}
                </strong>

            </div>

            <div class="summary-item">

                <span>Nominal Pembayaran</span>

                <strong class="payment-total">
                    Rp {{ number_format($installment->amount,0,',','.') }}
                </strong>

            </div>

            <div class="summary-item">

                <span>Jatuh Tempo</span>

                <strong>
                    {{ $installment->due_date->translatedFormat('d F Y') }}
                </strong>

            </div>

           <hr>

<div class="payment-bank-box">

    <h3>
        Rekening Tujuan Pembayaran
    </h3>

    <div class="payment-bank-item">
        <span>Bank</span>
        <strong>{{ $paymentInfo['bank'] }}</strong>
    </div>

    <div class="payment-bank-item">
        <span>No. Rekening</span>
        <strong>{{ $paymentInfo['account_number'] }}</strong>
    </div>

    <div class="payment-bank-item">
        <span>Atas Nama</span>
        <strong>{{ $paymentInfo['account_name'] }}</strong>
    </div>

</div>

<hr>

                <div class="payment-note-box">
                <i class="fa-solid fa-circle-info"></i>

                <div>

                    <strong>Informasi</strong>

                    <p>
                        Pastikan nominal transfer sesuai dengan tagihan
                        agar proses verifikasi berjalan lebih cepat.
                    </p>

                </div>

            </div>

        </aside>

        {{-- =====================================
            FORM
        ====================================== --}}
        <section class="payment-upload-form">

            <h2>
                Form Pembayaran
            </h2>

           <form
                 id="paymentForm"
                 action="{{ route('payments.store',$installment) }}"
                 method="POST"
                 enctype="multipart/form-data">

                @csrf

                {{-- Nama Pengirim --}}
                <div class="payment-upload-group">

                    <label for="sender_name">
                        Atas Nama Pengirim
                    </label>

                    <input
                        id="sender_name"
                        type="text"
                        name="sender_name"
                        value="{{ old('sender_name') }}"
                        placeholder="Masukkan nama pemilik rekening"
                        required>

                    @error('sender_name')
                        <small class="input-error">{{ $message }}</small>
                    @enderror

                </div>

                {{-- Bank --}}
                <div class="payment-upload-group">

                    <label for="sender_bank">
                        Bank Pengirim
                    </label>

                    <input
                        id="sender_bank"
                        type="text"
                        name="sender_bank"
                        value="{{ old('sender_bank') }}"
                        placeholder="Contoh : BCA, BRI, Mandiri"
                        required>

                    @error('sender_bank')
                        <small class="input-error">{{ $message }}</small>
                    @enderror

                </div>

                {{-- Tanggal --}}
                <div class="payment-upload-group">

                    <label for="transfer_date">
                        Tanggal Transfer
                    </label>

                    <input
                        id="transfer_date"
                        type="date"
                        name="transfer_date"
                        value="{{ old('transfer_date') }}"
                        required>

                    @error('transfer_date')
                        <small class="input-error">{{ $message }}</small>
                    @enderror

                </div>

                {{-- Upload --}}
                <div class="payment-upload-group">

                    <label>
                        Bukti Transfer
                    </label>

                    <div class="payment-upload-box">

                        <input
                            type="file"
                            id="proof_photo"
                            name="proof_photo"
                            accept=".jpg,.jpeg,.png"
                            required>

                        <div class="payment-upload-placeholder">

                            <i class="fa-solid fa-cloud-arrow-up"></i>

                            <h4>
                                Pilih Bukti Transfer
                            </h4>

                            <p>
                                Format JPG, JPEG atau PNG
                                <br>
                                Maksimal 2 MB
                            </p>

                            <span id="selected-file">
                                Belum ada file dipilih
                            </span>

                        </div>

                        <div class="payment-upload-preview">

                            <img
                                id="preview-image"
                                src=""
                                alt="Preview Bukti">

                        </div>

                    </div>

                    @error('proof_photo')
                        <small class="input-error">{{ $message }}</small>
                    @enderror

                </div>

                {{-- Catatan --}}
                <div class="payment-upload-group">

                    <label for="note">
                        Catatan (Opsional)
                    </label>

                    <textarea
                        id="note"
                        name="note"
                        rows="5"
                        placeholder="Tambahkan catatan bila diperlukan...">{{ old('note') }}</textarea>
                </div>

                                {{-- ACTION --}}
                <div class="payment-upload-actions">

                    <a
                        href="{{ route('installments.index') }}"
                        class="payment-btn-cancel">

                        <i class="fa-solid fa-arrow-left"></i>

                        Kembali

                    </a>

                    <button
                        type="submit"
                        class="payment-btn-submit">

                        <i class="fa-solid fa-paper-plane"></i>

                        Kirim Bukti Pembayaran

                    </button>

                </div>

            </form>

        </section>

    </div>

</div>

{{-- =========================================
    PREVIEW IMAGE
========================================= --}}
<script>

document.addEventListener("DOMContentLoaded", function(){

    const form = document.getElementById("paymentForm");

    form.addEventListener("submit", function(e){

        console.log("FORM DISUBMIT");

        console.log(new FormData(form));

    });

});

</script>

@endsection