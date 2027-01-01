<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'RuangTenang') - Layanan Booking Psikolog</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --sage-primary: #4F6F52;
            --sage-dark: #3A543D;
            --sage-soft: #EBF1EC;
            --bg-cream: #F7F9F7;
            --surface-white: #FFFFFF;
            --border-stone: #DCE4DC;
            --text-main: #1F2923;
            --text-muted: #4E5D52;
        }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: var(--bg-cream);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        main {
            flex: 1;
        }

        a, button, summary, select, input[type="checkbox"], input[type="radio"], label[for] {
            cursor: pointer;
        }

        .btn, .btn-sm {
            min-height: 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            border-radius: 8px;
        }

        .btn-sage {
            background-color: var(--sage-primary);
            border-color: var(--sage-primary);
            color: #FFFFFF;
        }

        .btn-sage:hover, .btn-sage:focus-visible {
            background-color: var(--sage-dark);
            border-color: var(--sage-dark);
            color: #FFFFFF;
        }

        .btn-outline-sage {
            border-color: var(--sage-primary);
            color: var(--sage-dark);
            background-color: transparent;
        }

        .btn-outline-sage:hover, .btn-outline-sage:focus-visible {
            background-color: var(--sage-soft);
            border-color: var(--sage-dark);
            color: var(--sage-dark);
        }

        .navbar-klinik {
            background-color: var(--surface-white);
            border-bottom: 1px solid var(--border-stone);
        }

        .card-klinik {
            background-color: var(--surface-white);
            border: 1px solid var(--border-stone);
            border-radius: 12px;
        }

        .notice-darurat {
            background-color: #FFF8EB;
            border: 1px solid #F3D9A4;
            color: #5C3D0E;
            border-radius: 10px;
        }

        :focus-visible {
            outline: 3px solid var(--sage-primary);
            outline-offset: 2px;
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
                scroll-behavior: auto !important;
            }
        }
    </style>
</head>
<body>
    <header>
        <nav class="navbar navbar-expand-lg navbar-klinik py-2" aria-label="Navigasi utama">
            <div class="container">
                <a class="navbar-brand fw-bold fs-5" style="color: var(--sage-dark);" href="{{ route('home') }}">
                    RuangTenang
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarUtama"
                    aria-controls="navbarUtama" aria-expanded="false" aria-label="Buka menu navigasi">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarUtama">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('home') ? 'fw-semibold' : '' }}" href="{{ route('home') }}">Beranda</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('psikolog.*') ? 'fw-semibold' : '' }}" href="{{ route('psikolog.index') }}">Daftar Psikolog</a>
                        </li>
                        @auth
                            @if(auth()->user()->isAdmin())
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'fw-semibold' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.psikolog.*') ? 'fw-semibold' : '' }}" href="{{ route('admin.psikolog.index') }}">Kelola Psikolog</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.jadwal.*') ? 'fw-semibold' : '' }}" href="{{ route('admin.jadwal.index') }}">Kelola Jadwal</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.booking.*') ? 'fw-semibold' : '' }}" href="{{ route('admin.booking.index') }}">Kelola Booking</a>
                                </li>
                            @else
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('klien.*') ? 'fw-semibold' : '' }}" href="{{ route('klien.riwayat') }}">Riwayat Booking</a>
                                </li>
                            @endif
                        @endauth
                    </ul>

                    <div class="d-flex align-items-center gap-2">
                        @guest
                            <a href="{{ route('login') }}" class="btn btn-outline-sage px-3">Masuk</a>
                            <a href="{{ route('register') }}" class="btn btn-sage px-3">Daftar</a>
                        @else
                            <span class="small me-2" style="color: var(--text-muted);">
                                {{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})
                            </span>
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-outline-sage px-3">Keluar</button>
                            </form>
                        @endguest
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <main class="py-4">
        <div class="container">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <footer class="py-4 mt-5 border-top bg-white" style="border-color: var(--border-stone) !important;">
        <div class="container">
            <div class="notice-darurat p-3 mb-3 small">
                <strong>Catatan Penting:</strong> Layanan ini bukan untuk keadaan darurat medis atau krisis psikologis. Jika Anda atau orang terdekat berada dalam bahaya atau membutuhkan pertolongan segera, hubungi layanan darurat <strong>119</strong> atau datangi IGD rumah sakit terdekat.
            </div>
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 small" style="color: var(--text-muted);">
                <span>&copy; {{ date('Y') }} RuangTenang. Layanan Konseling Psikolog Online &amp; Offline.</span>
                <span>Zona waktu: WIB (Asia/Jakarta)</span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
</body>
</html>
