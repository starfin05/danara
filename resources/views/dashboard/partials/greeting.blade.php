<div class="dashboard-greeting">

    <div class="greeting-left">

        <div class="avatar-circle">
            {{ strtoupper(substr(Auth::user()->name,0,1)) }}
        </div>

        <div>

            <h2>
                Halo, {{ Auth::user()->name }} 👋
            </h2>

            <p>
                Selamat datang kembali!
            </p>

        </div>

    </div>

</div>
