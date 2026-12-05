@extends('layouts.app')

@section('title', 'Detail Barang')

@section('content')

<div class="card shadow-sm">

    <div class="card-body p-4">

        <h4 class="fw-bold mb-4">Detail Barang</h4>

        <table class="table table-bordered">

            <tr>
                <th width="30%">Kode Barang</th>
                <td>{{ $barang->kode_barang }}</td>
            </tr>

            <tr>
                <th>Nama Barang</th>
                <td>{{ $barang->nama_barang }}</td>
            </tr>

            <tr>
                <th>Spesifikasi</th>
                <td>{{ $barang->spesifikasi ?: '-' }}</td>
            </tr>

            <tr>
                <th>Lokasi</th>
                <td>{{ $barang->lokasi->nama_lokasi }}</td>
            </tr>

            <tr>
                <th>Kondisi</th>
                <td>{{ $barang->kondisiBarang->nama_kondisi }}</td>
            </tr>

            <tr>
                <th>Tanggal Perolehan</th>
                <td>
                    {{ $barang->tanggal_perolehan
                        ? \Carbon\Carbon::parse($barang->tanggal_perolehan)->format('d/m/Y')
                        : '-' }}
                </td>
            </tr>

        </table>

        <a href="{{ route('barangs.index') }}" class="btn btn-secondary">
            Kembali
        </a>

        <a href="{{ route('barangs.edit', $barang) }}" class="btn btn-warning">
            Edit
        </a>

    </div>

</div>

@endsection