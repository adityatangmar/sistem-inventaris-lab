<?php

namespace App\Http\Controllers;

use App\Models\Lokasi;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Validation\Rule;

class LokasiController extends Controller
{
    // Menampilkan daftar lokasi
    public function index(): View
    {
        $lokasis = Lokasi::orderBy('nama_lokasi')
            ->paginate(10);

        return view('lokasis.index', compact('lokasis'));
    }

    // Menampilkan formulir tambah lokasi
    public function create(): View
    {
        return view('lokasis.create');
    }

    // Menyimpan lokasi baru
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode_lokasi' => [
                'required',
                'string',
                'max:30',
                'unique:lokasis,kode_lokasi',
            ],

            'nama_lokasi' => [
                'required',
                'string',
                'max:100',
            ],

            'keterangan' => [
                'nullable',
                'string',
            ],
        ]);

        Lokasi::create($validated);

        return redirect()
            ->route('lokasis.index')
            ->with('success', 'Lokasi berhasil ditambahkan.');
    }

    // Menampilkan detail lokasi
    public function show(Lokasi $lokasi): View
    {
        return view('lokasis.show', compact('lokasi'));
    }

    // Menampilkan formulir edit lokasi
    public function edit(Lokasi $lokasi): View
    {
        return view('lokasis.edit', compact('lokasi'));
    }

    // Memperbarui lokasi
    public function update(
        Request $request,
        Lokasi $lokasi
    ): RedirectResponse {

        $validated = $request->validate([
            'kode_lokasi' => [
                'required',
                'string',
                'max:30',
                Rule::unique('lokasis', 'kode_lokasi')
                    ->ignore($lokasi->id),
            ],

            'nama_lokasi' => [
                'required',
                'string',
                'max:100',
            ],

            'keterangan' => [
                'nullable',
                'string',
            ],
        ]);

        $lokasi->update($validated);

        return redirect()
            ->route('lokasis.index')
            ->with('success', 'Lokasi berhasil diperbarui.');
    }

    // Menghapus lokasi
    public function destroy(Lokasi $lokasi): RedirectResponse
    {
        if (
            $lokasi->barangs()->exists() ||
            $lokasi->mutasiAsal()->exists() ||
            $lokasi->mutasiTujuan()->exists()
        ) {
            return redirect()
                ->route('lokasis.index')
                ->with(
                    'error',
                    'Lokasi tidak dapat dihapus karena masih digunakan.'
                );
        }

        $lokasi->delete();

        return redirect()
            ->route('lokasis.index')
            ->with('success', 'Lokasi berhasil dihapus.');
    }
}