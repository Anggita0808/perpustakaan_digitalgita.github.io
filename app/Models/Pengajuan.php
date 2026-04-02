<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengajuan extends Model
{
    protected $table = 'pengajuans';
    protected $fillable = ['user_id', 'buku_id', 'tanggal_pinjam', 'tanggal_jatuh_tempo', 'status', 'petugas_id', 'tgl_kembali', 'total_denda', 'hari_terlambat', 'status_denda'];

    public function user()   { return $this->belongsTo(User::class); }
    public function buku()   { return $this->belongsTo(Buku::class); }
    public function petugas(){ return $this->belongsTo(User::class, 'petugas_id'); }
}
