@if(!$hasLoan)

<div class="loan-card empty">

    <div class="loan-pattern">
        <i class="fa-solid fa-wallet"></i>
    </div>

    <div class="loan-content">

        <span class="loan-label">
            DANARA
        </span>

        <h2>Belum Ada Pinjaman</h2>

        <p>
            Ajukan pinjaman pertama Anda untuk mulai menggunakan layanan DANARA.
        </p>

        <a href="{{ route('loan.index') }}" class="loan-btn">

            <i class="fa-solid fa-plus"></i>

            Ajukan Pinjaman

        </a>

    </div>

</div>

@else

<div class="loan-card premium">

    <div class="loan-pattern">
        <i class="fa-solid fa-wallet"></i>
    </div>

    <div class="loan-header">

        <span>Nominal Pinjaman</span>

        <div class="loan-status">

            {{ ucfirst($loan->status) }}

        </div>

    </div>

    <h1>

        Rp {{ number_format($loan->amount,0,',','.') }}

    </h1>

    <div class="loan-info">

        <div>

            <small>Sisa Pinjaman</small>

            <strong>

                Rp {{ number_format($loan->remaining_amount,0,',','.') }}

            </strong>

        </div>

        <div>

            <small>Progress</small>

            <strong>

                {{ $progress }}%

            </strong>

        </div>

    </div>

    <a href="{{ route('loan.show',$loan) }}" class="loan-btn">

        Detail Pinjaman

        <i class="fa-solid fa-arrow-right"></i>

    </a>

</div>

@endif