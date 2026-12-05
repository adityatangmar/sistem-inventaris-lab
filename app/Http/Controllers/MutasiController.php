<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Lokasi;
use App\Models\Mutasi;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class MutasiController extends Controller
{
    // Menampilkan riwayat mutasi
    public function index(): View
    {
        $mutasis = Mutasi::with([
            'barang',
            'lokasiAsal',
            'lokasiTujuan',
            'user',
        ])
        ->latest('tanggal_mutasi')
        ->paginate(10);

        return view('mutasis.index', compact('mutasis'));
    }

    // Form tambah mutasi
    public function create(): View
    {
        $barangs = Barang::with('lokasi')
            ->orderBy('nama_barang')
            ->get();

        $lokasis = Lokasi::orderBy('nama_lokasi')->get();

        return view('mutasis.create', compact(
            'barangs',
            'lokasis'
        ));
    }

    // Menyimpan transaksi mutasi
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'barang_id' => [
                'required',
                'exists:barangs,id',
            ],

            'lokasi_asal_id' => [
                'required',
                'exists:lokasis,id',
            ],

            'lokasi_tujuan_id' => [
                'required',
                'different:lokasi_asal_id',
                'exists:lokasis,id',
            ],

            'tanggal_mutasi' => [
                'required',
                'date',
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

            // Memastikan lokasi asal sesuai lokasi barang
            if (
                (int) $barang->lokasi_id !==
                (int) $validated['lokasi_asal_id']
            ) {
                throw ValidationException::withMessages([
                    'lokasi_asal_id' =>
                        'Lokasi asal tidak sesuai dengan lokasi barang saat ini.',
                ]);
            }

            // Menyimpan riwayat mutasi
            Mutasi::create([
                'barang_id' => $barang->id,
                'lokasi_asal_id' => $validated['lokasi_asal_id'],
                'lokasi_tujuan_id' => $validated['lokasi_tujuan_id'],
                'tanggal_mutasi' => $validated['tanggal_mutasi'],
                'keterangan' => $validated['keterangan'] ?? null,
                'user_id' => Auth::id(),
            ]);

            // Memperbarui lokasi barang
            $barang->update([
                'lokasi_id' => $validated['lokasi_tujuan_id'],
            ]);
        });

        return redirect()
            ->route('mutasis.index')
            ->with('success', 'Mutasi barang berhasil dicatat.');
    }

    // Detail mutasi
    public function show(Mutasi $mutasi): View
    {
        $mutasi->load([
            'barang',
            'lokasiAsal',
            'lokasiTujuan',
            'user',
        ]);

        return view('mutasis.show', compact('mutasi'));
    }
}