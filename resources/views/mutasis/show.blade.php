@extends('layouts.app')

@section('title', 'Detail Mutasi')

@section('content')

<a href="{{ route('mutasis.index') }}" class="back-link"><x-ui.icon name="arrow-left" /> Mutasi Barang</a>

<div class="panel">

    <div class="detail-hero">
        <div>
            <span class="code-tag">{{ $mutasi->barang->kode_barang }}</span>
            <h1 class="detail-hero__title">{{ $mutasi->barang->nama_barang }}</h1>
        </div>
        <span class="badge-status is-info">
            {{ \Carbon\Carbon::parse($mutasi->tanggal_mutasi)->format('d/m/Y') }}
        </span>
    </div>

    <div class="route-card">
        <div class="route-card__node">
            <small>Lokasi asal</small>
            <strong>{{ $mutasi->lokasiAsal->nama_lokasi }}</strong>
        </div>
        <span class="route-card__arrow"><x-ui.icon name="arrow-right" :size="18" /></span>
        <div class="route-card__node">
            <small>Lokasi tujuan</small>
            <strong>{{ $mutasi->lokasiTujuan->nama_lokasi }}</strong>
        </div>
    </div>

    <dl class="dl">
        <div class="dl__item">
            <dt>Dicatat Oleh</dt>
            <dd>{{ $mutasi->user->name }}</dd>
        </div>

        <div class="dl__item">
            <dt>Keterangan</dt>
            <dd class="{{ $mutasi->keterangan ? '' : 'is-empty' }}">{{ $mutasi->keterangan ?: '-' }}</dd>
        </div>
    </dl>

</div>

@endsection
