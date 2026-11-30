<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\KunjunganController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PDFController;
use App\Exports\KunjunganExport;
use App\Exports\ObatExport;
use App\Exports\SiswaExport;
use Maatwebsite\Excel\Facades\Excel;    

Route::get('/', function () {
    return view('siswa.index', [
        'siswas' => \App\Models\Siswa::latest()->paginate(15)
    ]);
});

Route::get('/dashboard', function () {
    return view('dashboard', [
        'siswaCount' => \App\Models\Siswa::count(),
        'obatCount' => \App\Models\Obat::count(),
        'kunjunganCount' => \App\Models\Kunjungan::count(),
    ]);
})->middleware(['auth'])->name('dashboard');

Route::get('/pdf/generate', [PDFController::class, 'generatePDF'])->name('pdf.generate');

Route::get('siswa/excel', function () {
    return Excel::download(new SiswaExport, 'DataSiswa.xlsx');
})->name('siswa.excel');

Route::get('obat/excel', function () {
    return Excel::download(new ObatExport, 'DataObat.xlsx');
})->name('obat.excel');

Route::get('kunjungan/excel', function () {
    return Excel::download(new KunjunganExport, 'DataKunjungan.xlsx');
})->name('kunjungan.excel');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::middleware('can:manage-data')->group(function () {
        Route::resource('siswa', SiswaController::class)->except(['show']);
        Route::resource('obat', ObatController::class)->except(['show']);
        Route::resource('kunjungan', KunjunganController::class)->except(['show']);
    });

    // Read-only routes for non-admin users
    Route::get('siswa', [SiswaController::class, 'index'])->name('siswa.index');
    Route::get('obat', [ObatController::class, 'index'])->name('obat.index');
    Route::get('kunjungan', [KunjunganController::class, 'index'])->name('kunjungan.index');
});

require __DIR__.'/auth.php';