<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Piket;
use Illuminate\Http\Request;

class PiketController extends Controller
{
    /**
     * Tampilkan semua data piket.
     */
    public function index()
    {
        $pikets = Piket::orderBy('id', 'asc')->get();
        return view('admin.piket.index', compact('pikets'));
    }

    /**
     * Form tambah piket baru.
     */
    public function create()
    {
        return view('admin.piket.create');
    }

    /**
     * Simpan data piket baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_piket' => 'required|string|max:100',
            'username'   => 'required|string|max:50|unique:pikets,username',
            'status'     => 'required|in:AKTIF,NONAKTIF',
        ]);

        Piket::create($request->only(['nama_piket', 'username', 'status']));

        return redirect()->route('admin.piket.index')->with('success', 'Data piket berhasil ditambahkan.');
    }

    /**
     * Form edit data piket.
     */
    public function edit(string $id)
    {
        $piket = Piket::findOrFail($id);
        return view('admin.piket.edit', compact('piket'));
    }

    /**
     * Update data piket.
     */
    public function update(Request $request, string $id)
    {
        $piket = Piket::findOrFail($id);

        $request->validate([
            'nama_piket' => 'required|string|max:100',
            'username'   => 'required|string|max:50|unique:pikets,username,' . $piket->id,
            'status'     => 'required|in:AKTIF,NONAKTIF',
        ]);

        $piket->update($request->only(['nama_piket', 'username', 'status']));

        return redirect()->route('admin.piket.index')->with('success', 'Data piket berhasil diperbarui.');
    }

    /**
     * Hapus data piket.
     */
    public function destroy(string $id)
    {
        $piket = Piket::findOrFail($id);
        $piket->delete();

        return redirect()->route('admin.piket.index')->with('success', 'Data piket berhasil dihapus.');
    }
}
