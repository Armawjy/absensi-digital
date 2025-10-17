<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\Absensi;

class AbsensiController extends Controller
{
    /**
     * Tampilkan daftar kelas untuk dikelola absensinya.
     */
    public function index()
    {
        $kelas = Kelas::withCount('siswa')->get();

        return view('admin.absensi.index', compact('kelas'));
    }

    /**
     * Tampilkan daftar bulan untuk kelas tertentu.
     */
    public function kelola($kelas_id)
    {
        $kelas = Kelas::findOrFail($kelas_id);

        // Ambil semua bulan yang ada di data absensi kelas tersebut
        $bulanList = Absensi::where('kelas_id', $kelas_id)
            ->selectRaw('MONTH(tanggal) as bulan')
            ->groupBy('bulan')
            ->orderBy('bulan', 'asc')
            ->pluck('bulan');

        // Konversi angka ke nama bulan (opsional)
        $namaBulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        return view('admin.absensi.kelola', compact('kelas', 'bulanList', 'namaBulan'));
    }

    /**
     * Tampilkan detail absensi untuk kelas & bulan tertentu.
     */
    public function detailBulan($kelas_id, $bulan)
    {
        $kelas = Kelas::findOrFail($kelas_id);
        $siswa = Siswa::where('kelas_id', $kelas_id)->get();

        // Ambil absensi siswa bulan tersebut
        $absensi = Absensi::where('kelas_id', $kelas_id)
            ->whereMonth('tanggal', $bulan)
            ->get();

        // Biar tampil rapi: ubah nama bulan jadi teks
        $namaBulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        $bulanNama = $namaBulan[intval($bulan)] ?? 'Tidak Diketahui';

        return view('admin.absensi.detail-bulan', compact(
            'kelas',
            'siswa',
            'absensi',
            'bulan',
            'bulanNama'
        ));
    }
}
