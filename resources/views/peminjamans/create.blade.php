@extends('layouts.app')

@section('title', 'Tambah Peminjaman')

@section('content')

<div class="card shadow-sm">

    <div class="card-body p-4">

        <h4 class="fw-bold mb-2">
            Tambah Peminjaman Barang
        </h4>

        <p class="text-secondary mb-4">
            Isi formulir untuk mencatat transaksi peminjaman.
        </p>

        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @if ($barangs->isEmpty())

            <div class="alert alert-warning">
                Tidak ada barang yang tersedia untuk dipinjam.
            </div>

            <a
                href="{{ route('peminjamans.index') }}"
                class="btn btn-secondary"
            >
                Kembali
            </a>

        @else

            <form
                action="{{ route('peminjamans.store') }}"
                method="POST"
            >

                @csrf

                <div class="mb-3">

                    <label class="form-label">
                        Pilih Barang
                    </label>

                    <select
                        name="barang_id"
                        class="form-select"
                        required
                    >

                        <option value="">
                            Pilih Barang
                        </option>

                        @foreach ($barangs as $barang)

                            <option
                                value="{{ $barang->id }}"
                                @selected(old('barang_id') == $barang->id)
                            >

                                {{ $barang->kode_barang }}
                                -
                                {{ $barang->nama_barang }}

                            </option>

                        @endforeach

                    </select>

                    @error('barang_id')
                        <div class="text-danger small">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <div class="mb-3">

                    <label class="form-label">
                        Nama Peminjam
                    </label>

                    <input
                        type="text"
                        name="nama_peminjam"
                        class="form-control"
                        value="{{ old('nama_peminjam') }}"
                        placeholder="Masukkan nama peminjam"
                        maxlength="100"
                        required
                    >

                    @error('nama_peminjam')
                        <div class="text-danger small">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <div class="mb-3">

                    <label class="form-label">
                        Tanggal Peminjaman
                    </label>

                    <input
                        type="date"
                        name="tanggal_pinjam"
                        class="form-control"
                        value="{{ old(
                            'tanggal_pinjam',
                            now()->format('Y-m-d')
                        ) }}"
                        required
                    >

                    @error('tanggal_pinjam')
                        <div class="text-danger small">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <div class="mb-3">

                    <label class="form-label">
                        Rencana Tanggal Pengembalian
                    </label>

                    <input
                        type="date"
                        name="tanggal_rencana_kembali"
                        class="form-control"
                        value="{{ old('tanggal_rencana_kembali') }}"
                        required
                    >

                    @error('tanggal_rencana_kembali')
                        <div class="text-danger small">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <div class="mb-3">

                    <label class="form-label">
                        Keterangan
                    </label>

                    <textarea
                        name="keterangan"
                        class="form-control"
                        rows="3"
                        placeholder="Keterangan tambahan (opsional)"
                    >{{ old('keterangan') }}</textarea>

                    @error('keterangan')
                        <div class="text-danger small">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <button type="submit" class="btn btn-primary">
                    Simpan Peminjaman
                </button>

                <a
                    href="{{ route('peminjamans.index') }}"
                    class="btn btn-secondary"
                >
                    Kembali
                </a>

            </form>

        @endif

    </div>

</div>

@endsection