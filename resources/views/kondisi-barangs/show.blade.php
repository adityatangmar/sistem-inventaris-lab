@extends('layouts.app')

@section('title', 'Detail Kondisi')

@section('content')

@php
    $jumlahBarang = $kondisiBarang->barangs()->count();
    $daftarBarang = $kondisiBarang->barangs()->with('lokasi')->orderBy('nama_barang')->limit(10)->get();
@endphp

<a href="{{ route('kondisi-barangs.index') }}" class="back-link"><x-ui.icon name="arrow-left" /> Kondisi Barang</a>

<div class="panel">

    <div class="detail-hero">
        <div>
            <x-ui.kondisi :nama="$kondisiBarang->nama_kondisi" />
            <h1 class="detail-hero__title">{{ $kondisiBarang->nama_kondisi }}</h1>
        </div>
        @if (auth()->user()->role === 'admin')
            <a href="{{ route('kondisi-barangs.edit', $kondisiBarang) }}" class="btn btn-secondary">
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
            <dd class="{{ $kondisiBarang->keterangan ? '' : 'is-empty' }}">{{ $kondisiBarang->keterangan ?: '-' }}</dd>
        </div>
    </dl>

</div>

<div class="panel">
    <div class="panel__head">
        <div>
            <h2 class="panel__title">Barang dengan kondisi ini</h2>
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
        <x-ui.empty icon="box" title="Belum ada barang" text="Tidak ada barang dengan kondisi ini." />
    @else
        <div class="table-wrap">
            <table class="table table-compact table-hover">
                <thead>
                    <tr><th>Kode</th><th>Nama Barang</th><th>Lokasi</th></tr>
                </thead>
                <tbody>
                    @foreach ($daftarBarang as $b)
                        <tr>
                            <td><span class="code-tag">{{ $b->kode_barang }}</span></td>
                            <td><a href="{{ route('barangs.show', $b) }}" class="cell-primary text-decoration-none">{{ $b->nama_barang }}</a></td>
                            <td>{{ $b->lokasi->nama_lokasi }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@endsection
