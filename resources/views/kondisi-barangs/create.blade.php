@extends('layouts.app')

@section('title', 'Tambah Kondisi')

@section('content')

<a href="{{ route('kondisi-barangs.index') }}" class="back-link"><x-ui.icon name="arrow-left" /> Kondisi Barang</a>

<x-ui.page-head title="Tambah Kondisi" desc="Buat klasifikasi kondisi barang baru." />

<div class="form-shell">
    @include('kondisi-barangs._form')
</div>

@endsection
