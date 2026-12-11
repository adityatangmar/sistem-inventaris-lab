@extends('layouts.app')

@section('title', 'Mutasi Barang')

@section('content')

<x-ui.page-head title="Mutasi Barang" desc="Riwayat perpindahan barang antar lokasi.">
    <x-slot:actions>
        <a href="{{ route('mutasis.create') }}" class="btn btn-primary">
            <x-ui.icon name="plus" /> Tambah mutasi
        </a>
    </x-slot:actions>
</x-ui.page-head>

<div class="panel" data-filter-table>

    <div class="table-toolbar">
        <div class="search">
            <x-ui.icon name="search" />
            <input
                type="search"
                class="form-control"
                placeholder="mis. Dell OptiPlex atau Gudang"
                aria-label="Cari mutasi pada halaman ini"
                data-filter-input
            >
        </div>
        <span class="toolbar-note" data-filter-count role="status"></span>
    </div>

    <div class="table-wrap">
        <table class="table table-hover table-stack">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Barang</th>
                    <th>Perpindahan</th>
                    <th>Tanggal</th>
                    <th>Dicatat Oleh</th>
                    <th class="col-actions"><span class="lbl">Aksi</span></th>
                </tr>
            </thead>

            <tbody>
                @forelse ($mutasis as $mutasi)
                    <tr
                        data-row
                        data-search="{{ \Illuminate\Support\Str::lower($mutasi->barang->kode_barang . ' ' . $mutasi->barang->nama_barang . ' ' . $mutasi->lokasiAsal->nama_lokasi . ' ' . $mutasi->lokasiTujuan->nama_lokasi) }}"
                    >
                        <td class="col-no">{{ $mutasis->firstItem() + $loop->index }}</td>

                        <td data-label="Barang">
                            <div class="cell-primary">{{ $mutasi->barang->nama_barang }}</div>
                            <div class="cell-secondary mono">{{ $mutasi->barang->kode_barang }}</div>
                        </td>

                        <td data-label="Perpindahan">
                            <span class="mut-arrow">
                                {{ $mutasi->lokasiAsal->nama_lokasi }}
                                <x-ui.icon name="arrow-right" :size="14" />
                                <strong>{{ $mutasi->lokasiTujuan->nama_lokasi }}</strong>
                            </span>
                        </td>

                        <td data-label="Tanggal" class="nowrap">
                            {{ \Carbon\Carbon::parse($mutasi->tanggal_mutasi)->format('d/m/Y') }}
                        </td>

                        <td data-label="Dicatat Oleh">{{ $mutasi->user->name }}</td>

                        <td class="col-actions">
                            <div class="row-actions">
                                <a
                                    href="{{ route('mutasis.show', $mutasi) }}"
                                    class="btn btn-ghost btn-icon"
                                    title="Detail"
                                    aria-label="Detail mutasi {{ $mutasi->barang->nama_barang }}"
                                >
                                    <x-ui.icon name="eye" :size="16" /><span class="lbl">Detail</span>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <x-ui.empty icon="swap" title="Belum ada riwayat mutasi" text="Setiap perpindahan barang antar lokasi akan tercatat di sini.">
                                <a href="{{ route('mutasis.create') }}" class="btn btn-primary btn-sm">
                                    <x-ui.icon name="plus" /> Tambah mutasi
                                </a>
                            </x-ui.empty>
                        </td>
                    </tr>
                @endforelse

                <tr class="filter-empty">
                    <td colspan="6">
                        <x-ui.empty icon="search" title="Tidak ada hasil" text="Tidak ada mutasi di halaman ini yang cocok dengan pencarian Anda." />
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    {{ $mutasis->links() }}

</div>

@endsection
