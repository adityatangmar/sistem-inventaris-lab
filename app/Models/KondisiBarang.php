<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KondisiBarang extends Model
{
    protected $table = 'kondisi_barangs';

    protected $fillable = [
        'nama_kondisi',
        'keterangan',
    ];

    public function barangs(): HasMany
    {
        return $this->hasMany(Barang::class);
    }
}