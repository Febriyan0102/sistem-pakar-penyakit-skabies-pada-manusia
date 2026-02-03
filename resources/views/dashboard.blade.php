@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-100 py-10">
    <div class="max-w-3xl mx-auto px-4">

        <!-- CARD SELAMAT DATANG -->
        <div class="bg-white rounded-3xl shadow-xl overflow-hidden">
            
            <!-- HEADER CARD -->
            <div class="px-8 py-6 border-b border-slate-200 flex items-center justify-between">
                <h1 class="text-2xl font-bold text-slate-800">Dashboard</h1>
                <span class="text-slate-500 text-sm">
                    Selamat datang, {{ auth()->user()->name ?? 'Pengguna' }}
                </span>
            </div>

            <!-- BODY CARD -->
            <div class="px-8 py-10 text-center">
                <i class="fas fa-smile-beam text-6xl text-blue-500 mb-6"></i>
                <h2 class="text-2xl font-semibold text-slate-700 mb-2">Halo, {{ auth()->user()->name ?? 'Pengguna' }}!</h2>
                <p class="text-slate-500 text-sm">Selamat datang di sistem pakar diagnosa Skabies.</p>
                
                

        </div>
    </div>
</div>
@endsection
