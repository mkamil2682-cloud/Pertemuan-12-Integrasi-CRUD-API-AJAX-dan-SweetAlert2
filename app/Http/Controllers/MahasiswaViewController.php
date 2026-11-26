<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;

class MahasiswaViewController extends Controller
{
    public function index()
    {
        // Opsional: bisa langsung kirim data awal ke view, atau biarkan AJAX yang memuatnya
        $mahasiswa = Mahasiswa::latest()->get();

        return view('mahasiswa.index', compact('mahasiswa'));
    }
}