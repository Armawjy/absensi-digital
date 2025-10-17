<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataSekolah extends Model
{
    use HasFactory;

    protected $table = 'data_sekolah';

    protected $fillable = [
        'nama_sekolah',
        'jenjang',
        'npsn',
        'nss',
        'telepon',
        'email',
        'website',
        'alamat',
        'kode_pos',
        'kepala_sekolah',
        'logo',
    ];
}
