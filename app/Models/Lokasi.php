<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lokasi extends Model
{
    protected $table = 'lokasis';

    protected $fillable = [
        'kode_lokasi',
        'nama_lokasi',
        'keterangan',
    ];

    public function barangs(): HasMany
    {
        return $this->hasMany(Barang::class);
    }

    public function mutasiAsal(): HasMany
    {
        return $this->hasMany(Mutasi::class, 'lokasi_asal_id');
    }

    public function mutasiTujuan(): HasMany
    {
        return $this->hasMany(Mutasi::class, 'lokasi_tujuan_id');
    }
}