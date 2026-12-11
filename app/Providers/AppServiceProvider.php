<?php

namespace App\Providers;

use App\Models\Barang;
use App\Models\KondisiBarang;
use App\Models\Lokasi;
use App\Models\Mutasi;
use App\Models\Peminjaman;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();

        // Tampilan paginasi berbahasa Indonesia yang selaras dengan design system.
        Paginator::defaultView('vendor.pagination.inventaris');

        // Data ringkasan dashboard (hanya baca; tidak mengubah route/controller).
        View::composer('dashboard', function ($view) {
            $hariIni = now()->toDateString();

            $totalBarang = Barang::count();
            $totalLokasi = Lokasi::count();

            $dipinjam = Peminjaman::whereNull('tanggal_kembali')->count();

            $terlambat = Peminjaman::whereNull('tanggal_kembali')
                ->whereDate('tanggal_rencana_kembali', '<', $hariIni)
                ->count();

            $rusak = Barang::whereHas('kondisiBarang', function ($query) {
                $query->where('nama_kondisi', 'like', '%rusak%');
            })->count();

            // Distribusi kondisi + warna semantik
            $warna = function (string $nama): string {
                $n = mb_strtolower($nama);

                if (str_contains($n, 'berat')) {
                    return 'var(--bad-500)';
                }
                if (str_contains($n, 'ringan') || str_contains($n, 'rusak')) {
                    return 'var(--warn-500)';
                }
                if (str_contains($n, 'baik')) {
                    return 'var(--ok-500)';
                }

                return 'var(--ink-400)';
            };

            $kondisiStats = KondisiBarang::withCount('barangs')
                ->orderBy('nama_kondisi')
                ->get()
                ->map(fn ($kondisi) => [
                    'nama' => $kondisi->nama_kondisi,
                    'jumlah' => $kondisi->barangs_count,
                    'persen' => $totalBarang > 0
                        ? round($kondisi->barangs_count / $totalBarang * 100)
                        : 0,
                    'warna' => $warna($kondisi->nama_kondisi),
                ]);

            $lokasiStats = Lokasi::withCount('barangs')
                ->orderByDesc('barangs_count')
                ->orderBy('nama_lokasi')
                ->limit(6)
                ->get();

            $lokasiMax = max(1, (int) $lokasiStats->max('barangs_count'));

            // Peminjaman yang belum kembali, paling mendesak lebih dulu
            $peminjamanAktif = Peminjaman::with('barang')
                ->whereNull('tanggal_kembali')
                ->orderBy('tanggal_rencana_kembali')
                ->limit(5)
                ->get();

            // Aktivitas terbaru gabungan mutasi + peminjaman
            $mutasiTerbaru = Mutasi::with(['barang', 'lokasiAsal', 'lokasiTujuan', 'user'])
                ->latest()
                ->limit(5)
                ->get()
                ->map(fn ($m) => [
                    'jenis' => 'mutasi',
                    'judul' => ($m->barang?->nama_barang ?? 'Barang') . ' dipindahkan',
                    'meta' => ($m->lokasiAsal?->nama_lokasi ?? '-') . ' → ' . ($m->lokasiTujuan?->nama_lokasi ?? '-'),
                    'oleh' => $m->user?->name,
                    'waktu' => $m->created_at,
                ]);

            $pinjamTerbaru = Peminjaman::with(['barang', 'user'])
                ->latest()
                ->limit(5)
                ->get()
                ->map(fn ($p) => [
                    'jenis' => 'pinjam',
                    'judul' => ($p->barang?->nama_barang ?? 'Barang') . ($p->tanggal_kembali ? ' dikembalikan' : ' dipinjam'),
                    'meta' => 'Peminjam: ' . $p->nama_peminjam,
                    'oleh' => $p->user?->name,
                    'waktu' => $p->updated_at ?? $p->created_at,
                ]);

            $aktivitas = $mutasiTerbaru
                ->concat($pinjamTerbaru)
                ->sortByDesc('waktu')
                ->take(6)
                ->values();

            $view->with(compact(
                'hariIni',
                'totalBarang',
                'totalLokasi',
                'dipinjam',
                'terlambat',
                'rusak',
                'kondisiStats',
                'lokasiStats',
                'lokasiMax',
                'peminjamanAktif',
                'aktivitas'
            ));
        });
    }
}
