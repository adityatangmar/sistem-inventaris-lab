<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Inventaris Laboratorium') · Inventaris Lab</title>

    <script>try{if(sessionStorage.getItem('inv-revealed')){document.documentElement.classList.add('no-reveal')}}catch(e){}</script>
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%233b4fd6'/%3E%3Crect x='9' y='9' width='14' height='14' rx='2' fill='none' stroke='white' stroke-width='2'/%3E%3C/svg%3E">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Geist:wght@400..700&family=Geist+Mono:wght@400..500&display=swap"
        rel="stylesheet"
    >
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
    <link
        href="{{ asset('css/inventaris.css') }}?v={{ @filemtime(public_path('css/inventaris.css')) }}"
        rel="stylesheet"
    >

    @stack('styles')
</head>

<body>

@auth
    @php
        $routeName = request()->route()?->getName() ?? '';
        $user = auth()->user();
        $initials = collect(preg_split('/\s+/', trim($user->name)))
            ->filter()->take(2)
            ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
            ->implode('');

        $nav = [
            'Ringkasan' => [
                ['Dashboard', 'dashboard', 'dashboard', 'dashboard'],
            ],
            'Inventaris' => [
                ['Data Barang', 'barangs.index', 'barangs.*', 'box'],
                ['Lokasi', 'lokasis.index', 'lokasis.*', 'pin'],
                ['Kondisi', 'kondisi-barangs.index', 'kondisi-barangs.*', 'shield'],
            ],
            'Transaksi' => [
                ['Mutasi', 'mutasis.index', 'mutasis.*', 'swap'],
                ['Peminjaman', 'peminjamans.index', 'peminjamans.*', 'clipboard'],
            ],
            'Analitik' => [
                ['Laporan', 'laporan.index', 'laporan.*', 'report'],
            ],
        ];

        // Induk breadcrumb per prefix route
        $parents = [
            'barangs' => ['Data Barang', 'barangs.index'],
            'lokasis' => ['Lokasi', 'lokasis.index'],
            'kondisi-barangs' => ['Kondisi', 'kondisi-barangs.index'],
            'mutasis' => ['Mutasi', 'mutasis.index'],
            'peminjamans' => ['Peminjaman', 'peminjamans.index'],
        ];
        $prefix = explode('.', $routeName)[0] ?? '';
        $isIndexPage = in_array($routeName, ['dashboard', 'laporan.index'], true)
            || str_ends_with($routeName, '.index');
    @endphp

    <a href="#main" class="skip-link">Lewati ke konten utama</a>

    <div class="app-shell">

        <aside class="sidebar" id="sidebar" aria-label="Navigasi utama">

            <a class="sidebar__brand" href="{{ route('dashboard') }}">
                <span class="brand-mark"><x-ui.icon name="cpu" :size="18" style="color:#fff" /></span>
                <span class="brand-text">
                    <strong>Inventaris Lab</strong>
                    <span>Laboratorium Komputer</span>
                </span>
            </a>

            <nav class="sidebar__nav">
                @foreach ($nav as $group => $items)
                    <div class="nav-group">
                        <div class="nav-group__label">{{ $group }}</div>
                        @foreach ($items as [$label, $to, $pattern, $icon])
                            <a
                                href="{{ route($to) }}"
                                class="nav-item {{ request()->routeIs($pattern) ? 'is-active' : '' }}"
                                @if (request()->routeIs($pattern)) aria-current="page" @endif
                            >
                                <x-ui.icon :name="$icon" />
                                <span>{{ $label }}</span>
                            </a>
                        @endforeach
                    </div>
                @endforeach
            </nav>

            <div class="sidebar__foot">
                <div class="user-chip">
                    <span class="avatar" aria-hidden="true">{{ $initials }}</span>
                    <div class="user-chip__meta">
                        <div class="user-chip__name">{{ $user->name }}</div>
                        <div class="user-chip__role">{{ ucfirst($user->role) }}</div>
                    </div>
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-logout">
                        <x-ui.icon name="logout" />
                        Keluar
                    </button>
                </form>
            </div>

        </aside>

        <div class="scrim" data-nav-close></div>

        <div class="app-main">

            <header class="topbar">
                <button
                    type="button"
                    class="topbar__toggle"
                    data-nav-toggle
                    aria-controls="sidebar"
                    aria-expanded="false"
                    aria-label="Buka menu navigasi"
                >
                    <x-ui.icon name="menu" :size="20" />
                </button>

                <nav class="crumbs" aria-label="Breadcrumb">
                    @if (! $isIndexPage && isset($parents[$prefix]))
                        <a href="{{ route($parents[$prefix][1]) }}">{{ $parents[$prefix][0] }}</a>
                        <x-ui.icon name="chevron-right" :size="14" />
                    @endif
                    <span class="is-current" aria-current="page">@yield('title', 'Inventaris Laboratorium')</span>
                </nav>

                <div class="topbar__spacer"></div>

                <div class="topbar__date">
                    {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y') }}
                </div>
            </header>

            <main id="main" class="content">

                @if (session('success') || session('error'))
                    <div class="flash-stack">
                        @if (session('success'))
                            <div class="alert-slot" data-alert-slot>
                                <div class="alert-slot__inner">
                                    <div class="alert alert-success alert-dismissible" role="status">
                                        <x-ui.icon name="check" class="alert__icon" />
                                        <div class="alert__body">{{ session('success') }}</div>
                                        <button type="button" class="btn-close" data-alert-dismiss aria-label="Tutup"></button>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="alert-slot" data-alert-slot>
                                <div class="alert-slot__inner">
                                    <div class="alert alert-danger alert-dismissible" role="alert">
                                        <x-ui.icon name="alert" class="alert__icon" />
                                        <div class="alert__body">{{ session('error') }}</div>
                                        <button type="button" class="btn-close" data-alert-dismiss aria-label="Tutup"></button>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                @endif

                @yield('content')

            </main>

            <footer class="app-footer">
                Sistem Informasi Inventaris Barang Laboratorium Komputer
            </footer>

        </div>
    </div>
@else
    @yield('content')
@endauth

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/inventaris.js') }}?v={{ @filemtime(public_path('js/inventaris.js')) }}"></script>

    @stack('scripts')

</body>
</html>
