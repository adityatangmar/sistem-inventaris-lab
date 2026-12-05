@extends('layouts.app')

@section('title', 'Detail Lokasi')

@section('content')

<div class="card shadow-sm">

    <div class="card-body p-4">

        <h4 class="fw-bold mb-4">Detail Lokasi</h4>

        <table class="table table-bordered">

            <tr>
                <th width="30%">Kode Lokasi</th>
                <td>{{ $lokasi->kode_lokasi }}</td>
            </tr>

            <tr>
                <th>Nama Lokasi</th>
                <td>{{ $lokasi->nama_lokasi }}</td>
            </tr>

            <tr>
                <th>Keterangan</th>
                <td>{{ $lokasi->keterangan ?: '-' }}</td>
            </tr>

        </table>

        <a href="{{ route('lokasis.index') }}" class="btn btn-secondary">
            Kembali
        </a>

    </div>

</div>

@endsection