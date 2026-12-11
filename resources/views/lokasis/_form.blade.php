@php
    $isEdit = isset($lokasi);
@endphp

<form
    action="{{ $isEdit ? route('lokasis.update', $lokasi) : route('lokasis.store') }}"
    method="POST"
    class="panel"
>
    @csrf

    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="panel__body">
        <div class="form-grid">

            <x-ui.field name="kode_lokasi" label="Kode Lokasi" :required="true" hint="Singkat dan unik, mis. LAB-01.">
                <input
                    type="text"
                    id="kode_lokasi"
                    name="kode_lokasi"
                    class="form-control mono @error('kode_lokasi') is-invalid @enderror"
                    value="{{ old('kode_lokasi', $lokasi->kode_lokasi ?? '') }}"
                    maxlength="30"
                    required
                >
            </x-ui.field>

            <x-ui.field name="nama_lokasi" label="Nama Lokasi" :required="true">
                <input
                    type="text"
                    id="nama_lokasi"
                    name="nama_lokasi"
                    class="form-control @error('nama_lokasi') is-invalid @enderror"
                    value="{{ old('nama_lokasi', $lokasi->nama_lokasi ?? '') }}"
                    maxlength="100"
                    required
                >
            </x-ui.field>

            <x-ui.field name="keterangan" label="Keterangan" :span="true" hint="Opsional.">
                <textarea
                    id="keterangan"
                    name="keterangan"
                    class="form-control @error('keterangan') is-invalid @enderror"
                    rows="3"
                >{{ old('keterangan', $lokasi->keterangan ?? '') }}</textarea>
            </x-ui.field>

        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">
            <x-ui.icon name="check" /> {{ $isEdit ? 'Perbarui lokasi' : 'Simpan lokasi' }}
        </button>
        <a href="{{ route('lokasis.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
