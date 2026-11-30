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

        
        $siswa1 = Siswa::where('nama', 'Ahmad Fauzi')->first();
        $siswa2 = Siswa::where('nama', 'Rizky Pratama')->first();
        $siswa3 = Siswa::where('nama', 'Dinda Putri')->first();
        $obat1 = Obat::where('nama_obat', 'Paracetamol')->first();
        $obat2 = Obat::where('nama_obat', 'Antasida')->first();
        $obat3 = Obat::where('nama_obat', 'Plester Luka')->first();

        Kunjungan::Create([
            'siswa_id' => $siswa1->id,
            'obat_id' => $obat1->id,
            'tanggal_kunjungan' => now()->subDays(2),
            'keluhan' => 'Sakit kepala dan demam',
            'jumlah_obat' => 2,
        ]);
        Kunjungan::Create([
            'siswa_id' => $siswa2->id,
            'obat_id' => $obat2->id,
            'tanggal_kunjungan' => now()->subDays(1),
            'keluhan' => 'Sakit perut',
            'jumlah_obat' => 1,
        ]);
        Kunjungan::Create([
            'siswa_id' => $siswa3->id,
            'obat_id' => $obat3->id,
            'tanggal_kunjungan' => now(),
            'keluhan' => 'Luka sayat di tangan',
            'jumlah_obat' => 1,
        ]);
    }
}
