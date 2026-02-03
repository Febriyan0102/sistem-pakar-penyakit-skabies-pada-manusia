@extends('layouts.user')

@section('content')

<style>
    .section-title {
        font-weight: 800;
        color: #0d6efd;
        text-align: center;
    }
    .info-box {
        border-radius: 20px;
        background: #fff;
        box-shadow: 0px 5px 18px rgba(0,0,0,0.06);
        padding: 22px;
        border-left: 6px solid #0d6efd;
        min-height: 160px;
    }
</style>

<div class="container">

    <div class="text-center mb-4">
        <img src="{{ asset('assets/img/doctor.png.jpg') }}" height="110" class="mb-3">
        <h2 class="section-title">Tentang Penyakit Skabies</h2>
        <p class="text-muted">Kenali lebih dalam agar dapat dicegah dan ditangani</p>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="info-box">
                <h5 class="fw-bold">🦠 Apa itu Skabies?</h5>
                <p class="text-muted">
                    Penyakit kulit akibat tungau Sarcoptes scabiei yang menyebabkan gatal hebat terutama di malam hari.
                </p>
            </div>
        </div>

        <div class="col-md-6">
            <div class="info-box">
                <h5 class="fw-bold">🤝 Cara Penularan</h5>
                <p class="text-muted">
                    Kontak kulit langsung atau benda pribadi bersama seperti pakaian & kasur.
                </p>
            </div>
        </div>

        <div class="col-md-6">
            <div class="info-box">
                <h5 class="fw-bold">⚠ Gejala Utama</h5>
                <p class="text-muted">
                    Gatal hebat di malam hari, ruam, luka garukan, terowongan kecil pada kulit.
                </p>
            </div>
        </div>

        <div class="col-md-6">
            <div class="info-box">
                <h5 class="fw-bold">💊 Pengobatan</h5>
                <p class="text-muted">
                    Gunakan salep permetrin, jaga kebersihan, cuci pakaian & seprai dengan air panas.
                </p>
            </div>
        </div>
    </div>

</div>

@endsection
