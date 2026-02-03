<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Diagnosa</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100">

<div class="min-h-screen flex items-center justify-center px-4 py-12">

    <div class="w-full max-w-4xl">

        <!-- CARD -->
        <div class="bg-white rounded-3xl shadow-xl overflow-hidden">

            <!-- HEADER -->
            <div class="px-10 py-7 bg-gradient-to-r from-sky-600 to-blue-700">
                <h1 class="text-white text-xl font-semibold tracking-wide">
                    Hasil Diagnosa Pasien
                </h1>
                <p class="text-sky-100 text-sm mt-1">
                    Sistem Pakar Penyakit Kulit – Skabies
                </p>
            </div>

            <!-- CONTENT -->
            <div class="px-10 py-8 space-y-8">

                <!-- DATA PASIEN -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <p class="text-xs text-slate-400 uppercase tracking-wider">
                            Nama Pasien
                        </p>
                        <p class="text-sm font-medium text-slate-800">
                            {{ $data->nama_user }}
                        </p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400 uppercase tracking-wider">
                            Umur
                        </p>
                        <p class="text-sm font-medium text-slate-800">
                            {{ $data->umur }} Tahun
                        </p>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400 uppercase tracking-wider">
                            Alamat
                        </p>
                        <p class="text-sm font-medium text-slate-800">
                            {{ $data->alamat }}
                        </p>
                    </div>
                </div>

                <!-- STATUS -->
                @if($statusSkabies)
                    <div class="rounded-2xl border border-rose-200 bg-rose-50 p-6">
                        <h3 class="text-rose-700 font-semibold text-sm mb-1">
                            🩺 Terindikasi Penyakit Skabies
                        </h3>
                        <p class="text-sm text-rose-600 leading-relaxed">
                            Sistem mendeteksi kemungkinan skabies berdasarkan
                            gejala yang dipilih.
                        </p>
                    </div>

                    <div class="space-y-5">
                        <div>
                            <h4 class="text-sm font-semibold text-slate-700">
                                Penjelasan Singkat
                            </h4>
                            <p class="text-sm text-slate-600 leading-relaxed mt-1">
                                Skabies merupakan penyakit kulit akibat tungau
                                <i>Sarcoptes scabiei</i> yang menyebabkan gatal hebat
                                terutama pada malam hari.
                            </p>
                        </div>

                        <div>
                            <h4 class="text-sm font-semibold text-slate-700">
                                Rekomendasi Penanganan
                            </h4>
                            <ul class="mt-2 space-y-1 text-sm text-slate-600 list-disc list-inside">
                                <li>Gunakan salep permetrin sesuai anjuran</li>
                                <li>Cuci pakaian dan sprei dengan air panas</li>
                                <li>Hindari kontak kulit sementara waktu</li>
                                <li>Periksa ke dokter bila tidak membaik</li>
                            </ul>
                        </div>
                    </div>
                @else
                    <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-6">
                        <h3 class="text-emerald-700 font-semibold text-sm mb-1">
                            ✔ Tidak Terindikasi Skabies
                        </h3>
                        <p class="text-sm text-emerald-600 leading-relaxed">
                            Sistem tidak menemukan indikasi skabies.
                        </p>
                    </div>

                    <div>
                        <h4 class="text-sm font-semibold text-slate-700">
                            Kemungkinan Penyakit Lain
                        </h4>
                        <p class="text-sm text-slate-600 mt-1">
                            {{ $alternatif }}
                        </p>
                    </div>
                @endif

                <!-- GEJALA -->
                <div>
                    <h4 class="text-sm font-semibold text-slate-700 mb-3">
                        Gejala yang Dipilih
                    </h4>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        @foreach($data->details as $d)
                            <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 px-4 py-2 text-sm text-slate-700">
                                <span class="font-semibold text-sky-600">
                                    {{ $d->gejala->kode_gejala }}
                                </span>
                                {{ $d->gejala->nama_gejala }}
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- BUTTON -->
                <div class="pt-4">
                    <a href="{{ route('konsultasi.index') }}"
                       class="inline-flex items-center rounded-xl bg-sky-600 px-6 py-2.5 text-sm font-medium text-white hover:bg-sky-700 transition">
                        Diagnosa Ulang →
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>

</body>
</html>
