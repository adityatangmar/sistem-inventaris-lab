@extends('layouts.app')

@section('title', 'Edit Barang')

@section('content')

<a href="{{ route('barangs.index') }}" class="back-link"><x-ui.icon name="arrow-left" /> Data Barang</a>

<x-ui.page-head title="Edit Barang" :desc="'Perbarui data ' . $barang->nama_barang . '.'" />

<div class="form-shell">
    @include('barangs._form')
</div>

@endsection
