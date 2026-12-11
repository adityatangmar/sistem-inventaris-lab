@extends('layouts.app')

@section('title', 'Tambah Mutasi')

@section('content')

<a href="{{ route('mutasis.index') }}" class="back-link"><x-ui.icon name="arrow-left" /> Mutasi Barang</a>

<x-ui.page-head title="Tambah Mutasi" desc="Pindahkan barang ke lokasi lain. Lokasi barang akan diperbarui otomatis." />

<div class="form-shell">

    @if ($errors->any())
        <div class="alert alert-danger mb-3" role="alert">
            <x-ui.icon name="alert" class="alert__icon" />
            <div class="alert__body">Mutasi belum dapat disimpan. Periksa isian yang ditandai di bawah.</div>
        </div>
    @endif

    <form action="{{ route('mutasis.store') }}" method="POST" class="panel">
        @csrf

        <div class="panel__body">
            <div class="form-grid">

                <x-ui.field name="barang_id" label="Pilih Barang" :required="true" :span="true">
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
                                data-lokasi="{{ $barang->lokasi_id }}"
                                @selected(old('barang_id') == $barang->id)
                            >
                                {{ $barang->kode_barang }} — {{ $barang->nama_barang }}
                            </option>
                        @endforeach
                    </select>
                </x-ui.field>

                <x-ui.field name="lokasi_asal_id" label="Lokasi Asal" :required="true" hint="Terisi otomatis sesuai lokasi barang saat ini.">
                    <select
                        name="lokasi_asal_id"
                        id="lokasi_asal_id"
                        class="form-select @error('lokasi_asal_id') is-invalid @enderror"
                        required
                    >
                        <option value="">Pilih lokasi asal</option>
                        @foreach ($lokasis as $lokasi)
                            <option
                                value="{{ $lokasi->id }}"
                                @selected(old('lokasi_asal_id') == $lokasi->id)
                            >
                                {{ $lokasi->nama_lokasi }}
                            </option>
                        @endforeach
                    </select>
                </x-ui.field>

                <x-ui.field name="lokasi_tujuan_id" label="Lokasi Tujuan" :required="true" hint="Harus berbeda dari lokasi asal.">
                    <select
                        name="lokasi_tujuan_id"
                        id="lokasi_tujuan_id"
                        class="form-select @error('lokasi_tujuan_id') is-invalid @enderror"
                        required
                    >
                        <option value="">Pilih lokasi tujuan</option>
                        @foreach ($lokasis as $lokasi)
                            <option
                                value="{{ $lokasi->id }}"
                                @selected(old('lokasi_tujuan_id') == $lokasi->id)
                            >
                                {{ $lokasi->nama_lokasi }}
                            </option>
                        @endforeach
                    </select>
                </x-ui.field>

                <x-ui.field name="tanggal_mutasi" label="Tanggal Mutasi" :required="true">
                    <input
                        type="date"
                        id="tanggal_mutasi"
                        name="tanggal_mutasi"
                        class="form-control @error('tanggal_mutasi') is-invalid @enderror"
                        value="{{ old('tanggal_mutasi', now()->format('Y-m-d')) }}"
                        required
                    >
                </x-ui.field>

                <x-ui.field name="keterangan" label="Keterangan" :span="true" hint="Opsional. Alasan atau catatan perpindahan.">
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
                <x-ui.icon name="check" /> Simpan mutasi
            </button>
            <a href="{{ route('mutasis.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>

</div>

<script>
    const barangSelect = document.getElementById('barang_id');
    const lokasiAsalSelect = document.getElementById('lokasi_asal_id');

    function isiLokasiAsal() {
        const pilihan = barangSelect.options[barangSelect.selectedIndex];

        if (pilihan && pilihan.dataset.lokasi) {
            lokasiAsalSelect.value = pilihan.dataset.lokasi;
        }
    }

    barangSelect.addEventListener('change', isiLokasiAsal);
    isiLokasiAsal();
</script>

@endsection
