@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow p-3">
        <h4>Tambah Rule</h4>

        <form action="{{ route('rules.store') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label class="form-label">Penyakit</label>
                <select name="penyakit_id" class="form-control" required>
                    <option value="">-- Pilih Penyakit --</option>
                    @foreach($penyakit as $p)
                        <option value="{{ $p->id }}">{{ $p->kode_penyakit }} - {{ $p->nama_penyakit }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Gejala</label>
                <select name="gejala_id" class="form-control" required>
                    <option value="">-- Pilih Gejala --</option>
                    @foreach($gejala as $g)
                        <option value="{{ $g->id }}">{{ $g->kode_gejala }} - {{ $g->nama_gejala }}</option>
                    @endforeach
                </select>
            </div>

            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('rules.index') }}" class="btn btn-secondary">Kembali</a>

        </form>
    </div>
</div>
@endsection
