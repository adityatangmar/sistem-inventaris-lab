@extends('layouts.app')

@section('title', 'Detail Peminjaman')

@section('content')

<div class="card shadow-sm">

    <div class="card-body p-4">

        <h4 class="fw-bold mb-4">
            Detail Peminjaman Barang
        </h4>

        <table class="table table-bordered">

            <tr>
                <th width="35%">Kode Barang</th>
                <td>
                    {{ $peminjaman->barang->kode_barang }}
                </td>
            </tr>

            <tr>
                <th>Nama Barang</th>
                <td>
                    {{ $peminjaman->barang->nama_barang }}
                </td>
            </tr>

            <tr>
                <th>Nama Peminjam</th>
                <td>
                    {{ $peminjaman->nama_peminjam }}
                </td>
            </tr>

            <tr>
                <th>Tanggal Peminjaman</th>
                <td>
                    {{ \Carbon\Carbon::parse(
                        $peminjaman->tanggal_pinjam
                    )->format('d/m/Y') }}
                </td>
            </tr>

            <tr>
                <th>Rencana Pengembalian</th>
                <td>
                    {{ \Carbon\Carbon::parse(
                        $peminjaman->tanggal_rencana_kembali
                    )->format('d/m/Y') }}
                </td>
            </tr>

            <tr>
                <th>Tanggal Pengembalian</th>
                <td>
                    {{ $peminjaman->tanggal_kembali
                        ? \Carbon\Carbon::parse(
                            $peminjaman->tanggal_kembali
                        )->format('d/m/Y')
                        : 'Belum dikembalikan' }}
                </td>
            </tr>

            <tr>
                <th>Status</th>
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
            </tr>

            <tr>
                <th>Dicatat Oleh</th>
                <td>
                    {{ $peminjaman->user->name }}
                </td>
            </tr>

            <tr>
                <th>Keterangan</th>
                <td>
                    {{ $peminjaman->keterangan ?: '-' }}
                </td>
            </tr>

        </table>


        <a
            href="{{ route('peminjamans.index') }}"
            class="btn btn-secondary"
        >
            Kembali
        </a>


        @if ($peminjaman->tanggal_kembali === null)

            <form
                action="{{ route(
                    'peminjamans.kembalikan',
                    $peminjaman
                ) }}"
                method="POST"
                class="d-inline"
                onsubmit="return confirm('Konfirmasi pengembalian barang?')"
            >

                @csrf

                <button class="btn btn-success">
                    Kembalikan Barang
                </button>

            </form>

        @endif

    </div>

</div>

@endsection