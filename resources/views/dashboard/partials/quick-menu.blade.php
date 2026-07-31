<section class="quick-menu">

    {{-- ===========================================
        AJUKAN PINJAMAN
    ============================================ --}}
    <a href="{{ route('loan.index') }}" class="quick-card">

        <div class="quick-icon green">

            <i class="fa-solid fa-file-circle-plus"></i>

        </div>

        <div class="quick-text">

            <h3>Ajukan</h3>

            <small>Pinjaman Baru</small>

        </div>

        <i class="fa-solid fa-chevron-right arrow"></i>

    </a>

    {{-- ===========================================
        BAYAR CICILAN
    ============================================ --}}
    <a href="{{ route('installments.index') }}" class="quick-card">

        <div class="quick-icon blue">

            <i class="fa-solid fa-wallet"></i>

        </div>

        <div class="quick-text">

            <h3>Bayar</h3>

            <small>Cicilan</small>

        </div>

        <i class="fa-solid fa-chevron-right arrow"></i>

    </a>

    {{-- ===========================================
        DETAIL PINJAMAN
    ============================================ --}}
    @if($hasLoan)

        <a href="{{ route('loan.show',$loan) }}" class="quick-card">

            <div class="quick-icon orange">

                <i class="fa-solid fa-file-invoice-dollar"></i>

            </div>

            <div class="quick-text">

                <h3>Pinjaman</h3>

                <small>Lihat Detail</small>

            </div>

            <i class="fa-solid fa-chevron-right arrow"></i>

        </a>

    @else

        <div class="quick-card disabled">

            <div class="quick-icon orange">

                <i class="fa-solid fa-file-invoice-dollar"></i>

            </div>

            <div class="quick-text">

                <h3>Pinjaman</h3>

                <small>Belum Ada Pinjaman</small>

            </div>

            <i class="fa-solid fa-lock arrow"></i>

        </div>

    @endif

    {{-- ===========================================
        RIWAYAT PEMBAYARAN
    ============================================ --}}
    <a href="{{ route('payments.index') }}" class="quick-card">

        <div class="quick-icon purple">

            <i class="fa-solid fa-clock-rotate-left"></i>

        </div>

        <div class="quick-text">

            <h3>Riwayat</h3>

            <small>Transaksi</small>

        </div>

        <i class="fa-solid fa-chevron-right arrow"></i>

    </a>

</section>