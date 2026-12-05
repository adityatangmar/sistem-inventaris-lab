@extends('layouts.app')

@section('title', 'Tambah Kondisi Barang')

@section('content')

<div class="card shadow-sm">

    <div class="card-body p-4">

        <h4 class="fw-bold mb-4">Tambah Kondisi Barang</h4>

        @include('kondisi-barangs._form')

    </div>

</div>

@endsection