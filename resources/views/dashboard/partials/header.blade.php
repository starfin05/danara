<header class="dashboard-header">

    {{-- ===========================================
        LEFT
    ============================================ --}}
    <div class="header-left">

        <button class="menu-btn">

            <i class="fa-solid fa-bars"></i>

        </button>

        <div>

            @if(auth()->user()->role == 'admin')

                <h2>Dashboard Admin</h2>

                <small>
                    Kelola seluruh aktivitas DANARA
                </small>

            @elseif(auth()->user()->role == 'collector')

                <h2>Dashboard Collector</h2>

                <small>
                    Kelola penagihan nasabah
                </small>

            @else

                <h2>Dashboard Nasabah</h2>

                <small>
                    Selamat datang kembali
                </small>

            @endif

        </div>

    </div>

    {{-- ===========================================
        RIGHT
    ============================================ --}}
    <div class="header-right">

        {{-- Notifikasi --}}
        <button class="notification-btn">

            <i class="fa-regular fa-bell"></i>

            <span class="notif-dot"></span>

        </button>

        {{-- User --}}
        <div class="header-user">

            <div class="header-avatar">

                {{ strtoupper(substr(Auth::user()->name,0,1)) }}

            </div>

            <div class="header-info">

                <h4>

                    {{ Auth::user()->name }}

                </h4>

                <small>

                    {{ ucfirst(Auth::user()->role) }}

                </small>

            </div>

        </div>

    </div>

</header>