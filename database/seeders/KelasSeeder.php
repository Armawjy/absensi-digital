<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Kelas;

class KelasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $kelasList = [
            '10 A', '10 B', '10 C',
            '11 A', '11 B', '11 C',
            '12 A', '12 B', '12 C',
        ];

        foreach ($kelasList as $nama) {
            Kelas::create([
                'nama_kelas' => strtoupper($nama), // jadi huruf besar semua

            ]);
       }
    }
}
