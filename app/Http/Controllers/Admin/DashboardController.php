<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Admin;
use App\Models\Kelas;
use App\Models\TahunPelajaran;

class DashboardController extends Controller
{
    public function index()
    {
        // Ambil data jumlah dari database
        $jumlahSiswa = Siswa::count();
        $jumlahGuru = Guru::count();
        $jumlahAdmin = Admin::count();
        $jumlahKelas = Kelas::count();
        $jumlahTahunPelajaran = TahunPelajaran::count();

        // Kirim ke view
        return view('admin.dashboard', compact(
            'jumlahSiswa',
            'jumlahGuru',
            'jumlahAdmin',
            'jumlahKelas',
            'jumlahTahunPelajaran'
        ));
    }
}
