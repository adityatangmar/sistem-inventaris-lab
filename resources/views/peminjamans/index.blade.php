@extends('layouts.app')

@section('title', 'Peminjaman Barang')

@section('content')

<x-ui.page-head title="Peminjaman Barang" desc="Data peminjaman dan pengembalian barang laboratorium.">
    <x-slot:actions>
        <a href="{{ route('peminjamans.create') }}" class="btn btn-primary">
            <x-ui.icon name="plus" /> Tambah peminjaman
        </a>
    </x-slot:actions>
</x-ui.page-head>

@if ($errors->any())
    <div class="flash-stack">
        <div class="alert alert-danger" role="alert">
            <x-ui.icon name="alert" class="alert__icon" />
            <div class="alert__body">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        </div>
    </div>
@endif

<div class="panel" data-filter-table>

    <div class="table-toolbar">
        <div class="search">
            <x-ui.icon name="search" />
            <input
                type="search"
                class="form-control"
                placeholder="mis. Proyektor atau Budi"
                aria-label="Cari peminjaman pada halaman ini"
                data-filter-input
            >
        </div>

        <div class="seg" role="group" aria-label="Filter status" data-filter-status>
            <button type="button" class="is-on" data-value="all" aria-pressed="true">Semua</button>
            <button type="button" data-value="dipinjam" aria-pressed="false">Dipinjam</button>
            <button type="button" data-value="terlambat" aria-pressed="false">Terlambat</button>
            <button type="button" data-value="dikembalikan" aria-pressed="false">Dikembalikan</button>
        </div>

        <span class="toolbar-note" data-filter-count role="status"></span>
    </div>

    <div class="table-wrap table-wrap--wide">
        <table class="table table-hover table-stack">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Barang</th>
                    <th>Peminjam</th>
                    <th>Periode</th>
                    <th>Status</th>
                    <th class="col-actions"><span class="lbl">Aksi</span></th>
                </tr>
            </thead>

            <tbody>
                @forelse ($peminjamans as $peminjaman)
                    @php
                        $rencana = \Carbon\Carbon::parse($peminjaman->tanggal_rencana_kembali)->startOfDay();
                        $aktif = $peminjaman->tanggal_kembali === null;
                        $telat = $aktif && $rencana->lt(today());
                        $statusKey = ! $aktif ? 'dikembalikan' : ($telat ? 'terlambat' : 'dipinjam');
                        $hariTelat = (int) $rencana->diffInDays(today(), true);
                    @endphp

                    <tr
                        data-row
                        data-status="{{ $statusKey }}"
                        data-search="{{ \Illuminate\Support\Str::lower($peminjaman->barang->kode_barang . ' ' . $peminjaman->barang->nama_barang . ' ' . $peminjaman->nama_peminjam) }}"
                    >
                        <td class="col-no">{{ $peminjamans->firstItem() + $loop->index }}</td>

                        <td data-label="Barang">
                            <div class="cell-primary">{{ $peminjaman->barang->nama_barang }}</div>
                            <div class="cell-secondary mono">{{ $peminjaman->barang->kode_barang }}</div>
                        </td>

                        <td data-label="Peminjam">{{ $peminjaman->nama_peminjam }}</td>

                        <td data-label="Periode" class="nowrap">
                            <div class="cell-dates">
                                <div><span class="text-secondary">Pinjam</span> {{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d/m/Y') }}</div>
                                <div><span class="text-secondary">Rencana</span> {{ $rencana->format('d/m/Y') }}</div>
                                @if ($peminjaman->tanggal_kembali)
                                    <div><span class="text-secondary">Kembali</span> {{ \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->format('d/m/Y') }}</div>
                                @endif
                            </div>
                        </td>

                        <td data-label="Status">
                            @if (! $aktif)
                                <span class="badge-status is-ok">Dikembalikan</span>
                            @elseif ($telat)
                                <span class="badge-status is-bad">Terlambat {{ $hariTelat }} hari</span>
                            @else
                                <span class="badge-status is-warn">Dipinjam</span>
                            @endif
                        </td>

                        <td class="col-actions">
                            <div class="row-actions">
                                <a
                                    href="{{ route('peminjamans.show', $peminjaman) }}"
                                    class="btn btn-ghost btn-icon"
                                    title="Detail"
                                    aria-label="Detail peminjaman {{ $peminjaman->barang->nama_barang }}"
                                >
                                    <x-ui.icon name="eye" :size="16" /><span class="lbl">Detail</span>
                                </a>

                                @if ($aktif)
                                    <form
                                        action="{{ route('peminjamans.kembalikan', $peminjaman) }}"
                                        method="POST"
                                        data-confirm="Pastikan barang sudah diterima kembali dari {{ $peminjaman->nama_peminjam }}."
                                        data-confirm-title="Kembalikan “{{ $peminjaman->barang->nama_barang }}”?"
                                        data-confirm-label="Kembalikan barang"
                                        data-confirm-tone="ok"
                                    >
                                        @csrf

                                        <button type="submit" class="btn btn-success btn-sm">
                                            <x-ui.icon name="undo" :size="14" /> Kembalikan
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <x-ui.empty icon="clipboard" title="Belum ada data peminjaman" text="Catat peminjaman pertama untuk mulai melacak barang yang keluar dari laboratorium.">
                                <a href="{{ route('peminjamans.create') }}" class="btn btn-primary btn-sm">
                                    <x-ui.icon name="plus" /> Tambah peminjaman
                                </a>
                            </x-ui.empty>
                        </td>
                    </tr>
                @endforelse

                <tr class="filter-empty">
                    <td colspan="6">
                        <x-ui.empty icon="search" title="Tidak ada hasil" text="Tidak ada peminjaman di halaman ini yang cocok dengan filter Anda." />
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    {{ $peminjamans->links() }}

</div>

@endsection
