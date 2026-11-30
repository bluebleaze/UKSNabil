<?php

namespace App\Exports;

use App\Models\Obat;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

class ObatExport implements FromCollection, WithHeadings, WithMapping, WithTitle
{
    private $no = 0;

    public function collection(): Collection
    {
        return Obat::select('nama_obat', 'kategori', 'jumlah_stok', 'satuan', 'tanggal_kadaluarsa')->get();
    }

    public function headings(): array
    {
        return [
            'no',
            'nama_obat',
            'kategori',
            'jumlah_stok',
            'satuan',
            'tanggal_kadaluarsa',
        ];
    }

    public function map($obat): array
    {
        $this->no++;
        return [
            $this->no,
            $obat->nama_obat,
            $obat->kategori,
            $obat->jumlah_stok,
            $obat->satuan,
            $obat->tanggal_kadaluarsa,
        ];
    }

    public function title(): string
    {
        return 'excel';
    }
}