@extends('layouts.app')

@section('title', 'Peminjaman Barang')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h3 class="fw-bold">Peminjaman Barang</h3>

        <p class="text-secondary mb-0">
            Data peminjaman dan pengembalian barang laboratorium
        </p>
    </div>

    <a
        href="{{ route('peminjamans.create') }}"
        class="btn btn-primary"
    >
        Tambah Peminjaman
    </a>

</div>

@if ($errors->any())
    <div class="alert alert-danger">
        @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="card shadow-sm">

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-light">

                    <tr>
                        <th>No</th>
                        <th>Barang</th>
                        <th>Peminjam</th>
                        <th>Tanggal Pinjam</th>
                        <th>Rencana Kembali</th>
                        <th>Tanggal Kembali</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse ($peminjamans as $peminjaman)

                        <tr>

                            <td>
                                {{ $peminjamans->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <strong>
                                    {{ $peminjaman->barang->kode_barang }}
                                </strong>
                                <br>
                                {{ $peminjaman->barang->nama_barang }}
                            </td>

                            <td>
                                {{ $peminjaman->nama_peminjam }}
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse(
                                    $peminjaman->tanggal_pinjam
                                )->format('d/m/Y') }}
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse(
                                    $peminjaman->tanggal_rencana_kembali
                                )->format('d/m/Y') }}
                            </td>

                            <td>
                                {{ $peminjaman->tanggal_kembali
                                    ? \Carbon\Carbon::parse(
                                        $peminjaman->tanggal_kembali
                                    )->format('d/m/Y')
                                    : '-' }}
                            </td>

                            <td>

                                @if ($peminjaman->tanggal_kembali === null)

                                    <span class="badge bg-warning text-dark">
                                        Dipinjam
                                    </span>

                                @else

                                    <span class="badge bg-success">
                                        Dikembalikan
                                    </span>

                                @endif

                            </td>

                            <td>

                                <div class="d-flex flex-wrap gap-1">

                                    <a
                                        href="{{ route(
                                            'peminjamans.show',
                                            $peminjaman
                                        ) }}"
                                        class="btn btn-info btn-sm"
                                    >
                                        Detail
                                    </a>

                                    @if ($peminjaman->tanggal_kembali === null)

                                        <form
                                            action="{{ route(
                                                'peminjamans.kembalikan',
                                                $peminjaman
                                            ) }}"
                                            method="POST"
                                            onsubmit="return confirm(
                                                'Apakah barang sudah benar-benar dikembalikan?'
                                            )"
                                        >

                                            @csrf

                                            <button class="btn btn-success btn-sm">
                                                Kembalikan
                                            </button>

                                        </form>

                                    @endif

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="text-center">
                                Belum ada data peminjaman.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{ $peminjamans->links() }}

    </div>

</div>

@endsection