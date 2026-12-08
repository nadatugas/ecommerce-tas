<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'E-Commerce Tas')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --yellow: #F5EFC6;
            --red: #4D0E12;
            --blue: #A5BCD6;
            --soil: #4A2E27;
            --java: #231815;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #FAF9F6;
            color: var(--soil);
        }
        h1, h2, h3, h4, h5, h6, .brand-mark {
            font-family: 'Cormorant Garamond', serif;
            color: var(--red);
        }
        .navbar-toko {
            background-color: var(--java);
            border-bottom: 3px solid var(--red);
        }
        .brand-mark {
            font-weight: 700;
            letter-spacing: 2.5px;
            color: var(--yellow) !important;
            text-decoration: none;
        }
        .navbar-toko .nav-link {
            color: var(--yellow);
            font-weight: 500;
        }
        .navbar-toko .nav-link:hover,
        .navbar-toko .nav-link.active {
            color: var(--blue);
            font-weight: 600;
        }
        .navbar-toko .form-control {
            background-color: #FAF9F6;
            color: var(--java);
            border: 1px solid var(--soil);
        }
        .btn-gold,
        .btn-dark {
            background-color: var(--red);
            color: var(--yellow);
            border: 1px solid var(--red);
            font-weight: 600;
        }
        .btn-gold:hover,
        .btn-dark:hover {
            background-color: var(--java);
            border-color: var(--java);
            color: var(--yellow);
        }
        .btn-outline-dark {
            background-color: transparent;
            color: var(--java);
            border: 1px solid var(--java);
            font-weight: 600;
        }
        .btn-outline-dark:hover {
            background-color: var(--red);
            border-color: var(--red);
            color: var(--yellow);
        }
        .card {
            background-color: #FFFFFF;
            color: var(--soil);
            border: 1px solid #E6DFD5 !important;
        }
        .text-muted {
            color: var(--soil) !important;
            opacity: 0.78;
        }
        .border-gold {
            border-color: var(--red) !important;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-toko sticky-top py-3">
        <div class="container">
            <a class="brand-mark fs-4" href="{{ route('home') }}">E-COMMERCE TAS</a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarPelanggan" aria-controls="navbarPelanggan" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarPelanggan">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-lg-2">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('katalog.*') ? 'active' : '' }}" href="{{ route('katalog.index') }}">Katalog</a>
                    </li>
                </ul>

                <form class="d-flex me-lg-3 my-2 my-lg-0" action="{{ route('katalog.index') }}" method="GET">
                    <input class="form-control form-control-sm" type="search" name="q" value="{{ request('q') }}" placeholder="Cari tas...">
                </form>

                <div class="d-flex flex-column flex-lg-row align-items-lg-center gap-2 mt-2 mt-lg-0">
                    <a href="{{ route('keranjang.index') }}" class="btn btn-outline-dark btn-sm" style="color: var(--yellow); border-color: var(--yellow);">
                        Keranjang
                    </a>

                    @auth
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-gold btn-sm">Dashboard Admin</a>
                        @else
                            <a href="{{ route('pesanan.index') }}" class="btn btn-outline-dark btn-sm" style="color: var(--yellow); border-color: var(--yellow);">Pesanan Saya</a>
                            <a href="{{ route('profil.index') }}" class="btn btn-outline-dark btn-sm" style="color: var(--yellow); border-color: var(--yellow);">Profil</a>
                        @endif

                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-gold btn-sm w-100">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-gold btn-sm">Masuk / Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>