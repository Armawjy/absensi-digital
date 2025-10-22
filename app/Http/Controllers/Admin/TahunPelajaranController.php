<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Absensi;
use App\Models\Notifikasi;

class DashboardController extends Controller
{
    public function index()
    {
        // Ambil data dari session login
        $role = session('user_role');
        $siswaId = session('user_id'); // ini ID dari tabel siswas

        // Pastikan hanya siswa yang bisa akses
        if ($role !== 'siswa' || !$siswaId) {
            return redirect()->route('login')->withErrors(['error' => 'Akses ditolak!']);
        }

        // Ambil data siswa dari tabel siswas
        $siswa = Siswa::with('kelas')->where('id', $siswaId)->first();

        // Jika tidak ditemukan (misal datanya terhapus)
        if (!$siswa) {
            // Hapus session supaya tidak error terus
            session()->flush();
            return redirect()->route('login')->withErrors(['error' => 'Data siswa tidak ditemukan!']);
        }

        // Hitung jumlah kehadiran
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

        // Kirim ke view
        return view('siswa.dashboard', compact(
            'siswa',
            'totalHadir',
            'totalTidakHadir',
            'notifikasi'
        ));
    }
}
