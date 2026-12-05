@extends('layouts.app')

@section('title', 'Edit Barang')

@section('content')

<div class="card shadow-sm">

    <div class="card-body p-4">

        <h4 class="fw-bold mb-4">Edit Barang</h4>

        @include('barangs._form')

    </div>

</div>

@endsection