<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'username',
        'email',
        'password',
        'role',
        'status'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Casts
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // Relasi notifikasi
    public function notifikasis()
    {
        return $this->hasMany(Notifikasi::class, 'user_id');
    }

    // Relasi ke profil admin
    public function admin()
    {
        return $this->hasOne(Admin::class, 'user_id', 'id');
    }

    // Relasi ke profil guru
    public function guru()
    {
        return $this->hasOne(Guru::class);
    }

    // Relasi ke profil siswa
    public function siswa()
    {
        return $this->hasOne(Siswa::class);
    }
}
