<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register | Sistem Absensi</title>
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

        .register-container {
            width: 100vw;
            height: 100vh;
            display: flex;
        }

        .register-left {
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

        .register-left h1 {
            font-size: 42px;
            font-weight: 600;
            margin: 0;
        }

        .register-left p {
            margin-top: 25px;
            font-size: 15px;
            line-height: 1.7;
            max-width: 420px;
            opacity: .95;
        }

        .register-right {
            width: 50%;
            background: #fff;
            padding: 80px 90px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .register-right h3 {
            margin: 0;
            font-weight: 600;
            font-size: 24px;
        }

        .register-right .desc {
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

        .btn-register {
            width: 100%;
            padding: 14px;
            border-radius: 14px;
            border: none;
            background: #10b981;
            color: #fff;
            font-size: 15px;
            font-weight: 500;
            cursor: pointer;
            margin-top: 10px;
        }

        .btn-register:hover {
            background: #059669;
        }

        .login-text {
            text-align: center;
            margin-top: 22px;
            font-size: 14px;
            color: #6b7280;
        }

        .login-text a {
            color: #3b82f6;
            text-decoration: none;
            font-weight: 500;
        }

        .login-text a:hover {
            text-decoration: underline;
        }

        @media (max-width: 900px) {
            .register-container {
                flex-direction: column;
            }

            .register-left,
            .register-right {
                width: 100%;
                padding: 60px 40px;
            }

            .register-left {
                text-align: center;
            }

            .register-left p {
                margin-left: auto;
                margin-right: auto;
            }
        }
    </style>
</head>

<body>

<div class="register-container">

    <!-- LEFT -->
    <div class="register-left">
        <div class="company">SISTEM ABSENSI</div>
        <h1>WELCOME</h1>
        <p>
            Buat akun baru untuk mengakses sistem absensi.
            Masukkan data Anda dengan benar agar akun dapat aktif.
        </p>
    </div>

    <!-- RIGHT -->
    <div class="register-right">
        <h3>Register Account</h3>
        <p class="desc">Masukkan informasi Anda</p>

        @if(session('error'))
            <div class="alert">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('register.process') }}">
            @csrf

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>

            <div class="form-group">
                <label>Konfirmasi Password</label>
                <input type="password" name="password_confirmation" required>
            </div>

            <button type="submit" class="btn-register">Daftar</button>

            <p class="login-text">
                Sudah punya akun?
                <a href="{{ route('login') }}">Login</a>
            </p>
        </form>
    </div>

</div>

</body>
</html>