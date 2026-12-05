@extends('layouts.app')

@section('title', 'Data Barang')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h3 class="fw-bold">Data Barang</h3>
        <p class="text-secondary mb-0">
            Daftar inventaris barang laboratorium
        </p>
    </div>

    <a href="{{ route('barangs.create') }}" class="btn btn-primary">
        Tambah Barang
    </a>

</div>


<div class="card shadow-sm">

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-light">

                    <tr>
                        <th>No</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Lokasi</th>
                        <th>Kondisi</th>
                        <th>Tanggal Perolehan</th>
                        <th>Aksi</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse ($barangs as $barang)

                        <tr>

                            <td>{{ $barangs->firstItem() + $loop->index }}</td>

                            <td>{{ $barang->kode_barang }}</td>

                            <td>{{ $barang->nama_barang }}</td>

                            <td>{{ $barang->lokasi->nama_lokasi }}</td>

                            <td>
                                {{ $barang->kondisiBarang->nama_kondisi }}
                            </td>

                            <td>
                                {{ $barang->tanggal_perolehan
                                    ? \Carbon\Carbon::parse($barang->tanggal_perolehan)->format('d/m/Y')
                                    : '-' }}
                            </td>

                            <td>

                                <div class="d-flex gap-1">

                                    <a
                                        href="{{ route('barangs.show', $barang) }}"
                                        class="btn btn-info btn-sm"
                                    >
                                        Detail
                                    </a>

                                    <a
                                        href="{{ route('barangs.edit', $barang) }}"
                                        class="btn btn-warning btn-sm"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('barangs.destroy', $barang) }}"
                                        method="POST"
                                        onsubmit="return confirm('Hapus barang ini?')"
                                    >

                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center">
                                Belum ada data barang.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{ $barangs->links() }}

    </div>

</div>

@endsection