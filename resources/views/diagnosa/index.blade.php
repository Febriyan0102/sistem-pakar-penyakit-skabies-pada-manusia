@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mt-2">Laporan Hasil Diagnosa Pasien</h4>
        </div>

        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Nama Pasien</th>
                        <th>Umur</th>
                        <th>Alamat</th>
                        <th>Penyakit Hasil</th>
                        <th>Gejala yang Dipilih</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($data as $d)
                        <tr>
                            <td>{{ $d->nama_user }}</td>
                            <td>{{ $d->umur }} Tahun</td>
                            <td>{{ $d->alamat }}</td>

                            <td>
                                @if($d->hasil)
                                    {{ $d->hasil->kode_penyakit }} - {{ $d->hasil->nama_penyakit }}
                                @else
                                    Tidak terindikasi Skabies
                                @endif
                            </td>

                            <td>
                                <ul class="m-0 p-0" style="list-style: none;">
                                    @foreach ($d->details as $det)
                                        <li>{{ $det->gejala->kode_gejala }} - {{ $det->gejala->nama_gejala }}</li>
                                    @endforeach
                                </ul>
                            </td>

                            <td>{{ $d->created_at->format('d-m-Y H:i') }}</td>

                            <td class="text-center">
                                <form action="{{ route('diagnosa.destroy', $d->id) }}" 
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm">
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
