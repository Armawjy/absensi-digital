<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin;

class AdminController extends Controller
{
    /**
     * Tampilkan daftar admin.
     */
    public function index()
    {
        $admins = Admin::orderBy('id', 'asc')->get();
        return view('admin.admin.index', compact('admins'));
    }

    /**
     * Tampilkan form tambah admin.
     */
    public function create()
    {
        return view('admin.admin.create');
    }

    /**
     * Simpan data admin baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_admin' => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'nip' => 'nullable|string|max:30|unique:admins,nip',
            'nuptk' => 'nullable|string|max:30|unique:admins,nuptk',
            'telepon' => 'nullable|string|max:20',
            'status' => 'required|in:AKTIF,NONAKTIF',
        ]);

        Admin::create([
            'nama_admin' => $request->nama_admin,
            'jenis_kelamin' => $request->jenis_kelamin,
            'nip' => $request->nip,
            'nuptk' => $request->nuptk,
            'telepon' => $request->telepon,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.admin.index')->with('success', 'Data admin berhasil ditambahkan.');
    }

    /**
     * Tampilkan form edit admin.
     */
    public function edit($id)
    {
        $admin = Admin::findOrFail($id);
        return view('admin.admin.edit', compact('admin'));
    }

    /**
     * Update data admin.
     */
    public function update(Request $request, $id)
    {
        $admin = Admin::findOrFail($id);

        $request->validate([
            'nama_admin' => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'nip' => 'nullable|string|max:30|unique:admins,nip,' . $admin->id,
            'nuptk' => 'nullable|string|max:30|unique:admins,nuptk,' . $admin->id,
            'telepon' => 'nullable|string|max:20',
            'status' => 'required|in:AKTIF,NONAKTIF',
        ]);

        $admin->update([
            'nama_admin' => $request->nama_admin,
            'jenis_kelamin' => $request->jenis_kelamin,
            'nip' => $request->nip,
            'nuptk' => $request->nuptk,
            'telepon' => $request->telepon,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.admin.index')->with('success', 'Data admin berhasil diperbarui.');
    }

    /**
     * Hapus data admin.
     */
    public function destroy($id)
    {
        $admin = Admin::findOrFail($id);
        $admin->delete();

        return redirect()->route('admin.admin.index')->with('success', 'Data admin berhasil dihapus.');
    }
}
