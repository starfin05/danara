<div class="collector-stats">

    <div class="stat-card">

        <small>Nasabah Saya</small>

        <h2>{{ $totalCustomers }}</h2>

    </div>

    <div class="stat-card">

        <small>Jatuh Tempo Hari Ini</small>

        <h2>{{ $todayBills }}</h2>

    </div>

    <div class="stat-card">

        <small>Menunggak</small>

        <h2>{{ $lateBills }}</h2>

    </div>

    <div class="stat-card success">

        <small>Lunas Hari Ini</small>

        <h2>{{ $paidToday }}</h2>

    </div>

</div>