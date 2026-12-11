@extends('layouts.app')

@section('title', 'Tambah Barang')

@section('content')

<a href="{{ route('barangs.index') }}" class="back-link"><x-ui.icon name="arrow-left" /> Data Barang</a>

<x-ui.page-head title="Tambah Barang" desc="Catat barang inventaris baru beserta lokasi dan kondisinya." />

<div class="form-shell">
    @include('barangs._form')
</div>

@endsection
