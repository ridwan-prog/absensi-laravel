<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login | Sistem Absensi</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        html, body {
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
            background: #f4f7fb;
        }

        /* FULL SCREEN WRAPPER */
        .login-container {
            width: 100vw;
            height: 100vh;
            display: flex;
        }

        /* LEFT */
        .login-left {
            width: 50%;
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            color: #fff;
            padding: 80px 70px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .company {
            font-size: 13px;
            letter-spacing: 1px;
            opacity: .9;
            margin-bottom: 40px;
        }

        .login-left h1 {
            font-size: 42px;
            font-weight: 600;
            margin: 0;
        }

        .login-left p {
            margin-top: 25px;
            font-size: 15px;
            line-height: 1.7;
            max-width: 420px;
            opacity: .95;
        }

        /* RIGHT */
        .login-right {
            width: 50%;
            background: #fff;
            padding: 80px 90px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-right h3 {
            margin: 0;
            font-weight: 600;
            font-size: 24px;
        }

        .login-right .desc {
            font-size: 14px;
            color: #6b7280;
            margin: 10px 0 35px;
        }

        .alert {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            font-size: 14px;
            display: block;
            margin-bottom: 8px;
        }

        .form-group input {
            width: 100%;
            padding: 14px 16px;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
            font-size: 14px;
            outline: none;
        }

        .form-group input:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 2px rgba(59,130,246,.15);
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            border-radius: 14px;
            border: none;
            background: #3b82f6;
            color: #fff;
            font-size: 15px;
            font-weight: 500;
            cursor: pointer;
            margin-top: 10px;
        }

        .btn-login:hover {
            background: #2563eb;
        }

        .register-text {
            text-align: center;
            margin-top: 22px;
            font-size: 14px;
            color: #6b7280;
        }

        .register-text a {
            color: #3b82f6;
            text-decoration: none;
            font-weight: 500;
        }

        .register-text a:hover {
            text-decoration: underline;
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .login-container {
                flex-direction: column;
            }

            .login-left,
            .login-right {
                width: 100%;
                padding: 60px 40px;
            }

            .login-left {
                text-align: center;
            }

            .login-left p {
                margin-left: auto;
                margin-right: auto;
            }
        }
    </style>
</head>

<body>

<div class="login-container">

    <!-- LEFT -->
    <div class="login-left">
        <div class="company">SISTEM ABSENSI</div>
        <h1>WELCOME BACK</h1>
        <p>
            Selamat datang kembali. Silakan login untuk melanjutkan
            dan mengelola aktivitas absensi dinas luar Anda.
        </p>
    </div>

    <!-- RIGHT -->
    <div class="login-right">
        <h3>Login Account</h3>
        <p class="desc">Masukkan email dan password Anda</p>

        @if(session('error'))
            <div class="alert">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.process') }}">
            @csrf

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>

            <button type="submit" class="btn-login">Login</button>

            <p class="register-text">
                Belum punya akun?
                <a href="{{ route('register') }}">Register</a>
            </p>
        </form>
    </div>

</div>

</body>
</html>
