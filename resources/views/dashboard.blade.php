@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

@php
    $pecahNama = preg_split('/\s+/', trim(auth()->user()->name));
    $namaDepan = $pecahNama[0] ?? auth()->user()->name;
@endphp

<x-ui.page-head
    :title="'Selamat datang, ' . $namaDepan"
    desc="Ringkasan kondisi inventaris laboratorium komputer hari ini."
>
    <x-slot:actions>
        <a href="{{ route('laporan.index') }}" class="btn btn-secondary">
            <x-ui.icon name="report" /> Lihat laporan
        </a>
        <a href="{{ route('barangs.create') }}" class="btn btn-primary">
            <x-ui.icon name="plus" /> Tambah barang
        </a>
    </x-slot:actions>
</x-ui.page-head>


{{-- ===== Indikator utama ===== --}}
<div class="kpi-grid">

    <a href="{{ route('barangs.index') }}" class="kpi reveal">
        <div class="kpi__label">
            <span class="kpi__icon"><x-ui.icon name="box" :size="16" /></span>
            Total barang
        </div>
        <div class="kpi__value">{{ number_format($totalBarang, 0, ',', '.') }}</div>
        <div class="kpi__hint">Tersebar di {{ $totalLokasi }} lokasi</div>
    </a>

    <a href="{{ route('peminjamans.index') }}" class="kpi reveal">
        <div class="kpi__label">
            <span class="kpi__icon is-warn"><x-ui.icon name="clipboard" :size="16" /></span>
            Sedang dipinjam
        </div>
        <div class="kpi__value">{{ number_format($dipinjam, 0, ',', '.') }}</div>
        <div class="kpi__hint">
            {{ $totalBarang > 0 ? round($dipinjam / $totalBarang * 100) : 0 }}% dari seluruh barang
        </div>
    </a>

    <a href="{{ route('peminjamans.index') }}" class="kpi reveal">
        <div class="kpi__label">
            <span class="kpi__icon {{ $terlambat > 0 ? 'is-bad' : 'is-ok' }}"><x-ui.icon name="clock" :size="16" /></span>
            Lewat jatuh tempo
        </div>
        <div class="kpi__value">{{ number_format($terlambat, 0, ',', '.') }}</div>
        <div class="kpi__hint">
            {{ $terlambat > 0 ? 'Perlu ditindaklanjuti' : 'Semua peminjaman tepat waktu' }}
        </div>
    </a>

    <a href="{{ route('kondisi-barangs.index') }}" class="kpi reveal">
        <div class="kpi__label">
            <span class="kpi__icon {{ $rusak > 0 ? 'is-bad' : 'is-ok' }}"><x-ui.icon name="shield" :size="16" /></span>
            Barang rusak
        </div>
        <div class="kpi__value">{{ number_format($rusak, 0, ',', '.') }}</div>
        <div class="kpi__hint">
            {{ $totalBarang > 0 ? round($rusak / $totalBarang * 100) : 0 }}% dari seluruh barang
        </div>
    </a>

</div>


