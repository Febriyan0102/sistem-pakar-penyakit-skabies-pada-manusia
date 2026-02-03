<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\UserPasien;

class UserPasienAuthController extends Controller
{
    // Tampilkan halaman login pasien
    public function showLogin()
    {
        return view('auth.userpasien-login');
    }

    // Proses login pasien
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::guard('userpasien')->attempt($request->only('email', 'password'))) {
            return redirect()->route('konsultasi.index');
        }

        return back()->with('error', 'Email atau password salah');
    }

    // Logout pasien
    public function logout()
    {
        Auth::guard('userpasien')->logout();
        return redirect('/');
    }

    // Tampilkan halaman register pasien
    public function showRegister()
    {
        return view('auth.userpasien-register');
    }

    // Proses register pasien
    public function register(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:userpasien,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        UserPasien::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('userpasien.login')->with('success', 'Akun berhasil dibuat, silahkan login.');
    }
}
