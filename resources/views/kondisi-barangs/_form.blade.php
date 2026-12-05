@php
    $isEdit = isset($kondisiBarang);
@endphp

<form
    action="{{ $isEdit ? route('kondisi-barangs.update', $kondisiBarang) : route('kondisi-barangs.store') }}"
    method="POST"
>

    @csrf

    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="mb-3">

        <label class="form-label">Nama Kondisi</label>

        <input
            type="text"
            name="nama_kondisi"
            class="form-control"
            value="{{ old('nama_kondisi', $kondisiBarang->nama_kondisi ?? '') }}"
            required
        >

        @error('nama_kondisi')
            <div class="text-danger small">{{ $message }}</div>
        @enderror

    </div>

    <div class="mb-3">

        <label class="form-label">Keterangan</label>

        <textarea
            name="keterangan"
            class="form-control"
            rows="3"
        >{{ old('keterangan', $kondisiBarang->keterangan ?? '') }}</textarea>

        @error('keterangan')
            <div class="text-danger small">{{ $message }}</div>
        @enderror

    </div>

    <button class="btn btn-primary">
        {{ $isEdit ? 'Perbarui Kondisi' : 'Simpan Kondisi' }}
    </button>

    <a href="{{ route('kondisi-barangs.index') }}" class="btn btn-secondary">
        Kembali
    </a>

</form>