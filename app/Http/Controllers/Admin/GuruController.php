<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Guru;

class GuruController extends Controller
{
    public function index()
    {
        $gurus = Guru::orderBy('nama', 'asc')->paginate(10);
        return view('admin.guru.index', compact('gurus'));
    }

    public function create()
    {
        return view('admin.guru.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'nip' => 'nullable|string|max:30|unique:gurus,nip',
            'nuptk' => 'nullable|string|max:30|unique:gurus,nuptk',
            'telepon' => 'nullable|string|max:20',
            'status' => 'required|in:AKTIF,NONAKTIF',
        ]);

        Guru::create($request->all());
        return redirect()->route('admin.guru.index')->with('success', '✅ Data guru berhasil ditambahkan.');
    }

    public function show($id)
    {
        $guru = Guru::findOrFail($id);
        return view('admin.guru.show', compact('guru'));
    }

    public function edit($id)
    {
        $guru = Guru::findOrFail($id);
        return view('admin.guru.edit', compact('guru'));
    }

    public function update(Request $request, $id)
    {
        $guru = Guru::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'nip' => 'nullable|string|max:30|unique:gurus,nip,' . $id,
            'nuptk' => 'nullable|string|max:30|unique:gurus,nuptk,' . $id,
            'telepon' => 'nullable|string|max:20',
            'status' => 'required|in:AKTIF,NONAKTIF',
        ]);

        $guru->update($request->all());
        return redirect()->route('admin.guru.index')->with('success', '✅ Data guru berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $guru = Guru::findOrFail($id);
        $guru->delete();

        return redirect()->route('admin.guru.index')->with('success', '🗑️ Data guru berhasil dihapus.');
    }
}
