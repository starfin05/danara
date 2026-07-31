<div class="active-loan-card">

    <div class="loan-header">

        <div>

            <span class="loan-label">
                PINJAMAN AKTIF
            </span>

            <h2>
                Rp {{ number_format($loan->amount,0,',','.') }}
            </h2>

        </div>

        <span class="loan-status status-{{ $loan->status }}">
            {{ strtoupper($loan->status) }}
        </span>

    </div>

    <div class="loan-info-grid">

        <div class="loan-info-box">

            <small>Dana Cair</small>

            <strong>
                Rp {{ number_format($loan->disbursed_amount,0,',','.') }}
            </strong>

        </div>

        <div class="loan-info-box">

            <small>Total Tagihan</small>

            <strong>
                Rp {{ number_format($loan->total_bill,0,',','.') }}
            </strong>

        </div>

        <div class="loan-info-box">

            <small>Sisa Tagihan</small>

            <strong class="text-danger">
                Rp {{ number_format($loan->remaining_amount,0,',','.') }}
            </strong>

        </div>

        <div class="loan-info-box">

            <small>Cicilan</small>

            <strong>
                {{ $paidInstallment }}/{{ $totalInstallment }}
            </strong>

        </div>

    </div>

    <div class="progress-section">

        <div class="progress-title">

            <span>Progress Pembayaran</span>

            <span>{{ $progress }}%</span>

        </div>

        <div class="progress-bar">

            <div
                class="progress-fill"
                style="width: {{ $progress }}%;">
            </div>

        </div>

    </div>

    @if($nextInstallment)

    <div class="next-installment">

        <div>

            <small>Pembayaran Berikutnya</small>

            <h4>
                {{ $nextInstallment->due_date->translatedFormat('d F Y') }}
            </h4>

        </div>

        <div class="next-price">

            Rp {{ number_format($nextInstallment->amount,0,',','.') }}

        </div>

    </div>

    @endif

    {{-- ===============================
        COLLECTOR PENANGGUNG JAWAB
    =============================== --}}

    @if($loan->collector)

    <div class="collector-info-card">

        <div class="collector-avatar">

            <i class="fa-solid fa-user-tie"></i>

        </div>

        <div class="collector-detail">

            <small>Collector Penanggung Jawab</small>

            <h4>{{ $loan->collector->name }}</h4>

            <p>

                <i class="fa-solid fa-phone"></i>

                {{ $loan->collector->phone }}

            </p>

            <span>

                <i class="fa-solid fa-location-dot"></i>

                Wilayah {{ $loan->collector->area }}

            </span>

        </div>

    </div>

    @else

    <div class="collector-info-card waiting">

        <div class="collector-avatar">

            <i class="fa-solid fa-hourglass-half"></i>

        </div>

        <div class="collector-detail">

            <small>Collector</small>

            <h4>Belum Ditentukan</h4>

            <p>

                Collector akan ditugaskan setelah pinjaman disetujui Admin.

            </p>

        </div>

    </div>

    @endif

    <div class="loan-action">

        <a
            href="{{ route('loan.show',$loan->id) }}"
            class="btn-detail-loan">

            Lihat Detail Pinjaman

        </a>

    </div>

</div>