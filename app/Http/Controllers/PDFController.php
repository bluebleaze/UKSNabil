<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Siswa;
use App\Models\Obat;
use Illuminate\Http\Request;        
use Barryvdh\DomPDF\Facade\Pdf;

class PDFController extends Controller
{
    public function generatePDF(Request $request)
    {
        $type = $request->query('type', 'kunjungan');

        if ($type === 'siswa') {
            $data = Siswa::latest()->get();
            $view = 'siswa.pdf';
            $filename = 'siswa_data.pdf';
        } elseif ($type === 'obat') {
            $data = Obat::latest()->get();
            $view = 'obat.pdf';
            $filename = 'obat_data.pdf';
        } else {
            $data = Kunjungan::with('siswa', 'obat')->latest()->get();
            $view = 'kunjungan.pdf';
            $filename = 'kunjungan_data.pdf';
        }

        $pdf = Pdf::loadView($view, compact('data'));
        return $pdf->download($filename);
    }
}