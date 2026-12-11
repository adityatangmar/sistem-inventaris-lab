@extends('layouts.app')

@section('title', 'Masuk')

@section('content')

<div class="auth">

    <aside class="auth__aside" aria-hidden="true">
        <div class="auth__brand">
            <span class="brand-mark"><x-ui.icon name="cpu" :size="18" style="color:#fff" /></span>
            Inventaris Lab
        </div>

        <div>
            <p class="auth__statement">Setiap perangkat, tercatat dan terlacak.</p>
            <p class="auth__lede">
                Kelola aset laboratorium komputer: data barang, lokasi, mutasi,
                peminjaman, dan laporan dalam satu tempat.
            </p>
        </div>

        <div class="auth__chips">
            <span>Data barang</span>
            <span>Mutasi lokasi</span>
            <span>Peminjaman</span>
            <span>Laporan cetak</span>
        </div>
    </aside>

    <div class="auth__panel">
        <div class="auth__card">

            <div class="auth__mobile-brand">
                <span class="brand-mark"><x-ui.icon name="cpu" :size="18" style="color:#fff" /></span>
                Inventaris Lab
            </div>

            <h1>Masuk ke akun Anda</h1>
            <p class="lede">Sistem Informasi Inventaris Laboratorium Komputer</p>

            @if ($errors->any())
                <div class="alert alert-danger mb-4" role="alert">
                    <x-ui.icon name="alert" class="alert__icon" />
                    <div class="alert__body">{{ $errors->first() }}</div>
                </div>
            @endif

            <form action="{{ route('login.process') }}" method="POST">

                @csrf

                <div class="field">
                    <label class="form-label" for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email') }}"
                        placeholder="nama@instansi.ac.id"
                        autocomplete="username"
                        autofocus
                        required
                    >
                </div>

                <div class="field">
                    <label class="form-label" for="password">Password</label>
                    <div class="input-affix">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required
                        >
                        <button
                            type="button"
                            class="btn btn-ghost btn-icon affix-btn"
                            data-toggle-password="password"
                            aria-label="Tampilkan password"
                            aria-pressed="false"
                        >
                            <x-ui.icon name="eye" :size="16" />
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100" style="padding-block: 11px">
                    Masuk
                </button>

            </form>

        </div>
    </div>

</div>

@endsection
