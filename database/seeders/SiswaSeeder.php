<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
// use App\Models\Siswa;
// use App\Models\User;
// use App\Models\Kelas;

class SiswaSeeder extends Seeder
{
    public function run(): void
    {
        //     $kelas = Kelas::all();

        //     // Kalau belum ada kelas, keluarin pesan biar tahu penyebab error
        //     if ($kelas->count() === 0) {
        //         $this->command->warn('⚠️  Tidak ada data kelas. Jalankan KelasSeeder dulu.');
        //         return;
        //     }

        //     foreach (range(1, 40) as $i) {
        //         $email = "siswa$i@sekolah.com";

        //         // Cek apakah user sudah ada
        //         $user = User::where('email', $email)->first();

        //         if (!$user) {
        //             $user = User::create([
        //                 'name' => "Siswa $i",
        //                 'email' => $email,
        //                 'password' => Hash::make('siswa123'),
        //                 'role' => 'siswa',
        //             ]);
        //             $this->command->info("✅ User {$user->email} berhasil dibuat");
        //         } else {
        //             $this->command->warn("ℹ️ User {$email} sudah ada, skip...");
        //         }

        //         // Cek apakah siswa sudah ada berdasarkan email
        //         $siswa = Siswa::where('email', $email)->first();

        //         if (!$siswa) {
        //             Siswa::create([
        //                 'user_id'       => $user->id,
        //                 'kelas_id'      => $kelas->random()->id,
        //                 'nama'          => "Siswa $i",
        //                 'nis'           => 1000 + $i,
        //                 'nisn'          => '202510' . $i,
        //                 'jenis_kelamin' => $i % 2 == 0 ? 'Laki-laki' : 'Perempuan',
        //                 'telepon'       => "08123456$i",
        //                 'status'        => 'AKTIF',
        //                 'email'         => $email,
        //                 'password'      => Hash::make('siswa123'), // plain, biar auto-hash oleh mutator
        //             ]);

        //             $this->command->info("✅ Siswa {$email} berhasil dibuat");
        //         } else {
        //             $this->command->warn("ℹ️ Siswa {$email} sudah ada, skip...");
        //         }
        //     }
    }
}
