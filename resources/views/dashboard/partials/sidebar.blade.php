<aside class="sidebar">

    {{-- ===========================
        LOGO
    ============================ --}}
    <div class="logo">

      <img src="{{ asset('assets/images/logo/logo-danara-icon.png') }}" alt="DANARA">

        <h2>DANARA</h2>

        <span>Nasabah</span>

    </div>

    {{-- ===========================
        MENU NASABAH
    ============================ --}}
    <ul class="menu">

        <li>
            <a href="{{ route('dashboard') }}"
               class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-house"></i>
                Dashboard
            </a>
        </li>

        <li>
            <a href="{{ route('loan.index') }}"
               class="{{ request()->routeIs('loan.*') ? 'active' : '' }}">
                <i class="fa-solid fa-hand-holding-dollar"></i>
                Ajukan Pinjaman
            </a>
        </li>

        <li>
            <a href="{{ route('installments.index') }}"
               class="{{ request()->routeIs('installments.*') ? 'active' : '' }}">
                <i class="fa-solid fa-wallet"></i>
                Pembayaran
            </a>
        </li>

        <li>
            <a href="{{ route('loan.show', $loan->id ?? 1) }}">
                <i class="fa-solid fa-file-invoice-dollar"></i>
                Tagihan
            </a>
        </li>

        <li>
    <a href="{{ route('payments.index') }}"
       class="{{ request()->routeIs('payments.index') || request()->routeIs('payments.show') ? 'active' : '' }}">
                Riwayat
            </a>
        </li>

        <li>
            <a href="{{ route('profile.edit') }}"
               class="{{ request()->routeIs('profile.*') ? 'active' : '' }}">
                <i class="fa-solid fa-user"></i>
                Profil
            </a>
        </li>

    </ul>

    {{-- ===========================
        LOGOUT
    ============================ --}}
    <form method="POST" action="{{ route('logout') }}">

        @csrf

        <button type="submit" class="logout-btn">

            <i class="fa-solid fa-right-from-bracket"></i>

            Logout

        </button>

    </form>

</aside>