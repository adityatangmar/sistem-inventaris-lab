@extends('layouts.app')

@section('title', 'Detail Kondisi Barang')

@section('content')

<div class="card shadow-sm">

    <div class="card-body p-4">

        <h4 class="fw-bold mb-4">Detail Kondisi Barang</h4>

        <table class="table table-bordered">

            <tr>
                <th width="30%">Nama Kondisi</th>
                <td>{{ $kondisiBarang->nama_kondisi }}</td>
            </tr>

            <tr>
                <th>Keterangan</th>
                <td>{{ $kondisiBarang->keterangan ?: '-' }}</td>
            </tr>

        </table>

        <a
            href="{{ route('kondisi-barangs.index') }}"
            class="btn btn-secondary"
        >
            Kembali
        </a>

    </div>

</div>

@endsection