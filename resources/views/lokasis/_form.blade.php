@php
    $isEdit = isset($lokasi);
@endphp

<form
    action="{{ $isEdit ? route('lokasis.update', $lokasi) : route('lokasis.store') }}"
    method="POST"
>

    @csrf

    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="mb-3">

        <label class="form-label">Kode Lokasi</label>

        <input
            type="text"
            name="kode_lokasi"
            class="form-control"
            value="{{ old('kode_lokasi', $lokasi->kode_lokasi ?? '') }}"
            required
        >

        @error('kode_lokasi')
            <div class="text-danger small">{{ $message }}</div>
        @enderror

    </div>

    <div class="mb-3">

        <label class="form-label">Nama Lokasi</label>

        <input
            type="text"
            name="nama_lokasi"
            class="form-control"
            value="{{ old('nama_lokasi', $lokasi->nama_lokasi ?? '') }}"
            required
        >

        @error('nama_lokasi')
            <div class="text-danger small">{{ $message }}</div>
        @enderror

    </div>

    <div class="mb-3">

        <label class="form-label">Keterangan</label>

        <textarea
            name="keterangan"
            class="form-control"
            rows="3"
        >{{ old('keterangan', $lokasi->keterangan ?? '') }}</textarea>

        @error('keterangan')
            <div class="text-danger small">{{ $message }}</div>
        @enderror

    </div>

    <button class="btn btn-primary">
        {{ $isEdit ? 'Perbarui Lokasi' : 'Simpan Lokasi' }}
    </button>

    <a href="{{ route('lokasis.index') }}" class="btn btn-secondary">
        Kembali
    </a>

</form>