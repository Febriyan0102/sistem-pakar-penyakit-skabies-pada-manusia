<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Pakar Skabies</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        .fade-up {
            animation: fadeUp 0.9s ease-out both;
        }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="bg-slate-950 text-slate-100 overflow-x-hidden">

<!-- NAVBAR -->
<nav class="fixed w-full top-0 z-50 bg-slate-950/80 backdrop-blur border-b border-slate-800">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <div class="flex items-center gap-2 font-bold text-lg">
            <i class="bi bi-shield-check text-blue-400"></i>
            Skabicare
        </div>

        <!-- LOGIN / LOGOUT BUTTONS -->
        <div class="flex gap-3">
            @auth('userpasien')
            <form method="POST" action="{{ route('userpasien.logout') }}">
                @csrf
                <button
                    class="group px-4 py-2 rounded-xl bg-slate-900 border border-slate-700
                           text-slate-300 text-sm font-medium hover:border-red-500
                           hover:text-red-400 hover:bg-slate-800 transition-all duration-300">
                    <span class="flex items-center gap-2">
                        <i class="bi bi-box-arrow-right text-red-400 opacity-70 group-hover:opacity-100 transition"></i>
                        Logout User
                    </span>
                </button>
            </form>
            @endauth

            @auth
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    class="group px-4 py-2 rounded-xl bg-slate-900 border border-slate-700
                           text-slate-300 text-sm font-medium hover:border-red-500
                           hover:text-red-400 hover:bg-slate-800 transition-all duration-300">
                    <span class="flex items-center gap-2">
                        <i class="bi bi-box-arrow-right text-red-400 opacity-70 group-hover:opacity-100 transition"></i>
                        Logout Admin
                    </span>
                </button>
            </form>
            @endauth
        </div>
    </div>
</nav>

<!-- HERO -->
<section class="pt-40 pb-32 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-blue-600/20 via-transparent to-purple-600/20"></div>

    <div class="relative max-w-7xl mx-auto px-6 grid lg:grid-cols-2 gap-16 items-center fade-up">
        <!-- TEXT -->
        <div>
            <span class="inline-block px-4 py-1 mb-6 text-sm rounded-full bg-blue-600/10 text-blue-400 border border-blue-500/20">
                Sistem Pakar diagnosa penyakit skabies pada manusia Berbasis Web
            </span>

            <h1 class="text-5xl font-extrabold leading-tight">
                Diagnosa Penyakit <span class="text-blue-400">Skabies</span>
            </h1>

            <p class="mt-6 text-lg text-slate-400 max-w-xl">
                Sistem pakar berbasis metode <b>Forward Chaining</b> untuk membantu diagnosa awal penyakit skabies pada manusia  secara online.
            </p>

            <!-- Tombol Mulai Diagnosa -->
            @auth('userpasien')
            <a href="{{ route('konsultasi.index') }}"
               class="inline-flex items-center gap-2 mt-10 px-8 py-4 rounded-xl
                      bg-blue-600 hover:bg-blue-700 hover:shadow-lg
                      hover:shadow-blue-500/30 transition duration-300 font-semibold">
                Mulai Diagnosa
                <i class="bi bi-arrow-right"></i>
            </a>
            @else
            <button onclick="openModalUser()"
               class="inline-flex items-center gap-2 mt-10 px-8 py-4 rounded-xl
                      bg-blue-600 hover:bg-blue-700 hover:shadow-lg
                      hover:shadow-blue-500/30 transition duration-300 font-semibold">
                Mulai Diagnosa
                <i class="bi bi-arrow-right"></i>
            </button>
            @endauth
        </div>

        <!-- IMAGE -->
        <div class="relative max-w-md mx-auto">
            <div class="absolute inset-0 bg-blue-600/20 blur-3xl rounded-full"></div>
            <img src="{{ asset('images/skabies.jpg') }}"
                 class="relative rounded-2xl border border-slate-800 opacity-70 grayscale shadow-xl
                        aspect-[4/3] object-cover">
        </div>
    </div>
</section>

<!-- KEUNGGULAN -->
<section class="py-28">
    <div class="max-w-7xl mx-auto px-6 text-center fade-up">
        <h2 class="text-4xl font-bold mb-4">Keunggulan Sistem</h2>
        <p class="text-slate-400 mb-16">
            Dirancang untuk diagnosa awal yang cepat dan sistematis
        </p>

        <div class="grid md:grid-cols-3 gap-10">
            <div class="bg-slate-900 p-8 rounded-2xl border border-slate-800 hover:border-blue-500 transition">
                <i class="bi bi-lightning-charge text-3xl text-blue-400"></i>
                <h3 class="mt-4 font-semibold text-xl">Cepat</h3>
                <p class="text-slate-400 mt-2">Hasil diagnosa dalam menit</p>
            </div>

            <div class="bg-slate-900 p-8 rounded-2xl border border-slate-800 hover:border-blue-500 transition">
                <i class="bi bi-diagram-3 text-3xl text-blue-400"></i>
                <h3 class="mt-4 font-semibold text-xl">Sistematis</h3>
                <p class="text-slate-400 mt-2">Metode Forward Chaining</p>
            </div>

            <div class="bg-slate-900 p-8 rounded-2xl border border-slate-800 hover:border-blue-500 transition">
                <i class="bi bi-shield-lock text-3xl text-blue-400"></i>
                <h3 class="mt-4 font-semibold text-xl">Aman</h3>
                <p class="text-slate-400 mt-2">Data pengguna terlindungi</p>
            </div>
        </div>
    </div>
</section>

