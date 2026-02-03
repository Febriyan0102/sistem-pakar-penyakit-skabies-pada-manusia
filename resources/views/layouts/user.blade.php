<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkabiCare - Sistem Pakar Skabies</title>

    <link rel="stylesheet" 
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    {{-- Google Font --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f3f7ff;
        }
        .navbar-brand {
            font-weight: 700;
        }
        footer {
            background: #0d6efd;
            color: white;
            padding: 12px;
            text-align: center;
            margin-top: 40px;
        }
        .hero-bg {
            background: url('https://i.ibb.co/4Kvpt6n/hospital-bg.png');
            background-size: cover;
            background-repeat: no-repeat;
        }
    </style>

</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container">
        <a class="navbar-brand text-primary" href="/">
            🩺 SkabiCare
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto fw-semibold">
                <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('konsultasi.index') }}">Konsultasi</a></li>
                <li class="nav-item"><a class="nav-link" href="/tentang">Tentang Skabies</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-4 mb-5">
    @yield('content')
</div>

<footer>
    © {{ date('Y') }} SkabiCare | Sistem Pakar Diagnosa Penyakit Skabies
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
