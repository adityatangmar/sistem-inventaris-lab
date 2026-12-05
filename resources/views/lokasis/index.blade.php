@extends('layouts.app')

@section('title', 'Lokasi Barang')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h3 class="fw-bold">Lokasi Barang</h3>
        <p class="text-secondary mb-0">Daftar lokasi inventaris</p>
    </div>

    @if (auth()->user()->role === 'admin')
        <a href="{{ route('lokasis.create') }}" class="btn btn-primary">
            Tambah Lokasi
        </a>
    @endif

</div>


<div class="card shadow-sm">

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Kode Lokasi</th>
                        <th>Nama Lokasi</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($lokasis as $lokasi)

                        <tr>

                            <td>{{ $lokasis->firstItem() + $loop->index }}</td>

                            <td>{{ $lokasi->kode_lokasi }}</td>

                            <td>{{ $lokasi->nama_lokasi }}</td>

                            <td>{{ $lokasi->keterangan ?: '-' }}</td>

                            <td>

                                <div class="d-flex gap-1">

                                    <a
                                        href="{{ route('lokasis.show', $lokasi) }}"
                                        class="btn btn-info btn-sm"
                                    >
                                        Detail
                                    </a>

                                    @if (auth()->user()->role === 'admin')

                                        <a
                                            href="{{ route('lokasis.edit', $lokasi) }}"
                                            class="btn btn-warning btn-sm"
                                        >
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('lokasis.destroy', $lokasi) }}"
                                            method="POST"
                                            onsubmit="return confirm('Hapus lokasi ini?')"
                                        >

                                            @csrf
                                            @method('DELETE')

                                            <button class="btn btn-danger btn-sm">
                                                Hapus
                                            </button>

                                        </form>

                                    @endif

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="text-center">
                                Belum ada data lokasi.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{ $lokasis->links() }}

    </div>

</div>

@endsection