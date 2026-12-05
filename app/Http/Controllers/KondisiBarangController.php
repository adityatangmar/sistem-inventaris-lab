<?php

namespace App\Http\Controllers;

use App\Models\KondisiBarang;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Validation\Rule;

class KondisiBarangController extends Controller
{
    public function index(): View
    {
        $kondisiBarangs = KondisiBarang::orderBy('nama_kondisi')
            ->paginate(10);

        return view('kondisi-barangs.index', compact('kondisiBarangs'));
    }

    public function create(): View
    {
        return view('kondisi-barangs.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kondisi' => [
                'required',
                'string',
                'max:50',
                'unique:kondisi_barangs,nama_kondisi',
            ],
            'keterangan' => [
                'nullable',
                'string',
            ],
        ]);

        KondisiBarang::create($validated);

        return redirect()
            ->route('kondisi-barangs.index')
            ->with('success', 'Kondisi barang berhasil ditambahkan.');
    }

    public function show(KondisiBarang $kondisiBarang): View
    {
        return view('kondisi-barangs.show', compact('kondisiBarang'));
    }

    public function edit(KondisiBarang $kondisiBarang): View
    {
        return view('kondisi-barangs.edit', compact('kondisiBarang'));
    }

    public function update(
        Request $request,
        KondisiBarang $kondisiBarang
    ): RedirectResponse {

        $validated = $request->validate([
            'nama_kondisi' => [
                'required',
                'string',
                'max:50',
                Rule::unique('kondisi_barangs', 'nama_kondisi')
                    ->ignore($kondisiBarang->id),
            ],
            'keterangan' => [
                'nullable',
                'string',
            ],
        ]);

        $kondisiBarang->update($validated);

        return redirect()
            ->route('kondisi-barangs.index')
            ->with('success', 'Kondisi barang berhasil diperbarui.');
    }

    public function destroy(
        KondisiBarang $kondisiBarang
    ): RedirectResponse {

        if ($kondisiBarang->barangs()->exists()) {
            return redirect()
                ->route('kondisi-barangs.index')
                ->with('error', 'Kondisi tidak dapat dihapus karena masih digunakan.');
        }

        $kondisiBarang->delete();

        return redirect()
            ->route('kondisi-barangs.index')
            ->with('success', 'Kondisi barang berhasil dihapus.');
    }
}