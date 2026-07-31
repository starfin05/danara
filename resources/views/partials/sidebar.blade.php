<aside class="sidebar">

    <div class="sidebar-top">

        <img
            src="{{ asset('assets/images/logo/logo-danara.png') }}"
            alt="DANARA"
            class="sidebar-logo">

    </div>

    <nav class="sidebar-menu">

        <a href="{{ route('dashboard') }}" class="menu-item">
            <span>🏠</span>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('loan.index') }}" class="menu-item">
            <span>💰</span>
            <span>Ajukan Pinjaman</span>
        </a>

        <a href="{{ route('installments.index') }}" class="menu-item">
            <span>📋</span>
            <span>Tagihan Saya</span>
        </a>

        <a href="{{ route('payments.index') }}" class="menu-item">
            <span>📄</span>
            <span>Riwayat Transaksi</span>
        </a>

        <a href="{{ route('profile.edit') }}" class="menu-item">
            <span>👤</span>
            <span>Profil</span>
        </a>

        <a href="#" class="menu-item">
            <span>⚙️</span>
            <span>Pengaturan</span>
        </a>

    </nav>

    <div class="sidebar-bottom">

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button class="logout-btn">

                🚪 Logout

            </button>

        </form>

    </div>

</aside>