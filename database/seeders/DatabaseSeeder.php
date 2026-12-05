<?php

namespace Database\Seeders;

use App\Models\KondisiBarang;
use App\Models\Lokasi;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Data lokasi awal
        Lokasi::updateOrCreate(
            ['kode_lokasi' => 'LAB-01'],
            [
                'nama_lokasi' => 'Laboratorium Komputer 1',
                'keterangan' => 'Lokasi utama komputer laboratorium',
            ]
        );

        Lokasi::updateOrCreate(
            ['kode_lokasi' => 'GDG-01'],
            [
                'nama_lokasi' => 'Gudang Inventaris',
                'keterangan' => 'Tempat penyimpanan barang inventaris',
            ]
        );

        // Data kondisi barang awal
        KondisiBarang::updateOrCreate(
            ['nama_kondisi' => 'Baik'],
            ['keterangan' => 'Barang berfungsi dengan baik']
        );

        KondisiBarang::updateOrCreate(
            ['nama_kondisi' => 'Rusak Ringan'],
            ['keterangan' => 'Barang mengalami kerusakan ringan']
        );

        KondisiBarang::updateOrCreate(
            ['nama_kondisi' => 'Rusak Berat'],
            ['keterangan' => 'Barang mengalami kerusakan berat']
        );

        // Membuat akun Admin awal
        User::updateOrCreate(
            ['email' => 'admin@inventaris.test'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('Admin123!'),
                'role' => 'admin',
            ]
        );

        // Membuat akun Laboran awal
        User::updateOrCreate(
            ['email' => 'laboran@inventaris.test'],
            [
                'name' => 'Laboran',
                'password' => Hash::make('Laboran123!'),
                'role' => 'laboran',
            ]
        );
    }
}