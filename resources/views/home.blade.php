@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-100 py-10">
    <div class="max-w-5xl mx-auto px-4">

        <!-- CARD DASHBOARD -->
        <div class="bg-slate-950 text-white rounded-3xl shadow-2xl overflow-hidden">
            <div class="px-8 py-6 border-b border-slate-800 flex items-center justify-between">
                <h1 class="text-2xl font-bold">Dashboard</h1>
                <span class="text-slate-400 text-sm">Selamat datang, {{ auth()->user()->name ?? 'Pengguna' }}</span>
            </div>

            <div class="px-8 py-6 space-y-6">

                <!-- INFO -->
                @if(session('status'))
                    <div class="p-3 bg-green-700 text-green-100 rounded-lg text-sm">
                        {{ session('status') }}
                    </div>
                @endif

                <p class="text-slate-300 text-sm">Pilih aksi yang ingin dilakukan sesuai peran Anda.</p>

                <!-- TOMBOL AKSI -->
                <div class="grid md:grid-cols-2 gap-4">

                    @auth
                        <!-- ADMIN -->
                        <a href="{{ route('dashboard') }}" 
                           class="flex items-center justify-center gap-2 py-4 bg-blue-600 rounded-2xl hover:bg-blue-700 transition font-semibold shadow-lg hover:shadow-xl">
                            <i class="fas fa-tachometer-alt"></i> Dashboard Admin
                        </a>

                        <a href="{{ route('diagnosa.index') }}" 
                           class="flex items-center justify-center gap-2 py-4 bg-red-600 rounded-2xl hover:bg-red-700 transition font-semibold shadow-lg hover:shadow-xl">
                            <i class="fas fa-file-medical"></i> Laporan Diagnosa
                        </a>
                    @endauth

                    @guest
                        <!-- PASIEN -->
                        <a href="{{ route('konsultasi.index') }}" 
                           class="flex items-center justify-center gap-2 py-4 bg-green-600 rounded-2xl hover:bg-green-700 transition font-semibold shadow-lg hover:shadow-xl">
                            <i class="fas fa-user-md"></i> Konsultasi Pasien
                        </a>
                    @endguest

                </div>

                <!-- LOGOUT -->
                @auth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full py-3 mt-4 rounded-2xl bg-slate-700 hover:bg-slate-800 transition font-semibold flex items-center justify-center gap-2 shadow">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </form>
                @endauth

            </div>
        </div>

    </div>
</div>
@endsection
