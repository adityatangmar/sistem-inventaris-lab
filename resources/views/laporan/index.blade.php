@extends('layouts.app')

@section('title', 'Laporan Inventaris')

@section('content')

<!-- Judul -->
<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h3 class="fw-bold">Laporan Inventaris</h3>

        <p class="text-secondary mb-0">
            Rekapitulasi inventaris barang laboratorium komputer
        </p>
    </div>

    <button
        type="button"
        onclick="window.print()"
        class="btn btn-primary no-print"
    >
        Cetak Laporan
    </button>

</div>


<!-- Identitas Laporan -->
<div class="card shadow-sm mb-4">

    <div class="card-body">

        <h5 class="fw-bold">
            Sistem Informasi Inventaris Barang Laboratorium Komputer
        </h5>

        <p class="text-secondary mb-0">
            Tanggal laporan:
            {{ $tanggalLaporan->format('d/m/Y H:i') }}
        </p>

    </div>

</div>


<!-- Ringkasan Inventaris -->
<div class="row g-3 mb-4">

    <div class="col-md-3">

        <div class="card shadow-sm h-100">

            <div class="card-body">

                <p class="text-secondary mb-1">
                    Total Barang
                </p>

                <h3 class="fw-bold">
                    {{ $totalBarang }}
                </h3>

            </div>

        </div>

    </div>


    <div class="col-md-3">

        <div class="card shadow-sm h-100">

            <div class="card-body">

                <p class="text-secondary mb-1">
                    Total Lokasi
                </p>

                <h3 class="fw-bold">
                    {{ $totalLokasi }}
                </h3>

            </div>

        </div>

    </div>


    <div class="col-md-3">

        <div class="card shadow-sm h-100">

            <div class="card-body">

                <p class="text-secondary mb-1">
                    Jenis Kondisi
                </p>

                <h3 class="fw-bold">
                    {{ $totalKondisi }}
                </h3>

            </div>

        </div>

    </div>


    <div class="col-md-3">

        <div class="card shadow-sm h-100">

            <div class="card-body">

                <p class="text-secondary mb-1">
                    Sedang Dipinjam
                </p>

                <h3 class="fw-bold">
                    {{ $barangDipinjam }}
                </h3>

            </div>

        </div>

    </div>

</div>


<!-- Rekapitulasi Berdasarkan Lokasi -->
<div class="card shadow-sm mb-4">

    <div class="card-body">

        <h5 class="fw-bold mb-3">
            Rekapitulasi Barang Berdasarkan Lokasi
        </h5>

        <div class="table-responsive">

            <table class="table table-bordered">

                <thead class="table-light">

                    <tr>
                        <th width="10%">No</th>
                        <th>Nama Lokasi</th>
                        <th>Jumlah Barang</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse ($rekapLokasi as $lokasi)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $lokasi->nama_lokasi }}</td>

                            <td>{{ $lokasi->barangs_count }}</td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="3" class="text-center">
                                Belum ada data lokasi.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>


<!-- Rekapitulasi Berdasarkan Kondisi -->
<div class="card shadow-sm mb-4">

    <div class="card-body">

        <h5 class="fw-bold mb-3">
            Rekapitulasi Barang Berdasarkan Kondisi
        </h5>

        <div class="table-responsive">

            <table class="table table-bordered">

                <thead class="table-light">

                    <tr>
                        <th width="10%">No</th>
                        <th>Nama Kondisi</th>
                        <th>Jumlah Barang</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse ($rekapKondisi as $kondisi)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $kondisi->nama_kondisi }}</td>

                            <td>{{ $kondisi->barangs_count }}</td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="3" class="text-center">
                                Belum ada data kondisi.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>


<!-- Daftar Seluruh Inventaris -->
<div class="card shadow-sm mb-4">

    <div class="card-body">

        <h5 class="fw-bold mb-3">
            Daftar Inventaris Barang
        </h5>

        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead class="table-light">

                    <tr>
                        <th>No</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Lokasi</th>
                        <th>Kondisi</th>
                        <th>Tanggal Perolehan</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse ($barangs as $barang)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $barang->kode_barang }}</td>

                            <td>{{ $barang->nama_barang }}</td>

                            <td>
                                {{ $barang->lokasi->nama_lokasi }}
                            </td>

                            <td>
                                {{ $barang->kondisiBarang->nama_kondisi }}
                            </td>

                            <td>
                                {{ $barang->tanggal_perolehan
                                    ? \Carbon\Carbon::parse(
                                        $barang->tanggal_perolehan
                                    )->format('d/m/Y')
                                    : '-' }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="text-center">
                                Belum ada data inventaris.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>


<!-- Peminjaman Aktif -->
<div class="card shadow-sm">

    <div class="card-body">

        <h5 class="fw-bold mb-3">
            Daftar Barang yang Sedang Dipinjam
        </h5>

        <div class="table-responsive">

            <table class="table table-bordered">

                <thead class="table-light">

                    <tr>
                        <th>No</th>
                        <th>Barang</th>
                        <th>Peminjam</th>
                        <th>Tanggal Pinjam</th>
                        <th>Rencana Kembali</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse ($peminjamanAktif as $peminjaman)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td>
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

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="text-center">
                                Tidak ada barang yang sedang dipinjam.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection


@push('styles')

<style>

    @media print {

        body {
            background: white !important;
        }

        nav,
        footer,
        .no-print {
            display: none !important;
        }

        .container {
            max-width: 100% !important;
            width: 100% !important;
        }

        .card {
            box-shadow: none !important;
            border: 1px solid #ddd !important;
            break-inside: avoid;
        }

        table {
            font-size: 11px;
        }

        h3, h5 {
            color: black !important;
        }

    }

</style>

@endpush