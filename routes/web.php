<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaViewController;

Route::get('/', [MahasiswaViewController::class, 'index'])->name('mahasiswa.index');