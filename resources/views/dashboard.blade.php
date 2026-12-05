@extends('layouts.app')

@section('title', 'Dashboard Inventaris')

@section('content')

<div class="mb-4">

    <h3 class="fw-bold">Dashboard</h3>

    <p class="text-secondary">
        Sistem Informasi Inventaris Barang Laboratorium Komputer
    </p>

</div>


<div class="card shadow-sm mb-4">

    <div class="card-body">

        <h5 class="fw-bold">
            Selamat Datang, {{ auth()->user()->name }}!
        </h5>

        <p class="text-secondary mb-2">
            Anda berhasil masuk ke sistem inventaris.
        </p>

        <span class="badge bg-primary">
            {{ ucfirst(auth()->user()->role) }}
        </span>

    </div>

</div>


<h5 class="fw-bold mb-3">Menu Inventaris</h5>


<div class="row g-3">

    <div class="col-md-4">

        <a
            href="{{ route('barangs.index') }}"
            class="text-decoration-none text-dark"
        >

            <div class="card shadow-sm h-100">

                <div class="card-body">

                    <h5>Data Barang</h5>

                    <p class="text-secondary mb-0">
                        Mengelola data inventaris barang laboratorium.
                    </p>

                </div>

            </div>

        </a>

    </div>


    <div class="col-md-4">

        <a
            href="{{ route('lokasis.index') }}"
            class="text-decoration-none text-dark"
        >

            <div class="card shadow-sm h-100">

                <div class="card-body">

                    <h5>Lokasi Barang</h5>

                    <p class="text-secondary mb-0">
                        Melihat dan mengelola lokasi penyimpanan barang.
                    </p>

                </div>

            </div>

        </a>

    </div>


    <div class="col-md-4">

        <a
            href="{{ route('kondisi-barangs.index') }}"
            class="text-decoration-none text-dark"
        >

            <div class="card shadow-sm h-100">

                <div class="card-body">

                    <h5>Kondisi Barang</h5>

                    <p class="text-secondary mb-0">
                        Melihat dan mengelola kondisi barang.
                    </p>

                </div>

            </div>

        </a>

    </div>


    <div class="col-md-4">

        <a
            href="{{ route('mutasis.index') }}"
            class="text-decoration-none text-dark"
        >

            <div class="card shadow-sm h-100">

                <div class="card-body">

                    <h5>Mutasi Barang</h5>

                    <p class="text-secondary mb-0">
                        Mencatat perpindahan lokasi barang.
                    </p>

                </div>

            </div>

        </a>

    </div>


    <div class="col-md-4">

        <a
            href="{{ route('peminjamans.index') }}"
            class="text-decoration-none text-dark"
        >

            <div class="card shadow-sm h-100">

                <div class="card-body">

                    <h5>Peminjaman Barang</h5>

                    <p class="text-secondary mb-0">
                        Mengelola peminjaman dan pengembalian barang.
                    </p>

                </div>

            </div>

        </a>

    </div>


    <div class="col-md-4">

        <a
            href="{{ route('laporan.index') }}"
            class="text-decoration-none text-dark"
        >

            <div class="card shadow-sm h-100">

                <div class="card-body">

                    <h5>Laporan Inventaris</h5>

                    <p class="text-secondary mb-0">
                        Menampilkan rekapitulasi inventaris.
                    </p>

                </div>

            </div>

        </a>

    </div>

</div>

@endsection