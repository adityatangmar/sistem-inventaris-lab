@extends('layouts.app')

@section('title', 'Kondisi Barang')

@section('content')

@php $isAdmin = auth()->user()->role === 'admin'; @endphp

<x-ui.page-head title="Kondisi Barang" desc="Klasifikasi kondisi yang digunakan untuk menilai barang inventaris.">
    @if ($isAdmin)
        <x-slot:actions>
            <a href="{{ route('kondisi-barangs.create') }}" class="btn btn-primary">
                <x-ui.icon name="plus" /> Tambah kondisi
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
                    <th>Kondisi</th>
                    <th>Keterangan</th>
                    <th>Jumlah Barang</th>
                    <th class="col-actions"><span class="lbl">Aksi</span></th>
                </tr>
            </thead>

            <tbody>
                @forelse ($kondisiBarangs as $kondisi)
                    <tr>
                        <td class="col-no">{{ $kondisiBarangs->firstItem() + $loop->index }}</td>

                        <td data-label="Kondisi"><x-ui.kondisi :nama="$kondisi->nama_kondisi" /></td>

                        <td data-label="Keterangan">{{ $kondisi->keterangan ?: '-' }}</td>

                        <td data-label="Jumlah Barang">
                            <span class="cell-primary">{{ $kondisi->barangs()->count() }}</span>
                            <span class="text-secondary"> barang</span>
                        </td>

                        <td class="col-actions">
                            <div class="row-actions">
                                <a
                                    href="{{ route('kondisi-barangs.show', $kondisi) }}"
                                    class="btn btn-ghost btn-icon"
                                    title="Detail"
                                    aria-label="Detail {{ $kondisi->nama_kondisi }}"
                                >
                                    <x-ui.icon name="eye" :size="16" /><span class="lbl">Detail</span>
                                </a>

                                @if ($isAdmin)
                                    <a
                                        href="{{ route('kondisi-barangs.edit', $kondisi) }}"
                                        class="btn btn-ghost btn-icon"
                                        title="Edit"
                                        aria-label="Edit {{ $kondisi->nama_kondisi }}"
                                    >
                                        <x-ui.icon name="pencil" :size="16" /><span class="lbl">Edit</span>
                                    </a>

                                    <form
                                        action="{{ route('kondisi-barangs.destroy', $kondisi) }}"
                                        method="POST"
                                        data-confirm="Kondisi yang masih dipakai barang tidak dapat dihapus. Tindakan ini tidak dapat dibatalkan."
                                        data-confirm-title="Hapus “{{ $kondisi->nama_kondisi }}”?"
                                        data-confirm-label="Hapus kondisi"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn btn-danger-soft btn-icon"
                                            title="Hapus"
                                            aria-label="Hapus {{ $kondisi->nama_kondisi }}"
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
                        <td colspan="5">
                            <x-ui.empty icon="shield" title="Belum ada data kondisi" text="Tambahkan kondisi seperti Baik, Rusak Ringan, atau Rusak Berat." />
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $kondisiBarangs->links() }}
</div>

@endsection
