<?php

namespace App\Http\Controllers;

use App\Models\Gejala;
use App\Models\Penyakit;
use App\Models\Diagnosa;
use App\Models\DiagnosaDetail;
use Illuminate\Http\Request;

class DiagnosaAdminKonsultasiController extends Controller
{
    // KHUSUS ADMIN
    public function __construct()
    {
        $this->middleware('auth'); // ADMIN (web)
    }

    // FORM KONSULTASI ADMIN
    public function index()
    {
        $gejala = Gejala::all();
        return view('konsultasi.index', compact('gejala'));
    }

    // PROSES DIAGNOSA
    public function proses(Request $request)
    {
        $request->validate([
            'nama_user' => 'required',
            'umur' => 'nullable|integer',
            'alamat' => 'nullable|string',
            'gejala' => 'required|array'
        ]);

        $gejalaDipilih = $request->gejala;
        $penyakits = Penyakit::with('rules')->get();

        $hasil = [];
        foreach ($penyakits as $p) {
            $cocok = $p->rules
                ->whereIn('gejala_id', $gejalaDipilih)
                ->count();

            if ($cocok > 0) {
                $hasil[] = [
                    'penyakit' => $p,
                    'cocok' => $cocok
                ];
            }
        }

        $statusSkabies = false;
        $alternatif = null;
        $hasilPenyakitId = null;

        if (count($hasil) > 0) {
            usort($hasil, fn($a, $b) => $b['cocok'] <=> $a['cocok']);
            $tertinggi = $hasil[0];

            if ($tertinggi['penyakit']->nama_penyakit === 'Skabies') {
                $statusSkabies = true;
                $hasilPenyakitId = $tertinggi['penyakit']->id;
            } else {
                $alternatif = $tertinggi['penyakit']->nama_penyakit;
            }
        }

        $diagnosa = Diagnosa::create([
            'nama_user' => $request->nama_user,
            'umur' => $request->umur,
            'alamat' => $request->alamat,
            'hasil_penyakit_id' => $hasilPenyakitId
        ]);

        foreach ($gejalaDipilih as $g) {
            DiagnosaDetail::create([
                'diagnosa_id' => $diagnosa->id,
                'gejala_id' => $g
            ]);
        }

        return redirect()->route('admin.konsultasi.hasil', $diagnosa->id)
            ->with([
                'statusSkabies' => $statusSkabies,
                'alternatif' => $alternatif
            ]);
    }

    // HASIL DIAGNOSA ADMIN
    public function hasil($id)
    {
        $data = Diagnosa::with(['hasil','details.gejala'])->findOrFail($id);
        $statusSkabies = session('statusSkabies');
        $alternatif = session('alternatif');

        return view('konsultasi.hasil', compact('data','statusSkabies','alternatif'));
    }
}
