<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Kelas;

class DashboardController extends Controller
{
    public function index()
    {
         // Pastikan user login & rolenya siswa
        if (session('user_role') !== 'siswa') {
            return redirect()->route('login')->with('error', 'Akses ditolak. Anda bukan siswa.');
        }

        // Ambil ID siswa dari session
        $siswaId = session('user_id');

        // Ambil data siswa
        $siswa = Siswa::with('kelas')->find($siswaId);

        // Cek jika data siswa tidak ditemukan
        if (!$siswa) {
            return redirect()->route('login')->with('error', 'Data siswa tidak ditemukan.');
        }

        // Kirim data ke view
        return view('siswa.dashboard', [
            'title' => 'Dashboard Siswa',
            'siswa' => $siswa,
            'kelas' => $siswa->kelas,
        ]);
    }
}
