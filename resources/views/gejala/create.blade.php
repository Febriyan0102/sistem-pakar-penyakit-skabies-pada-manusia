@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow p-3">
        <h4>Tambah Gejala</h4>

        <form action="{{ route('gejala.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Kode Gejala</label>
                <input type="text" name="kode_gejala" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Gejala</label>
                <input type="text" name="nama_gejala" class="form-control" required>
            </div>

            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('gejala.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection
