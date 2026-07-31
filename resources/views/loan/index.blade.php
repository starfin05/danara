@extends('layouts.dashboard')

@section('title','Ajukan Pinjaman')

@section('content')

@if ($errors->any())
    <div class="alert alert-danger mb-3">
        <strong>Terjadi kesalahan:</strong>
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif


<div class="loan-page">

    {{-- ===========================
        HERO
    ============================ --}}

    <div class="loan-hero">

        <div class="loan-hero-left">

            <span class="hero-badge">

                DANARA FINANCE

            </span>

            <h1>Ajukan Pinjaman</h1>

            <p>

                Lengkapi data pengajuan pinjaman Anda
                secara bertahap. Pastikan seluruh data
                sesuai identitas agar proses verifikasi
                berjalan lebih cepat.

            </p>

        </div>

        <div class="loan-hero-icon">

            <i class="fa-solid fa-wallet"></i>

        </div>

    </div>

    {{-- ===========================
        PROGRESS STEP
    ============================ --}}

    <div class="wizard-progress">

        <div class="step active" data-step="1">

            <div class="step-number">

                1

            </div>

            <span>Data Diri</span>

        </div>

        <div class="line"></div>

        <div class="step" data-step="2">

            <div class="step-number">

                2

            </div>

            <span>Upload KTP</span>

        </div>

        <div class="line"></div>

        <div class="step" data-step="3">

            <div class="step-number">

                3

            </div>

            <span>Kontak Darurat</span>

        </div>

        <div class="line"></div>

        <div class="step" data-step="4">

            <div class="step-number">

                4

            </div>

            <span>Pinjaman</span>

        </div>

    </div>

    {{-- ===========================
        GRID
    ============================ --}}

    <div class="loan-grid">

        {{-- ===========================
            FORM
        ============================ --}}

        <div class="loan-form-card">

            <form
                method="POST"
                action="{{ route('loan.store') }}"
                enctype="multipart/form-data">

                @csrf

                {{-- ===========================
                    STEP 1
                ============================ --}}

                <div
                    class="wizard-step active"
                    id="step1">

                    <div class="step-header">

                        <h2>

                            Data Diri Nasabah

                        </h2>

                        <p>

                            Masukkan data sesuai KTP.

                        </p>

                    </div>

                    <div class="form-group">

                        <label>

                            Nama Lengkap

                        </label>

                        <input
                            type="text"
                            name="full_name"
                            placeholder="Nama sesuai KTP">

                    </div>

                    <div class="form-group">

                        <label>

                            Nomor HP

                        </label>

                        <input
                            type="text"
                            name="phone"
                            placeholder="08xxxxxxxxxx">

                    </div>

                    <div class="form-group">

                        <label>

                            Alamat Tinggal

                        </label>

                        <textarea
                            rows="4"
                            name="address"
                            placeholder="Alamat lengkap">
                        </textarea>

                    </div>

                    <div class="form-group">

                        <label>

                            Pekerjaan

                        </label>

                        <input
                            type="text"
                            name="job"
                            placeholder="Contoh : Pedagang">

                    </div>

                    <div class="wizard-button">

                        <button
                            type="button"
                            class="next-step"
                            data-next="2">

                            Selanjutnya

                            <i class="fa-solid fa-arrow-right"></i>

                        </button>

                    </div>

                </div>

                {{-- STEP 2 dimulai di sini --}}

                {{-- ===========================
    STEP 2
=========================== --}}

<div
    class="wizard-step"
    id="step2"
    style="display:none;">

    <div class="step-header">

        <h2>

            Upload Dokumen

        </h2>

        <p>

            Upload foto KTP yang masih berlaku.

        </p>

    </div>

    <div class="form-group">

        <label>

            Foto KTP

        </label>

        <input
            type="file"
            id="ktp_photo"
            name="ktp_photo"
            accept="image/*">

    </div>

    <div class="ktp-preview">

        <img
            id="preview-image"
            src="{{ asset('assets/images/default-upload.png') }}"
            alt="Preview KTP">

    </div>

    <div class="wizard-button between">

        <button
            type="button"
            class="prev-step"
            data-prev="1">

            <i class="fa-solid fa-arrow-left"></i>

            Kembali

        </button>

        <button
            type="button"
            class="next-step"
            data-next="3">

            Selanjutnya

            <i class="fa-solid fa-arrow-right"></i>

        </button>

    </div>

</div>

{{-- ===========================
    STEP 3
=========================== --}}

