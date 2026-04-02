<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'username', 'name', 'email', 'password', 'role',
        'nomer_induk', 'no_telp', 'jenis_kelamin',
        'tanggal_lahir', 'alamat', 'foto', 'plain_password',
        'kelas_jurusan', 'profil_lengkap',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    public function isKepala(): bool { return $this->role === 'kepala'; }
    public function isPetugas(): bool { return $this->role === 'petugas'; }
    public function isAnggota(): bool { return $this->role === 'anggota'; }
}
