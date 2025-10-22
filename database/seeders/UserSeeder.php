<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ======================
        // Admin
        // ======================

        $user = User::create([
            'username' => 'admin 1',
            'email'    => 'admin1@gmail.com',
            'password' => bcrypt('admin123'),
            'role'     => 'admin',
        ]);

        Admin::create([
            'user_id'       => $user->id,
            'nama'          => 'Armada',
            'jenis_kelamin' => 'laki-laki',
            'nip'           => '2398409',
            'nuptk'         => '234893',
            'telepon'       => '902384082',
            'alamat'        => 'Jl Perintis Kemerdekaan km 18',
        ]);
    }
}
