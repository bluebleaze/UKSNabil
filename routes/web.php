<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\KunjunganController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('siswa.index', [
        'siswas' => \App\Models\Siswa::latest()->get()
    ]);
});

Route::get('/dashboard', function () {
    return view('dashboard', [
        'siswaCount' => \App\Models\Siswa::count(),
        'obatCount' => \App\Models\Obat::count(),
        'kunjunganCount' => \App\Models\Kunjungan::count(),
    ]);
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::resource('siswa', SiswaController::class);
Route::resource('obat', ObatController::class);
Route::resource('kunjungan', KunjunganController::class);

require __DIR__.'/auth.php';
