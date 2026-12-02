<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'E-Commerce Tas')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --bg-cream: #F6F2EA;
            --bg-surface: #FFFFFF;
            --ink-dark: #161616;
            --accent-gold: #B88B3A;
        }
        body {
            background-color: var(--bg-cream);
            color: var(--ink-dark);
        }
        .navbar-luxe {
            background-color: var(--bg-surface);
            border-bottom: 1px solid #E5DEC9;
        }
        .brand-mark {
            font-weight: 700;
            letter-spacing: 2px;
            color: var(--ink-dark);
            text-decoration: none;
        }
        .btn-gold {
            background-color: var(--ink-dark);
            color: #FFF;
            border: 1px solid var(--ink-dark);
        }
        .btn-gold:hover {
            background-color: var(--accent-gold);
            border-color: var(--accent-gold);
            color: #FFF;
        }
        .border-gold {
            border-color: var(--accent-gold) !important;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-luxe sticky-top py-3">
        <div class="container">
            <a class="brand-mark fs-5" href="{{ route('home') }}">E-COMMERCE TAS</a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarPelanggan" aria-controls="navbarPelanggan" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarPelanggan">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-lg-2">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'fw-semibold text-dark' : '' }}" href="{{ route('home') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('katalog.*') ? 'fw-semibold text-dark' : '' }}" href="{{ route('katalog.index') }}">Katalog</a>
                    </li>
                </ul>

                <form class="d-flex me-lg-3 my-2 my-lg-0" action="{{ route('katalog.index') }}" method="GET">
                    <input class="form-control form-control-sm" type="search" name="q" value="{{ request('q') }}" placeholder="Cari tas...">
                </form>

                <div class="d-flex flex-column flex-lg-row align-items-lg-center gap-2 mt-2 mt-lg-0">
                    <a href="{{ route('keranjang.index') }}" class="btn btn-outline-dark btn-sm">
                        Keranjang
                    </a>

                    @auth
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-gold btn-sm">Dashboard Admin</a>
                        @else
                            <a href="{{ route('pesanan.index') }}" class="btn btn-outline-dark btn-sm">Pesanan Saya</a>
                            <a href="{{ route('profil.index') }}" class="btn btn-outline-dark btn-sm">Profil</a>
                        @endif

                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-dark btn-sm w-100">Logout</button>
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