<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel — The Nice Park Rumpin')</title>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/theme.css') }}" rel="stylesheet">

    <style>
        :root {
            --park-forest: #0f3d2e;
            --park-forest-deep: #09261d;
            --park-emerald: #15803d;
            --park-emerald-bright: #16a34a;
            --park-mint-soft: #ecfdf5;
            --park-mint-border: #bbf7d0;
            --park-surface: #f4f7f5;
            --park-card-border: #e3ece6;
            --park-text: #13221c;
            --park-muted: #5c7066;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--park-surface);
            color: var(--park-text);
        }

        .admin-sidebar {
            width: 264px;
            min-height: 100vh;
            background: linear-gradient(180deg, var(--park-forest) 0%, var(--park-forest-deep) 100%);
            color: #fff;
            border-right: 1px solid rgba(255, 255, 255, 0.08);
        }

        @media (min-width: 992px) {
            .admin-sidebar.d-lg-flex {
                position: sticky;
                top: 0;
                height: 100vh;
                align-self: flex-start;
                overflow-y: auto;
            }
        }

        .sidebar-brand-box {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 14px;
        }

        .sidebar-section-label {
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.45);
            padding: 0.75rem 0.75rem 0.35rem;
        }

        .admin-sidebar .nav-link {
            color: rgba(255, 255, 255, 0.78);
            border-radius: 10px;
            padding: 0.65rem 0.85rem;
            font-weight: 500;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.65rem;
            transition: all 0.18s ease;
        }

        .admin-sidebar .nav-link i {
            font-size: 1.05rem;
            opacity: 0.85;
        }

        .admin-sidebar .nav-link:hover {
            color: #fff;
            background: rgba(255, 255, 255, 0.08);
            transform: translateX(2px);
        }

        .admin-sidebar .nav-link.active {
            color: #fff;
            font-weight: 600;
            background: linear-gradient(90deg, var(--park-emerald-bright) 0%, var(--park-emerald) 100%);
            box-shadow: 0 6px 16px rgba(21, 128, 61, 0.35);
        }

        .admin-sidebar .nav-link.active i {
            opacity: 1;
        }

        .admin-topbar {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--park-card-border);
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        .admin-avatar {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background-color: var(--park-mint-soft);
            color: var(--park-emerald);
            border: 1px solid var(--park-mint-border);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }

        .card-npr {
            background: #fff;
            border: 1px solid var(--park-card-border) !important;
            border-radius: 16px !important;
            box-shadow: 0 2px 10px rgba(15, 61, 46, 0.04);
            transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(15, 61, 46, 0.08);
            border-color: var(--park-mint-border) !important;
        }

        .bg-npr-soft {
            background-color: var(--park-mint-soft) !important;
            border: 1px solid var(--park-mint-border);
        }

        .text-npr {
            color: var(--park-emerald) !important;
        }

        .btn-npr {
            background-color: var(--park-emerald);
            border-color: var(--park-emerald);
            color: #fff;
            font-weight: 600;
            border-radius: 10px;
        }

        .btn-npr:hover,
        .btn-npr:focus {
            background-color: var(--park-forest);
            border-color: var(--park-forest);
            color: #fff;
        }

        .table thead th {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-weight: 700;
            color: var(--park-muted);
            background-color: #f8fbf9;
            border-bottom-color: var(--park-card-border);
        }

        .table tbody td {
            border-bottom-color: #eef3f0;
            padding-top: 0.85rem;
            padding-bottom: 0.85rem;
        }
    </style>
