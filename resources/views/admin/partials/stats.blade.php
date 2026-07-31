<div class="admin-stats">

    <div class="stat-card blue">

        <i class="fa-solid fa-users"></i>

        <div>

            <span>Total Nasabah</span>

            <h2>{{ $totalUsers }}</h2>

        </div>

    </div>

    <div class="stat-card orange">

        <i class="fa-solid fa-hourglass-half"></i>

        <div>

            <span>Pending</span>

            <h2>{{ $pendingLoans->count() }}</h2>

        </div>

    </div>

    <div class="stat-card green">

        <i class="fa-solid fa-circle-check"></i>

        <div>

            <span>Approved</span>

            <h2>{{ $approvedLoans }}</h2>

        </div>

    </div>

    <div class="stat-card red">

        <i class="fa-solid fa-circle-xmark"></i>

        <div>

            <span>Rejected</span>

            <h2>{{ $rejectedLoans }}</h2>

        </div>

    </div>

    <div class="stat-card purple">

        <i class="fa-solid fa-wallet"></i>

        <div>

            <span>Dana Keluar</span>

            <h2>Rp {{ number_format($totalLoanAmount,0,',','.') }}</h2>

        </div>

    </div>

</div>