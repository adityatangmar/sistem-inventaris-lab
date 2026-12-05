<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barangs', function (Blueprint $table) {
            $table->id();

            $table->string('kode_barang', 30)->unique();
            $table->string('nama_barang', 150);
            $table->text('spesifikasi')->nullable();

            $table->foreignId('lokasi_id')
                ->constrained('lokasis')
                ->restrictOnDelete();

            $table->foreignId('kondisi_barang_id')
                ->constrained('kondisi_barangs')
                ->restrictOnDelete();

            $table->date('tanggal_perolehan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barangs');
    }
};