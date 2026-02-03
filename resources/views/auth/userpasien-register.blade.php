<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Pasien</title>
    <style>
        body {
            background: #f3f7ff;
            font-family: 'Poppins', sans-serif;
        }
        .register-card {
            max-width: 400px;
            margin: 60px auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.08);
        }
        .register-card h3 {
            color: #0d6efd;
            text-align: center;
            margin-bottom: 20px;
            font-weight: 700;
        }
        .form-control {
            border-radius: 12px;
            padding: 12px 15px;
            margin-bottom: 15px;
            border: 1px solid #ced4da;
            width: 100%;
        }
        .btn-register {
            width: 100%;
            background-color: #0d6efd;
            color: #fff;
            font-weight: 600;
            border-radius: 12px;
            padding: 12px;
            transition: 0.3s;
            border: none;
            cursor: pointer;
        }
        .btn-register:hover {
            background-color: #0b5ed7;
        }
        .error-msg {
            background: #ffe2e2;
            color: #d60000;
            padding: 10px;
            border-radius: 10px;
            margin-bottom: 10px;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="register-card">
        <h3>Register Pasien</h3>

        @if ($errors->any())
            <div class="error-msg">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('userpasien.register.submit') }}">
            @csrf
            <input type="text" name="nama" class="form-control" placeholder="Nama Lengkap" required>
            <input type="email" name="email" class="form-control" placeholder="Email" required>
            <input type="password" name="password" class="form-control" placeholder="Password" required>
            <input type="password" name="password_confirmation" class="form-control" placeholder="Konfirmasi Password" required>

            <button type="submit" class="btn-register">Daftar</button>
        </form>

        <div class="register-link" style="text-align:center;margin-top:12px;">
            Sudah punya akun? <a href="{{ route('userpasien.login') }}">Login Sekarang</a>
        </div>
    </div>
</body>
</html>
