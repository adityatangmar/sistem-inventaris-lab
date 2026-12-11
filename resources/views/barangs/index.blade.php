@extends('layouts.app')

@section('title', 'Data Barang')

@section('content')

<x-ui.page-head title="Data Barang" desc="Daftar inventaris barang laboratorium beserta lokasi dan kondisinya.">
    <x-slot:actions>
        <a href="{{ route('barangs.create') }}" class="btn btn-primary">
            <x-ui.icon name="plus" /> Tambah barang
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
                placeholder="mis. PC-LAB1-001 atau Proyektor"
                aria-label="Cari barang pada halaman ini"
                data-filter-input
            >
        </div>
        <span class="toolbar-note" data-filter-count role="status"></span>
    </div>

    <div class="table-wrap table-wrap--wide">
        <table class="table table-hover table-stack">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Nama Barang</th>
                    <th>Lokasi</th>
                    <th>Kondisi</th>
                    <th>Perolehan</th>
                    <th class="col-actions"><span class="lbl">Aksi</span></th>
                </tr>
            </thead>

            <tbody>
                @forelse ($barangs as $barang)
                    <tr
                        data-row
                        data-search="{{ \Illuminate\Support\Str::lower($barang->kode_barang . ' ' . $barang->nama_barang . ' ' . $barang->lokasi->nama_lokasi . ' ' . $barang->kondisiBarang->nama_kondisi) }}"
                    >
                        <td class="col-no">{{ $barangs->firstItem() + $loop->index }}</td>

                        <td data-label="Kode">
                            <span class="code-tag" title="{{ $barang->kode_barang }}">{{ $barang->kode_barang }}</span>
                        </td>

                        <td data-label="Nama Barang">
                            <div class="cell-primary">{{ $barang->nama_barang }}</div>
                            @if ($barang->spesifikasi)
                                <div class="cell-secondary">{{ \Illuminate\Support\Str::limit($barang->spesifikasi, 60) }}</div>
                            @endif
                        </td>

                        <td data-label="Lokasi" class="cell-loc">{{ $barang->lokasi->nama_lokasi }}</td>

                        <td data-label="Kondisi" class="cell-kondisi">
                            <x-ui.kondisi :nama="$barang->kondisiBarang->nama_kondisi" />
                        </td>

                        <td data-label="Perolehan" class="nowrap">
                            {{ $barang->tanggal_perolehan
                                ? \Carbon\Carbon::parse($barang->tanggal_perolehan)->format('d/m/Y')
                                : '-' }}
                        </td>

                        <td class="col-actions">
                            <div class="row-actions">
                                <a
                                    href="{{ route('barangs.show', $barang) }}"
                                    class="btn btn-ghost btn-icon"
                                    title="Detail"
                                    aria-label="Detail {{ $barang->nama_barang }}"
                                >
                                    <x-ui.icon name="eye" :size="16" /><span class="lbl">Detail</span>
                                </a>

                                <a
                                    href="{{ route('barangs.edit', $barang) }}"
                                    class="btn btn-ghost btn-icon"
                                    title="Edit"
                                    aria-label="Edit {{ $barang->nama_barang }}"
                                >
                                    <x-ui.icon name="pencil" :size="16" /><span class="lbl">Edit</span>
                                </a>

                                <form
                                    action="{{ route('barangs.destroy', $barang) }}"
                                    method="POST"
                                    data-confirm="Data barang ini akan hilang permanen dan tidak dapat dikembalikan."
                                    data-confirm-title="Hapus “{{ $barang->nama_barang }}”?"
                                    data-confirm-label="Hapus barang"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn btn-danger-soft btn-icon"
                                        title="Hapus"
                                        aria-label="Hapus {{ $barang->nama_barang }}"
                                    >
                                        <x-ui.icon name="trash" :size="16" /><span class="lbl">Hapus</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            <x-ui.empty
                                icon="box"
                                title="Belum ada data barang"
                                text="Mulai dengan menambahkan barang pertama agar dapat dimutasi, dipinjam, dan dilaporkan."
                            >
                                <a href="{{ route('barangs.create') }}" class="btn btn-primary btn-sm">
                                    <x-ui.icon name="plus" /> Tambah barang
                                </a>
                            </x-ui.empty>
                        </td>
                    </tr>
                @endforelse

                <tr class="filter-empty">
                    <td colspan="7">
                        <x-ui.empty icon="search" title="Tidak ada hasil" text="Tidak ada barang di halaman ini yang cocok dengan pencarian Anda." />
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    {{ $barangs->links() }}

</div>

@endsection
