<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

// Import model untuk semua role
use App\Models\Admin;
use App\Models\Guru;
use App\Models\Siswa;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman login utama
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Proses login multi-role (Admin, Guru, Siswa)
     */
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $email = $request->email;
        $password = $request->password;

        // ==========================
        // CEK LOGIN SEBAGAI ADMIN
        // ==========================
        $admin = Admin::where('email', $email)->first();
        if ($admin && Hash::check($password, $admin->password)) {
            session([
                'user_role' => 'admin',
                'user_id'   => $admin->id,
                'user_name' => $admin->name,
                'user_email'=> $admin->email,
            ]);
            return redirect()->route('admin.dashboard')->with('success', 'Selamat datang, Admin!');
        }

        // ==========================
        // CEK LOGIN SEBAGAI GURU
        // ==========================
        $guru = Guru::where('email', $email)->first();
        if ($guru && Hash::check($password, $guru->password)) {
            session([
                'user_role' => 'guru',
                'user_id'   => $guru->id,
                'user_name' => $guru->name,
                'user_email'=> $guru->email,
            ]);
            return redirect()->route('guru.dashboard')->with('success', 'Selamat datang, Guru!');
        }

        // ==========================
        // CEK LOGIN SEBAGAI SISWA
        // ==========================
        $siswa = Siswa::where('email', $email)->first();
        if ($siswa && Hash::check($password, $siswa->password)) {
            session([
                'user_role' => 'siswa',
                'user_id'   => $siswa->id,
                'user_name' => $siswa->name,
                'user_email'=> $siswa->email,
            ]);
            return redirect()->route('siswa.dashboard')->with('success', 'Selamat datang, Siswa!');
        }

        // Jika semua gagal
        return back()->withErrors(['email' => 'Email atau password salah!'])->withInput();
    }

    /**
     * Logout dari semua role
     */
    public function logout(Request $request)
    {
        $request->session()->flush(); // hapus semua session
        return redirect()->route('login')->with('success', 'Kamu telah logout.');
    }
}
