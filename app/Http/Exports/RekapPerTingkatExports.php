<?php

namespace App\Http\Exports;


use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class RekapPerTingkatExports implements FromView
{
    protected $rekap;
    protected $tanggalAwal;
    protected $tanggalAkhir;

    public function __construct($rekap, $tanggalAwal, $tanggalAkhir)
    {
        $this->rekap = $rekap;
        $this->tanggalAwal = $tanggalAwal;
        $this->tanggalAkhir = $tanggalAkhir;
    }

    public function view(): View
    {
        return view('admin.absensi.rekap-tingkat-excel', [
            'rekap' => $this->rekap,
            'tanggalAwal' => $this->tanggalAwal,
            'tanggalAkhir' => $this->tanggalAkhir,
        ]);
    }
}
