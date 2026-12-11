@extends('layouts.app')

@section('title', 'Edit Kondisi')

@section('content')

<a href="{{ route('kondisi-barangs.index') }}" class="back-link"><x-ui.icon name="arrow-left" /> Kondisi Barang</a>

<x-ui.page-head title="Edit Kondisi" :desc="'Perbarui data ' . $kondisiBarang->nama_kondisi . '.'" />

<div class="form-shell">
    @include('kondisi-barangs._form')
</div>

@endsection
