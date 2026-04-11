<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'role',
        'password',
    ];

    public function agenda()
    {
        return $this->hasMany(Agenda::class, 'id_user');
    }

    public function galeri()
    {
        return $this->hasMany(Galeri::class, 'id_user');
    }

    public function pengumuman()
    {
        return $this->hasMany(Pengumuman::class, 'id_user');
    }

    public function guru()
    {
        return $this->hasOne(Guru::class, 'id_user');
    }

    public function siswa()
    {
        return $this->hasOne(Siswa::class, 'id_user');
    }

    // --- Helper Role Functions ---
    public function isAdmin() {
        return $this->role === 'admin';
    }

    public function isGuru() {
        return $this->role === 'guru';
    }

    public function isSiswa() {
        return $this->role === 'siswa';
    }

    public function isOrangTua() {
        return $this->role === 'orangtua';
    }

    public function isKepalaMadrasah() {
        return $this->role === 'kepala_madrasah';
    }
    // ----------------------------

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}