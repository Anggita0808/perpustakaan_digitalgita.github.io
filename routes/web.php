<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\KepalaController;

// Public
Route::get('/', fn() => view('welcome'))->name('welcome');
Route::get('/katalog', [BukuController::class, 'katalog'])->name('katalog');

// Auth
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register')->middleware('guest');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

use App\Http\Controllers\AnggotaController;

Route::get('/dashboard', function () {
    $role = Auth::user()->role;
    return match($role) {
        'kepala'  => redirect()->route('kepala.dashboard'),
        'petugas' => redirect()->route('petugas.dashboard'),
        default   => redirect()->route('anggota.dashboard'),
    };
})->name('dashboard')->middleware('auth');
Route::prefix('anggota')->name('anggota.')->middleware('auth')->group(function () {
    Route::get('/dashboard', [AnggotaController::class, 'dashboard'])->name('dashboard');
    Route::get('/profil', [AnggotaController::class, 'profil'])->name('profil');
    Route::get('/profil/edit', [AnggotaController::class, 'editProfil'])->name('profil.edit');
    Route::post('/profil/update', [AnggotaController::class, 'updateProfil'])->name('profil.update');
    Route::get('/daftar-buku', [AnggotaController::class, 'daftarBuku'])->name('daftar.buku');
    Route::get('/buku/{buku}', [AnggotaController::class, 'detailBuku'])->name('buku.detail');
    Route::post('/buku/{buku}/ajukan', [AnggotaController::class, 'ajukanPinjaman'])->name('buku.ajukan');
    Route::get('/pinjaman-saya', [AnggotaController::class, 'pinjamanSaya'])->name('pinjaman.saya');
    Route::post('/pinjaman/{pengajuan}/kembalikan', [AnggotaController::class, 'ajukanKembali'])->name('pinjaman.kembalikan');
    Route::get('/pemberitahuan', [AnggotaController::class, 'pemberitahuan'])->name('pemberitahuan');
    Route::get('/pemberitahuan/{notifikasi}', [AnggotaController::class, 'lihatNotif'])->name('notif.lihat');
});

use App\Http\Controllers\PetugasController;

// Dashboard Petugas
Route::prefix('petugas')->name('petugas.')->middleware('auth')->group(function () {
    Route::get('/dashboard', [PetugasController::class, 'dashboard'])->name('dashboard');
    Route::get('/pengajuan', [PetugasController::class, 'pengajuan'])->name('pengajuan');
    Route::post('/pengajuan/{pengajuan}/pinjamkan', [PetugasController::class, 'pinjamkan'])->name('pinjamkan');
    Route::post('/pengajuan/{pengajuan}/tolak', [PetugasController::class, 'tolak'])->name('tolak');
   // Buku
Route::get('/buku', [PetugasController::class, 'buku'])->name('buku');
Route::get('/buku/tambah', [PetugasController::class, 'tambahBuku'])->name('buku.tambah');
Route::post('/buku', [PetugasController::class, 'storeBuku'])->name('buku.store');

// ✅ TAMBAHAN INI
Route::get('/buku/{buku}/edit', [PetugasController::class, 'editBuku'])->name('buku.edit');
Route::put('/buku/{buku}', [PetugasController::class, 'updateBuku'])->name('buku.update');

Route::delete('/buku/{buku}', [PetugasController::class, 'destroyBuku'])->name('buku.destroy');
    // Pengembalian
    Route::get('/pengembalian', [PetugasController::class, 'pengembalian'])->name('pengembalian');
    Route::post('/pengembalian/{pengajuan}/hitung-denda', [PetugasController::class, 'hitungDenda'])->name('hitung.denda');
    Route::post('/pengembalian/{pengajuan}/konfirmasi', [PetugasController::class, 'konfirmasiKembali'])->name('konfirmasi.kembali');
    // Profile
    Route::get('/profile', [PetugasController::class, 'profile'])->name('profile');
    Route::get('/profile/edit', [PetugasController::class, 'editProfile'])->name('profile.edit');
    Route::post('/profile/update', [PetugasController::class, 'updateProfile'])->name('profile.update');
});

// Dashboard Kepala
Route::prefix('kepala')->name('kepala.')->middleware('auth')->group(function () {
    Route::get('/dashboard', [KepalaController::class, 'dashboard'])->name('dashboard');
    // Petugas
    Route::get('/petugas', [KepalaController::class, 'petugas'])->name('petugas');
    Route::post('/petugas', [KepalaController::class, 'storePetugas'])->name('petugas.store');
    Route::delete('/petugas/{user}', [KepalaController::class, 'destroyPetugas'])->name('petugas.destroy');
    // Anggota
    Route::get('/anggota', [KepalaController::class, 'anggota'])->name('anggota');
    Route::get('/anggota/{user}', [KepalaController::class, 'showAnggota'])->name('anggota.show');
    Route::delete('/anggota/{user}', [KepalaController::class, 'destroyAnggota'])->name('anggota.destroy');
    // Buku
    Route::get('/buku', [KepalaController::class, 'buku'])->name('buku');
    Route::post('/buku', [KepalaController::class, 'storeBuku'])->name('buku.store');
    Route::delete('/buku/{buku}', [KepalaController::class, 'destroyBuku'])->name('buku.destroy');
    // Transaksi
    Route::get('/transaksi', [KepalaController::class, 'transaksi'])->name('transaksi');
});