<div
    class="wizard-step"
    id="step3"
    style="display:none;">

    <div class="step-header">

        <h2>

            Kontak Darurat

        </h2>

        <p>

            Masukkan kontak keluarga atau kerabat yang dapat dihubungi.

        </p>

    </div>

    <div class="form-group">

        <label>

            Nama Kontak Darurat

        </label>

        <input
            type="text"
            name="emergency_name"
            placeholder="Nama lengkap">

    </div>

    <div class="form-group">

        <label>

            Nomor HP

        </label>

        <input
            type="text"
            name="emergency_phone"
            placeholder="08xxxxxxxxxx">

    </div>

    <div class="form-group">

        <label>

            Hubungan

        </label>

        <select name="emergency_relation">

            <option value="">
                Pilih Hubungan
            </option>

            <option value="Orang Tua">
                Orang Tua
            </option>

            <option value="Suami / Istri">
                Suami / Istri
            </option>

            <option value="Saudara">
                Saudara
            </option>

            <option value="Anak">
                Anak
            </option>

            <option value="Teman">
                Teman
            </option>

            <option value="Lainnya">
                Lainnya
            </option>

        </select>

    </div>

    <div class="wizard-button between">

        <button
            type="button"
            class="prev-step"
            data-prev="2">

            <i class="fa-solid fa-arrow-left"></i>

            Kembali

        </button>

        <button
            type="button"
            class="next-step"
            data-next="4">

            Selanjutnya

            <i class="fa-solid fa-arrow-right"></i>

        </button>

    </div>

</div>

{{-- ===========================
    STEP 4
=========================== --}}

<div
    class="wizard-step"
    id="step4"
    style="display:none;">

    <div class="step-header">

        <h2>

            Data Pinjaman

        </h2>

        <p>

            Tentukan nominal dan jenis pembayaran pinjaman Anda.

        </p>

    </div>

    {{-- Nominal --}}
    <div class="form-group">

        <label>

            Nominal Pinjaman

        </label>

        <input
            id="amount"
            type="number"
            name="amount"
            placeholder="Contoh : 5000000"
            autocomplete="off">

    </div>

    {{-- Jenis Pembayaran --}}
    <div class="form-group">

        <label>

            Jenis Pembayaran

        </label>

        <div class="payment-type">

            {{-- Harian --}}
            <label class="payment-card">

                <input
                    type="radio"
                    id="harian"
                    name="tenor"
                    value="harian">

                <div class="payment-icon">

                    <i class="fa-solid fa-calendar-days"></i>

                </div>

                <div class="payment-info">

                    <strong>Harian</strong>

                    <small>25 Hari Pembayaran</small>

                </div>

                <div class="payment-check">

                    <i class="fa-solid fa-circle-check"></i>

                </div>

            </label>

            {{-- Mingguan --}}
            <label class="payment-card">

                <input
                    type="radio"
                    id="mingguan"
                    name="tenor"
                    value="mingguan">

                <div class="payment-icon">

                    <i class="fa-solid fa-calendar-week"></i>

                </div>

                <div class="payment-info">

                    <strong>Mingguan</strong>

                    <small>5 Minggu Pembayaran</small>

                </div>

                <div class="payment-check">

                    <i class="fa-solid fa-circle-check"></i>

                </div>

            </label>

        </div>

    </div>

    {{-- Tujuan --}}
    <div class="form-group">

        <label>

            Tujuan Pinjaman

        </label>

        <select name="purpose">

            <option value="">
                Pilih Tujuan
            </option>

            <option value="Modal Usaha">
                Modal Usaha
            </option>

            <option value="Kebutuhan Pribadi">
                Kebutuhan Pribadi
            </option>

            <option value="Pendidikan">
                Pendidikan
            </option>

            <option value="Kesehatan">
                Kesehatan
            </option>

        </select>

    </div>

    {{-- Catatan --}}
    <div class="form-group">

        <label>

            Catatan

        </label>

        <textarea
            rows="4"
            name="note"
            placeholder="Tambahkan catatan bila diperlukan..."></textarea>

    </div>

    <div class="wizard-button between">

        <button
            type="button"
            class="prev-step"
            data-prev="3">

            <i class="fa-solid fa-arrow-left"></i>

            Kembali

        </button>

        <button
            type="submit"
            class="submit-loan">

            <i class="fa-solid fa-paper-plane"></i>

            Ajukan Pinjaman

        </button>

    </div>

</form>

