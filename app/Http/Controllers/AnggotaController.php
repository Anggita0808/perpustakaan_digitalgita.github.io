<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Pengajuan;
use App\Models\Notifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class AnggotaController extends Controller
{
    // Cek profil lengkap, redirect jika belum
    private function cekProfil()
    {
        $user = Auth::user();
        if (!$user->profil_lengkap) {
            return redirect()->route('anggota.profil.edit')
                ->with('wajib_isi', 'Harap lengkapi profil Anda terlebih dahulu.');
        }
        return null;
    }

    public function dashboard()
    {
        $sedangDipinjam  = Pengajuan::where('user_id', Auth::id())->where('status', 'Dipinjam')->count();
        $pengajuanPending = Pengajuan::where('user_id', Auth::id())->where('status', 'pending')->count();
        $totalDikembalikan = Pengajuan::where('user_id', Auth::id())->where('status', 'Dikembalikan')->count();
        return view('anggota.dashboard', compact('sedangDipinjam','pengajuanPending','totalDikembalikan'));
    }

    // ── PROFIL ──────────────────────────────────────────
    public function profil()
    {
        return view('anggota.profil', ['user' => Auth::user()]);
    }

    public function editProfil()
    {
        return view('anggota.profil-edit', ['user' => Auth::user()]);
    }

    public function updateProfil(Request $request)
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
            'kelas_jurusan' => 'required|string',
            'foto'          => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
        ]);

        $data = $request->only([
            'username','name','email','no_telp','nomer_induk',
            'jenis_kelamin','tanggal_lahir','alamat','kelas_jurusan'
        ]);
        $data['profil_lengkap'] = 1;
        // Simpan plain_password jika ada perubahan password
        if ($request->filled('password')) {
            $data['password']       = \Illuminate\Support\Facades\Hash::make($request->password);
            $data['plain_password'] = $request->password;
        }

        if ($request->hasFile('foto')) {
            if ($user->foto) Storage::disk('public')->delete($user->foto);
            $data['foto'] = $request->file('foto')->store('foto-anggota', 'public');
        }

        if ($request->input('hapus_foto') && $user->foto) {
            Storage::disk('public')->delete($user->foto);
            $data['foto'] = null;
        }

        $user->update($data);
        return redirect()->route('anggota.profil')->with('success', 'Profil berhasil diperbarui.');
    }

    // ── DAFTAR BUKU ──────────────────────────────────────
    public function daftarBuku(Request $request)
    {
        if ($r = $this->cekProfil()) return $r;

        $query = Buku::query();
        if ($request->filled('cari')) {
            $cari = $request->cari;
            $query->where('judul', 'like', "%$cari%")
                  ->orWhere('penulis', 'like', "%$cari%");
        }
        $bukus = $query->latest()->get();
        return view('anggota.daftar-buku', compact('bukus'));
    }

    public function detailBuku(Buku $buku)
    {
        if ($r = $this->cekProfil()) return $r;

        $sudahAjukan = Pengajuan::where('user_id', Auth::id())
            ->where('buku_id', $buku->id)
            ->whereIn('status', ['pending', 'Dipinjam'])
            ->exists();

        return view('anggota.detail-buku', compact('buku', 'sudahAjukan'));
    }

    public function ajukanPinjaman(Request $request, Buku $buku)
    {
        $sudah = Pengajuan::where('user_id', Auth::id())
            ->where('buku_id', $buku->id)
            ->whereIn('status', ['pending', 'Dipinjam'])
            ->exists();

        if (!$sudah) {
            Pengajuan::create([
                'user_id'        => Auth::id(),
                'buku_id'        => $buku->id,
                'tanggal_pinjam' => Carbon::today()->format('Y-m-d'),
                'status'         => 'pending',
            ]);
        }

        return back()->with('berhasil_ajukan', true);
    }

    // ── PINJAMAN SAYA ────────────────────────────────────
    public function pinjamanSaya()
    {
        $aktif = Pengajuan::with('buku')
            ->where('user_id', Auth::id())
            ->whereIn('status', ['pending', 'Dipinjam', 'Menunggu Konfirmasi'])
            ->latest()->get();

        $dikembalikan = Pengajuan::with('buku')
            ->where('user_id', Auth::id())
            ->where('status', 'Dikembalikan')
            ->latest()->get();

        return view('anggota.pinjaman-saya', compact('aktif', 'dikembalikan'));
    }

    public function ajukanKembali(Pengajuan $pengajuan)
    {
        if ($pengajuan->user_id !== Auth::id()) abort(403);

        $pengajuan->update(['status' => 'Menunggu Konfirmasi']);

        return back()->with('success', 'Pengajuan pengembalian berhasil dikirim. Menunggu konfirmasi petugas.');
    }

    // ── PEMBERITAHUAN ────────────────────────────────────
    public function pemberitahuan()
    {
        $notifs = Notifikasi::where('user_id', Auth::id())
            ->latest()->get();

        return view('anggota.pemberitahuan', compact('notifs'));
    }

    public function lihatNotif(Notifikasi $notifikasi)
    {
        $notifikasi->update(['dibaca' => 1]);
        return view('anggota.notif-detail', compact('notifikasi'));
    }
}
