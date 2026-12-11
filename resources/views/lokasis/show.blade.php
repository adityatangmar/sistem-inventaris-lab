@extends('layouts.app')

@section('title', 'Detail Lokasi')

@section('content')

@php
    $jumlahBarang = $lokasi->barangs()->count();
    $daftarBarang = $lokasi->barangs()->with('kondisiBarang')->orderBy('nama_barang')->limit(10)->get();
@endphp

<a href="{{ route('lokasis.index') }}" class="back-link"><x-ui.icon name="arrow-left" /> Lokasi Barang</a>

<div class="panel">

    <div class="detail-hero">
        <div>
            <span class="code-tag">{{ $lokasi->kode_lokasi }}</span>
            <h1 class="detail-hero__title">{{ $lokasi->nama_lokasi }}</h1>
        </div>
        @if (auth()->user()->role === 'admin')
            <a href="{{ route('lokasis.edit', $lokasi) }}" class="btn btn-secondary">
                <x-ui.icon name="pencil" /> Edit
            </a>
        @endif
    </div>

    <dl class="dl">
        <div class="dl__item">
            <dt>Jumlah Barang</dt>
            <dd>{{ $jumlahBarang }} barang</dd>
        </div>

        <div class="dl__item">
            <dt>Keterangan</dt>
            <dd class="{{ $lokasi->keterangan ? '' : 'is-empty' }}">{{ $lokasi->keterangan ?: '-' }}</dd>
        </div>
    </dl>

</div>

<div class="panel">
    <div class="panel__head">
        <div>
            <h2 class="panel__title">Barang di lokasi ini</h2>
            <p class="panel__sub">
                @if ($jumlahBarang > $daftarBarang->count())
                    Menampilkan {{ $daftarBarang->count() }} dari {{ $jumlahBarang }} barang
                @else
                    {{ $jumlahBarang }} barang
                @endif
            </p>
        </div>
    </div>

    @if ($daftarBarang->isEmpty())
        <x-ui.empty icon="box" title="Lokasi ini masih kosong" text="Belum ada barang yang ditempatkan di sini." />
    @else
        <div class="table-wrap">
            <table class="table table-compact table-hover">
                <thead>
                    <tr><th>Kode</th><th>Nama Barang</th><th>Kondisi</th></tr>
                </thead>
                <tbody>
                    @foreach ($daftarBarang as $b)
                        <tr>
                            <td><span class="code-tag">{{ $b->kode_barang }}</span></td>
                            <td><a href="{{ route('barangs.show', $b) }}" class="cell-primary text-decoration-none">{{ $b->nama_barang }}</a></td>
                            <td><x-ui.kondisi :nama="$b->kondisiBarang->nama_kondisi" /></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@endsection
