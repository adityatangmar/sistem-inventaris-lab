@extends('layouts.app')

@section('title', 'Detail Barang')

@section('content')

@php
    $riwayatMutasi = $barang->mutasis()
        ->with(['lokasiAsal', 'lokasiTujuan'])
        ->latest('tanggal_mutasi')
        ->limit(5)
        ->get();

    $riwayatPinjam = $barang->peminjamans()
        ->latest('tanggal_pinjam')
        ->limit(5)
        ->get();
@endphp

<a href="{{ route('barangs.index') }}" class="back-link"><x-ui.icon name="arrow-left" /> Data Barang</a>

<div class="panel">

    <div class="detail-hero">
        <div>
            <span class="code-tag">{{ $barang->kode_barang }}</span>
            <h1 class="detail-hero__title">{{ $barang->nama_barang }}</h1>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <x-ui.kondisi :nama="$barang->kondisiBarang->nama_kondisi" />
            <a href="{{ route('barangs.edit', $barang) }}" class="btn btn-secondary">
                <x-ui.icon name="pencil" /> Edit
            </a>
        </div>
    </div>

    <dl class="dl">
        <div class="dl__item">
            <dt>Lokasi</dt>
            <dd>{{ $barang->lokasi->nama_lokasi }}</dd>
        </div>

        <div class="dl__item">
            <dt>Tanggal Perolehan</dt>
            <dd class="{{ $barang->tanggal_perolehan ? '' : 'is-empty' }}">
                {{ $barang->tanggal_perolehan
                    ? \Carbon\Carbon::parse($barang->tanggal_perolehan)->format('d/m/Y')
                    : '-' }}
            </dd>
        </div>

        <div class="dl__item span-2">
            <dt>Spesifikasi</dt>
            <dd class="{{ $barang->spesifikasi ? '' : 'is-empty' }}">{{ $barang->spesifikasi ?: '-' }}</dd>
        </div>
    </dl>

</div>

<div class="panel">
    <div class="panel__head">
        <div>
            <h2 class="panel__title">Riwayat mutasi</h2>
            <p class="panel__sub">5 perpindahan terakhir</p>
        </div>
    </div>

    @if ($riwayatMutasi->isEmpty())
        <p class="text-secondary mb-0 px-4 py-4" style="font-size: var(--fs-sm)">Barang ini belum pernah dimutasi.</p>
    @else
        <div class="table-wrap">
            <table class="table table-compact">
                <thead>
                    <tr><th>Tanggal</th><th>Dari</th><th>Ke</th></tr>
                </thead>
                <tbody>
                    @foreach ($riwayatMutasi as $m)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($m->tanggal_mutasi)->format('d/m/Y') }}</td>
                            <td>{{ $m->lokasiAsal->nama_lokasi }}</td>
                            <td>{{ $m->lokasiTujuan->nama_lokasi }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<div class="panel">
    <div class="panel__head">
        <div>
            <h2 class="panel__title">Riwayat peminjaman</h2>
            <p class="panel__sub">5 peminjaman terakhir</p>
        </div>
    </div>

    @if ($riwayatPinjam->isEmpty())
        <p class="text-secondary mb-0 px-4 py-4" style="font-size: var(--fs-sm)">Barang ini belum pernah dipinjam.</p>
    @else
        <div class="table-wrap">
            <table class="table table-compact">
                <thead>
                    <tr><th>Peminjam</th><th>Dipinjam</th><th>Status</th></tr>
                </thead>
                <tbody>
                    @foreach ($riwayatPinjam as $p)
                        <tr>
                            <td>{{ $p->nama_peminjam }}</td>
                            <td>{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d/m/Y') }}</td>
                            <td>
                                @if ($p->tanggal_kembali === null)
                                    <span class="badge-status is-warn">Dipinjam</span>
                                @else
                                    <span class="badge-status is-ok">Dikembalikan</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@endsection
