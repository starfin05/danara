<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Login | DANARA</title>

  @vite([
    'resources/css/app.css',
    'resources/css/auth/login.css',
    'resources/js/app.js'
])
</head>

<body>

    <div class="login-page">

        @include('auth.auth-brand')

        @include('auth.auth-card')

    </div>

</body>

</html>