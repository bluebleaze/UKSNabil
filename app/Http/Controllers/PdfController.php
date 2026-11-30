<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use Illuminate\Http\Request;        
use Barryvdh\DomPDF\Facade\Pdf;

class PDFController extends Controller
{
    public function generatePDF()
    {
        $kunjungans = Kunjungan::with('siswa', 'obat')->latest()->get();
        $pdf = Pdf::loadView('kunjungan.pdfguru', compact('kunjungans'));
        return $pdf->download('game_items.pdf');
    }
}