<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pengajuans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('buku_id')->constrained('bukus')->onDelete('cascade');
            $table->date('tanggal_pinjam');
            $table->date('tanggal_jatuh_tempo')->nullable();
            $table->string('status')->default('pending'); // pending, Dipinjam, Ditolak, Menunggu Konfirmasi, Dikembalikan
            $table->foreignId('petugas_id')->nullable()->constrained('users')->onDelete('set null');
            $table->date('tgl_kembali')->nullable();
            $table->integer('hari_terlambat')->default(0);
            $table->decimal('total_denda', 10, 2)->default(0);
            $table->string('status_denda')->nullable(); // Belum Lunas, Lunas
            $table->text('alasan')->nullable();
            $table->timestamps();
        });

        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('buku_id')->constrained('bukus')->onDelete('cascade');
            $table->date('tanggal_pinjam');
            $table->date('tanggal_jatuh_tempo')->nullable();
            $table->date('tanggal_kembali')->nullable();
            $table->string('status')->default('Dipinjam'); // Dipinjam, Dikembalikan, Ditolak
            $table->decimal('total_denda', 10, 2)->default(0);
            $table->string('status_denda')->nullable();
            $table->timestamps();
        });

        Schema::create('notifikasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('judul');
            $table->text('pesan');
            $table->string('tipe')->default('info'); // info, denda, dipinjam, kembali, reminder
            $table->foreignId('pengajuan_id')->nullable()->constrained('pengajuans')->onDelete('set null');
            $table->boolean('dibaca')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifikasis');
        Schema::dropIfExists('transaksis');
        Schema::dropIfExists('pengajuans');
    }
};
