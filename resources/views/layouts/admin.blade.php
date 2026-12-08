<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - E-Commerce Tas')</title>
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
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Cormorant Garamond', serif;
            color: var(--red);
        }
        .topbar-admin {
            background-color: var(--red);
            border-bottom: 2px solid var(--java);
        }
        .sidebar-desktop,
        .offcanvas-admin {
            width: 240px;
            min-height: 100vh;
            background-color: var(--java);
            color: var(--yellow);
        }
        .sidebar-link {
            color: var(--yellow);
            text-decoration: none;
            padding: 10px 14px;
            border-radius: 6px;
            display: block;
            font-weight: 500;
        }
        .sidebar-link:hover {
            background-color: var(--soil);
            color: #FFFFFF;
        }
        .sidebar-link.active {
            background-color: var(--red);
            color: var(--yellow);
            font-weight: 600;
            border-left: 3px solid var(--blue);
        }
        .card {
            background-color: #FFFFFF;
            color: var(--soil);
            border: 1px solid #E6DFD5 !important;
        }
        .text-muted,
        .text-secondary {
            color: var(--blue) !important;
        }
    </style>
</head>
<body>
    <!-- Topbar Mobile dengan Hamburger Menu -->
    <nav class="navbar navbar-dark topbar-admin d-lg-none sticky-top">
        <div class="container-fluid">
            <span class="navbar-brand fw-semibold" style="font-family: 'Cormorant Garamond', serif; letter-spacing: 1.5px; color: var(--yellow);">ADMIN TOKO TAS</span>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMobile" aria-controls="sidebarMobile">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>
    </nav>

    <!-- Offcanvas Menu untuk HP -->
    <div class="offcanvas offcanvas-start offcanvas-admin d-lg-none" tabindex="-1" id="sidebarMobile">
        <div class="offcanvas-header border-bottom" style="border-color: var(--soil) !important;">
            <h5 class="offcanvas-title" style="color: var(--yellow);">MENU ADMIN</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column gap-1">
            @include('layouts.partials.admin-nav')
        </div>
    </div>

    <div class="d-flex">
        <!-- Sidebar untuk Desktop -->
        <aside class="sidebar-desktop d-none d-lg-flex flex-column p-3">
            <div class="pb-3 mb-3 border-bottom" style="border-color: var(--soil) !important;">
                <div class="fw-bold fs-5" style="font-family: 'Cormorant Garamond', serif; letter-spacing: 1.5px; color: var(--yellow);">ADMIN PANEL</div>
                <small>{{ auth()->user()->nama_lengkap ?? 'Admin' }}</small>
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