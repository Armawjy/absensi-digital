<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\DataSekolah;

class DataSekolahController extends Controller
{
    /**
     * Tampilkan halaman edit data sekolah
     */
    public function index()
    {
        // Ambil data pertama (karena biasanya cuma 1 sekolah)
        $data = DataSekolah::first();

        // Jika belum ada, buat data kosong agar tidak error
        if (!$data) {
            $data = DataSekolah::create([
                'nama_sekolah' => '',
                'jenjang' => '',
                'npsn' => '',
                'nss' => '',
                'telepon' => '',
                'email' => '',
                'website' => '',
                'alamat' => '',
                'kode_pos' => '',
                'kepala_sekolah' => '',
                'logo' => '',
            ]);
        }

        return view('admin.data-sekolah.index', compact('data'));
    }

    /**
     * Update data sekolah (termasuk logo)
     */
    public function update(Request $request)
    {
        $data = DataSekolah::first();

        $validated = $request->validate([
            'nama_sekolah' => 'required|string|max:255',
            'jenjang' => 'required|string|max:50',
            'npsn' => 'nullable|string|max:50',
            'nss' => 'nullable|string|max:50',
            'telepon' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:100',
            'website' => 'nullable|string|max:100',
            'alamat' => 'nullable|string|max:255',
            'kode_pos' => 'nullable|string|max:10',
            'kepala_sekolah' => 'nullable|string|max:100',
            'logo' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
        ]);

        // Upload logo jika ada file baru
        if ($request->hasFile('logo')) {
            // Hapus logo lama
            if ($data->logo && Storage::exists('public/logo/' . $data->logo)) {
                Storage::delete('public/logo/' . $data->logo);
            }

            $filename = time() . '.' . $request->logo->extension();
            $request->logo->storeAs('public/logo', $filename);
            $validated['logo'] = $filename;
        }

        $data->update($validated);

        return redirect()->route('admin.data-sekolah.index')
            ->with('success', 'Data sekolah berhasil diperbarui!');
    }
}
