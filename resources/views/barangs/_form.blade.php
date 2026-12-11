@php
    $isEdit = isset($barang);

    $selectedLokasi = old('lokasi_id', $barang->lokasi_id ?? '');
    $selectedKondisi = old('kondisi_barang_id', $barang->kondisi_barang_id ?? '');
@endphp

<form
    action="{{ $isEdit ? route('barangs.update', $barang) : route('barangs.store') }}"
    method="POST"
    class="panel"
>
    @csrf

    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="panel__body">
        <div class="form-grid">

            <x-ui.field name="kode_barang" label="Kode Barang" :required="true" hint="Maksimal 30 karakter dan harus unik.">
                <input
                    type="text"
                    id="kode_barang"
                    name="kode_barang"
                    class="form-control mono @error('kode_barang') is-invalid @enderror"
                    value="{{ old('kode_barang', $barang->kode_barang ?? '') }}"
                    maxlength="30"
                    placeholder="mis. PC-LAB1-001"
                    required
                >
            </x-ui.field>

            <x-ui.field name="nama_barang" label="Nama Barang" :required="true">
                <input
                    type="text"
                    id="nama_barang"
                    name="nama_barang"
                    class="form-control @error('nama_barang') is-invalid @enderror"
                    value="{{ old('nama_barang', $barang->nama_barang ?? '') }}"
                    maxlength="150"
                    placeholder="mis. Komputer Desktop Dell OptiPlex"
                    required
                >
            </x-ui.field>

            <x-ui.field name="spesifikasi" label="Spesifikasi" :span="true" hint="Opsional. Prosesor, RAM, penyimpanan, atau detail lain.">
                <textarea
                    id="spesifikasi"
                    name="spesifikasi"
                    class="form-control @error('spesifikasi') is-invalid @enderror"
                    rows="3"
                >{{ old('spesifikasi', $barang->spesifikasi ?? '') }}</textarea>
            </x-ui.field>

            @if ($isEdit)
                <x-ui.field name="lokasi_id" label="Lokasi Saat Ini" hint="Perpindahan lokasi dicatat melalui menu Mutasi Barang.">
                    <input
                        type="text"
                        id="lokasi_id"
                        class="form-control"
                        value="{{ $barang->lokasi->nama_lokasi }}"
                        readonly
                    >
                </x-ui.field>
            @else
                <x-ui.field name="lokasi_id" label="Lokasi Barang" :required="true">
                    <select
                        id="lokasi_id"
                        name="lokasi_id"
                        class="form-select @error('lokasi_id') is-invalid @enderror"
                        required
                    >
                        <option value="">Pilih lokasi</option>
                        @foreach ($lokasis as $lokasi)
                            <option
                                value="{{ $lokasi->id }}"
                                @selected((string) $selectedLokasi === (string) $lokasi->id)
                            >
                                {{ $lokasi->nama_lokasi }}
                            </option>
                        @endforeach
                    </select>
                </x-ui.field>
            @endif

            <x-ui.field name="kondisi_barang_id" label="Kondisi Barang" :required="true">
                <select
                    id="kondisi_barang_id"
                    name="kondisi_barang_id"
                    class="form-select @error('kondisi_barang_id') is-invalid @enderror"
                    required
                >
                    <option value="">Pilih kondisi</option>
                    @foreach ($kondisiBarangs as $kondisi)
                        <option
                            value="{{ $kondisi->id }}"
                            @selected((string) $selectedKondisi === (string) $kondisi->id)
                        >
                            {{ $kondisi->nama_kondisi }}
                        </option>
                    @endforeach
                </select>
            </x-ui.field>

            <x-ui.field name="tanggal_perolehan" label="Tanggal Perolehan" hint="Opsional.">
                <input
                    type="date"
                    id="tanggal_perolehan"
                    name="tanggal_perolehan"
                    class="form-control @error('tanggal_perolehan') is-invalid @enderror"
                    value="{{ old(
                        'tanggal_perolehan',
                        isset($barang) && $barang->tanggal_perolehan
                            ? \Carbon\Carbon::parse($barang->tanggal_perolehan)->format('Y-m-d')
                            : ''
                    ) }}"
                >
            </x-ui.field>

        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">
            <x-ui.icon name="check" /> {{ $isEdit ? 'Perbarui barang' : 'Simpan barang' }}
        </button>
        <a href="{{ route('barangs.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
