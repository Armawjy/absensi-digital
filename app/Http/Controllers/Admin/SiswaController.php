<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Kelas;

class SiswaController extends Controller
{
    /**
     * Tampilkan daftar semua siswa
     */
    public function index()
    {
        $siswas = Siswa::with('kelas')->orderBy('nama', 'asc')->paginate(10);
        return view('admin.siswa.index', compact('siswas'));
    }

    /**
     * Tampilkan form tambah siswa baru
     */
    public function create()
    {
        $kelas = Kelas::orderBy('nama_kelas', 'asc')->get();
        return view('admin.siswa.create', compact('kelas'));
    }

    /**
     * Simpan data siswa baru ke database
     */
    public function store(Request $request)
    {
        $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'nama' => 'required|string|max:100',
            'nis' => 'required|unique:siswas,nis',
            'nisn' => 'nullable|unique:siswas,nisn',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'telepon' => 'nullable|string|max:20',
            'status' => 'required|in:AKTIF,NONAKTIF',
        ]);

        Siswa::create($request->all());
        return redirect()->route('admin.siswa.index')->with('success', '✅ Data siswa berhasil ditambahkan.');
    }

    /**
     * Tampilkan detail siswa tertentu
     */
    public function show(string $id)
    {
        $siswa = Siswa::with('kelas')->findOrFail($id);
        return view('admin.siswa.show', compact('siswa'));
    }

    /**
     * Tampilkan form edit siswa
     */
    public function edit(string $id)
    {
        $siswa = Siswa::findOrFail($id);
        $kelas = Kelas::orderBy('nama_kelas', 'asc')->get();
        return view('admin.siswa.edit', compact('siswa', 'kelas'));
    }

    /**
     * Update data siswa
     */
    public function update(Request $request, string $id)
    {
        $siswa = Siswa::findOrFail($id);

        $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'nama' => 'required|string|max:100',
            'nis' => 'required|unique:siswas,nis,' . $id,
            'nisn' => 'nullable|unique:siswas,nisn,' . $id,
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'telepon' => 'nullable|string|max:20',
            'status' => 'required|in:AKTIF,NONAKTIF',
        ]);

        $siswa->update($request->all());
        return redirect()->route('admin.siswa.index')->with('success', '✅ Data siswa berhasil diperbarui.');
    }

    /**
     * Hapus data siswa
     */
    public function destroy(string $id)
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->delete();

        return redirect()->route('admin.siswa.index')->with('success', '🗑️ Data siswa berhasil dihapus.');
    }
}
