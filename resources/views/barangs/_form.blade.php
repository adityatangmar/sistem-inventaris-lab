@php
    $isEdit = isset($barang);
@endphp

<form
    action="{{ $isEdit ? route('barangs.update', $barang) : route('barangs.store') }}"
    method="POST"
>

    @csrf

    @if ($isEdit)
        @method('PUT')
    @endif


    <div class="mb-3">

        <label class="form-label">Kode Barang</label>

        <input
            type="text"
            name="kode_barang"
            class="form-control"
            value="{{ old('kode_barang', $barang->kode_barang ?? '') }}"
            required
        >

        @error('kode_barang')
            <div class="text-danger small">{{ $message }}</div>
        @enderror

    </div>


    <div class="mb-3">

        <label class="form-label">Nama Barang</label>

        <input
            type="text"
            name="nama_barang"
            class="form-control"
            value="{{ old('nama_barang', $barang->nama_barang ?? '') }}"
            required
        >

        @error('nama_barang')
            <div class="text-danger small">{{ $message }}</div>
        @enderror

    </div>


    <div class="mb-3">

        <label class="form-label">Spesifikasi</label>

        <textarea
            name="spesifikasi"
            class="form-control"
            rows="3"
        >{{ old('spesifikasi', $barang->spesifikasi ?? '') }}</textarea>

        @error('spesifikasi')
            <div class="text-danger small">{{ $message }}</div>
        @enderror

    </div>


    <div class="mb-3">

        <label class="form-label">Lokasi Barang</label>

        @php
            $selectedLokasi = old('lokasi_id', $barang->lokasi_id ?? '');
        @endphp

        <select name="lokasi_id" class="form-select" required>

            <option value="">Pilih Lokasi</option>

            @foreach ($lokasis as $lokasi)

                <option
                    value="{{ $lokasi->id }}"
                    @selected((string) $selectedLokasi === (string) $lokasi->id)
                >
                    {{ $lokasi->nama_lokasi }}
                </option>

            @endforeach

        </select>

        @error('lokasi_id')
            <div class="text-danger small">{{ $message }}</div>
        @enderror

    </div>


    <div class="mb-3">

        <label class="form-label">Kondisi Barang</label>

        @php
            $selectedKondisi = old(
                'kondisi_barang_id',
                $barang->kondisi_barang_id ?? ''
            );
        @endphp

        <select
            name="kondisi_barang_id"
            class="form-select"
            required
        >

            <option value="">Pilih Kondisi</option>

            @foreach ($kondisiBarangs as $kondisi)

                <option
                    value="{{ $kondisi->id }}"
                    @selected((string) $selectedKondisi === (string) $kondisi->id)
                >
                    {{ $kondisi->nama_kondisi }}
                </option>

            @endforeach

        </select>

        @error('kondisi_barang_id')
            <div class="text-danger small">{{ $message }}</div>
        @enderror

    </div>


    <div class="mb-3">

        <label class="form-label">Tanggal Perolehan</label>

        <input
            type="date"
            name="tanggal_perolehan"
            class="form-control"
            value="{{ old(
                'tanggal_perolehan',
                isset($barang) && $barang->tanggal_perolehan
                    ? \Carbon\Carbon::parse($barang->tanggal_perolehan)->format('Y-m-d')
                    : ''
            ) }}"
        >

        @error('tanggal_perolehan')
            <div class="text-danger small">{{ $message }}</div>
        @enderror

    </div>


    <button class="btn btn-primary">
        {{ $isEdit ? 'Perbarui Barang' : 'Simpan Barang' }}
    </button>

    <a href="{{ route('barangs.index') }}" class="btn btn-secondary">
        Kembali
    </a>

</form>