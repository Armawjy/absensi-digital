<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    // Mass assignable fields
    protected $fillable = [
        'name',
        'email',
        'password',
        'role', 
        'jenis_kelamin',
        'nip',
        'nuptk',
        'telepon',
        'alamat',
        'foto',
    ];

    // Hidden fields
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
        return $this->hasOne(Admin::class);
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
