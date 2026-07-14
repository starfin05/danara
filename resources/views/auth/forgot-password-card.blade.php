<div class="login-card">

    <h2>Lupa Password</h2>

    <p>
        Masukkan email akun Anda. Kami akan mengirimkan link untuk mengatur ulang password.
    </p>

    <form method="POST" action="{{ route('password.email') }}">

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

        <button class="btn-login">

            Kirim Link Reset

        </button>

    </form>

    <p class="register-link">

        Ingat password?

        <a href="{{ route('login') }}">

            Kembali ke Login

        </a>

    </p>

</div>