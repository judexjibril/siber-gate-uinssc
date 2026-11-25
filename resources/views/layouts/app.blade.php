<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - SIBER-GATE UINSSC</title>
    <!-- PWA Meta & Manifest -->
    <meta name="theme-color" content="#6366f1">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="SIBER-GATE">
    <link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="icon" type="image/png" href="{{ asset('images/icon-192x192.png') }}">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    
    <!-- Google Fonts: Plus Jakarta Sans & JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-midnight: #0b0f19;
            --surface-slate: #131a2a;
            --surface-elevated: #172033;
            --border-subtle: rgba(148, 163, 184, 0.14);
            --border-focus: #6366f1;
            --accent-indigo: #6366f1;
            --accent-indigo-hover: #4f46e5;
            --accent-cyan: #06b6d4;
            --text-heading: #f8fafc;
            --text-body: #cbd5e1;
            --text-muted: #94a3b8;
            --bs-secondary-color: #cbd5e1;
            --bs-tertiary-color: #94a3b8;
            --shadow-dark: 0 10px 30px -5px rgba(2, 6, 23, 0.5);
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        html {
            color-scheme: dark;
        }

        html, body {
            overflow-x: hidden;
            width: 100%;
            max-width: 100vw;
            margin: 0;
            padding: 0;
            -webkit-text-size-adjust: 100%;
            text-size-adjust: 100%;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-midnight);
            color: var(--text-heading);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Anti-overflow flex/grid guard saat di-zoom */
        .row {
            max-width: 100%;
        }

        .col, [class*="col-"] {
            min-width: 0;
            max-width: 100%;
        }

        img, svg, canvas {
            max-width: 100%;
            height: auto;
        }

        /* Fluid Typography Scaling with clamp() */
        h1, .h1 { font-size: clamp(1.5rem, 3.2vw, 2.2rem); }
        h2, .h2 { font-size: clamp(1.25rem, 2.6vw, 1.8rem); }
        h3, .h3 { font-size: clamp(1.1rem, 2.1vw, 1.45rem); }
        h4, .h4 { font-size: clamp(1rem, 1.7vw, 1.25rem); }
        h5, .h5 { font-size: clamp(0.92rem, 1.5vw, 1.1rem); }
        h6, .h6 { font-size: clamp(0.82rem, 1.3vw, 0.95rem); }

        /* Touch & Mobile Ergonomics (360px - 430px) */
        .btn-touch {
            min-height: 48px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        @media (max-width: 576px) {
            .container-fluid {
                padding-left: clamp(8px, 2.5vw, 14px) !important;
                padding-right: clamp(8px, 2.5vw, 14px) !important;
            }
            .navbar-custom {
                padding-left: clamp(8px, 2vw, 12px) !important;
                padding-right: clamp(8px, 2vw, 12px) !important;
            }
            .card {
                border-radius: clamp(12px, 2vw, 16px);
            }
            .table th, .table td {
                padding: clamp(8px, 1.5vw, 12px);
                font-size: clamp(0.75rem, 1.8vw, 0.85rem);
            }
            .btn {
                min-height: 44px;
            }
            .form-control, .form-select {
                min-height: 48px;
                font-size: 0.95rem;
            }
            .badge-plate {
                font-size: clamp(0.75rem, 1.8vw, 0.85rem);
                padding: 4px 8px;
            }
        }

        .font-mono {
            font-family: 'JetBrains Mono', monospace !important;
        }
        .text-cyan {
            color: #22d3ee !important;
        }
        .text-indigo {
            color: #818cf8 !important;
        }
        .border-indigo {
            border-color: #6366f1 !important;
        }
        /* Pagination Dark Mode Override */
        .pagination .page-link {
            background-color: #0e1524;
            border-color: var(--border-subtle);
            color: #cbd5e1;
        }
        .pagination .page-link:hover {
            background-color: rgba(99, 102, 241, 0.2);
            border-color: rgba(99, 102, 241, 0.4);
            color: #ffffff;
        }
        .pagination .page-item.active .page-link {
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            border-color: #6366f1;
            color: #ffffff;
            font-weight: 700;
        }
        .pagination .page-item.disabled .page-link {
            background-color: #0b0f19;
            border-color: var(--border-subtle);
            color: #64748b;
        }

        /* Navbar Enterprise */
        .navbar-custom {
            background: rgba(19, 26, 42, 0.95);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border-subtle);
            box-shadow: 0 4px 20px rgba(2, 6, 23, 0.6);
        }

        .navbar-brand-logo {
            background: linear-gradient(135deg, #6366f1, #06b6d4);
            color: #ffffff;
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 10px rgba(99, 102, 241, 0.35);
        }

        .nav-link-custom {
            color: #94a3b8 !important;
            font-weight: 500;
            font-size: 0.88rem;
            padding: 8px 14px !important;
            border-radius: 10px;
            transition: all 0.2s ease;
        }

        .nav-link-custom:hover {
            color: #ffffff !important;
            background: rgba(255, 255, 255, 0.06);
        }

        .nav-link-custom.active {
            color: #ffffff !important;
            background: rgba(99, 102, 241, 0.2);
            border: 1px solid rgba(99, 102, 241, 0.35);
            font-weight: 700;
        }

        .nav-link-security {
            background: rgba(245, 158, 11, 0.12) !important;
            color: #fbbf24 !important;
            border: 1px solid rgba(245, 158, 11, 0.25);
        }

        .nav-link-security:hover, .nav-link-security.active {
            background: rgba(245, 158, 11, 0.22) !important;
            color: #fef08a !important;
            border-color: rgba(245, 158, 11, 0.45);
            box-shadow: 0 0 12px rgba(245, 158, 11, 0.2);
        }

        /* Cards Enterprise */
        .card {
            background-color: var(--surface-slate);
            border: 1px solid var(--border-subtle);
            border-radius: 18px;
            box-shadow: var(--shadow-dark);
            color: var(--text-heading);
        }

        /* Override Text colors inside cards & dark mode */
        .text-dark {
            color: var(--text-heading) !important;
        }
        .text-muted,
        .text-secondary,
        .form-text {
            color: #cbd5e1 !important;
            opacity: 1 !important;
        }
        :where(small:not(.badge):not(.btn):not(.alert):not([style*="color"]), .small:not(.badge):not(.btn):not(.alert):not([style*="color"])) {
            color: #cbd5e1;
            opacity: 1;
        }
        .text-white .small,
        .btn .small,
        .badge .small,
        .alert .small,
        a[style*="color"] .small {
            color: inherit;
        }
        .card .text-muted,
        .card-custom .text-muted,
        .table .text-muted,
        label + .text-muted {
            color: #94a3b8 !important;
            opacity: 1 !important;
        }

        /* Soft-Pill Status Badges */
        .badge-soft-success {
            background-color: rgba(16, 185, 129, 0.15);
            color: #34d399;
            border: 1px solid rgba(16, 185, 129, 0.3);
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.75rem;
            padding: 5px 12px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .badge-soft-warning {
            background-color: rgba(245, 158, 11, 0.15);
            color: #fbbf24;
            border: 1px solid rgba(245, 158, 11, 0.3);
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.75rem;
            padding: 5px 12px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .badge-soft-secondary {
            background-color: rgba(148, 163, 184, 0.12);
            color: #cbd5e1;
            border: 1px solid rgba(148, 163, 184, 0.25);
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.75rem;
            padding: 5px 12px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .badge-soft-danger {
            background-color: rgba(244, 63, 94, 0.15);
            color: #fb7185;
            border: 1px solid rgba(244, 63, 94, 0.3);
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.75rem;
            padding: 5px 12px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .badge-soft-info {
            background-color: rgba(6, 182, 212, 0.15);
            color: #22d3ee;
            border: 1px solid rgba(6, 182, 212, 0.3);
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.75rem;
            padding: 5px 12px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        /* Badge Nomor Polisi / Plat Kendaraan Fisik */
        .badge-plate {
            background: #090d16;
            color: #f8fafc;
            font-family: 'JetBrains Mono', monospace;
            font-weight: 700;
            letter-spacing: 0.8px;
            border-radius: 8px;
            padding: 5px 12px;
            border: 1px solid rgba(148, 163, 184, 0.3);
            box-shadow: 0 2px 8px rgba(0,0,0,0.4);
            display: inline-block;
        }

        /* Table Enterprise Dark Workspace */
        .table {
            color: var(--text-heading);
            border-color: rgba(148, 163, 184, 0.12);
            margin-bottom: 0;
            background-color: transparent;
        }
        .table-light {
            background-color: #0e1524 !important;
            color: #94a3b8 !important;
        }
        .table th {
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #94a3b8;
            font-weight: 700;
            background-color: #0e1524 !important;
            border-bottom: 1px solid rgba(148, 163, 184, 0.16);
            padding: 13px 16px;
        }
        .table td {
            padding: 14px 16px;
            vertical-align: middle;
            border-bottom: 1px solid rgba(148, 163, 184, 0.08);
            color: #e2e8f0;
            font-size: 0.88rem;
            background-color: transparent !important;
        }
        .table-hover tbody tr:hover td {
            background-color: rgba(99, 102, 241, 0.06) !important;
            transition: background 0.15s ease-in-out;
        }

        /* Inputs & Form Elements */
        .form-control, .form-select {
            background-color: #0b0f19;
            border: 1px solid rgba(148, 163, 184, 0.18);
            color: #f8fafc;
            border-radius: 12px;
        }
        .form-control:focus, .form-select:focus {
            background-color: #0b0f19;
            border-color: var(--accent-indigo);
            color: #ffffff;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
        }
        .form-control::placeholder {
            color: var(--text-muted);
        }
        .input-group-text {
            background-color: #0e1524;
            border: 1px solid rgba(148, 163, 184, 0.18);
            color: #94a3b8;
        }

        /* Role Badges */
        .badge-role {
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            padding: 4px 8px;
            border-radius: 6px;
        }

        /* Stat cards in dashboard */
        .stat-card {
            transition: transform 0.2s, box-shadow 0.2s, border-color 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-3px);
            border-color: rgba(99, 102, 241, 0.4);
            box-shadow: 0 12px 28px -4px rgba(2, 6, 23, 0.7);
        }

        /* Modal styling */
        .modal-content {
            background-color: var(--surface-slate);
            border: 1px solid var(--border-subtle);
            color: var(--text-heading);
            border-radius: 20px;
        }
        .modal-header, .modal-footer {
            border-color: var(--border-subtle);
        }
        .btn-close {
            filter: invert(1) grayscale(100%) brightness(200%);
        }
    </style>
    @stack('styles')
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top py-2.5">
        <div class="container-fluid px-3 px-md-4">
            <a class="navbar-brand d-flex align-items-center fw-bold" href="{{ auth()->check() && auth()->user()->isCivitas() ? route('civitas.portal') : route('dashboard') }}">
                <x-brand-logo size="md" />
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-3 gap-lg-1">
                    @auth
                        @if(auth()->user()->isCivitas())
                            <li class="nav-item">
                                <a class="nav-link nav-link-custom {{ request()->routeIs('civitas.portal') ? 'active' : '' }}" href="{{ route('civitas.portal') }}" style="color: #a5b4fc !important;">
                                    <i class="fa-solid fa-id-card-clip me-1 text-cyan"></i> Portal Civitas
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link nav-link-custom {{ request()->routeIs('public.slots') ? 'active' : '' }}" href="{{ route('public.slots') }}">
                                    <i class="fa-solid fa-gauge-high me-1"></i> Kondisi Slot
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link nav-link-custom {{ request()->routeIs('public.register_vehicle*') ? 'active' : '' }}" href="{{ route('public.register_vehicle') }}">
                                    <i class="fa-solid fa-car-side me-1"></i> Daftar Kendaraan
                                </a>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link nav-link-custom {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                                    <i class="fa-solid fa-chart-pie me-1"></i> Dashboard
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link nav-link-custom nav-link-security {{ request()->routeIs('security.gate') ? 'active' : '' }}" href="{{ route('security.gate') }}">
                                    <i class="fa-solid fa-shield-halved me-1"></i> Pos Security (QR Gate)
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link nav-link-custom {{ request()->routeIs('vehicles.*') ? 'active' : '' }}" href="{{ route('vehicles.index') }}">
                                    <i class="fa-solid fa-id-card me-1"></i> Data Kendaraan
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link nav-link-custom {{ request()->routeIs('logs.*') ? 'active' : '' }}" href="{{ route('logs.index') }}">
                                    <i class="fa-solid fa-clock-rotate-left me-1"></i> Log &amp; Laporan
                                </a>
                            </li>
                        @endif
                    @endauth
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="{{ route('home') }}" target="_blank" style="color: #38bdf8 !important;">
                            <i class="fa-solid fa-globe me-1"></i> Portal Utama <i class="fa-solid fa-arrow-up-right-from-square small" style="font-size: 0.7rem;"></i>
                        </a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2 gap-md-3">
                    @auth
                        <div class="text-white text-start text-md-end">
                            <div class="fw-bold small">{{ auth()->user()->nama_lengkap ?? auth()->user()->name }}</div>
                            <span class="badge text-white badge-role text-uppercase" style="background: linear-gradient(135deg, #6366f1, #4f46e5); font-size: 0.65rem;">{{ auth()->user()->role }}</span>
                        </div>
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-outline-light btn-sm rounded-pill px-3 fw-semibold" style="border-color: var(--border-subtle); color: var(--text-body);">
                                <i class="fa-solid fa-right-from-bracket me-1"></i> Logout
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-sm rounded-pill px-3 fw-bold text-white" style="background: linear-gradient(135deg, #6366f1, #06b6d4); border: none;">Login</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container-fluid px-3 px-md-4 py-3 py-md-4 flex-grow-1">
        @if(session('success'))
            <div class="alert alert-dismissible fade show shadow-sm border-0 rounded-3 mb-4" role="alert" style="background-color: rgba(16, 185, 129, 0.15); color: #34d399; border-left: 4px solid #10b981 !important;">
                <i class="fa-solid fa-circle-check me-2 text-success"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-dismissible fade show shadow-sm border-0 rounded-3 mb-4" role="alert" style="background-color: rgba(244, 63, 94, 0.15); color: #fb7185; border-left: 4px solid #f43f5e !important;">
                <i class="fa-solid fa-circle-exclamation me-2 text-danger"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="text-center py-4 small mt-auto border-top" style="background-color: #0b0f19; border-color: var(--border-subtle) !important; color: var(--text-muted);">
        <div class="container-fluid px-3 px-md-4">
            &copy; 2026 <strong>SIBER-GATE</strong> &bull; UIN Siber Syekh Nurjati Cirebon
        </div>
    </footer>

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- PWA Service Worker Registration -->
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register("{{ asset('sw.js') }}")
                    .then((reg) => console.log('[PWA] Service Worker terdaftar. Scope:', reg.scope))
                    .catch((err) => console.warn('[PWA] Gagal mendaftarkan Service Worker:', err));
            });
        }
    </script>
    @stack('scripts')
</body>
</html>
