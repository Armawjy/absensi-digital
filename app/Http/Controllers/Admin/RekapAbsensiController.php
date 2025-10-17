<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Absensi;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Exports\RekapPerTingkatExports;

class RekapAbsensiController extends Controller
{
    /**
     * Halaman utama rekap absensi
     */
    public function index()
    {
        // Tampilkan halaman utama rekap
        return view('admin.absensi.rekap-index');
    }

    /**
     * ✅ Rekap per tingkat — cetak PDF atau Excel berdasarkan range tanggal
     */
    public function rekapPerTingkat(Request $request)
    {
        $request->validate([
            'tanggal_awal' => 'required|date',
            'tanggal_akhir' => 'required|date|after_or_equal:tanggal_awal',
            'jenis_cetak' => 'required|in:pdf,excel'
        ]);

        $tanggalAwal = $request->tanggal_awal;
        $tanggalAkhir = $request->tanggal_akhir;

        $absensi = Absensi::with(['siswa.kelas'])
            ->whereBetween('tanggal', [$tanggalAwal, $tanggalAkhir])
            ->get();

        if ($absensi->isEmpty()) {
            return back()->with('error', 'Tidak ada data absensi pada rentang tanggal tersebut.');
        }

        $rekap = $absensi->groupBy(function ($item) {
            return substr($item->siswa->kelas->nama_kelas, 0, 3);
        });

        if ($request->jenis_cetak === 'pdf') {
            $pdf = PDF::loadView('admin.absensi.rekap-tingkat-pdf', [
                'rekap' => $rekap,
                'tanggalAwal' => $tanggalAwal,
                'tanggalAkhir' => $tanggalAkhir
            ])->setPaper('a4', 'landscape');

            return $pdf->download('Rekap-Absensi-PerTingkat.pdf');
        }

        if ($request->jenis_cetak === 'excel') {
            $fileName = 'Rekap-Absensi-PerTingkat.xlsx';
            return Excel::download(new RekapPerTingkatExports($rekap, $tanggalAwal, $tanggalAkhir),$fileName
            );
        }

        return back()->with('error', 'Jenis cetak tidak valid.');
    }

    /**
     * ✅ Export semua rekap absensi ke PDF
     */
    public function exportPdf()
    {
        $absensi = Absensi::with(['siswa.kelas'])->get();

        if ($absensi->isEmpty()) {
            return back()->with('error', 'Belum ada data absensi yang bisa diexport.');
        }

        $rekap = $absensi->groupBy(function ($item) {
            return substr($item->siswa->kelas->nama_kelas, 0, 3);
        });

        $pdf = Pdf::loadView('admin.absensi.rekap-semua-pdf', [
            'rekap' => $rekap
        ])->setPaper('a4', 'landscape');

        return $pdf->download('Rekap-Absensi-Semua.pdf');
    }

    /**
     * ✅ Export semua rekap absensi ke Excel
     */
    public function exportExcel()
    {
        $absensi = Absensi::with(['siswa.kelas'])->get();

        if ($absensi->isEmpty()) {
            return back()->with('error', 'Belum ada data absensi yang bisa diexport.');
        }

        $rekap = $absensi->groupBy(function ($item) {
            return substr($item->siswa->kelas->nama_kelas, 0, 3);
        });

        $fileName = 'Rekap-Absensi-Semua.xlsx';
        return Excel::download(new RekapPerTingkatExports($rekap, null, null), $fileName);
    }
}
