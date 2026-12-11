@extends('layouts.app')

@section('title', 'Tambah Lokasi')

@section('content')

<a href="{{ route('lokasis.index') }}" class="back-link"><x-ui.icon name="arrow-left" /> Lokasi Barang</a>

<x-ui.page-head title="Tambah Lokasi" desc="Buat lokasi penyimpanan atau penempatan barang baru." />

<div class="form-shell">
    @include('lokasis._form')
</div>

@endsection
