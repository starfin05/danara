@extends('layouts.collector')

@section('title','Nasabah Saya')

@section('content')

<div class="collector-customers">

    {{-- Header --}}
    <div class="page-header">

        <div>

            <h1>Nasabah Saya</h1>

            <p>
                Daftar seluruh nasabah yang menjadi tanggung jawab Anda.
            </p>

        </div>

        <div class="header-right">

            <span class="total-badge">

                {{ $loans->count() }} Nasabah

            </span>

        </div>

    </div>

    {{-- Search --}}
    <div class="customer-search">

        <i class="fa-solid fa-magnifying-glass"></i>

        <input
            type="text"
            id="searchCustomer"
            placeholder="Cari nama nasabah...">

    </div>

    {{-- List --}}
    <div class="customer-grid">

        @forelse($loans as $loan)

            @php

                $remaining = $loan->remaining_amount;

                $today = now()->toDateString();

                $nextInstallment = $loan->installments
                    ->where('status','pending')
                    ->sortBy('due_date')
                    ->first();

                $badge = 'Aktif';
                $badgeClass = 'success';

                if($nextInstallment){

                    if($nextInstallment->due_date < $today){

                        $badge='Menunggak';
                        $badgeClass='danger';

                    }elseif($nextInstallment->due_date == $today){

                        $badge='Jatuh Tempo';
                        $badgeClass='warning';

                    }

                }

            @endphp

            <div class="customer-card">

                <div class="customer-avatar">

                    {{ strtoupper(substr($loan->full_name,0,1)) }}

                </div>

                <div class="customer-body">

                    <h3>

                        {{ $loan->full_name }}

                    </h3>

                    <small>

                        {{ $loan->phone }}

                    </small>

                    <div class="customer-info">

                        <span>

                            Sisa Tagihan

                        </span>

                        <strong>

                            Rp {{ number_format($remaining,0,',','.') }}

                        </strong>

                    </div>

                    <div class="customer-info">

                        <span>

                            Total Cicilan

                        </span>

                        <strong>

                            {{ $loan->installments->count() }}

                        </strong>

                    </div>

                </div>

                <div class="customer-action">

                    <span class="status {{ $badgeClass }}">

                        {{ $badge }}

                    </span>

                    <a
                        href="{{ route('collector.loan.show',$loan->id) }}"
                        class="btn-detail">

                        Detail

                    </a>

                </div>

            </div>

        @empty

            <div class="empty-card">

                <i class="fa-solid fa-user-group"></i>

                <h3>

                    Belum Ada Nasabah

                </h3>

                <p>

                    Saat ini belum ada nasabah yang ditugaskan kepada Anda.

                </p>

            </div>

        @endforelse

    </div>

</div>

<script>

document.getElementById('searchCustomer').addEventListener('keyup',function(){

    let keyword=this.value.toLowerCase();

    document.querySelectorAll('.customer-card').forEach(card=>{

        let nama=card.querySelector('h3').innerText.toLowerCase();

        card.style.display=nama.includes(keyword)?'flex':'none';

    });

});

</script>

@endsection