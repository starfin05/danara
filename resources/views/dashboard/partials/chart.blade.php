@if($hasLoan && $loan->status=='approved')

<section class="progress-card">

    <div class="progress-top">

        <div>

            <small>Progress Pembayaran</small>

            <h2>Pembayaran Cicilan</h2>

        </div>

        <span class="progress-status">
            {{ $progress }}%
        </span>

    </div>

    <div class="progress-circle-wrapper">

        <div class="circle-progress">

            <svg width="170" height="170">

                <circle
                    cx="85"
                    cy="85"
                    r="70"
                    class="circle-bg"/>

                <circle
                    cx="85"
                    cy="85"
                    r="70"
                    class="circle-value"
                    style="stroke-dashoffset: calc(440 - (440 * {{ $progress }}) / 100);"/>

            </svg>

            <div class="circle-text">

                <h1>{{ $progress }}%</h1>

                <small>Selesai</small>

            </div>

        </div>

    </div>

    <div class="progress-summary">

        <div class="summary-item">

            <h2>{{ $totalInstallment }}</h2>

            <small>Total Cicilan</small>

        </div>

        <div class="summary-item">

            <h2>{{ $paidInstallment }}</h2>

            <small>Sudah Dibayar</small>

        </div>

        <div class="summary-item">

            <h2>{{ $remainingInstallment }}</h2>

            <small>Sisa Cicilan</small>

        </div>

    </div>

</section>

@endif