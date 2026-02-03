<?php

namespace App\Http\Controllers;

use App\Models\Penyakit;
use App\Models\Rule;
use App\Models\Gejala;
use Illuminate\Http\Request;

class RuleController extends Controller
{
    public function index()
    {
        $data = Rule::with(['penyakit', 'gejala'])->get();
        return view('rules.index', compact('data'));
    }

    public function create()
    {
        $penyakit = Penyakit::all();
        $gejala = Gejala::all();
        return view('rules.create', compact('penyakit', 'gejala'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'penyakit_id' => 'required',
            'gejala_id' => 'required'
        ]);

        Rule::create($request->all());
        return redirect()->route('rules.index')->with('success', 'Aturan berhasil ditambahkan');
    }

    public function destroy($id)
    {
        Rule::destroy($id);
        return redirect()->route('rules.index')->with('success', 'Aturan berhasil dihapus');
    }
}
