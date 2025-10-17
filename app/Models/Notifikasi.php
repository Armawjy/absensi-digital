<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notifikasi extends Model
{
    use HasFactory;

    protected $fillable =[
        'user_id',
        'judul',
        'isi',
        'jenis',
        'dibaca',
        'dari_role',
    ];

    public function user()
    {
        return $this->belongsTo(user::class);
    }
}
