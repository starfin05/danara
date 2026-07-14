<div class="login-right">

    <div class="login-card">

        <h2>Masuk</h2>

        <p>Silakan login ke akun Anda.</p>

        <form method="POST" action="{{ route('login') }}">

            @csrf

            <div class="input-group">

                <label>Email</label>

                <div class="input-wrapper">

                    <i class="fa-regular fa-envelope input-icon"></i>

                    <input
                        type="email"
                        name="email"
                        placeholder="Masukkan email"
                        required>

                </div>

            </div>

            <div class="input-group">

                <label>Password</label>

                <div class="input-wrapper">

                    <i class="fa-solid fa-lock input-icon"></i>

                    <input
                        id="password"
                        type="password"
                        name="password"
                        placeholder="Masukkan password"
                        required>

                    <button
                        type="button"
                        class="toggle-password"
                        data-target="password">

                        <i class="fa-regular fa-eye"></i>

                    </button>

                </div>

            </div>

            <div class="login-option">

                <label>

                    <input type="checkbox">

                    Ingat Saya

                </label>

                <a href="{{ route('password.request') }}">

                    Lupa Password?

                </a>

            </div>

            <button class="btn-login">

                Masuk

            </button>

        </form>

        <div class="register-link">

            Belum punya akun?

            <a href="{{ route('register') }}">

                Daftar Sekarang

            </a>

        </div>

    </div>

</div>