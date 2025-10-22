<?php   

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRoleMiddleware
{
    public function handle(Request $request, Closure $next, $role)
    {
        $userRole = null;

        // Cek guard admin
        if (Auth::guard('admin')->check()) {
            $userRole = 'admin';
        }
        // Cek guard web (guru/siswa)
        elseif (Auth::check()) {
            $userRole = Auth::user()->role; // pastikan field role ada di table users
        }

        // Belum login
        if (!$userRole) {
            return redirect()->route('login')->with('error', 'Silakan login dulu.');
        }

        // Role tidak sesuai
        if ($userRole !== $role) {
            return redirect()->route('login')->with('error', 'Akses ditolak.');
        }

        return $next($request);
    }
}
