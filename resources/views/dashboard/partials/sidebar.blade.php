<aside class="sidebar">

    <div class="sidebar-top">

      <img src="{{ asset('assets/images/logo/logo-danara.png') }}" alt="Danara">

    </div>

    <nav class="sidebar-menu">

    <a href="{{ route('dashboard') }}" class="active">
        <i class="fa-solid fa-house"></i>
        <span>Dashboard</span>
    </a>

    <a href="#">
        <i class="fa-solid fa-wallet"></i>
        <span>Ajukan Pinjaman</span>
    </a>

    <a href="#">
        <i class="fa-solid fa-money-bill-wave"></i>
        <span>Pembayaran</span>
    </a>

    <a href="#">
        <i class="fa-solid fa-file-invoice"></i>
        <span>Tagihan</span>
    </a>

    <a href="#">
        <i class="fa-solid fa-clock-rotate-left"></i>
        <span>Riwayat</span>
    </a>

    <a href="#">
        <i class="fa-solid fa-user"></i>
        <span>Profil</span>
    </a>

    <form method="POST" action="{{ route('logout') }}">
        @csrf

        <button type="submit" class="logout-btn">
            <i class="fa-solid fa-right-from-bracket"></i>
            Logout
        </button>

    </form>

</nav>

   
</aside>