<!-- CARA MENGGUNAKAN SISTEM -->
<section class="py-28 bg-slate-900">
    <div class="max-w-7xl mx-auto px-6 text-center fade-up">
        <h2 class="text-4xl font-bold mb-4 text-white">Cara Menggunakan Sistem</h2>
        <p class="text-slate-400 mb-16 max-w-2xl mx-auto">
            Ikuti langkah-langkah sederhana ini untuk mendapatkan diagnosa awal penyakit Skabies.
        </p>

        <div class="grid md:grid-cols-3 gap-10 text-left">
            <div class="bg-slate-800 p-8 rounded-2xl border border-slate-700 hover:border-blue-500 transition">
                <div class="flex items-center justify-center mb-4 w-12 h-12 rounded-full bg-blue-600 text-white text-lg font-bold">1</div>
                <h3 class="mt-2 font-semibold text-xl text-white">Akses Sistem</h3>
                <p class="text-slate-400 mt-2 text-sm">
                    Klik tombol <b>Mulai Diagnosa</b> untuk login sebagai <b>User</b> jika belum login.
                </p>
            </div>

            <div class="bg-slate-800 p-8 rounded-2xl border border-slate-700 hover:border-blue-500 transition">
                <div class="flex items-center justify-center mb-4 w-12 h-12 rounded-full bg-blue-600 text-white text-lg font-bold">2</div>
                <h3 class="mt-2 font-semibold text-xl text-white">Pilih Gejala</h3>
                <p class="text-slate-400 mt-2 text-sm">
                    Pilih gejala yang dialami pada menu konsultasi. Sistem akan mencatat semua gejala.
                </p>
            </div>

            <div class="bg-slate-800 p-8 rounded-2xl border border-slate-700 hover:border-blue-500 transition">
                <div class="flex items-center justify-center mb-4 w-12 h-12 rounded-full bg-blue-600 text-white text-lg font-bold">3</div>
                <h3 class="mt-2 font-semibold text-xl text-white">Lihat Hasil Diagnosa</h3>
                <p class="text-slate-400 mt-2 text-sm">
                    Klik tombol <b>Mulai Diagnosa</b> setelah memilih gejala untuk melihat hasil dan rekomendasi.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- MODAL LOGIN USER -->
<div id="modalUser"
     class="fixed inset-0 bg-black/60 backdrop-blur-sm hidden items-center justify-center z-50">
    <div class="bg-slate-900 border border-slate-700 rounded-2xl p-8 w-full max-w-sm animate-[fadeUp_0.4s_ease-out]">
        <h3 class="text-xl font-bold mb-6 text-center">Login User</h3>

        <a href="/login-user"
           class="block text-center w-full py-3 mb-3 rounded-xl bg-blue-600 hover:bg-blue-700 transition font-semibold">
            Login User
        </a>

        <button onclick="closeModalUser()"
                class="mt-6 w-full text-slate-400 hover:text-white transition">
            Tutup
        </button>
    </div>
</div>

<!-- MODAL LOGIN ADMIN -->
<div id="modalAdmin"
     class="fixed inset-0 bg-black/60 backdrop-blur-sm hidden items-center justify-center z-50">
    <div class="bg-slate-900 border border-slate-700 rounded-2xl p-8 w-full max-w-sm animate-[fadeUp_0.4s_ease-out]">
        <h3 class="text-xl font-bold mb-6 text-center">Login Admin</h3>

        <a href="/login"
           class="block text-center w-full py-3 rounded-xl border border-blue-500 text-blue-400 hover:bg-blue-500 hover:text-white transition font-semibold">
            Login Admin
        </a>

        <button onclick="closeModalAdmin()"
                class="mt-6 w-full text-slate-400 hover:text-white transition">
            Tutup
        </button>
    </div>
</div>

<!-- Tombol Floating Admin -->
<button id="floatingBtn"
        class="fixed bottom-8 right-8 z-50 bg-blue-600 text-white px-5 py-3 rounded-full shadow-lg
               hover:bg-blue-700 hover:shadow-xl transition-all duration-500 opacity-0 translate-y-10">
    Pilih Akses
</button>

<!-- FOOTER -->
<footer class="py-10 bg-slate-950 border-t border-slate-800 text-center text-slate-500">
    © 2025 Sistem Pakar Diagnosa Skabies
</footer>

<script>
    const modalUser = document.getElementById('modalUser');
    const modalAdmin = document.getElementById('modalAdmin');
    const floatingBtn = document.getElementById('floatingBtn');

    function openModalUser() {
        modalUser.classList.remove('hidden');
        modalUser.classList.add('flex');
    }

    function closeModalUser() {
        modalUser.classList.remove('flex');
        modalUser.classList.add('hidden');
    }

    function openModalAdmin() {
        modalAdmin.classList.remove('hidden');
        modalAdmin.classList.add('flex');
    }

    function closeModalAdmin() {
        modalAdmin.classList.remove('flex');
        modalAdmin.classList.add('hidden');
    }

    // Floating button muncul saat scroll
    window.addEventListener('scroll', () => {
        if(window.scrollY > 300) {
            floatingBtn.classList.remove('opacity-0','translate-y-10');
            floatingBtn.classList.add('opacity-100','translate-y-0');
        } else {
            floatingBtn.classList.add('opacity-0','translate-y-10');
            floatingBtn.classList.remove('opacity-100','translate-y-0');
        }
    });

    floatingBtn.addEventListener('click', () => {
        @auth
            // Jika admin sudah login, tidak perlu login lagi
            window.location.href = "{{ route('dashboard') }}";
        @else
            openModalAdmin();
        @endauth
    });
</script>

</body>
</html>
