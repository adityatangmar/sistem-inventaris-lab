<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class PeminjamanController extends Controller
{
    // Menampilkan daftar peminjaman
    public function index(): View
    {
        $peminjamans = Peminjaman::with([
            'barang',
            'user',
        ])
        ->latest('tanggal_pinjam')
        ->paginate(10);

        return view('peminjamans.index', compact('peminjamans'));
    }

    // Menampilkan formulir peminjaman
    public function create(): View
    {
        // Hanya menampilkan barang yang tidak sedang dipinjam
        $barangs = Barang::whereDoesntHave(
            'peminjamans',
            function ($query) {
                $query->whereNull('tanggal_kembali');
            }
        )
        ->orderBy('nama_barang')
        ->get();

        return view('peminjamans.create', compact('barangs'));
    }

    // Menyimpan transaksi peminjaman
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'barang_id' => [
                'required',
                'exists:barangs,id',
            ],

            'nama_peminjam' => [
                'required',
                'string',
                'max:100',
            ],

            'tanggal_pinjam' => [
                'required',
                'date',
            ],

            'tanggal_rencana_kembali' => [
                'required',
                'date',
                'after_or_equal:tanggal_pinjam',
            ],

            'keterangan' => [
                'nullable',
                'string',
            ],
        ]);

        DB::transaction(function () use ($validated) {

            // Mengunci data barang selama transaksi
            $barang = Barang::whereKey($validated['barang_id'])
                ->lockForUpdate()
                ->firstOrFail();

            // Memeriksa apakah barang masih dipinjam
            $sedangDipinjam = Peminjaman::where(
                'barang_id',
                $barang->id
            )
            ->whereNull('tanggal_kembali')
            ->exists();

            if ($sedangDipinjam) {
                throw ValidationException::withMessages([
                    'barang_id' =>
                        'Barang sedang dipinjam dan belum dikembalikan.',
                ]);
            }

            // Membuat transaksi peminjaman
            Peminjaman::create([
                'barang_id' => $barang->id,
                'nama_peminjam' => $validated['nama_peminjam'],
                'tanggal_pinjam' => $validated['tanggal_pinjam'],
                'tanggal_rencana_kembali' =>
                    $validated['tanggal_rencana_kembali'],
                'tanggal_kembali' => null,
                'keterangan' => $validated['keterangan'] ?? null,
                'user_id' => Auth::id(),
            ]);
        });

        return redirect()
            ->route('peminjamans.index')
            ->with('success', 'Peminjaman barang berhasil dicatat.');
    }

    // Menampilkan detail peminjaman
    public function show(Peminjaman $peminjaman): View
    {
        $peminjaman->load([
            'barang',
            'user',
        ]);

        return view('peminjamans.show', compact('peminjaman'));
    }

    // Memproses pengembalian barang
    public function kembalikan(
        Peminjaman $peminjaman
    ): RedirectResponse {

        $berhasil = DB::transaction(function () use ($peminjaman) {

            // Mengunci transaksi yang akan dikembalikan
            $transaksi = Peminjaman::whereKey($peminjaman->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Memeriksa apakah barang sudah dikembalikan
            if ($transaksi->tanggal_kembali !== null) {
                return false;
            }

            // Mengisi tanggal pengembalian
            $transaksi->update([
                'tanggal_kembali' => now()->toDateString(),
            ]);

            return true;
        });

        if (!$berhasil) {
            return redirect()
                ->route('peminjamans.index')
                ->with('error', 'Barang sudah dikembalikan sebelumnya.');
        }

        return redirect()
            ->route('peminjamans.index')
            ->with('success', 'Barang berhasil dikembalikan.');
    }
}