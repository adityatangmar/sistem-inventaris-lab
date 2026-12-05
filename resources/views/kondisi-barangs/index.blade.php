@extends('layouts.app')

@section('title', 'Kondisi Barang')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h3 class="fw-bold">Kondisi Barang</h3>
        <p class="text-secondary mb-0">Daftar kondisi inventaris</p>
    </div>

    @if (auth()->user()->role === 'admin')
        <a href="{{ route('kondisi-barangs.create') }}" class="btn btn-primary">
            Tambah Kondisi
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
                        <th>Nama Kondisi</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($kondisiBarangs as $kondisi)

                        <tr>

                            <td>{{ $kondisiBarangs->firstItem() + $loop->index }}</td>

                            <td>{{ $kondisi->nama_kondisi }}</td>

                            <td>{{ $kondisi->keterangan ?: '-' }}</td>

                            <td>

                                <div class="d-flex gap-1">

                                    <a
                                        href="{{ route('kondisi-barangs.show', $kondisi) }}"
                                        class="btn btn-info btn-sm"
                                    >
                                        Detail
                                    </a>

                                    @if (auth()->user()->role === 'admin')

                                        <a
                                            href="{{ route('kondisi-barangs.edit', $kondisi) }}"
                                            class="btn btn-warning btn-sm"
                                        >
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('kondisi-barangs.destroy', $kondisi) }}"
                                            method="POST"
                                            onsubmit="return confirm('Hapus kondisi ini?')"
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
                            <td colspan="4" class="text-center">
                                Belum ada data kondisi barang.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{ $kondisiBarangs->links() }}

    </div>

</div>

@endsection