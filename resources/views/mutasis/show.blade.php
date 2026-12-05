@extends('layouts.app')

@section('title', 'Detail Mutasi')

@section('content')

<div class="card shadow-sm">

    <div class="card-body p-4">

        <h4 class="fw-bold mb-4">Detail Mutasi Barang</h4>

        <table class="table table-bordered">

            <tr>
                <th width="30%">Kode Barang</th>
                <td>{{ $mutasi->barang->kode_barang }}</td>
            </tr>

            <tr>
                <th>Nama Barang</th>
                <td>{{ $mutasi->barang->nama_barang }}</td>
            </tr>

            <tr>
                <th>Lokasi Asal</th>
                <td>{{ $mutasi->lokasiAsal->nama_lokasi }}</td>
            </tr>

            <tr>
                <th>Lokasi Tujuan</th>
                <td>{{ $mutasi->lokasiTujuan->nama_lokasi }}</td>
            </tr>

            <tr>
                <th>Tanggal Mutasi</th>
                <td>
                    {{ \Carbon\Carbon::parse($mutasi->tanggal_mutasi)->format('d/m/Y') }}
                </td>
            </tr>

            <tr>
                <th>Dicatat Oleh</th>
                <td>{{ $mutasi->user->name }}</td>
            </tr>

            <tr>
                <th>Keterangan</th>
                <td>{{ $mutasi->keterangan ?: '-' }}</td>
            </tr>

        </table>

        <a href="{{ route('mutasis.index') }}" class="btn btn-secondary">
            Kembali
        </a>

    </div>

</div>

@endsection