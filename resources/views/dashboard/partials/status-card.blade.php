<section class="status-wrapper">

    {{-- STATUS AKUN --}}
    <div class="status-card">

        <div class="status-icon green">
            <i class="fa-solid fa-user"></i>
        </div>

        <div class="status-content">

            <small>Status Akun</small>

            <h3>
                {{ ucfirst(Auth::user()->role ?? 'Nasabah') }}
            </h3>

            <span class="status-badge">
                <i class="fa-solid fa-circle-check"></i>
                Terverifikasi
            </span>

        </div>

    </div>

    {{-- STATUS PINJAMAN --}}
    <div class="status-card">

        <div class="status-icon blue">
            <i class="fa-solid fa-wallet"></i>
        </div>

        <div class="status-content">

            <small>Status Pinjaman</small>

            @if($hasLoan)

                <h3>{{ ucfirst($loan->status) }}</h3>

                <span class="loan-active">

                    @if($loan->status=='approved')

                        Pinjaman Aktif

                    @elseif($loan->status=='pending')

                        Sedang Diproses

                    @else

                        Ditolak

                    @endif

                </span>

            @else

                <h3>Belum Ada</h3>

                <span class="loan-empty-text">

                    Ajukan pinjaman pertama Anda

                </span>

            @endif

        </div>

    </div>

</section>