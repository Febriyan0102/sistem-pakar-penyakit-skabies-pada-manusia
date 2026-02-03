<?php

namespace App\Http\Controllers;

use App\Models\Gejala;
use App\Models\Penyakit;
use App\Models\Diagnosa;
use App\Models\DiagnosaDetail;
use Illuminate\Http\Request;

class DiagnosaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:userpasien');
    }

    public function index()
    {
        $gejala = Gejala::all();
        return view('konsultasi.index', compact('gejala'));
    }

    public function proses(Request $request)
    {
        $request->validate([
            'nama_user' => 'required',
            'umur' => 'required|integer',
            'alamat' => 'required|string',
            'gejala' => 'required|array'
        ]);

        $gejalaDipilih = $request->gejala;

        $penyakits = Penyakit::with('rules')->get();

        $penyakitValid = null;

        foreach ($penyakits as $p) {

            $ruleIds = $p->rules->pluck('gejala_id')->toArray();
            $totalRule = count($ruleIds);

            // gejala yang cocok dengan penyakit ini
            $cocok = array_intersect($gejalaDipilih, $ruleIds);

            // gejala yang bukan milik penyakit ini
            $diLuarRule = array_diff($gejalaDipilih, $ruleIds);

            /**
             * KONDISI VALID:
             * 1. Semua gejala user ada di rule penyakit
             * 2. Jumlah gejala = jumlah rule penyakit
             */
            if (
                count($cocok) === $totalRule &&
                count($diLuarRule) === 0
            ) {
                $penyakitValid = $p;
                break;
            }
        }

        // ❌ TIDAK ADA PENYAKIT YANG COCOK
        if (!$penyakitValid) {
            return back()->with('error', 'Gejala yang dipilih tidak valid atau bercampur antar penyakit.');
        }

        // =====================
        // SIMPAN DIAGNOSA
        // =====================
        $diagnosa = Diagnosa::create([
            'nama_user' => $request->nama_user,
            'umur' => $request->umur,
            'alamat' => $request->alamat,
            'hasil_penyakit_id' => $penyakitValid->id
        ]);

        foreach ($gejalaDipilih as $g) {
            DiagnosaDetail::create([
                'diagnosa_id' => $diagnosa->id,
                'gejala_id' => $g
            ]);
        }

        return redirect()->route('konsultasi.hasil', $diagnosa->id)
            ->with([
                'statusSkabies' => $penyakitValid->nama_penyakit === 'Skabies',
                'alternatif' => $penyakitValid->nama_penyakit
            ]);
    }

    public function hasil($id)
    {
        $data = Diagnosa::with(['hasil', 'details.gejala'])->findOrFail($id);
        $statusSkabies = session('statusSkabies');
        $alternatif = session('alternatif');

        return view('konsultasi.hasil', compact('data', 'statusSkabies', 'alternatif'));
    }
}
