@php
    $isEdit = isset($kondisiBarang);
@endphp

<form
    action="{{ $isEdit ? route('kondisi-barangs.update', $kondisiBarang) : route('kondisi-barangs.store') }}"
    method="POST"
    class="panel"
>
    @csrf

    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="panel__body">
        <div class="form-grid">

            <x-ui.field name="nama_kondisi" label="Nama Kondisi" :required="true" :span="true" hint="Contoh: Baik, Rusak Ringan, Rusak Berat.">
                <input
                    type="text"
                    id="nama_kondisi"
                    name="nama_kondisi"
                    class="form-control @error('nama_kondisi') is-invalid @enderror"
                    value="{{ old('nama_kondisi', $kondisiBarang->nama_kondisi ?? '') }}"
                    maxlength="50"
                    required
                >
            </x-ui.field>

            <x-ui.field name="keterangan" label="Keterangan" :span="true" hint="Opsional.">
                <textarea
                    id="keterangan"
                    name="keterangan"
                    class="form-control @error('keterangan') is-invalid @enderror"
                    rows="3"
                >{{ old('keterangan', $kondisiBarang->keterangan ?? '') }}</textarea>
            </x-ui.field>

        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">
            <x-ui.icon name="check" /> {{ $isEdit ? 'Perbarui kondisi' : 'Simpan kondisi' }}
        </button>
        <a href="{{ route('kondisi-barangs.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
