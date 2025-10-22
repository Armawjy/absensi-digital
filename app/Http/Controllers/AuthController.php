<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

   public function login(Request $request)
{
    $credentials = $request->only('email', 'password');

    // =======================
    // LOGIN ADMIN
    // =======================
    if (Auth::guard('admin')->attempt($credentials)) {
        // DEBUG: cek apakah login berhasil dan user admin
        dd('Admin login berhasil', Auth::guard('admin')->user());

        $request->session()->regenerate();
        return redirect()->route('admin.dashboard');
    } else {
        // DEBUG: cek kredensial admin gagal
        dd('Login admin gagal', $credentials);
    }

    // =======================
    // LOGIN GURU / SISWA
    // =======================
    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        $role = Auth::user()->role;

        switch ($role) {
            case 'guru':
                return redirect()->route('guru.dashboard');
            case 'siswa':
                return redirect()->route('siswa.dashboard');
            default:
                Auth::logout();
                return redirect()->route('login')->with('error', 'Role tidak dikenali.');
        }
    }

    // GAGAL LOGIN
    return back()->with('error', 'Email atau password salah.');
}


    public function logout(Request $request)
    {
        // Logout admin atau user biasa
        if (Auth::guard('admin')->check()) {
            Auth::guard('admin')->logout();
        } else {
            Auth::logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
