@extends('layouts.app')

@section('title', 'Edit Lokasi')

@section('content')

<a href="{{ route('lokasis.index') }}" class="back-link"><x-ui.icon name="arrow-left" /> Lokasi Barang</a>

<x-ui.page-head title="Edit Lokasi" :desc="'Perbarui data ' . $lokasi->nama_lokasi . '.'" />

<div class="form-shell">
    @include('lokasis._form')
</div>

@endsection
