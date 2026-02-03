@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow">
        <div class="card-header d-flex justify-content-between">
            <h4 class="mt-2">Data Aturan (Rule)</h4>
            <a href="{{ route('rules.create') }}" class="btn btn-primary">+ Tambah Rule</a>
        </div>

        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Penyakit</th>
                        <th>Gejala</th>
                        <th width="120px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data as $d)
                        <tr>
                            <td>{{ $d->penyakit->kode_penyakit }} - {{ $d->penyakit->nama_penyakit }}</td>
                            <td>{{ $d->gejala->kode_gejala }} - {{ $d->gejala->nama_gejala }}</td>
                            <td>
                                <form action="{{ route('rules.destroy', $d->id) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button onclick="return confirm('Hapus ahli aturan ini?')" class="btn btn-danger btn-sm">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>
</div>
@endsection
