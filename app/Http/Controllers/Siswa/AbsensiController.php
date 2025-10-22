<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Siswa;

class AbsensiController extends Controller
{
    /**
     * Menampilkan halaman daftar bulan absensi untuk siswa.
     */
    public function index()
    {
        // Ambil data dari session login
        $role = session('user_role');
        $siswaId = session('user_id'); // ini ID siswa, bukan user_id

        // Validasi akses
        if ($role !== 'siswa' || !$siswaId) {
            return redirect()->route('login')->withErrors(['error' => 'Akses ditolak!']);
        }

        // Ambil data siswa
        $siswa = Siswa::with(['kelas.waliKelas', 'kelas.tahunPelajaran'])
            ->where('id', $siswaId)
            ->first();

        if (!$siswa) {
            session()->flush();
            return redirect()->route('login')->withErrors(['error' => 'Data siswa tidak ditemukan!']);
        }

        return view('siswa.absensi', compact('siswa'));
    }

    /**
     * Menampilkan absensi detail per bulan.
     */
    public function show($bulan)
    {
        $role = session('user_role');
        $siswaId = session('user_id');

        if ($role !== 'siswa' || !$siswaId) {
            return redirect()->route('login')->withErrors(['error' => 'Akses ditolak!']);
        }

        $siswa = Siswa::with('kelas')->where('id', $siswaId)->first();

        if (!$siswa) {
            abort(404, 'Data siswa tidak ditemukan.');
        }

        // Contoh data absensi dummy (nanti diganti query dari tabel absensi)
        $dataAbsensi = [
            ['tanggal' => '2025-01-03', 'status' => 'Hadir'],
            ['tanggal' => '2025-01-04', 'status' => 'Izin'],
            ['tanggal' => '2025-01-05', 'status' => 'Sakit'],
        ];

        return view('siswa.absensi.show', compact('siswa', 'bulan', 'dataAbsensi'));
    }
}
