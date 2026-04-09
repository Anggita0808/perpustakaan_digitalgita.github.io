<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Buku;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class KepalaController extends Controller
{
    public function dashboard()
    {
        $totalAnggota = User::where('role', 'anggota')->count();
        $totalBuku    = Buku::count();
        $totalDipinjam = Transaksi::where('status', 'Dipinjam')->count();
        $totalPetugas = User::where('role', 'petugas')->count();
        return view('kepala.dashboard', compact('totalAnggota','totalBuku','totalDipinjam','totalPetugas'));
    }

    // ── PETUGAS ──────────────────────────────────────────
    public function petugas()
    {
        $petugas = User::where('role', 'petugas')->latest()->get();
        return view('kepala.petugas', compact('petugas'));
    }

    public function storePetugas(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);

        User::create([
            'name'           => $request->name,
            'email'          => $request->email,
            'password'       => Hash::make($request->password),
            'plain_password' => $request->password,
            'role'           => 'petugas',
        ]);

        return back()->with('success', 'Akun petugas berhasil dibuat.');
    }

    public function destroyPetugas(User $user)
    {
        $user->delete();
        return back()->with('success', 'Akun petugas berhasil dihapus.');
    }

    // ── ANGGOTA ──────────────────────────────────────────
    public function anggota(Request $request)
    {
        $query = User::where('role', 'anggota');
        if ($request->filled('cari')) {
            $cari = $request->cari;
            $query->where(function ($q) use ($cari) {
                $q->where('username', 'like', "%$cari%")
                  ->orWhere('name', 'like', "%$cari%")
                  ->orWhere('nomer_induk', 'like', "%$cari%");
            });
        }
        $anggotas = $query->latest()->get();
        return view('kepala.anggota', compact('anggotas'));
    }

    public function showAnggota(User $user)
    {
        return view('kepala.anggota-show', compact('user'));
    }

    public function destroyAnggota(User $user)
    {
        $user->delete();
        return back()->with('success', 'Akun anggota berhasil dihapus.');
    }

    // ── BUKU ─────────────────────────────────────────────
    public function buku(Request $request)
    {
        $query = Buku::query();
        if ($request->filled('cari')) {
            $cari = $request->cari;
            $query->where('kode_buku', 'like', "%$cari%")
                  ->orWhere('judul', 'like', "%$cari%");
        }
        $bukus = $query->latest()->get();
        return view('kepala.buku', compact('bukus'));
    }

    public function storeBuku(Request $request)
    {
        $request->validate([
            'judul'        => 'required|string',
            'penulis'      => 'required|string',
            'tahun_terbit' => 'required|string',
            'stok'         => 'required|integer|min:0',
            'cover'        => 'nullable|image|max:2048',
        ]);

        $kode = 'BOOK' . str_pad(Buku::count() + 1, 4, '0', STR_PAD_LEFT);
        $coverPath = null;
        if ($request->hasFile('cover')) {
            $coverPath = $request->file('cover')->store('covers', 'public');
        }

        Buku::create([
            'kode_buku'    => $kode,
            'judul'        => $request->judul,
            'penulis'      => $request->penulis,
            'tahun_terbit' => $request->tahun_terbit,
            'stok'         => $request->stok,
            'cover'        => $coverPath,
        ]);

        return back()->with('success', 'Buku berhasil ditambahkan.');
    }

    public function destroyBuku(Buku $buku)
    {
        $buku->delete();
        return back()->with('success', 'Buku berhasil dihapus.');
    }

    // ── TRANSAKSI ─────────────────────────────────────────
    public function transaksi(Request $request)
    {
        $tab = $request->get('tab', 'peminjaman');
        $peminjaman  = Transaksi::with(['user','buku'])
            ->whereIn('status', ['Dipinjam','Ditolak'])
            ->latest()->get();
        $pengembalian = Transaksi::with(['user','buku'])
            ->where('status', 'Dikembalikan')
            ->latest()->get();
        return view('kepala.transaksi', compact('peminjaman','pengembalian','tab'));
    }
}
