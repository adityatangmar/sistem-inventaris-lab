@extends('layouts.app')

@section('title', 'Tambah Lokasi')

@section('content')

<div class="card shadow-sm">

    <div class="card-body p-4">

        <h4 class="fw-bold mb-4">Tambah Lokasi</h4>

        @include('lokasis._form')

    </div>

</div>

@endsection