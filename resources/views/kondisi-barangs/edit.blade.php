@extends('layouts.app')

@section('title', 'Edit Kondisi Barang')

@section('content')

<div class="card shadow-sm">

    <div class="card-body p-4">

        <h4 class="fw-bold mb-4">Edit Kondisi Barang</h4>

        @include('kondisi-barangs._form')

    </div>

</div>

@endsection