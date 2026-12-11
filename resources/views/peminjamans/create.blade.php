@extends('layouts.app')

@section('title', 'Tambah Peminjaman')

@section('content')

<a href="{{ route('peminjamans.index') }}" class="back-link"><x-ui.icon name="arrow-left" /> Peminjaman Barang</a>

<x-ui.page-head title="Tambah Peminjaman" desc="Catat barang yang dipinjam beserta rencana pengembaliannya." />

<div class="form-shell">

    @if ($errors->any())
        <div class="alert alert-danger mb-3" role="alert">
            <x-ui.icon name="alert" class="alert__icon" />
            <div class="alert__body">Peminjaman belum dapat disimpan. Periksa isian yang ditandai di bawah.</div>
        </div>
    @endif

    @if ($barangs->isEmpty())

        <div class="panel">
            <x-ui.empty icon="box" title="Tidak ada barang yang tersedia" text="Semua barang sedang dipinjam atau belum ada barang yang terdaftar.">
                <a href="{{ route('peminjamans.index') }}" class="btn btn-secondary btn-sm">Kembali ke daftar</a>
            </x-ui.empty>
        </div>

    @else

        <form action="{{ route('peminjamans.store') }}" method="POST" class="panel">
            @csrf

            <div class="panel__body">
                <div class="form-grid">

                    <x-ui.field name="barang_id" label="Pilih Barang" :required="true" :span="true" hint="Hanya barang yang tidak sedang dipinjam yang ditampilkan.">
                        <select
                            name="barang_id"
                            id="barang_id"
                            class="form-select @error('barang_id') is-invalid @enderror"
                            required
                        >
                            <option value="">Pilih barang</option>
                            @foreach ($barangs as $barang)
                                <option
                                    value="{{ $barang->id }}"
                                    @selected(old('barang_id') == $barang->id)
                                >
                                    {{ $barang->kode_barang }} — {{ $barang->nama_barang }}
                                </option>
                            @endforeach
                        </select>
                    </x-ui.field>

                    <x-ui.field name="nama_peminjam" label="Nama Peminjam" :required="true" :span="true">
                        <input
                            type="text"
                            id="nama_peminjam"
                            name="nama_peminjam"
                            class="form-control @error('nama_peminjam') is-invalid @enderror"
                            value="{{ old('nama_peminjam') }}"
                            placeholder="Masukkan nama peminjam"
                            maxlength="100"
                            required
                        >
                    </x-ui.field>

                    <x-ui.field name="tanggal_pinjam" label="Tanggal Peminjaman" :required="true">
                        <input
                            type="date"
                            id="tanggal_pinjam"
                            name="tanggal_pinjam"
                            class="form-control @error('tanggal_pinjam') is-invalid @enderror"
                            value="{{ old('tanggal_pinjam', now()->format('Y-m-d')) }}"
                            required
                        >
                    </x-ui.field>

                    <x-ui.field name="tanggal_rencana_kembali" label="Rencana Pengembalian" :required="true" hint="Tidak boleh sebelum tanggal peminjaman.">
                        <input
                            type="date"
                            id="tanggal_rencana_kembali"
                            name="tanggal_rencana_kembali"
                            class="form-control @error('tanggal_rencana_kembali') is-invalid @enderror"
                            value="{{ old('tanggal_rencana_kembali') }}"
                            required
                        >
                    </x-ui.field>

                    <x-ui.field name="keterangan" label="Keterangan" :span="true" hint="Opsional. Keperluan atau catatan tambahan.">
                        <textarea
                            id="keterangan"
                            name="keterangan"
                            class="form-control @error('keterangan') is-invalid @enderror"
                            rows="3"
                        >{{ old('keterangan') }}</textarea>
                    </x-ui.field>

                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <x-ui.icon name="check" /> Simpan peminjaman
                </button>
                <a href="{{ route('peminjamans.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>

        <script>
            (function () {
                var mulai = document.getElementById('tanggal_pinjam');
                var kembali = document.getElementById('tanggal_rencana_kembali');

                function sinkron() {
                    kembali.min = mulai.value || '';
                }

                mulai.addEventListener('change', sinkron);
                sinkron();
            })();
        </script>

    @endif

</div>

@endsection
