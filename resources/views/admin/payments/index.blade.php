@extends('layouts.admin')

@section('title','Verifikasi Pembayaran')

@section('content')

<div class="loan-page">

    <div class="page-header">

        <div>

            <h1>Verifikasi Pembayaran</h1>

            <p>
                Daftar bukti pembayaran yang dikirim oleh nasabah.
            </p>

        </div>

    </div>

    @if(session('success'))

        <div class="alert-success">

            {{ session('success') }}

        </div>

    @endif

    @if(session('error'))

        <div class="alert-danger">

            {{ session('error') }}

        </div>

    @endif

    @forelse($payments as $payment)

    <div class="loan-admin-card">

        <div class="loan-admin-header">

            <div>

                <h3>

                    {{ $payment->loan->full_name }}

                </h3>

                <small>

                    Cicilan
                    #{{ $payment->installment->installment_number }}

                </small>

            </div>

            @if($payment->status=='pending')

                <span class="status pending">

                    Pending

                </span>

            @elseif($payment->status=='verified')

                <span class="status approved">

                    Verified

                </span>

            @else

                <span class="status rejected">

                    Rejected

                </span>

            @endif

        </div>

        <div class="loan-admin-body">

            <div>

                <small>Nominal</small>

                <h2>

                    Rp {{ number_format($payment->installment->amount,0,',','.') }}

                </h2>

            </div>

            <div>

                <small>Tanggal Transfer</small>

                <h4>

                    {{ $payment->transfer_date->format('d M Y') }}

                </h4>

            </div>

            <div>

                <small>Bank</small>

                <h4>

                    {{ $payment->sender_bank }}

                </h4>

            </div>

            <div>

                <small>Pengirim</small>

                <h4>

                    {{ $payment->sender_name }}

                </h4>

            </div>

        </div>

        <div class="loan-admin-footer">

            <a
                href="{{ route('admin.payments.detail',$payment->id) }}"
                class="btn-detail">

                <i class="fa-solid fa-eye"></i>

                Detail

            </a>

        </div>

    </div>

    @empty

    <div class="empty-card">

        <i class="fa-solid fa-file-circle-xmark"></i>

        <h3>

            Belum Ada Bukti Pembayaran

        </h3>

        <p>

            Saat ini belum ada pembayaran yang dikirim oleh nasabah.

        </p>

    </div>

    @endforelse

    <div style="margin-top:25px">

        {{ $payments->links() }}

    </div>

</div>

@endsection