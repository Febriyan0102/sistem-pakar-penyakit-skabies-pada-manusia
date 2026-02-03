<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Pasien - SkabiCare</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body {
            background-color: #f0f4f8;
            font-family: 'Poppins', sans-serif;
        }

        .login-container {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-card {
            width: 100%;
            max-width: 380px;
            background: #ffffff;
            padding: 30px 25px;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            transition: transform 0.2s;
        }

        .login-card:hover {
            transform: translateY(-3px);
        }

        /* Judul */
        .login-card h2 {
            text-align: center;
            color: #0d6efd;
            margin-bottom: 25px;
            font-weight: 600;
            font-size: 1.8rem; /* lebih kecil dari versi sebelumnya */
        }

        /* Input */
        .form-control {
            border-radius: 12px;
            padding: 10px 12px;
            font-size: 0.95rem; /* lebih kecil */
        }

        /* Tombol */
        .btn-login {
            width: 100%;
            background-color: #0d6efd;
            color: #fff;
            font-weight: 500;
            border-radius: 12px;
            padding: 10px;
            font-size: 0.95rem; /* lebih kecil */
            border: none;
            transition: background 0.3s, transform 0.2s;
        }

        .btn-login:hover {
            background-color: #0b5ed7;
            transform: translateY(-1px);
        }

        /* Error */
        .error-msg {
            background: #ffe2e2;
            color: #d60000;
            padding: 8px;
            border-radius: 10px;
            margin-bottom: 12px;
            font-size: 0.85rem; /* lebih kecil */
        }

        /* Link register */
        .register-link {
            text-align: center;
            margin-top: 12px;
            font-size: 0.85rem; /* lebih kecil */
        }

        .register-link a {
            color: #0d6efd;
            text-decoration: none;
            font-weight: 500;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        @media (max-width: 576px) {
            .login-card {
                padding: 25px 15px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">

            <h2>Login Pasien</h2>

            @if(session('error'))
                <div class="error-msg">{{ session('error') }}</div>
            @endif

            <form method="POST" action="{{ route('userpasien.login.submit') }}">
                @csrf

                <div class="mb-3">
                    <input type="email" name="email" class="form-control form-control-sm" placeholder="Email" required>
                </div>
                <div class="mb-3">
                    <input type="password" name="password" class="form-control form-control-sm" placeholder="Password" required>
                </div>

                <button type="submit" class="btn btn-login btn-sm">Masuk</button>
            </form>

            <div class="register-link">
                Belum punya akun? <a href="{{ route('userpasien.register') }}">Daftar Sekarang</a>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
