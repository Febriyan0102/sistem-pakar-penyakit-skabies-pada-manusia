<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Konsultasi Skabies</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100">

<!-- HEADER -->
<header class="bg-white border-b border-slate-200">
    <div class="max-w-6xl mx-auto px-6 py-4 flex items-center justify-between">
        <div>
            <h1 class="text-base font-semibold text-sky-600">
                SkabiCare
            </h1>
            <p class="text-xs text-slate-500">
                Sistem Pakar Penyakit Kulit
            </p>
        </div>

        <!-- LANDING PAGE BUTTON -->
        <a href="{{ url('/') }}"
           class="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 transition">
            ← Kembali ke Beranda
        </a>
    </div>
</header>

<!-- CONTENT -->
<main class="min-h-screen flex items-center justify-center px-4 py-10">

    <div class="w-full max-w-xl">

        <!-- CARD -->
        <div class="bg-white rounded-3xl shadow-xl px-8 py-8">

            <!-- TITLE -->
            <div class="text-center mb-7">
                <h2 class="text-lg font-semibold text-slate-800">
                    Konsultasi Penyakit Skabies
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Jawab pertanyaan berikut secara jujur
                </p>
            </div>

            @if(session('error'))
                <div class="mb-4 rounded-xl bg-red-100 text-red-700 px-4 py-2 text-sm">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('konsultasi.proses') }}" method="POST" id="formDiagnosa">
                @csrf

                <!-- DATA USER -->
                <div id="stepUser" class="space-y-4">

                    <div>
                        <label class="block text-sm font-medium text-slate-600 mb-1">
                            Nama Lengkap
                        </label>
                        <input type="text" name="nama_user" required
                               class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-sky-500 focus:ring-sky-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-600 mb-1">
                            Umur
                        </label>
                        <input type="number" name="umur" required
                               class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-sky-500 focus:ring-sky-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-600 mb-1">
                            Alamat
                        </label>
                        <input type="text" name="alamat" required
                               class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-sky-500 focus:ring-sky-500">
                    </div>

                    <button type="button"
                            onclick="nextStep()"
                            class="w-full rounded-xl bg-sky-600 py-2.5 text-sm font-medium text-white hover:bg-sky-700 transition">
                        Mulai Konsultasi →
                    </button>
                </div>

                <!-- PERTANYAAN GEJALA -->
                @foreach($gejala as $index => $g)
                    <div class="stepGejala hidden" data-index="{{ $index }}">

                        <p class="text-sm font-medium text-slate-700 mb-5 text-center leading-relaxed">
                            Apakah Anda mengalami
                            <span class="font-semibold text-sky-600">
                                {{ strtolower($g->nama_gejala) }}
                            </span>
                            ?
                        </p>

                        <div class="flex gap-4">
                            <button type="button"
                                    onclick="jawabYa({{ $g->id }})"
                                    class="w-1/2 rounded-xl bg-sky-600 py-2.5 text-sm font-medium text-white hover:bg-sky-700 transition">
                                Ya
                            </button>

                            <button type="button"
                                    onclick="jawabTidak()"
                                    class="w-1/2 rounded-xl border border-slate-300 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-100 transition">
                                Tidak
                            </button>
                        </div>
                    </div>
                @endforeach

                <!-- HIDDEN gejala[] -->
                <div id="inputGejala"></div>

                <!-- SUBMIT -->
                <button type="submit"
                        id="btnSubmit"
                        class="hidden mt-6 w-full rounded-xl bg-sky-600 py-2.5 text-sm font-medium text-white hover:bg-sky-700 transition">
                    Proses Diagnosa →
                </button>

            </form>

        </div>
    </div>
</main>

<script>
let currentStep = -1;
const steps = document.querySelectorAll('.stepGejala');
const gejalaWrapper = document.getElementById('inputGejala');

function nextStep() {
    document.getElementById('stepUser').classList.add('hidden');
    currentStep = 0;
    steps[0].classList.remove('hidden');
}

function jawabYa(id) {
    const input = document.createElement('input');
    input.type = 'hidden';
    input.name = 'gejala[]';
    input.value = id;
    gejalaWrapper.appendChild(input);
    lanjut();
}

function jawabTidak() {
    lanjut();
}

function lanjut() {
    steps[currentStep].classList.add('hidden');
    currentStep++;

    if (currentStep < steps.length) {
        steps[currentStep].classList.remove('hidden');
    } else {
        document.getElementById('btnSubmit').classList.remove('hidden');
    }
}
</script>

</body>
</html>
