<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Siswa;
use App\Models\Obat;
use App\Models\Kunjungan;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(UserSeeder::class);

        Siswa::Create([
            'nama' => 'Ahmad Fauzi',
            'kelas' => '11R1',
            'jurusan' => 'PPLG',
            'jenis_kelamin' => 'Laki-laki', 
            'no_hp' => '081250262249', 
        ]);
        Siswa::Create([
            'nama' => 'Rizky Pratama',
            'kelas' => '11R2',
            'jurusan' => 'PPLG',
            'jenis_kelamin' => 'Laki-laki', 
            'no_hp' => '081250262248', 
        ]);
        Siswa::Create([
            'nama' => 'Dinda Putri',
            'kelas' => '11R1',
            'jurusan' => 'PPLG',
            'jenis_kelamin' => 'Perempuan', 
            'no_hp' => '081250262247', 
        ]);
        Obat::Create([
            'nama_obat' => 'Paracetamol',
            'kategori' => 'Obat Demam',
            'jumlah_stok' => '50',
            'satuan' => 'tablet',
            'tanggal_kadaluarsa' => '2028-10-25',
        ]);
        Obat::Create([
            'nama_obat' => 'Paracetamol',
            'kategori' => 'Obat Demam',
            'jumlah_stok' => '50',
            'satuan' => 'tablet',
            'tanggal_kadaluarsa' => '2026-10-25',
        ]);
        Obat::Create([
            'nama_obat' => 'Antasida',
            'kategori' => 'Obat Maag',
            'jumlah_stok' => '30',
            'satuan' => 'tablet',
            'tanggal_kadaluarsa' => '2027-12-23',
        ]);
        Obat::Create([
            'nama_obat' => 'Plester Luka',
            'kategori' => 'Perlengkapan P3k',
            'jumlah_stok' => '100',
            'satuan' => 'pcs',
            'tanggal_kadaluarsa' => '2030-10-29',
        ]);
    }
}
