<aside class="sidebar">

    <div class="sidebar-top">

        <img
            src="{{ asset('assets/images/logo/logo-danara.png') }}"
            alt="DANARA"
            class="sidebar-logo">

    </div>

    <nav class="sidebar-menu">

        <a href="{{ route('dashboard') }}" class="menu-item active">
            <span>🏠</span>
            <span>Dashboard</span>
        </a>

        <a href="#" class="menu-item">
            <span>💳</span>
            <span>Pinjaman</span>
        </a>

        <a href="#" class="menu-item">
            <span>📄</span>
            <span>Transaksi</span>
        </a>

        <a href="#" class="menu-item">
            <span>👤</span>
            <span>Profil</span>
        </a>

        <a href="#" class="menu-item">
            <span>⚙</span>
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