<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konsultasi - SkabiCare</title>

    <!-- Bootstrap -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap"
          rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f3f7ff;
        }

        .navbar-brand {
            font-weight: 700;
            color: #0d6efd !important;
            font-size: 20px;
        }
    </style>
</head>
<body>

<!-- NAVBAR POLOS TANPA TOMBOL -->
<nav class="navbar navbar-light bg-white shadow-sm">
    <div class="container justify-content-center">
        <span class="navbar-brand">
             SkabiCare
        </span>
    </div>
</nav>

<div class="container mt-4 mb-5">
    <div class="container mt-4 mb-5">

    <!-- TOMBOL KEMBALI -->
    <div class="mb-3">
        <a href="{{ url('/') }}"
           class="btn btn-outline-primary btn-sm px-3"
           style="border-radius: 20px;">
            ← Kembali ke Home
        </a>
    </div>

    @yield('content')
</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
