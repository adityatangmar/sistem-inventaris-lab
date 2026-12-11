@extends('layouts.app')

@section('title', 'Lokasi Barang')

@section('content')

@php $isAdmin = auth()->user()->role === 'admin'; @endphp

<x-ui.page-head title="Lokasi Barang" desc="Tempat penyimpanan dan penempatan barang inventaris.">
    @if ($isAdmin)
        <x-slot:actions>
            <a href="{{ route('lokasis.create') }}" class="btn btn-primary">
                <x-ui.icon name="plus" /> Tambah lokasi
            </a>
        </x-slot:actions>
    @endif
</x-ui.page-head>

<div class="panel">
    <div class="table-wrap">
        <table class="table table-hover table-stack">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Nama Lokasi</th>
                    <th>Keterangan</th>
                    <th>Jumlah Barang</th>
                    <th class="col-actions"><span class="lbl">Aksi</span></th>
                </tr>
            </thead>

            <tbody>
                @forelse ($lokasis as $lokasi)
                    <tr>
                        <td class="col-no">{{ $lokasis->firstItem() + $loop->index }}</td>

                        <td data-label="Kode"><span class="code-tag" title="{{ $lokasi->kode_lokasi }}">{{ $lokasi->kode_lokasi }}</span></td>

                        <td data-label="Nama Lokasi"><span class="cell-primary">{{ $lokasi->nama_lokasi }}</span></td>

                        <td data-label="Keterangan">{{ $lokasi->keterangan ?: '-' }}</td>

                        <td data-label="Jumlah Barang">
                            <span class="badge-status is-plain is-accent">{{ $lokasi->barangs()->count() }} barang</span>
                        </td>

                        <td class="col-actions">
                            <div class="row-actions">
                                <a
                                    href="{{ route('lokasis.show', $lokasi) }}"
                                    class="btn btn-ghost btn-icon"
                                    title="Detail"
                                    aria-label="Detail {{ $lokasi->nama_lokasi }}"
                                >
                                    <x-ui.icon name="eye" :size="16" /><span class="lbl">Detail</span>
                                </a>

                                @if ($isAdmin)
                                    <a
                                        href="{{ route('lokasis.edit', $lokasi) }}"
                                        class="btn btn-ghost btn-icon"
                                        title="Edit"
                                        aria-label="Edit {{ $lokasi->nama_lokasi }}"
                                    >
                                        <x-ui.icon name="pencil" :size="16" /><span class="lbl">Edit</span>
                                    </a>

                                    <form
                                        action="{{ route('lokasis.destroy', $lokasi) }}"
                                        method="POST"
                                        data-confirm="Lokasi yang masih dipakai barang tidak dapat dihapus. Tindakan ini tidak dapat dibatalkan."
                                        data-confirm-title="Hapus “{{ $lokasi->nama_lokasi }}”?"
                                        data-confirm-label="Hapus lokasi"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn btn-danger-soft btn-icon"
                                            title="Hapus"
                                            aria-label="Hapus {{ $lokasi->nama_lokasi }}"
                                        >
                                            <x-ui.icon name="trash" :size="16" /><span class="lbl">Hapus</span>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <x-ui.empty icon="pin" title="Belum ada data lokasi" text="Tambahkan lokasi agar barang dapat ditempatkan dan dimutasi." />
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $lokasis->links() }}
</div>

@endsection
