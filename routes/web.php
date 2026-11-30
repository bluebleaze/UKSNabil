<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('siswa.index', [
        'siswas' => \App\Models\Siswa::latest()->get()
    ]);
});


Route::resource('siswa', \App\Http\Controllers\SiswaController::class);
Route::resource('obat', \App\Http\Controllers\ObatController::class);
Route::resource('kunjungan', \App\Http\Controllers\KunjunganController::class);


