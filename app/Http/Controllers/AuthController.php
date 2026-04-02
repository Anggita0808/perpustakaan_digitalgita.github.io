<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($request->only('email', 'password'), $request->remember)) {
            $request->session()->regenerate();
            return $this->redirectByRole(Auth::user()->role);
        }

        return back()->withErrors(['email' => 'Email atau password salah.'])->withInput();
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = User::create([
            'name'           => $request->name,
            'email'          => $request->email,
            'password'       => Hash::make($request->password),
            'plain_password' => $request->password,
            'role'           => 'anggota',
        ]);

        Auth::login($user);
        // Anggota baru wajib isi profil
        return redirect()->route('anggota.profil.edit')
            ->with('wajib_isi', 'Selamat datang! Harap lengkapi profil Anda terlebih dahulu.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('welcome');
    }

    private function redirectByRole(string $role)
    {
        if ($role === 'anggota' && !Auth::user()->profil_lengkap) {
            return redirect()->route('anggota.profil.edit')
                ->with('wajib_isi', 'Harap lengkapi profil Anda terlebih dahulu.');
        }
        return match($role) {
            'kepala'  => redirect()->route('kepala.dashboard'),
            'petugas' => redirect()->route('petugas.dashboard'),
            default   => redirect()->route('anggota.dashboard'),
        };
    }
}
