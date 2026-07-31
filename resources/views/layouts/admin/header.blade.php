<header class="dashboard-header">

    <div class="header-left">

        <button class="menu-btn" id="sidebarToggle" type="button">
            <i class="fa-solid fa-bars"></i>
        </button>

        <h2>Dashboard Admin</h2>

    </div>

    <div class="header-right">

        <button class="notification-btn">

            <i class="fa-regular fa-bell"></i>

            <span class="notif-dot"></span>

        </button>

        <div class="header-user">

            <div class="header-avatar">

                {{ strtoupper(substr(Auth::user()->name,0,1)) }}

            </div>

            <div>

                <h4>{{ Auth::user()->name }}</h4>

                <small>Administrator</small>

            </div>

        </div>

    </div>

</header>