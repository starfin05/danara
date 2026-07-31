<aside class="sidebar">

    {{-- ===========================
        Logo
    ============================ --}}
    <div class="logo">
   <img src="{{ asset('assets/images/logo/logo-danara-icon.png') }}" alt="DANARA">
    <h2>DANARA</h2>
</div>
    {{-- ===========================
        Menu
    ============================ --}}
    <ul class="menu">

        {{-- Dashboard --}}
        <li>
            <a href="{{ route('admin.dashboard') }}"
               class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">

                <i class="fa-solid fa-house"></i>

                <span>Dashboard</span>

            </a>
        </li>

        {{-- Kelola Nasabah --}}
        <li>
            <a href="{{ route('admin.users') }}"
               class="{{ request()->routeIs('admin.users') || request()->routeIs('admin.user.detail') ? 'active' : '' }}">

                <i class="fa-solid fa-users"></i>

                <span>Kelola Nasabah</span>

            </a>
        </li>

        {{-- Kelola Collector --}}
        <li>
            <a href="{{ route('admin.collectors') }}"
               class="{{ request()->routeIs('admin.collectors') ? 'active' : '' }}">

                <i class="fa-solid fa-user-tie"></i>

                <span>Kelola Collector</span>

            </a>
        </li>

        {{-- Pengajuan Pinjaman --}}
        <li>
            <a href="{{ route('admin.dashboard') }}"
               class="{{ request()->routeIs('admin.loan.*') ? 'active' : '' }}">

                <i class="fa-solid fa-file-signature"></i>

                <span>Pengajuan Pinjaman</span>

            </a>
        </li>

        {{-- Jadwal Penagihan --}}
       <li>
    <a href="{{ route('admin.collection.schedule') }}"
       class="{{ request()->routeIs('admin.collection.schedule') ? 'active' : '' }}">

        <i class="fa-solid fa-calendar-check"></i>

        <span>Jadwal Penagihan</span>

    </a>
</li>
        {{-- Pembayaran --}}
        <li>
            <a
                href="{{ route('admin.payments') }}"
                class="{{ request()->routeIs('admin.payments') ? 'active' : '' }}">

                <i class="fa-solid fa-money-bill-wave"></i>

                <span>Pembayaran</span>

            </a>
        </li>

        {{-- Laporan --}}
<li>
    <a href="{{ route('admin.reports') }}"
       class="{{ request()->routeIs('admin.reports') ? 'active' : '' }}">

        <i class="fa-solid fa-chart-column"></i>

        <span>Laporan</span>

    </a>
</li>

        {{-- Profil --}}
       <li>
    <a href="{{ route('profile.edit') }}"
       class="{{ request()->routeIs('profile.edit') ? 'active' : '' }}">

        <i class="fa-solid fa-user"></i>
        <span>Profil</span>

      </a>
    </li>

    </ul>

    {{-- ===========================
        Logout
    ============================ --}}
    <form method="POST" action="{{ route('logout') }}">

        @csrf

        <button type="submit" class="logout-btn">

            <i class="fa-solid fa-right-from-bracket"></i>

            <span>Logout</span>

        </button>

    </form>

</aside>