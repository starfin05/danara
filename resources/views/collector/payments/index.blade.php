@extends('layouts.collector')

@section('title','Pembayaran Masuk')

@section('content')

<div class="collector-payments">

    <div class="page-header">

        <div>

            <h1>Pembayaran Masuk</h1>

            <p>
                Daftar seluruh bukti pembayaran yang dikirim nasabah.
            </p>

        </div>

        <span class="total-badge">

            {{ $payments->count() }} Pembayaran

        </span>

    </div>

    <div class="payment-list">

        @forelse($payments as $payment)

        <div class="payment-card">

            <div class="payment-left">

                <h3>

                    {{ $payment->loan->full_name }}

                </h3>

                <small>

                    Angsuran ke
                    {{ $payment->installment->installment_number }}

                </small>

            </div>

            <div class="payment-center">

                <strong>

                    Rp {{ number_format($payment->installment->amount,0,',','.') }}

                </strong>

                <small>

                    {{ \Carbon\Carbon::parse($payment->transfer_date)->format('d M Y') }}

                </small>

            </div>

            <div class="payment-right">

                @if($payment->status=='pending')

                    <span class="badge warning">

                        Pending

                    </span>

                @elseif($payment->status=='verified')

                    <span class="badge success">

                        Diverifikasi

                    </span>

                @else

                    <span class="badge danger">

                        Ditolak

                    </span>

                @endif

                <a
                    href="{{ route('collector.payment.detail',$payment->id) }}"
                    class="btn-detail">

                    Detail

                </a>

            </div>

        </div>

        @empty

        <div class="empty-card">

            <i class="fa-solid fa-money-bill-wave"></i>

            <h3>

                Belum Ada Pembayaran

            </h3>

            <p>

                Saat ini belum ada pembayaran yang masuk.

            </p>

        </div>

        @endforelse

    </div>

</div>

@endsection