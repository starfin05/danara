@extends('layouts.dashboard')

@section('title','Pembayaran Cicilan')

@section('content')

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

<div class="page-title">

    <h2>Pembayaran Cicilan</h2>

    <p>Daftar seluruh angsuran pinjaman Anda.</p>

</div>

<div class="page-title">

    <h2>Pembayaran Cicilan</h2>

    <p>Daftar seluruh angsuran pinjaman Anda.</p>

</div>

@if(!$loan)

<div class="empty-card">

    <h3>Belum Ada Pinjaman</h3>

    <p>Silakan ajukan pinjaman terlebih dahulu.</p>

</div>

@else

<div class="loan-summary">

    <div class="summary-card">
        <span>Total Pinjaman</span>
        <h3>
            Rp {{ number_format($loan->amount,0,',','.') }}
        </h3>
    </div>

    <div class="summary-card">
        <span>Sisa Tagihan</span>
        <h3>
            Rp {{ number_format($loan->remaining_amount,0,',','.') }}
        </h3>
    </div>

    <div class="summary-card">
        <span>Total Dibayar</span>
        <h3>
            Rp {{ number_format($loan->paid_amount,0,',','.') }}
        </h3>
    </div>

</div>

@forelse($installments as $item)

@php
    $submission = $item->paymentSubmission;
@endphp

<div class="installment-card">

    <div class="installment-left">

        <h3>
            Angsuran ke {{ $item->installment_number }}
        </h3>

        <p>
            Nominal :
            <strong>
                Rp {{ number_format($item->amount,0,',','.') }}
            </strong>
        </p>

        <p>
            Jatuh Tempo :
            <strong>
                {{ $item->due_date->translatedFormat('d F Y') }}
            </strong>
        </p>

    </div>

    <div class="installment-right">

        {{-- ===============================
             STATUS PEMBAYARAN
        ================================ --}}
        
        @if($item->status == 'paid')

            <span class="badge badge-success">
                ✅ Lunas
            </span>

        @elseif(!$submission)

            <span class="badge badge-secondary">
                ⚪ Menunggu Upload Bukti
            </span>

            <br><br>

          <a
    href="{{ route('payments.create',$item) }}"
    class="submit-loan">

    Upload Bukti Pembayaran
   
</a>

        @elseif($submission->status == 'pending')

            <span class="badge badge-warning">
                🟡 Menunggu Verifikasi Collector
            </span>

     @elseif($submission->status == 'verified')

              <span class="badge badge-success">
                 ✅ Lunas
              </span>


        @elseif($submission->status == 'rejected')

            <span class="badge badge-danger">
                ❌ Bukti Ditolak
            </span>

            <br><br>

            <a
                href="{{ route('payments.create',$item) }}"
                class="submit-loan">

                Upload Ulang

            </a>

        @endif

    </div>

</div>

@empty

<div class="empty-card">

    <h3>Belum Ada Angsuran</h3>

</div>

@endforelse

@endif

@endsection