<?php

namespace App\Http\Controllers;

use App\Models\Gejala;
use Illuminate\Http\Request;

class GejalaController extends Controller
{
    public function index()
    {
        $data = Gejala::all();
        return view('gejala.index', compact('data'));
    }

    public function create()
    {
        return view('gejala.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_gejala' => 'required|unique:gejalas,kode_gejala',
            'nama_gejala' => 'required',
        ]);

        Gejala::create($validated);

        return redirect()->route('gejala.index')
            ->with('success', 'Data gejala berhasil ditambahkan');
    }

    public function edit($id)
    {
        $data = Gejala::findOrFail($id);
        return view('gejala.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $data = Gejala::findOrFail($id);

        $validated = $request->validate([
            'kode_gejala' => 'required|unique:gejalas,kode_gejala,' . $data->id,
            'nama_gejala' => 'required',
        ]);

        $data->update($validated);

        return redirect()->route('gejala.index')
            ->with('success', 'Data gejala berhasil diperbarui');
    }

    public function destroy($id)
    {
        Gejala::destroy($id);

        return redirect()->route('gejala.index')
            ->with('success', 'Data gejala berhasil dihapus');
    }
}
