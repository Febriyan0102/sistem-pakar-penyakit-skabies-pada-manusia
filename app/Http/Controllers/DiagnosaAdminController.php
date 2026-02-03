<?php

namespace App\Http\Controllers;

use App\Models\Diagnosa;

class DiagnosaAdminController extends Controller
{
    public function index()
    {
        $data = Diagnosa::with(['hasil', 'details.gejala'])->latest()->get();
        return view('diagnosa.index', compact('data'));
    }  
    public function destroy($id)
{
    Diagnosa::findOrFail($id)->delete();
    return redirect()->back()->with('success', 'Data diagnosa berhasil dihapus');
}

}
