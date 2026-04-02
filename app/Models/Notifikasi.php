<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notifikasi extends Model
{
    protected $table = 'notifikasis';
    protected $fillable = ['user_id', 'judul', 'pesan', 'tipe', 'pengajuan_id', 'dibaca'];

    public function pengajuan() { return $this->belongsTo(Pengajuan::class); }
}
