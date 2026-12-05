@extends('layouts.app')

@section('title', 'Tambah Mutasi')

@section('content')

<div class="card shadow-sm">

    <div class="card-body p-4">

        <h4 class="fw-bold mb-4">Tambah Mutasi Barang</h4>

        <form action="{{ route('mutasis.store') }}" method="POST">

            @csrf

            <div class="mb-3">

                <label class="form-label">Pilih Barang</label>

                <select
                    name="barang_id"
                    id="barang_id"
                    class="form-select"
                    required
                >

                    <option value="">Pilih Barang</option>

                    @foreach ($barangs as $barang)

                        <option
                            value="{{ $barang->id }}"
                            data-lokasi="{{ $barang->lokasi_id }}"
                            @selected(old('barang_id') == $barang->id)
                        >
                            {{ $barang->kode_barang }} - {{ $barang->nama_barang }}
                        </option>

                    @endforeach

                </select>

                @error('barang_id')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror

            </div>


            <div class="mb-3">

                <label class="form-label">Lokasi Asal</label>

                <select
                    name="lokasi_asal_id"
                    id="lokasi_asal_id"
                    class="form-select"
                    required
                >

                    <option value="">Pilih Lokasi Asal</option>

                    @foreach ($lokasis as $lokasi)

                        <option
                            value="{{ $lokasi->id }}"
                            @selected(old('lokasi_asal_id') == $lokasi->id)
                        >
                            {{ $lokasi->nama_lokasi }}
                        </option>

                    @endforeach

                </select>

                <small class="text-secondary">
                    Lokasi asal seharusnya mengikuti lokasi barang saat ini.
                </small>

                @error('lokasi_asal_id')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror

            </div>


            <div class="mb-3">

                <label class="form-label">Lokasi Tujuan</label>

                <select
                    name="lokasi_tujuan_id"
                    class="form-select"
                    required
                >

                    <option value="">Pilih Lokasi Tujuan</option>

                    @foreach ($lokasis as $lokasi)

                        <option
                            value="{{ $lokasi->id }}"
                            @selected(old('lokasi_tujuan_id') == $lokasi->id)
                        >
                            {{ $lokasi->nama_lokasi }}
                        </option>

                    @endforeach

                </select>

                @error('lokasi_tujuan_id')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror

            </div>


            <div class="mb-3">

                <label class="form-label">Tanggal Mutasi</label>

                <input
                    type="date"
                    name="tanggal_mutasi"
                    class="form-control"
                    value="{{ old('tanggal_mutasi', now()->format('Y-m-d')) }}"
                    required
                >

                @error('tanggal_mutasi')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror

            </div>


            <div class="mb-3">

                <label class="form-label">Keterangan</label>

                <textarea
                    name="keterangan"
                    class="form-control"
                    rows="3"
                >{{ old('keterangan') }}</textarea>

                @error('keterangan')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror

            </div>


            <button class="btn btn-primary">
                Simpan Mutasi
            </button>

            <a href="{{ route('mutasis.index') }}" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>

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