</head>
<body>
    <div class="d-flex">
        <!-- Desktop Sidebar -->
        <aside class="admin-sidebar d-none d-lg-flex flex-column p-3 flex-shrink-0">
            <a href="{{ route('admin.dashboard') }}" class="sidebar-brand-box text-decoration-none d-flex align-items-center gap-2 p-2 mb-3">
                <img src="{{ asset('images/logo-nice-park-rumpin.png') }}" alt="The Nice Park Rumpin" style="height: 40px; width: auto;">
                <div class="lh-sm">
                    <div class="text-white fw-bold small">Nice Park Rumpin</div>
                    <small class="text-white-50" style="font-size: 0.72rem;">Admin Ticketing</small>
                </div>
            </a>

            <div class="sidebar-section-label">Menu Utama</div>
            <ul class="nav nav-pills flex-column gap-1 mb-auto">
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-grid-1x2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.tickets.index') }}" class="nav-link {{ request()->routeIs('admin.tickets.*') ? 'active' : '' }}">
                        <i class="bi bi-ticket-perforated"></i> Kelola Tiket
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.school-packages.index') }}" class="nav-link {{ request()->routeIs('admin.school-packages.*') ? 'active' : '' }}">
                        <i class="bi bi-mortarboard"></i> Paket Sekolah
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.school-bookings.index') }}" class="nav-link {{ request()->routeIs('admin.school-bookings.*') ? 'active' : '' }}">
                        <i class="bi bi-building-check"></i> Pengajuan Sekolah
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.bookings.index') }}" class="nav-link {{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}">
                        <i class="bi bi-receipt-cutoff"></i> Semua Pesanan
                    </a>
                </li>
            </ul>

            <hr class="border-light opacity-25 my-3">
            <div class="d-flex flex-column gap-2">
                <a href="{{ route('home') }}" class="btn btn-outline-light btn-sm text-start rounded-3 py-2 px-3">
                    <i class="bi bi-globe me-2"></i>Lihat Website Publik
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm w-100 text-start rounded-3 py-2 px-3">
                        <i class="bi bi-box-arrow-right me-2"></i>Keluar
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Area -->
        <div class="flex-grow-1 d-flex flex-column min-vh-100">
            <header class="admin-topbar px-3 px-lg-4 py-3 d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-outline-secondary btn-sm d-lg-none rounded-3" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminMobileSidebar">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <div>
                        <h1 class="h5 mb-0 fw-bold">@yield('page-title', 'Dashboard Admin')</h1>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="admin-avatar">
                        <i class="bi bi-tree-fill"></i>
                    </span>
                    <div class="lh-sm d-none d-sm-block">
                        <div class="fw-semibold small text-dark">{{ auth()->user()->name }}</div>
                        <small class="text-muted" style="font-size: 0.72rem;">Administrator</small>
                    </div>
                </div>
            </header>

            <main class="p-3 p-lg-4 flex-grow-1">
                @include('partials.flash')
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Mobile Offcanvas Sidebar -->
    <div class="offcanvas offcanvas-start admin-sidebar text-white" tabindex="-1" id="adminMobileSidebar">
        <div class="offcanvas-header border-bottom border-light border-opacity-10">
            <div class="d-flex align-items-center gap-2">
                <img src="{{ asset('images/logo-nice-park-rumpin.png') }}" alt="The Nice Park Rumpin" style="height: 34px; width: auto; filter: brightness(0) invert(1);">
                <span class="text-white-50 small fw-semibold">Admin</span>
            </div>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column">
            <ul class="nav nav-pills flex-column gap-1 mb-auto">
                <li><a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="bi bi-grid-1x2"></i> Dashboard</a></li>
                <li><a href="{{ route('admin.tickets.index') }}" class="nav-link {{ request()->routeIs('admin.tickets.*') ? 'active' : '' }}"><i class="bi bi-ticket-perforated"></i> Kelola Tiket</a></li>
                <li><a href="{{ route('admin.school-packages.index') }}" class="nav-link {{ request()->routeIs('admin.school-packages.*') ? 'active' : '' }}"><i class="bi bi-mortarboard"></i> Paket Sekolah</a></li>
                <li><a href="{{ route('admin.school-bookings.index') }}" class="nav-link {{ request()->routeIs('admin.school-bookings.*') ? 'active' : '' }}"><i class="bi bi-building-check"></i> Pengajuan Sekolah</a></li>
                <li><a href="{{ route('admin.bookings.index') }}" class="nav-link {{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}"><i class="bi bi-receipt-cutoff"></i> Semua Pesanan</a></li>
            </ul>
            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                @csrf
                <button type="submit" class="btn btn-danger btn-sm w-100 rounded-3 py-2"><i class="bi bi-box-arrow-right me-2"></i>Keluar</button>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>