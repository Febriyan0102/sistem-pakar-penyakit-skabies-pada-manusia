<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Admin Dashboard
        </h2>
    </x-slot>

    <div class="flex">
        <!-- SIDEBAR -->
        <aside class="w-64 bg-white border-r min-h-screen">
            <nav class="p-4 space-y-2">

                <a href="{{ route('dashboard') }}" class="block px-4 py-2 rounded hover:bg-gray-100">
                    Dashboard
                </a>

                <a href="{{ route('gejala.index') }}" class="block px-4 py-2 rounded hover:bg-gray-100">
                    Data Gejala
                </a>

                <a href="{{ route('penyakit.index') }}" class="block px-4 py-2 rounded hover:bg-gray-100">
                    Data Penyakit
                </a>

                <a href="{{ route('rules.index') }}" class="block px-4 py-2 rounded hover:bg-gray-100">
                    Data Rules
                </a>

                <a href="{{ route('diagnosa.index') }}" class="block px-4 py-2 rounded hover:bg-gray-100">
                    Laporan Diagnosa
                </a>

            </nav>
        </aside>

        <!-- CONTENT -->
        <main class="flex-1 p-6">
            {{ $slot }}
        </main>
    </div>
</x-app-layout>
