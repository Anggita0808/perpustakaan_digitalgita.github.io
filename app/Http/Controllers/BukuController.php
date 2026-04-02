<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Support\Facades\Schema;

class BukuController extends Controller
{
    public function katalog()
    {
        $bukus = Schema::hasTable('bukus') ? Buku::latest()->take(4)->get() : collect();
        return view('katalog', compact('bukus'));
    }
}
