@extends('layouts.app')

@section('title', 'Mutasi Barang')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h3 class="fw-bold">Mutasi Barang</h3>
        <p class="text-secondary mb-0">Riwayat perpindahan barang</p>
    </div>

    <a href="{{ route('mutasis.create') }}" class="btn btn-primary">
        Tambah Mutasi
    </a>

</div>


<div class="card shadow-sm">

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Lokasi Asal</th>
                        <th>Lokasi Tujuan</th>
                        <th>Tanggal Mutasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($mutasis as $mutasi)

                        <tr>

                            <td>{{ $mutasis->firstItem() + $loop->index }}</td>

                            <td>{{ $mutasi->barang->kode_barang }}</td>

                            <td>{{ $mutasi->barang->nama_barang }}</td>

                            <td>{{ $mutasi->lokasiAsal->nama_lokasi }}</td>

                            <td>{{ $mutasi->lokasiTujuan->nama_lokasi }}</td>

                            <td>
                                {{ \Carbon\Carbon::parse($mutasi->tanggal_mutasi)->format('d/m/Y') }}
                            </td>

                            <td>
                                <a
                                    href="{{ route('mutasis.show', $mutasi) }}"
                                    class="btn btn-info btn-sm"
                                >
                                    Detail
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center">
                                Belum ada riwayat mutasi barang.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{ $mutasis->links() }}

    </div>

</div>

@endsection