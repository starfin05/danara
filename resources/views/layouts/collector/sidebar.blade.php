<aside class="sidebar">

   <div class="sidebar-logo">
    <img src="{{ asset('assets/images/logo/logo-danara-icon.png') }}" alt="Danara">
    <h2>DANARA</h2>
    <span>Collector</span>
</div>

    <nav>

        <ul>

            <li>

                <a href="{{ route('collector.dashboard') }}"
                   class="{{ request()->routeIs('collector.dashboard') ? 'active' : '' }}">

                    <i class="fa-solid fa-house"></i>

                    Dashboard

                </a>

            </li>

            <li>

                <a href="{{ route('collector.customers') }}"
                   class="{{ request()->routeIs('collector.customers') || request()->routeIs('collector.loan.show') ? 'active' : '' }}">

                    <i class="fa-solid fa-users"></i>

                    Nasabah Saya

                </a>

            </li>

          <li>
    <a href="{{ route('collector.collection.today') }}"
       class="{{ request()->routeIs('collector.collection.today') ? 'active' : '' }}">

        <i class="fa-solid fa-calendar-days"></i>

        Penagihan Hari Ini

    </a>
</li>
            <li>

                <a href="{{ route('collector.payments') }}"
                   class="{{ request()->routeIs('collector.payments') || request()->routeIs('collector.payment.detail') ? 'active' : '' }}">

                    <i class="fa-solid fa-money-bill-wave"></i>

                    Pembayaran Masuk

                </a>

            </li>

          <li>
    <a href="{{ route('collector.collection.history') }}"
       class="{{ request()->routeIs('collector.collection.history') ? 'active' : '' }}">

        <i class="fa-solid fa-clock-rotate-left"></i>

        Riwayat Penagihan

    </a>
</li>

            <li>

                <a href="{{ route('profile.edit') }}">

                    <i class="fa-solid fa-user"></i>

                    Profil

                </a>

            </li>

        </ul>

    </nav>

    <form action="{{ route('logout') }}"
          method="POST">

        @csrf

        <button type="submit" class="logout-btn">

            <i class="fa-solid fa-right-from-bracket"></i>

            Logout

        </button>

    </form>

</aside>