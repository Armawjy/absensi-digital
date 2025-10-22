<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Absensi;
use App\Models\Notifikasi;

class SiswaController extends Controller
{
    public function index()
    {
        // Ambil data user dari session
        $siswaId = session('user_id');
        $role = session('user_role');

        // Validasi apakah login sebagai siswa
        if ($role !== 'siswa' || !$siswaId) {
            return redirect()->route('login')->withErrors(['error' => 'Akses ditolak!']);
        }

        // Ambil data siswa dari database
        $siswa = Siswa::with('kelas')->find($siswaId);

        // Jika siswa tidak ditemukan (misalnya datanya terhapus)
        if (!$siswa) {
            return redirect()->route('login')->withErrors(['error' => 'Data siswa tidak ditemukan!']);
        }

        // Hitung total kehadiran dan ketidakhadiran
        $totalHadir = Absensi::where('siswa_id', $siswa->id)
            ->where('status', 'hadir')
            ->count();

        $totalTidakHadir = Absensi::where('siswa_id', $siswa->id)
            ->where('status', 'tidak hadir')
            ->count();

        // Ambil notifikasi terbaru (maksimal 5)
        $notifikasi = Notifikasi::where('siswa_id', $siswa->id)
            ->latest()
            ->take(5)
            ->get();

        // Kirim data ke view
        return view('siswa.dashboard', compact(
            'siswa',
            'totalHadir',
            'totalTidakHadir',
            'notifikasi'
        ));
    }
}