{{-- ===========================
    RINGKASAN PINJAMAN
=========================== --}}

<div class="loan-summary-card">

    <h2>Ringkasan Pinjaman</h2>

    <div class="summary-row">

        <span>Nominal Pinjaman</span>

        <strong id="summaryAmount">
            Rp 0
        </strong>

    </div>

    <div class="summary-row">

        <span>Bunga (25%)</span>

        <strong id="summaryInterest">
            Rp 0
        </strong>

    </div>

    <div class="summary-row">

        <span>Administrasi (5%)</span>

        <strong id="summaryAdmin">
            Rp 0
        </strong>

    </div>

    <div class="summary-row">

        <span>Tabungan (5%)</span>

        <strong id="summarySaving">
            Rp 0
        </strong>

    </div>

   <div class="summary-row">

    <span>Dana Diterima</span>

    <strong
        id="summaryReceived"
        style="color:#16A34A">

        Rp 0

    </strong>

</div>

<hr>

    <div class="summary-row total">

        <span>Total Tagihan</span>

        <strong id="summaryTotal">

            Rp 0

        </strong>

    </div>

    <div class="summary-row">

        <span>Estimasi Cicilan</span>

        <strong id="summaryInstallment">

            -

        </strong>

    </div>

</div>

</div>

</div>

</div>

<script>

document.addEventListener("DOMContentLoaded", function () {

    // ===========================
    // WIZARD STEP
    // ===========================

    const steps = document.querySelectorAll(".wizard-step");
    const progress = document.querySelectorAll(".step");

    function showStep(step){

        steps.forEach((item,index)=>{

            item.style.display = (index+1)==step ? "block" : "none";

        });

        progress.forEach((item,index)=>{

            if(index+1<=step){

                item.classList.add("active");

            }else{

                item.classList.remove("active");

            }

        });

    }

    document.querySelectorAll(".next-step").forEach(btn=>{

        btn.addEventListener("click",()=>{

            showStep(btn.dataset.next);

        });

    });

    document.querySelectorAll(".prev-step").forEach(btn=>{

        btn.addEventListener("click",()=>{

            showStep(btn.dataset.prev);

        });

    });

    showStep(1);

    // ===========================
    // HITUNG PINJAMAN
    // ===========================

    const amount=document.getElementById("amount");

    const tenor=document.querySelectorAll("input[name='tenor']");

    function rupiah(nilai){

        return "Rp "+Number(nilai).toLocaleString("id-ID");

    }

   function hitung(){

    let pinjaman = parseFloat(amount.value) || 0;

    let bunga = pinjaman * 0.25;

    let admin = pinjaman * 0.05;

    let tabungan = pinjaman * 0.05;

    let diterima = pinjaman - admin - tabungan;

    let total = pinjaman + bunga;

    console.log("===== DEBUG DANARA =====");

    console.log("Pinjaman :", pinjaman);

    console.log("Bunga :", bunga);

    console.log("Admin :", admin);

    console.log("Tabungan :", tabungan);

    console.log("Dana diterima :", diterima);

    console.log("Total :", total);

    let cicilan = "-";

    let pilih = document.querySelector("input[name='tenor']:checked");

    if(pilih){

        if(pilih.value === "harian"){

            cicilan = rupiah(total/25)+" / Hari";

        }else{

            cicilan = rupiah(total/5)+" / Minggu";

        }

    }

    document.getElementById("summaryAmount").innerHTML = rupiah(pinjaman);

    document.getElementById("summaryInterest").innerHTML = rupiah(bunga);

    document.getElementById("summaryAdmin").innerHTML = rupiah(admin);

    document.getElementById("summarySaving").innerHTML = rupiah(tabungan);

    document.getElementById("summaryReceived").innerHTML = rupiah(diterima);

    document.getElementById("summaryTotal").innerHTML = rupiah(total);

    document.getElementById("summaryInstallment").innerHTML = cicilan;

}
    if(amount){

        amount.addEventListener("keyup",hitung);

        amount.addEventListener("change",hitung);

    }

    tenor.forEach(item=>{

        item.addEventListener("change",hitung);

    });

    // ===========================
    // PREVIEW FOTO KTP
    // ===========================

    const ktp=document.getElementById("ktp_photo");

    if(ktp){

        ktp.addEventListener("change",function(e){

            const file=e.target.files[0];

            if(file){

                document.getElementById("preview-image").src=URL.createObjectURL(file);

            }

        });

    }

});

</script>

@endsection