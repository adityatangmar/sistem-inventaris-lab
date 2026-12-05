<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Lokasi;
use App\Models\KondisiBarang;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Validation\Rule;

class BarangController extends Controller
{
    public function index(): View
    {
        $barangs = Barang::with([
            'lokasi',
            'kondisiBarang'
        ])
        ->orderBy('nama_barang')
        ->paginate(10);

        return view('barangs.index', compact('barangs'));
    }

    public function create(): View
    {
        $lokasis = Lokasi::orderBy('nama_lokasi')->get();
        $kondisiBarangs = KondisiBarang::orderBy('nama_kondisi')->get();

        return view('barangs.create', compact(
            'lokasis',
            'kondisiBarangs'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode_barang' => [
                'required',
                'string',
                'max:30',
                'unique:barangs,kode_barang',
            ],
            'nama_barang' => [
                'required',
                'string',
                'max:150',
            ],
            'spesifikasi' => [
                'nullable',
                'string',
            ],
            'lokasi_id' => [
                'required',
                'exists:lokasis,id',
            ],
            'kondisi_barang_id' => [
                'required',
                'exists:kondisi_barangs,id',
            ],
            'tanggal_perolehan' => [
                'nullable',
                'date',
            ],
        ]);

        Barang::create($validated);

        return redirect()
            ->route('barangs.index')
            ->with('success', 'Data barang berhasil ditambahkan.');
    }

    public function show(Barang $barang): View
    {
        $barang->load([
            'lokasi',
            'kondisiBarang'
        ]);

        return view('barangs.show', compact('barang'));
    }

    public function edit(Barang $barang): View
    {
        $lokasis = Lokasi::orderBy('nama_lokasi')->get();
        $kondisiBarangs = KondisiBarang::orderBy('nama_kondisi')->get();

        return view('barangs.edit', compact(
            'barang',
            'lokasis',
            'kondisiBarangs'
        ));
    }

    public function update(
        Request $request,
        Barang $barang
    ): RedirectResponse {

        $validated = $request->validate([
            'kode_barang' => [
                'required',
                'string',
                'max:30',
                Rule::unique('barangs', 'kode_barang')
                    ->ignore($barang->id),
            ],
            'nama_barang' => [
                'required',
                'string',
                'max:150',
            ],
            'spesifikasi' => [
                'nullable',
                'string',
            ],
            'lokasi_id' => [
                'required',
                'exists:lokasis,id',
            ],
            'kondisi_barang_id' => [
                'required',
                'exists:kondisi_barangs,id',
            ],
            'tanggal_perolehan' => [
                'nullable',
                'date',
            ],
        ]);

        $barang->update($validated);

        return redirect()
            ->route('barangs.index')
            ->with('success', 'Data barang berhasil diperbarui.');
    }

    public function destroy(Barang $barang): RedirectResponse
    {
        if (
            $barang->mutasis()->exists() ||
            $barang->peminjamans()->exists()
        ) {
            return redirect()
                ->route('barangs.index')
                ->with(
                    'error',
                    'Barang tidak dapat dihapus karena memiliki riwayat mutasi atau peminjaman.'
                );
        }

        $barang->delete();

        return redirect()
            ->route('barangs.index')
            ->with('success', 'Data barang berhasil dihapus.');
    }
}