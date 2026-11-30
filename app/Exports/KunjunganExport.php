<?php

namespace App\Exports;

use App\Models\Kunjungan;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

class KunjunganExport implements FromCollection, WithHeadings, WithMapping, WithTitle
{
    private $no = 0;

    public function collection(): Collection
    {
        return Kunjungan::with('siswa', 'obat')
            ->select('siswa_id', 'obat_id', 'tanggal_kunjungan', 'keluhan', 'jumlah_obat')
            ->get();
    }

    public function headings(): array
    {
        return [
            'no',
            'nama_siswa',
            'kelas',
            'jurusan',
            'nama_obat',
            'tanggal_kunjungan',
            'jumlah_obat',
            'keluhan',
        ];
    }

    public function map($kunjungan): array
    {
        $this->no++;
        return [
            $this->no,
            $kunjungan->siswa->nama,
            $kunjungan->siswa->kelas,
            $kunjungan->siswa->jurusan,
            $kunjungan->obat->nama_obat,
            $kunjungan->tanggal_kunjungan,
            $kunjungan->jumlah_obat,
            $kunjungan->keluhan,
        ];
    }

    public function title(): string
    {
        return 'excel';
    }
}