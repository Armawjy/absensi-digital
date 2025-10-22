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

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            return redirect()->route('admin.dashboard');
        }

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            if (Auth::user() && property_exists(Auth::user(), 'role')) {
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
            } else {
                Auth::logout();
                return redirect()->route('login')->with('error', 'Akun tidak valid.');
            }
        }

        return back()->with('error', 'Email atau password salah.');
    }


    public function logout(Request $request)
    {
        if (Auth::guard('admin')->check()) {
            Auth::guard('admin')->logout();
        }

        if (Auth::check()) {
            Auth::logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
