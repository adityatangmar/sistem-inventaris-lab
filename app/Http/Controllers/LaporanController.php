<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Lokasi;
use App\Models\KondisiBarang;
use App\Models\Peminjaman;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function index(): View
    {
        // Jumlah seluruh barang
        $totalBarang = Barang::count();

        // Jumlah lokasi
        $totalLokasi = Lokasi::count();

        // Jumlah jenis kondisi
        $totalKondisi = KondisiBarang::count();

        // Jumlah barang yang sedang dipinjam
        $barangDipinjam = Peminjaman::whereNull(
            'tanggal_kembali'
        )->count();

        // Seluruh data inventaris
        $barangs = Barang::with([
            'lokasi',
            'kondisiBarang',
        ])
        ->orderBy('nama_barang')
        ->get();

        // Rekapitulasi barang berdasarkan kondisi
        $rekapKondisi = KondisiBarang::withCount('barangs')
            ->orderBy('nama_kondisi')
            ->get();

        // Rekapitulasi barang berdasarkan lokasi
        $rekapLokasi = Lokasi::withCount('barangs')
            ->orderBy('nama_lokasi')
            ->get();

        // Daftar peminjaman yang belum dikembalikan
        $peminjamanAktif = Peminjaman::with([
            'barang',
            'user',
        ])
        ->whereNull('tanggal_kembali')
        ->orderBy('tanggal_rencana_kembali')
        ->get();

        $tanggalLaporan = now();

        return view('laporan.index', compact(
            'totalBarang',
            'totalLokasi',
            'totalKondisi',
            'barangDipinjam',
            'barangs',
            'rekapKondisi',
            'rekapLokasi',
            'peminjamanAktif',
            'tanggalLaporan'
        ));
    }
}