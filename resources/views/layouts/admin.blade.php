<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - E-Commerce Tas')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --bg-cream: #F6F2EA;
            --sidebar-dark: #161616;
            --accent-gold: #B88B3A;
        }
        body {
            background-color: var(--bg-cream);
        }
        .sidebar-desktop {
            width: 240px;
            min-height: 100vh;
            background-color: var(--sidebar-dark);
            color: #FFF;
        }
        .sidebar-link {
            color: #D6D3CD;
            text-decoration: none;
            padding: 10px 14px;
            border-radius: 6px;
            display: block;
        }
        .sidebar-link:hover, .sidebar-link.active {
            background-color: var(--accent-gold);
            color: #FFF;
        }
    </style>
</head>
<body>
    <!-- Topbar Mobile dengan Hamburger Menu -->
    <nav class="navbar navbar-dark bg-dark d-lg-none sticky-top">
        <div class="container-fluid">
            <span class="navbar-brand fw-semibold">ADMIN TOKO TAS</span>
            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMobile" aria-controls="sidebarMobile">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>
    </nav>

    <!-- Offcanvas Menu untuk HP -->
    <div class="offcanvas offcanvas-start bg-dark text-white d-lg-none" tabindex="-1" id="sidebarMobile">
        <div class="offcanvas-header border-bottom border-secondary">
            <h5 class="offcanvas-title">MENU ADMIN</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column gap-1">
            @include('layouts.partials.admin-nav')
        </div>
    </div>

    <div class="d-flex">
        <!-- Sidebar untuk Desktop -->
        <aside class="sidebar-desktop d-none d-lg-flex flex-column p-3">
            <div class="pb-3 mb-3 border-bottom border-secondary">
                <div class="fw-bold fs-6" style="letter-spacing: 1.5px;">ADMIN PANEL</div>
                <small class="text-secondary">{{ auth()->user()->nama_lengkap ?? 'Admin' }}</small>
            </div>
            <div class="d-flex flex-column gap-1 flex-grow-1">
                @include('layouts.partials.admin-nav')
            </div>
        </aside>

        <!-- Konten Utama -->
        <main class="flex-grow-1 p-3 p-lg-4">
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
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>