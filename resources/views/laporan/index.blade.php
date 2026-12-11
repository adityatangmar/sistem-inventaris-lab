@extends('layouts.app')

@section('title', 'Laporan Inventaris')

@section('content')

@php
    $maksLokasi = max(1, (int) $rekapLokasi->max('barangs_count'));
    $maksKondisi = max(1, (int) $rekapKondisi->max('barangs_count'));
@endphp

<x-ui.page-head title="Laporan Inventaris" desc="Rekapitulasi inventaris barang laboratorium komputer.">
    <x-slot:actions>
        <button type="button" onclick="window.print()" class="btn btn-primary no-print">
            <x-ui.icon name="printer" /> Cetak laporan
        </button>
    </x-slot:actions>
</x-ui.page-head>


{{-- Identitas laporan (tampil di layar dan cetak) --}}
<div class="panel">
    <div class="panel__body d-flex justify-content-between align-items-start gap-3 flex-wrap">
        <div>
            <h2 class="panel__title">Sistem Informasi Inventaris Barang Laboratorium Komputer</h2>
            <p class="panel__sub">Dokumen rekapitulasi seluruh barang, lokasi, kondisi, dan peminjaman aktif.</p>
        </div>
        <div class="text-md-end">
            <div class="cell-secondary" style="margin:0">Tanggal laporan</div>
            <div class="cell-primary">{{ $tanggalLaporan->format('d/m/Y H:i') }}</div>
        </div>
    </div>
</div>


{{-- Ringkasan --}}
<div class="kpi-grid" style="margin-top: 20px">
    <div class="kpi">
        <div class="kpi__label"><span class="kpi__icon"><x-ui.icon name="box" :size="16" /></span> Total Barang</div>
        <div class="kpi__value">{{ $totalBarang }}</div>
    </div>

    <div class="kpi">
        <div class="kpi__label"><span class="kpi__icon"><x-ui.icon name="pin" :size="16" /></span> Total Lokasi</div>
        <div class="kpi__value">{{ $totalLokasi }}</div>
    </div>

    <div class="kpi">
        <div class="kpi__label"><span class="kpi__icon"><x-ui.icon name="shield" :size="16" /></span> Jenis Kondisi</div>
        <div class="kpi__value">{{ $totalKondisi }}</div>
    </div>

    <div class="kpi">
        <div class="kpi__label"><span class="kpi__icon is-warn"><x-ui.icon name="clipboard" :size="16" /></span> Sedang Dipinjam</div>
        <div class="kpi__value">{{ $barangDipinjam }}</div>
    </div>
</div>


