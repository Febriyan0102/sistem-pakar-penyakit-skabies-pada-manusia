@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow">
        <div class="card-header d-flex justify-content-between">
            <h4 class="mt-2">Data Gejala</h4>
            <a href="{{ route('gejala.create') }}" class="btn btn-primary">+ Tambah Gejala</a>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Gejala</th>
                        <th width="120px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data as $d)
                        <tr>
                            <td>{{ $d->kode_gejala }}</td>
                            <td>{{ $d->nama_gejala }}</td>
                            <td>
                                <a href="{{ route('gejala.edit', $d->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('gejala.destroy', $d->id) }}" method="POST" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button onclick="return confirm('Hapus data?')" class="btn btn-danger btn-sm">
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
