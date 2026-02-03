@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow p-3">
        <h4>Tambah Penyakit</h4>

        <form action="{{ route('penyakit.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Kode Penyakit</label>
                <input type="text" name="kode_penyakit" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Penyakit</label>
                <input type="text" name="nama_penyakit" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="4" required></textarea>
            </div>

            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('penyakit.index') }}" class="btn btn-secondary">Kembali</a>

        </form>
    </div>
</div>
@endsection
