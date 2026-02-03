@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow p-3">
        <h4>Edit Gejala</h4>

        <form action="{{ route('gejala.update', $data->id) }}" method="POST">
            @csrf @method('PUT')

            <div class="mb-3">
                <label class="form-label">Kode Gejala</label>
                <input type="text" name="kode_gejala" value="{{ $data->kode_gejala }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Gejala</label>
                <input type="text" name="nama_gejala" value="{{ $data->nama_gejala }}" class="form-control" required>
            </div>

            <button class="btn btn-primary">Update</button>
            <a href="{{ route('gejala.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection
