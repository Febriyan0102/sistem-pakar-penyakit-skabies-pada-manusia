<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pakar Skabies</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/css/all.min.css">

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f8f9fa;
            color: #1f2937;
        }
        /* Sidebar Admin */
        .sidebar {
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            width: 220px;
            background-color: #2e3a46;
            color: white;
            padding-top: 20px;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 10px 20px;
            border-radius: 6px;
            margin-bottom: 4px;
        }
        .sidebar a.active, .sidebar a:hover {
            background-color: #3b5360;
        }
        .sidebar .nav-header {
            font-size: 0.75rem;
            text-transform: uppercase;
            padding: 10px 20px 0 20px;
            color: #a0aec0;
        }
        .content-wrapper {
            margin-left: 0;
            padding: 20px;
        }
        @media(min-width: 992px) {
            .content-wrapper {
                margin-left: 220px;
            }
        }
    </style>
</head>
<body>

    @auth
        <!-- Sidebar Admin -->
        <div class="sidebar">
            <h4 class="text-center mb-4">Admin Skabies</h4>
            <ul class="nav flex-column">
                <!-- Halaman Utama -->
                <li class="nav-header">Halaman Utama</li>
                <li>
                    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">
                        <i class="fas fa-globe"></i> Halaman Utama
                    </a>
                </li>

                <!-- Dashboard -->
                <li class="nav-header mt-3">Dashboard</li>
                <li>
                    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                </li>

                <!-- Data Master -->
                <li class="nav-header mt-3">Data Master</li>
                <li>
                    <a href="{{ route('gejala.index') }}" class="{{ request()->routeIs('gejala.*') ? 'active' : '' }}">
                        <i class="fas fa-stethoscope"></i> Data Gejala
                    </a>
                </li>
                <li>
                    <a href="{{ route('penyakit.index') }}" class="{{ request()->routeIs('penyakit.*') ? 'active' : '' }}">
                        <i class="fas fa-virus"></i> Data Penyakit
                    </a>
                </li>
                <li>
                    <a href="{{ route('rules.index') }}" class="{{ request()->routeIs('rules.*') ? 'active' : '' }}">
                        <i class="fas fa-list-alt"></i> Data Rules
                    </a>
                </li>
                <li>
                    <a href="{{ route('diagnosa.index') }}" class="{{ request()->routeIs('diagnosa.*') ? 'active' : '' }}">
                        <i class="fas fa-file-medical"></i> Laporan Diagnosa
                    </a>
                </li>

                <!-- Logout -->
                <li class="mt-4">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-secondary w-100"><i class="fas fa-sign-out-alt"></i> Logout</button>
                    </form>
                </li>
            </ul>
        </div>
    @endauth

    <!-- Konten -->
    <div class="content-wrapper">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
