<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ======================
        // Admin
        // ======================
        Admin::create([
            'nama_admin' => 'Admin Utama',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin123'),
            'jenis_kelamin' => 'Laki-laki',
            'nip' => '1234567890',
            'status' => 'AKTIF',
        ]);
    }
}
