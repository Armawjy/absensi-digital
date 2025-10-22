<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable; // <--- penting
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Admin extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'nama_admin',
        'jenis_kelamin',
        'nip',
        'nuptk',
        'telepon',
        'status',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}
