<?php

namespace App\Exports;

use App\Models\Siswa;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings; //kepala nya
use Maatwebsite\Excel\Concerns\WithMapping; //data nya
use Maatwebsite\Excel\Concerns\WithTitle;

class SiswaExport implements FromCollection, WithHeadings, WithMapping, WithTitle
{
    private $no = 0;
    public function collection(): Collection
    {
        return Siswa::select('nama', 'kelas', 'jurusan', 'jenis_kelamin', 'no_hp')->get();
    }
    
    public function headings(): array
    {
        return [
            'no',
            'nama',
            'kelas',
            'jurusan',
            'jenis_kelamin',
            'no_hp',
        ];
    }
    public function map($siswa): array
    {
        $this->no++;
        return [
            $this->no,
            $siswa->nama,
            $siswa->kelas,
            $siswa->jurusan,
            $siswa->jenis_kelamin,
            $siswa->no_hp,
        ];
    }

    public function title(): string
    {
        return 'excel';
    }

}