<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Barang extends Model
{
    protected $table = 'barangs';

    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'spesifikasi',
        'lokasi_id',
        'kondisi_barang_id',
        'tanggal_perolehan',
    ];

    public function lokasi(): BelongsTo
    {
        return $this->belongsTo(Lokasi::class);
    }

    public function kondisiBarang(): BelongsTo
    {
        return $this->belongsTo(KondisiBarang::class);
    }

    public function mutasis(): HasMany
    {
        return $this->hasMany(Mutasi::class);
    }

    public function peminjamans(): HasMany
    {
        return $this->hasMany(Peminjaman::class);
    }
}