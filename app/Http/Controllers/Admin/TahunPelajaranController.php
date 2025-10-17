<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TahunPelajaran;

class TahunPelajaranController extends Controller
{
    public function index()
    {
        $tapel = TahunPelajaran::latest()->get();
        return view('admin.tahun-pelajaran.index', compact('tapel'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tahun_pelajaran' => 'required|string|max:20',
            'semester' => 'required|string|in:Ganjil,Genap',
            'jumlah_kelas' => 'nullable|integer'
        ]);

        TahunPelajaran::create([
            'tahun_pelajaran' => $request->tahun_pelajaran,
            'semester' => $request->semester,
            'jumlah_kelas' => $request->jumlah_kelas ?? 0,
        ]);

        return back()->with('success', 'Data tahun pelajaran berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        TahunPelajaran::findOrFail($id)->delete();
        return back()->with('success', 'Data berhasil dihapus!');
    }
}
