<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Obat extends Model
{
    protected $fillable = [
        'nama_obat',
        'aturan_pakai',
        'jumlah_stok',
        'satuan',
        'tanggal_kadaluarsa'
    ];
    public function kunjungans()
    {
        return $this->hasMany(Kunjungan::class, 'obat_id');
    }
}
