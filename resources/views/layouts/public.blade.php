<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'The Nice Park Rumpin — Wisata Alam & Edukasi Keluarga')</title>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/theme.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg navbar-npr sticky-top no-print">
        <div class="container py-1">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
                <img src="{{ asset('images/logo-nice-park-rumpin.png') }}" alt="The Nice Park Rumpin" style="height: 48px; width: auto;">
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                {{-- Center nav links --}}
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'fw-semibold text-npr' : '' }}" href="{{ route('home') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('tickets.*') ? 'fw-semibold text-npr' : '' }}" href="{{ route('tickets.index') }}">Tiket Wisata</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('school-packages.*') ? 'fw-semibold text-npr' : '' }}" href="{{ route('school-packages.index') }}">Paket Sekolah</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('contact') ? 'fw-semibold text-npr' : '' }}" href="{{ route('contact') }}">Kontak</a>
                    </li>
                </ul>

                {{-- Right side: auth buttons / profile dropdown --}}
                <div class="d-flex align-items-center gap-2">
                    @auth
                        <div class="dropdown">
                            <button class="btn btn-light btn-sm border dropdown-toggle d-flex align-items-center gap-1" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-person-circle fs-5 text-npr"></i>
                                <span class="d-none d-sm-inline">{{ Str::limit(auth()->user()->name, 18) }}</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0" style="min-width: 200px;">
                                @if (auth()->user()->isAdmin())
                                    <li>
                                        <a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                                            <i class="bi bi-speedometer2 me-2 text-npr"></i>Dashboard Admin
                                        </a>
                                    </li>
                                @else
                                    <li>
                                        <a class="dropdown-item" href="{{ route('dashboard') }}">
                                            <i class="bi bi-grid me-2 text-npr"></i>Dashboard
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('bookings.index') }}">
                                            <i class="bi bi-ticket-perforated me-2 text-npr"></i>Pesanan Saya
                                        </a>
                                    </li>
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="bi bi-box-arrow-right me-2"></i>Keluar
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-npr btn-sm px-3">Masuk</a>
                        <a href="{{ route('register') }}" class="btn btn-npr btn-sm px-3">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1">
        @yield('content')
    </main>

    <footer class="bg-white border-top mt-5 py-4 no-print">
        <div class="container">
            <div class="row gy-3 align-items-center">
                <div class="col-md-6">
                    <div class="mb-1">
                        <img src="{{ asset('images/logo-nice-park-rumpin.png') }}" alt="The Nice Park Rumpin" style="height: 44px; width: auto;">
                    </div>
                    <p class="text-muted small mb-0">
                        Destinasi wisata alam keluarga &amp; edukasi sekolah di kawasan Rumpin, Kabupaten Bogor, Jawa Barat.
                    </p>
                </div>
                <div class="col-md-6 text-md-end small text-muted">
                    <div><i class="bi bi-clock me-1"></i> Buka Setiap Hari: 08.00 – 17.00 WIB</div>
                    <div>&copy; {{ date('Y') }} The Nice Park Rumpin. Seluruh hak cipta dilindungi.</div>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
