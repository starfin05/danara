<header class="dashboard-header">

    <div class="header-left">

        <div class="page-title">
            <i class="fa-solid fa-chart-line"></i>
            <div>
                <h2>Dashboard</h2>
                <p>Selamat datang kembali 👋</p>
            </div>
        </div>

    </div>

    <div class="header-right">

        <button class="notif-btn">
            <i class="fa-regular fa-bell"></i>
            <span>3</span>
        </button>

        <div class="user-box">

            <div class="avatar">
                {{ strtoupper(substr(Auth::user()->name,0,1)) }}
            </div>

            <div class="user-info">
                <strong>{{ Auth::user()->name }}</strong>
                <small>Nasabah</small>
            </div>

        </div>

    </div>

</header>