<div class="dash-grid">

    {{-- ===== Kolom kiri ===== --}}
    <div class="dash-col">

        <section class="panel reveal" aria-labelledby="h-aktif">
            <div class="panel__head">
                <div>
                    <h2 class="panel__title" id="h-aktif">Peminjaman aktif</h2>
                    <p class="panel__sub">Diurutkan dari jatuh tempo terdekat</p>
                </div>
                <a href="{{ route('peminjamans.index') }}" class="btn btn-ghost btn-sm">
                    Lihat semua <x-ui.icon name="arrow-right" :size="14" />
                </a>
            </div>

            @if ($peminjamanAktif->isEmpty())
                <x-ui.empty
                    icon="check"
                    title="Tidak ada barang yang sedang dipinjam"
                    text="Semua barang berada di laboratorium. Peminjaman baru akan muncul di sini."
                />
            @else
                <div class="table-wrap">
                    <table class="table table-stack">
                        <thead>
                            <tr>
                                <th>Barang</th>
                                <th>Peminjam</th>
                                <th>Jatuh tempo</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($peminjamanAktif as $p)
                                @php
                                    $jatuhTempo = \Carbon\Carbon::parse($p->tanggal_rencana_kembali)->startOfDay();
                                    $telat = $jatuhTempo->lt(today());
                                    $selisih = (int) $jatuhTempo->diffInDays(today(), true);
                                @endphp
                                <tr>
                                    <td data-label="Barang">
                                        <div class="cell-primary">{{ $p->barang->nama_barang }}</div>
                                        <div class="cell-secondary mono">{{ $p->barang->kode_barang }}</div>
                                    </td>
                                    <td data-label="Peminjam">{{ $p->nama_peminjam }}</td>
                                    <td data-label="Jatuh tempo">{{ $jatuhTempo->format('d/m/Y') }}</td>
                                    <td data-label="Status">
                                        @if ($telat)
                                            <span class="badge-status is-bad">Terlambat {{ $selisih }} hari</span>
                                        @elseif ($jatuhTempo->isToday())
                                            <span class="badge-status is-warn">Jatuh tempo hari ini</span>
                                        @else
                                            <span class="badge-status is-info">{{ $selisih }} hari lagi</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        <section class="panel reveal" aria-labelledby="h-aktivitas">
            <div class="panel__head">
                <div>
                    <h2 class="panel__title" id="h-aktivitas">Aktivitas terbaru</h2>
                    <p class="panel__sub">Mutasi dan peminjaman yang baru dicatat</p>
                </div>
            </div>

            @if ($aktivitas->isEmpty())
                <x-ui.empty
                    icon="swap"
                    title="Belum ada aktivitas"
                    text="Mutasi dan peminjaman yang dicatat akan tampil sebagai riwayat di sini."
                >
                    <a href="{{ route('mutasis.create') }}" class="btn btn-secondary btn-sm">Catat mutasi pertama</a>
                </x-ui.empty>
            @else
                <ul class="feed">
                    @foreach ($aktivitas as $a)
                        <li>
                            <span class="feed__icon {{ $a['jenis'] === 'mutasi' ? 'is-move' : 'is-loan' }}">
                                <x-ui.icon :name="$a['jenis'] === 'mutasi' ? 'swap' : 'clipboard'" :size="16" />
                            </span>
                            <div class="feed__body">
                                <strong>{{ $a['judul'] }}</strong>
                                <div class="feed__meta">
                                    {{ $a['meta'] }}@if ($a['oleh']) · oleh {{ $a['oleh'] }}@endif
                                </div>
                            </div>
                            <span class="feed__time">
                                {{ $a['waktu'] ? $a['waktu']->locale('id')->diffForHumans() : '' }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

    </div>


    {{-- ===== Kolom kanan ===== --}}
    <div class="dash-col">

        <section class="panel reveal" aria-labelledby="h-kondisi">
            <div class="panel__head">
                <div>
                    <h2 class="panel__title" id="h-kondisi">Kondisi barang</h2>
                    <p class="panel__sub">Proporsi dari {{ $totalBarang }} barang</p>
                </div>
            </div>
            <div class="panel__body">
                @if ($kondisiStats->isEmpty() || $totalBarang === 0)
                    <p class="text-secondary mb-0" style="font-size: var(--fs-sm)">
                        Belum ada data barang untuk dianalisis.
                    </p>
                @else
                    <div class="segbar" role="img" aria-label="Distribusi kondisi barang">
                        @foreach ($kondisiStats as $k)
                            @if ($k['jumlah'] > 0)
                                <span style="flex-grow: {{ $k['jumlah'] }}; background: {{ $k['warna'] }}"></span>
                            @endif
                        @endforeach
                    </div>

                    <ul class="legend">
                        @foreach ($kondisiStats as $k)
                            <li>
                                <span class="dot" style="background: {{ $k['warna'] }}"></span>
                                <span class="legend__name">{{ $k['nama'] }}</span>
                                <span class="legend__val">{{ $k['jumlah'] }}</span>
                                <span class="legend__pct">{{ $k['persen'] }}%</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </section>

        <section class="panel reveal" aria-labelledby="h-lokasi">
            <div class="panel__head">
                <div>
                    <h2 class="panel__title" id="h-lokasi">Sebaran per lokasi</h2>
                    <p class="panel__sub">Jumlah barang di setiap lokasi</p>
                </div>
                <a href="{{ route('lokasis.index') }}" class="btn btn-ghost btn-sm">Kelola</a>
            </div>
            <div class="panel__body">
                @if ($lokasiStats->isEmpty())
                    <p class="text-secondary mb-0" style="font-size: var(--fs-sm)">Belum ada lokasi.</p>
                @else
                    <div class="hbar">
                        @foreach ($lokasiStats as $l)
                            <div class="hbar__row">
                                <span class="hbar__name" title="{{ $l->nama_lokasi }}">{{ $l->nama_lokasi }}</span>
                                <span class="hbar__track">
                                    <span class="hbar__fill" style="--w: {{ round($l->barangs_count / $lokasiMax * 100) }}%"></span>
                                </span>
                                <span class="hbar__val">{{ $l->barangs_count }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        <section class="panel reveal" aria-labelledby="h-quick">
            <div class="panel__head">
                <h2 class="panel__title" id="h-quick">Pintasan</h2>
            </div>
            <div class="quick">
                <a href="{{ route('barangs.create') }}"><x-ui.icon name="box" /> Tambah barang</a>
                <a href="{{ route('mutasis.create') }}"><x-ui.icon name="swap" /> Catat mutasi</a>
                <a href="{{ route('peminjamans.create') }}"><x-ui.icon name="clipboard" /> Catat peminjaman</a>
                <a href="{{ route('laporan.index') }}"><x-ui.icon name="report" /> Buka laporan</a>
            </div>
        </section>

    </div>

</div>

@endsection
