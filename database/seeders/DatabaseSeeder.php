<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Kepala Perpustakaan (sudah tersedia di sistem)
        User::firstOrCreate(
            ['email' => 'anggitakepala@gmail.com'],
            [
                'name'     => 'Kepala Perpustakaan',
                'password' => Hash::make('anggita.kepala'),
                'role'     => 'kepala',
            ]
        );
    }
}
