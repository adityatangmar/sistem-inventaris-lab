@extends('layouts.app')

@section('title', 'Detail Peminjaman')

@section('content')

@php
    $aktif = $peminjaman->tanggal_kembali === null;
    $rencana = \Carbon\Carbon::parse($peminjaman->tanggal_rencana_kembali)->startOfDay();
    $telat = $aktif && $rencana->lt(today());
    $hariTelat = (int) $rencana->diffInDays(today(), true);
@endphp

<a href="{{ route('peminjamans.index') }}" class="back-link"><x-ui.icon name="arrow-left" /> Peminjaman Barang</a>

<div class="panel">

    <div class="detail-hero">
        <div>
            <span class="code-tag">{{ $peminjaman->barang->kode_barang }}</span>
            <h1 class="detail-hero__title">{{ $peminjaman->barang->nama_barang }}</h1>
        </div>

        <div class="d-flex align-items-center gap-2 flex-wrap">
            @if (! $aktif)
                <span class="badge-status is-ok">Dikembalikan</span>
            @elseif ($telat)
                <span class="badge-status is-bad">Terlambat {{ $hariTelat }} hari</span>
            @else
                <span class="badge-status is-warn">Dipinjam</span>
            @endif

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

                    <button type="submit" class="btn btn-success">
                        <x-ui.icon name="undo" /> Kembalikan barang
                    </button>
                </form>
            @endif
        </div>
    </div>

    <dl class="dl">
        <div class="dl__item">
            <dt>Nama Peminjam</dt>
            <dd>{{ $peminjaman->nama_peminjam }}</dd>
        </div>

        <div class="dl__item">
            <dt>Dicatat Oleh</dt>
            <dd>{{ $peminjaman->user->name }}</dd>
        </div>

        <div class="dl__item">
            <dt>Tanggal Peminjaman</dt>
            <dd>{{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d/m/Y') }}</dd>
        </div>

        <div class="dl__item">
            <dt>Rencana Pengembalian</dt>
            <dd>{{ $rencana->format('d/m/Y') }}</dd>
        </div>

        <div class="dl__item span-2">
            <dt>Tanggal Pengembalian</dt>
            <dd class="{{ $aktif ? 'is-empty' : '' }}">
                {{ $peminjaman->tanggal_kembali
                    ? \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->format('d/m/Y')
                    : 'Belum dikembalikan' }}
            </dd>
        </div>

        <div class="dl__item span-2">
            <dt>Keterangan</dt>
            <dd class="{{ $peminjaman->keterangan ? '' : 'is-empty' }}">{{ $peminjaman->keterangan ?: '-' }}</dd>
        </div>
    </dl>

</div>

@endsection
