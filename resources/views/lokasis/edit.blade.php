@extends('layouts.app')

@section('title', 'Edit Lokasi')

@section('content')

<div class="card shadow-sm">

    <div class="card-body p-4">

        <h4 class="fw-bold mb-4">Edit Lokasi</h4>

        @include('lokasis._form')

    </div>

</div>

@endsection