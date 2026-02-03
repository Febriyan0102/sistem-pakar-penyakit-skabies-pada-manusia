<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Patient;

class PatientAuthController extends Controller
{
    // Tampilkan halaman login pasien
    public function showLogin()
    {
        return view('auth.patient-login');
    }

    // Proses login pasien
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::guard('patient')->attempt($request->only('email','password'))) {
            return redirect()->route('konsultasi.index');
        }

        return back()->with('error', 'Email atau password salah');
    }

    // Logout pasien
    public function logout()
    {
        Auth::guard('patient')->logout();
        return redirect()->route('home');
    }
}
