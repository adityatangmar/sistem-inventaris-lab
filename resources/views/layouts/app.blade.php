<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Inventaris Laboratorium')</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <style>
        body {
            background: #f5f7fb;
        }

        .navbar-brand {
            font-weight: 600;
        }

        .main-content {
            min-height: 85vh;
        }

        .card {
            border: none;
        }

        .table th {
            white-space: nowrap;
        }

        footer {
            text-align: center;
            padding: 20px;
            color: #64748b;
            font-size: 13px;
        }
    </style>

    @stack('styles')
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">

        <div class="container">

            <a class="navbar-brand" href="{{ route('dashboard') }}">
                Inventaris Laboratorium
            </a>

            @auth

                <button
                    class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#menuNavbar"
                >
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="menuNavbar">

                    <ul class="navbar-nav me-auto ms-lg-3">

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('dashboard') }}">
                                Dashboard
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('barangs.index') }}">
                                Barang
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('lokasis.index') }}">
                                Lokasi
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('kondisi-barangs.index') }}">
                                Kondisi
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('mutasis.index') }}">
                                Mutasi
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('peminjamans.index') }}">
                                Peminjaman
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('laporan.index') }}">
                                Laporan
                            </a>
                        </li>

                    </ul>

                    <div class="d-flex align-items-center gap-3">

                        <span class="text-white small">
                            {{ auth()->user()->name }}
                            ({{ ucfirst(auth()->user()->role) }})
                        </span>

                        <form action="{{ route('logout') }}" method="POST">
                            @csrf

                            <button class="btn btn-light btn-sm">
                                Logout
                            </button>
                        </form>

                    </div>

                </div>

            @endauth

        </div>

    </nav>


    <main class="container py-4 main-content">

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                ></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                ></button>
            </div>
        @endif

        @yield('content')

    </main>


    <footer>
        Sistem Informasi Inventaris Barang Laboratorium Komputer
    </footer>


    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    ></script>

    @stack('scripts')

</body>
</html>