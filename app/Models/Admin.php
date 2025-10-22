<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable; // <--- penting
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Admin extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'user_id',
        'nama',
        'jenis_kelamin',
        'nip',
        'nuptk',
        'telepon',
        'alamat',
        'foto',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id')->withDefault();
    }
}
