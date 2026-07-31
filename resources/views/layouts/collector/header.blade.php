<header class="dashboard-header">

    <div>

        <h1>@yield('title')</h1>

        <small>Kelola penagihan nasabah</small>

    </div>

    <div class="header-right">

        <button class="notification-btn">

            <i class="fa-regular fa-bell"></i>

        </button>

        <div class="user-info">

            <div class="avatar">

                {{ strtoupper(substr(Auth::user()->name,0,1)) }}

            </div>

            <div>

                <strong>{{ Auth::user()->name }}</strong>

                <small>Collector</small>

            </div>

        </div>

    </div>

</header>