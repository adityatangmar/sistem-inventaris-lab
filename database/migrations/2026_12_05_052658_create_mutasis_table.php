<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mutasis', function (Blueprint $table) {
            $table->id();

            $table->foreignId('barang_id')
                ->constrained('barangs')
                ->restrictOnDelete();

            $table->foreignId('lokasi_asal_id')
                ->constrained('lokasis')
                ->restrictOnDelete();

            $table->foreignId('lokasi_tujuan_id')
                ->constrained('lokasis')
                ->restrictOnDelete();

            $table->date('tanggal_mutasi');
            $table->text('keterangan')->nullable();

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mutasis');
    }
};