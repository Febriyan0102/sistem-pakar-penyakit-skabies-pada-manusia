<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Sistem Pakar Skabies</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- AdminLTE -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/admin-lte/3.2.0/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/css/all.min.css">
</head>

<body class="hold-transition sidebar-mini">
<div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav ml-auto">
            <li class="nav-item">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-danger btn-sm">Logout</button>
                </form>
            </li>
        </ul>
    </nav>

    <!-- Sidebar -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="{{ route('admin.dashboard') }}" class="brand-link text-center">
            <span class="brand-text font-weight-bold">Admin Skabies</span>
        </a>

        <div class="sidebar">
            <nav class="mt-3">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview">

                    <li class="nav-item">
                        <a href="{{ route('home') }}" class="nav-link">
                            <i class="nav-icon fas fa-home"></i>
                            <p>Halaman Utama</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('admin.dashboard') }}" class="nav-link">
                            <i class="nav-icon fas fa-th-large"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-header">MENU UTAMA</li>

                    <li class="nav-item">
                        <a href="{{ route('gejala.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-stethoscope"></i>
                            <p>Data Gejala</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('penyakit.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-virus"></i>
                            <p>Data Penyakit</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('rules.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-list-alt"></i>
                            <p>Data Rules</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('diagnosa.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-file-medical"></i>
                            <p>Laporan Diagnosa</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('admin.konsultasi.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-notes-medical"></i>
                            <p>Konsultasi</p>
                        </a>
                    </li>

                </ul>
            </nav>
        </div>
    </aside>

    <!-- CONTENT -->
    <div class="content-wrapper p-4">
        @yield('content')
    </div>

</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/admin-lte/3.2.0/js/adminlte.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/js/all.min.js"></script>
</body>
</html>
