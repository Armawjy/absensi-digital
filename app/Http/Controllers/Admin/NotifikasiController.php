<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use App\Models\User;
use Illuminate\Http\Request;

class NotifikasiController extends Controller
{
    public function index()
    {
        $notifikasis = Notifikasi::latest()->paginate(10);
        $users = User::all();

        return view('admin.notifikasi.index', compact('notifikasis', 'users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'jenis' => 'required|in:Peringatan,Informasi',
        ]);

        Notifikasi::create([
            'user_id' => $request->user_id,
            'judul' => $request->judul,
            'isi' => $request->isi,
            'jenis' => $request->jenis,
            'dari_role' => 'admin',
        ]);

        return redirect()->back()->with('success', 'Notifikasi berhasil dikirim!');
    }

    public function destroy($id)
    {
        Notifikasi::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Notifikasi berhasil dihapus.');
    }
}
