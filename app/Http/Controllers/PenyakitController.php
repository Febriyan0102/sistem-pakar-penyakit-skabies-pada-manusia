<?php

namespace App\Http\Controllers;

use App\Models\Penyakit;
use Illuminate\Http\Request;

class PenyakitController extends Controller
{
    public function index()
    {
        $data = Penyakit::all();
        return view('penyakit.index', compact('data'));
    }

    public function create()
    {
        return view('penyakit.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_penyakit' => 'required|unique:penyakits',
            'nama_penyakit' => 'required'
        ]);

        Penyakit::create($request->all());
        return redirect()->route('penyakit.index')->with('success', 'Data penyakit berhasil ditambahkan');
    }

    public function edit($id)
    {
        $data = Penyakit::findOrFail($id);
        return view('penyakit.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $data = Penyakit::findOrFail($id);
        $data->update($request->all());
        return redirect()->route('penyakit.index')->with('success', 'Data penyakit berhasil diperbarui');
    }

    public function destroy($id)
    {
        Penyakit::destroy($id);
        return redirect()->route('penyakit.index')->with('success', 'Data penyakit berhasil dihapus');
    }
}
