<div class="login-card">

    <h2>Daftar</h2>

    <p>Buat akun DANARA untuk mulai menggunakan layanan.</p>

    <form method="POST" action="{{ route('register') }}">
        @csrf
        @if ($errors->any())
    <div style="background:#ffe5e5;padding:15px;border-radius:10px;margin-bottom:20px;color:red;">
        <ul style="margin:0;padding-left:20px;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

        <!-- Nama -->
        <div class="input-group">

            <label>Nama Lengkap</label>

            <div class="input-wrapper">

                <svg class="input-icon"
                     xmlns="http://www.w3.org/2000/svg"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke-width="1.8"
                     stroke="currentColor">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M15.75 6.75a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0ZM4.5 20.118a7.5 7.5 0 0115 0"/>
                </svg>

                <input
                    type="text"
                    name="name"
                    placeholder="Masukkan nama lengkap">

            </div>

        </div>

        <!-- Email -->
        <div class="input-group">

            <label>Email</label>

            <div class="input-wrapper">

                <svg class="input-icon"
                     xmlns="http://www.w3.org/2000/svg"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke-width="1.8"
                     stroke="currentColor">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25H4.5a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5H4.5A2.25 2.25 0 0 0 2.25 6.75m19.5 0-8.69 5.52a2.25 2.25 0 0 1-2.12 0L2.25 6.75"/>
                </svg>

                <input
                    type="email"
                    name="email"
                    placeholder="Masukkan email">

            </div>

        </div>

        <!-- Nomor HP -->
        <div class="input-group">

            <label>Nomor HP</label>

            <div class="input-wrapper">

                <svg class="input-icon"
                     xmlns="http://www.w3.org/2000/svg"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke-width="1.8"
                     stroke="currentColor">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M2.25 6.75C2.25 5.50736 3.25736 4.5 4.5 4.5H6.27879C6.91873 4.5 7.47825 4.93565 7.6359 5.55587L8.45143 8.76312C8.59197 9.31582 8.37919 9.89794 7.91508 10.2317L6.59873 11.1775C7.56696 13.6437 9.35634 15.433 11.8225 16.4013L12.7683 15.0849C13.1021 14.6208 13.6842 14.408 14.2369 14.5486L17.4441 15.3641C18.0644 15.5218 18.5 16.0813 18.5 16.7212V18.5C18.5 19.7426 17.4926 20.75 16.25 20.75H15C8.7868 20.75 3.75 15.7132 3.75 9.5V8.25C3.75 7.00736 4.75736 6 6 6"/>
                </svg>

                <input
                    type="text"
                    name="phone"
                    placeholder="08xxxxxxxxxx">

            </div>

        </div>

        <!-- Password -->
        <div class="input-group">

            <label>Password</label>

            <div class="input-wrapper">

                <svg class="input-icon"
                     xmlns="http://www.w3.org/2000/svg"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke-width="1.8"
                     stroke="currentColor">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M16.5 10.5V7.875a4.5 4.5 0 1 0-9 0V10.5m-.75 0h10.5A2.25 2.25 0 0119.5 12.75v6A2.25 2.25 0 0117.25 21H6.75A2.25 2.25 0 014.5 18.75v-6A2.25 2.25 0 016.75 10.5Z"/>
                </svg>

                <input
                    id="password"
                    type="password"
                    name="password"
                    placeholder="Masukkan password">

                <button
                    type="button"
                    class="toggle-password"
                    data-target="password">

                    <i class="fa-regular fa-eye"></i>

                </button>

            </div>

        </div>

        <!-- Konfirmasi Password -->
        <div class="input-group">

            <label>Konfirmasi Password</label>

            <div class="input-wrapper">

                <svg class="input-icon"
                     xmlns="http://www.w3.org/2000/svg"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke-width="1.8"
                     stroke="currentColor">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M16.5 10.5V7.875a4.5 4.5 0 1 0-9 0V10.5m-.75 0h10.5A2.25 2.25 0 0119.5 12.75v6A2.25 2.25 0 0117.25 21H6.75A2.25 2.25 0 014.5 18.75v-6A2.25 2.25 0 016.75 10.5Z"/>
                </svg>

                <input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    placeholder="Ulangi password">

                <button
                    type="button"
                    class="toggle-password"
                    data-target="password_confirmation">

                    <i class="fa-regular fa-eye"></i>

                </button>

            </div>

        </div>

        <button class="btn-login">
            Daftar
        </button>

    </form>

    <p class="register-link">
        Sudah punya akun?
        <a href="{{ route('login') }}">
            Masuk Sekarang
        </a>
    </p>

</div>