{{-- Rekapitulasi lokasi + kondisi --}}
<div class="row g-3" style="--bs-gutter-x: 20px; --bs-gutter-y: 20px">

    <div class="col-lg-6">
        <section class="panel h-100" style="margin-top:0">
            <div class="panel__head">
                <h2 class="panel__title">Barang per lokasi</h2>
            </div>

            <div class="table-wrap">
                <table class="table table-compact">
                    <thead>
                        <tr>
                            <th class="col-no">No</th>
                            <th>Nama Lokasi</th>
                            <th style="width: 32%">Proporsi</th>
                            <th class="text-end">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rekapLokasi as $lokasi)
                            <tr>
                                <td class="col-no">{{ $loop->iteration }}</td>
                                <td class="cell-primary">{{ $lokasi->nama_lokasi }}</td>
                                <td>
                                    <span class="hbar__track" style="display:block">
                                        <span class="hbar__fill" style="--w: {{ round($lokasi->barangs_count / $maksLokasi * 100) }}%"></span>
                                    </span>
                                </td>
                                <td class="text-end cell-primary">{{ $lokasi->barangs_count }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4"><x-ui.empty icon="pin" title="Belum ada data lokasi" /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <div class="col-lg-6">
        <section class="panel h-100" style="margin-top:0">
            <div class="panel__head">
                <h2 class="panel__title">Barang per kondisi</h2>
            </div>

            <div class="table-wrap">
                <table class="table table-compact">
                    <thead>
                        <tr>
                            <th class="col-no">No</th>
                            <th>Kondisi</th>
                            <th style="width: 32%">Proporsi</th>
                            <th class="text-end">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rekapKondisi as $kondisi)
                            <tr>
                                <td class="col-no">{{ $loop->iteration }}</td>
                                <td><x-ui.kondisi :nama="$kondisi->nama_kondisi" /></td>
                                <td>
                                    <span class="hbar__track" style="display:block">
                                        <span class="hbar__fill" style="--w: {{ round($kondisi->barangs_count / $maksKondisi * 100) }}%"></span>
                                    </span>
                                </td>
                                <td class="text-end cell-primary">{{ $kondisi->barangs_count }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4"><x-ui.empty icon="shield" title="Belum ada data kondisi" /></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

</div>


{{-- Daftar inventaris --}}
<section class="panel">
    <div class="panel__head">
        <div>
            <h2 class="panel__title">Daftar inventaris barang</h2>
            <p class="panel__sub">{{ $barangs->count() }} barang terdaftar</p>
        </div>
    </div>

    <div class="table-wrap">
        <table class="table table-hover table-stack">
            <thead>
                <tr>
                    <th class="col-no">No</th>
                    <th>Kode</th>
                    <th>Nama Barang</th>
                    <th>Lokasi</th>
                    <th>Kondisi</th>
                    <th>Perolehan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($barangs as $barang)
                    <tr>
                        <td class="col-no">{{ $loop->iteration }}</td>
                        <td data-label="Kode"><span class="code-tag">{{ $barang->kode_barang }}</span></td>
                        <td data-label="Nama Barang" class="cell-primary">{{ $barang->nama_barang }}</td>
                        <td data-label="Lokasi">{{ $barang->lokasi->nama_lokasi }}</td>
                        <td data-label="Kondisi"><x-ui.kondisi :nama="$barang->kondisiBarang->nama_kondisi" /></td>
                        <td data-label="Perolehan">
                            {{ $barang->tanggal_perolehan
                                ? \Carbon\Carbon::parse($barang->tanggal_perolehan)->format('d/m/Y')
                                : '-' }}
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6"><x-ui.empty icon="box" title="Belum ada data inventaris" /></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>


{{-- Peminjaman aktif --}}
<section class="panel">
    <div class="panel__head">
        <div>
            <h2 class="panel__title">Barang yang sedang dipinjam</h2>
            <p class="panel__sub">Diurutkan dari jatuh tempo terdekat</p>
        </div>
    </div>

    <div class="table-wrap">
        <table class="table table-hover table-stack">
            <thead>
                <tr>
                    <th class="col-no">No</th>
                    <th>Barang</th>
                    <th>Peminjam</th>
                    <th>Tanggal Pinjam</th>
                    <th>Rencana Kembali</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($peminjamanAktif as $peminjaman)
                    @php
                        $rencana = \Carbon\Carbon::parse($peminjaman->tanggal_rencana_kembali)->startOfDay();
                        $telat = $rencana->lt(today());
                        $hariTelat = (int) $rencana->diffInDays(today(), true);
                    @endphp
                    <tr>
                        <td class="col-no">{{ $loop->iteration }}</td>
                        <td data-label="Barang" class="cell-primary">{{ $peminjaman->barang->nama_barang }}</td>
                        <td data-label="Peminjam">{{ $peminjaman->nama_peminjam }}</td>
                        <td data-label="Tanggal Pinjam">
                            {{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d/m/Y') }}
                        </td>
                        <td data-label="Rencana Kembali">{{ $rencana->format('d/m/Y') }}</td>
                        <td data-label="Status">
                            @if ($telat)
                                <span class="badge-status is-bad">Terlambat {{ $hariTelat }} hari</span>
                            @else
                                <span class="badge-status is-warn">Dipinjam</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <x-ui.empty icon="check" title="Tidak ada barang yang sedang dipinjam" text="Semua barang berada di laboratorium." />
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

@endsection
