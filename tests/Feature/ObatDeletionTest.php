<?php

namespace Tests\Feature;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ObatDeletionTest extends TestCase
{
    use RefreshDatabase;

    public function test_obat_used_by_a_visit_cannot_be_deleted(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $obat = Obat::create([
            'nama_obat' => 'Paracetamol',
            'kategori' => 'Obat Demam',
            'jumlah_stok' => 50,
            'satuan' => 'tablet',
            'tanggal_kadaluarsa' => '2027-12-31',
        ]);
        $siswa = Siswa::create([
            'nama' => 'Siswa Uji',
            'kelas' => '10A',
            'jurusan' => 'PPLG',
            'jenis_kelamin' => 'Laki-laki',
            'no_hp' => '08123456789',
        ]);
        Kunjungan::create([
            'siswa_id' => $siswa->id,
            'obat_id' => $obat->id,
            'tanggal_kunjungan' => '2026-11-30',
            'keluhan' => 'Demam',
            'jumlah_obat' => 1,
        ]);

        $this->actingAs($admin)
            ->delete(route('obat.destroy', $obat))
            ->assertRedirect(route('obat.index'))
            ->assertSessionHas('error_popup');

        $this->assertDatabaseHas('obats', ['id' => $obat->id]);
    }
}