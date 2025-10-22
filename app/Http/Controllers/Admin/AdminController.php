<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;
use App\Models\Guru;
use App\Models\Siswa;

class AdminController extends Controller
{
    // =========================
    // Admin
    // =========================
    public function indexAdmin()
    {
        
        $admins = Admin::orderBy('id')->get();
        return view('admin.admin.index', compact('admins'));
    }

    public function createAdmin()
    {
        return view('admin.admin.create');
    }

    public function storeAdmin(Request $request)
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

    // =========================
    // Guru
    // =========================
    public function indexGuru()
    {
        $gurus = Guru::orderBy('id')->get();
        return view('admin.guru.index', compact('gurus'));
    }

    public function createGuru()
    {
        return view('admin.guru.create');
    }

    public function storeGuru(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'nip' => 'nullable|unique:gurus,nip',
            'nuptk' => 'nullable|unique:gurus,nuptk',
            'telepon' => 'nullable|string|max:20',
            'status' => 'required|in:AKTIF,NONAKTIF',
        ]);

        $email = strtolower(str_replace(' ', '', $request->nama)) . '@sekolah.local';
        $password = Hash::make($request->nip ?? '123456'); // default password = NIP atau 123456

        Guru::create([
            'nama' => $request->nama,
            'jenis_kelamin' => $request->jenis_kelamin,
            'nip' => $request->nip,
            'nuptk' => $request->nuptk,
            'telepon' => $request->telepon,
            'status' => $request->status,
            'email' => $email,
            'password' => $password,
        ]);

        return redirect()->route('admin.guru.index')
            ->with('success', "Guru berhasil ditambahkan. Email: $email, Password: {$request->nip}");
    }

    // =========================
    // Siswa
    // =========================
    public function indexSiswa()
    {
        $siswas = Siswa::orderBy('id')->get();
        return view('admin.siswa.index', compact('siswas'));
    }

    public function createSiswa()
    {
        return view('admin.siswa.create');
    }

    public function storeSiswa(Request $request)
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

        $email = strtolower(str_replace(' ', '', $request->nis)) . '@sekolah.local';
        $password = Hash::make($request->nis); // default password = NIS

        Siswa::create([
            'kelas_id' => $request->kelas_id,
            'nama' => $request->nama,
            'nis' => $request->nis,
            'nisn' => $request->nisn,
            'jenis_kelamin' => $request->jenis_kelamin,
            'telepon' => $request->telepon,
            'status' => $request->status,
            'email' => $email,
            'password' => $password,
        ]);

        return redirect()->route('admin.siswa.index')
            ->with('success', "Siswa berhasil ditambahkan. Email: $email, Password: {$request->nis}");
    }
}
