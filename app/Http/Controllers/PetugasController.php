<?php

namespace App\Http\Controllers;

use App\Models\Pengajuan;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class PetugasController extends Controller
{
    public function dashboard()
    {
        $totalBuku      = Buku::count();
        $totalPending   = Pengajuan::where('status', 'pending')->count();
        $totalDipinjam  = Pengajuan::where('status', 'Dipinjam')->count();
        return view('petugas.dashboard', compact('totalBuku','totalPending','totalDipinjam'));
    }

    public function pengajuan()
    {
        $pending   = Pengajuan::with(['user','buku'])
                        ->where('status', 'pending')
                        ->latest()->get();

        $dikonfirmasi = Pengajuan::with(['user','buku','petugas'])
                        ->where('petugas_id', Auth::id())
                        ->whereIn('status', ['Dipinjam','Ditolak'])
                        ->latest()->get();

        return view('petugas.pengajuan', compact('pending','dikonfirmasi'));
    }

    public function pinjamkan(Request $request, Pengajuan $pengajuan)
    {
        $request->validate(['tanggal_jatuh_tempo' => 'required|date']);
        $jatuhTempo = $request->tanggal_jatuh_tempo;

        $pengajuan->update([
            'status'              => 'Dipinjam',
            'tanggal_jatuh_tempo' => $jatuhTempo,
            'petugas_id'          => Auth::id(),
        ]);

        return redirect()->route('petugas.pengajuan')->with('success', 'Buku berhasil dipinjamkan. Jatuh tempo: ' . Carbon::parse($jatuhTempo)->format('d/m/Y'));
    }

    public function tolak(Pengajuan $pengajuan)
    {
        $pengajuan->update([
            'status'     => 'Ditolak',
            'petugas_id' => Auth::id(),
        ]);

        return back()->with('success', 'Pengajuan berhasil ditolak.');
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
        return view('petugas.buku', compact('bukus'));
    }

    public function tambahBuku()
    {
        return view('petugas.buku-tambah');
    }

    public function storeBuku(Request $request)
    {
        $request->validate([
            'kode_buku'    => 'required|string|unique:bukus,kode_buku',
            'judul'        => 'required|string',
            'penulis'      => 'required|string',
            'tahun_terbit' => 'required|string',
            'stok'         => 'required|integer|min:0',
            'cover'        => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
        ]);

        $coverPath = null;
        if ($request->hasFile('cover')) {
            $coverPath = $request->file('cover')->store('covers', 'public');
        }

        Buku::create([
            'kode_buku'    => $request->kode_buku,
            'judul'        => $request->judul,
            'penulis'      => $request->penulis,
            'tahun_terbit' => $request->tahun_terbit,
            'stok'         => $request->stok,
            'cover'        => $coverPath,
        ]);

        return redirect()->route('petugas.buku')->with('success', 'Buku berhasil ditambahkan.');
    }
// EDIT BUKU
public function editBuku($id)
{
    $buku = Buku::findOrFail($id);
    return view('petugas.buku-edit', compact('buku'));
}

// UPDATE BUKU
public function updateBuku(Request $request, $id)
{
    $buku = Buku::findOrFail($id);

    $data = $request->validate([
        'kode_buku'    => 'required|string|unique:bukus,kode_buku,' . $id,
        'judul'        => 'required|string',
        'penulis'      => 'required|string',
        'tahun_terbit' => 'required|string',
        'stok'         => 'required|integer|min:0',
        'cover'        => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
    ]);

    if ($request->hasFile('cover')) {
        // hapus cover lama
        if ($buku->cover) {
            Storage::disk('public')->delete($buku->cover);
        }
        $data['cover'] = $request->file('cover')->store('covers', 'public');
    }

    $buku->update($data);

    return redirect()->route('petugas.buku')->with('success', 'Buku berhasil diupdate');
}
    public function destroyBuku(Buku $buku)
    {
        if ($buku->cover) Storage::disk('public')->delete($buku->cover);
        $buku->delete();
        return back()->with('success', 'Buku berhasil dihapus.');
    }

    // ── PENGEMBALIAN ──────────────────────────────────────
    public function pengembalian()
    {
        $dipinjam = Pengajuan::with(['user','buku'])
            ->whereIn('status', ['Dipinjam', 'Menunggu Konfirmasi'])
            ->latest()->get();

        $dikembalikan = Pengajuan::with(['user','buku'])
            ->where('status', 'Dikembalikan')
            ->where('petugas_id', Auth::id())
            ->latest()->get();

        return view('petugas.pengembalian', compact('dipinjam','dikembalikan'));
    }

    public function hitungDenda(Request $request, Pengajuan $pengajuan)
    {
        $request->validate(['hari_terlambat' => 'required|integer|min:1']);

        $hari       = (int) $request->hari_terlambat;
        $totalDenda = $hari * 5000;
        $tglKembali = Carbon::now()->format('Y-m-d');

        $pengajuan->update([
            'hari_terlambat' => $hari,
            'total_denda'    => $totalDenda,
            'tgl_kembali'    => $tglKembali,
            'status_denda'   => 'Belum Lunas',
            'status'         => 'Dikembalikan',
            'petugas_id'     => Auth::id(),
        ]);

        // Kirim notifikasi denda ke anggota
        \App\Models\Notifikasi::create([
            'user_id'      => $pengajuan->user_id,
            'judul'        => 'Denda Keterlambatan Pengembalian',
            'pesan'        => "Buku \"{$pengajuan->buku->judul}\" terlambat dikembalikan {$hari} hari.\nDenda yang harus dibayar: Rp " . number_format($totalDenda, 0, ',', '.') . ".\nJatuh tempo: " . Carbon::parse($pengajuan->tanggal_jatuh_tempo)->format('d/m/Y') . ".\nTanggal kembali: " . Carbon::parse($tglKembali)->format('d/m/Y') . ".\nSegera lunasi denda ke petugas perpustakaan.",
            'tipe'         => 'denda',
            'pengajuan_id' => $pengajuan->id,
        ]);

        return back()->with('success',
            'Denda dikonfirmasi: Rp ' . number_format($totalDenda, 0, ',', '.') .
            ' (' . $hari . ' hari × Rp 5.000). Notifikasi terkirim ke anggota.');
    }

    public function konfirmasiKembali(Pengajuan $pengajuan)
    {
        $pengajuan->update([
            'tgl_kembali'  => Carbon::now()->format('Y-m-d'),
            'total_denda'  => 0,
            'status_denda' => 'Lunas',
            'status'       => 'Dikembalikan',
            'petugas_id'   => Auth::id(),
        ]);

        // Kirim notifikasi berhasil dikembalikan ke anggota
        \App\Models\Notifikasi::create([
            'user_id'      => $pengajuan->user_id,
            'judul'        => 'Pengembalian Buku Dikonfirmasi',
            'pesan'        => "Pengembalian buku \"{$pengajuan->buku->judul}\" telah dikonfirmasi oleh petugas.\nTanggal kembali: " . Carbon::now()->format('d/m/Y') . ".\nTerima kasih telah mengembalikan buku tepat waktu!",
            'tipe'         => 'kembali',
            'pengajuan_id' => $pengajuan->id,
        ]);

        return back()->with('success', 'Buku berhasil dikonfirmasi dikembalikan. Notifikasi terkirim ke anggota.');
    }

    // ── PROFILE ──────────────────────────────────────────
    public function profile()
    {
        return view('petugas.profile', ['user' => Auth::user()]);
    }

    public function editProfile()
    {
        return view('petugas.profile-edit', ['user' => Auth::user()]);
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'username'      => 'required|string|max:255',
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|unique:users,email,'.$user->id,
            'no_telp'       => 'required|string',
            'nomer_induk'   => 'required|string',
            'jenis_kelamin' => 'required',
            'tanggal_lahir' => 'required|date',
            'alamat'        => 'required|string',
            'foto'          => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
        ]);

        $data = $request->only(['username','name','email','no_telp','nomer_induk','jenis_kelamin','tanggal_lahir','alamat']);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('foto-petugas', 'public');
        }

        $user->update($data);

        return redirect()->route('petugas.profile')->with('success', 'Profil berhasil diperbarui.');
    }
}
