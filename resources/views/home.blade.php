<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIBER-GATE — Sistem Gerbang & Parkir QR UINSSC</title>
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
            --surface-card: rgba(19, 26, 42, 0.85);
            --border-subtle: rgba(148, 163, 184, 0.14);
            --accent-indigo: #6366f1;
            --accent-indigo-hover: #4f46e5;
            --accent-cyan: #06b6d4;
            --accent-amber: #f59e0b;
            --text-heading: #f8fafc;
            --text-body: #cbd5e1;
            --text-muted: #94a3b8;
            --bs-secondary-color: #cbd5e1;
            --bs-tertiary-color: #94a3b8;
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
            scroll-behavior: smooth;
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
        h1.display-4 {
            font-size: clamp(1.85rem, 4.5vw, 3.25rem) !important;
        }
        p.lead {
            font-size: clamp(0.92rem, 1.8vw, 1.15rem) !important;
        }
        @media (max-width: 576px) {
            .hero-section {
                padding: clamp(45px, 10vw, 65px) 0 clamp(35px, 8vw, 50px) 0 !important;
            }
            .badge-pill-tech {
                font-size: clamp(0.68rem, 2vw, 0.75rem) !important;
                padding: 5px 12px !important;
            }
            .search-box-wrap {
                border-radius: 16px !important;
                padding: 8px 10px !important;
                flex-wrap: wrap !important;
                gap: 8px !important;
            }
            .search-box-wrap input {
                width: 100% !important;
                font-size: 0.9rem !important;
                padding: 4px 8px !important;
            }
            .search-box-wrap button {
                width: 100% !important;
            }
            .card-custom {
                border-radius: 16px !important;
                padding: clamp(0.85rem, 2vw, 1.25rem) !important;
            }
        }
        .navbar-landing {
            background: rgba(11, 15, 25, 0.94);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border-subtle);
        }
        .hero-section {
            padding: 100px 0 80px 0;
            background-color: #0B0F19;
            background-image:
                linear-gradient(180deg, rgba(11, 15, 25, 0.70) 0%, rgba(11, 15, 25, 0.85) 65%, #0B0F19 100%),
                url("{{ asset('images/hero-gate-bg.png') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
        .badge-pill-tech {
            background: rgba(99, 102, 241, 0.12);
            color: #a5b4fc;
            border: 1px solid rgba(99, 102, 241, 0.28);
            border-radius: 50px;
            padding: 7px 20px;
            font-size: 0.82rem;
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        .card-custom {
            background-color: var(--surface-card);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid var(--border-subtle);
            border-radius: 18px;
            box-shadow: 0 10px 30px rgba(2, 6, 23, 0.6);
            transition: transform 0.25s, box-shadow 0.25s, border-color 0.25s;
        }
        .card-custom:hover {
            transform: translateY(-4px);
            border-color: rgba(99, 102, 241, 0.35);
            box-shadow: 0 16px 36px rgba(2, 6, 23, 0.8);
        }
        .pulse-live {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background-color: #10b981;
            box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
            animation: pulse-ring 1.8s infinite;
        }
        @keyframes pulse-ring {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
            70% { transform: scale(1); box-shadow: 0 0 0 10px rgba(16, 185, 129, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
        }
        .step-circle {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            background: linear-gradient(135deg, #6366f1, #06b6d4);
            color: #fff;
            margin-bottom: 16px;
            box-shadow: 0 8px 20px rgba(99, 102, 241, 0.35);
        }
        .form-control-custom, .form-select-custom {
            background-color: #0b0f19;
            border: 1px solid rgba(148, 163, 184, 0.18);
            color: #fff;
            border-radius: 12px;
            padding: 12px 16px;
            min-height: 48px;
            font-size: 0.95rem;
            transition: all 0.2s ease;
        }
        .form-control-custom:focus, .form-select-custom:focus {
            background-color: #0b0f19;
            border-color: #6366f1;
            color: #fff;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.25);
        }
        .form-control-custom::placeholder {
            color: var(--text-muted);
        }
        .search-box-wrap {
            background: #0d1320;
            border: 1px solid rgba(148, 163, 184, 0.2);
            border-radius: 50px;
            padding: 6px 8px 6px 22px;
            min-height: 56px;
            box-shadow: 0 10px 25px rgba(2, 6, 23, 0.6);
        }
        .badge-plate {
            background-color: #090d16;
            color: #ffffff;
            font-family: 'JetBrains Mono', monospace;
            letter-spacing: 0.8px;
            border: 1px solid rgba(148, 163, 184, 0.3);
            border-radius: 8px;
            padding: 5px 12px;
            font-weight: 700;
            display: inline-block;
        }
        .btn-touch {
            min-height: 48px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-weight: 700;
        }
        .btn-gradient-indigo {
            background: linear-gradient(135deg, #6366f1, #06b6d4);
            border: none;
            color: #ffffff;
            box-shadow: 0 8px 24px -4px rgba(99, 102, 241, 0.4);
            transition: all 0.2s ease;
        }
        .btn-gradient-indigo:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px -4px rgba(99, 102, 241, 0.55);
            color: #ffffff;
        }
        /* Global Dark-Mode Text Contrast Overrides */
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
        /* Modern 4-Column Footer */
        .footer-modern {
            background-color: #080b12;
            border-top: 1px solid rgba(148, 163, 184, 0.14);
        }
        .footer-heading {
            color: #f8fafc;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }
        .footer-link {
            color: #94a3b8;
            text-decoration: none;
            font-size: 0.875rem;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: color 0.2s ease, transform 0.2s ease;
        }
        .footer-link:hover {
            color: #38bdf8;
            transform: translateX(3px);
        }
        .footer-feature-item {
            color: #94a3b8;
            font-size: 0.875rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .footer-tech-pill {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            background: rgba(19, 26, 42, 0.9);
            border: 1px solid rgba(148, 163, 184, 0.16);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.85rem;
        }
    </style>
</head>
<body>

    <!-- 1. NAVBAR UTAMA TERPADU -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-landing sticky-top py-3">
        <div class="container" style="max-width: 1240px;">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
                <x-brand-logo size="md" />
            </a>
            
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navPortal">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navPortal">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-2">
                    <li class="nav-item">
                        <a class="nav-link text-white fw-semibold" href="#beranda">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white fw-semibold" href="#slot-parkir">Kondisi Slot</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white fw-semibold" href="#cek-civitas">Cek ID Civitas</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white fw-semibold" href="#cara-kerja">Cara Kerja</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white fw-semibold" href="#registrasi">Daftar Kendaraan</a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('security.gate') }}" class="btn btn-outline-warning btn-sm rounded-pill px-3 fw-bold btn-touch" style="min-height: 42px;">
                        <i class="fa-solid fa-shield-halved me-1"></i> Pos Security
                    </a>
                    @auth
                        @if(auth()->user()->isCivitas())
                            <a href="{{ route('civitas.portal') }}" class="btn btn-gradient-indigo btn-sm rounded-pill px-3 fw-bold btn-touch" style="min-height: 42px;">
                                <i class="fa-solid fa-id-card-clip me-1"></i> Buka Portal Civitas Saya
                            </a>
                        @else
                            <a href="{{ route('dashboard') }}" class="btn btn-gradient-indigo btn-sm rounded-pill px-3 fw-bold btn-touch" style="min-height: 42px;">
                                <i class="fa-solid fa-chart-pie me-1"></i> Dashboard Admin
                            </a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn btn-gradient-indigo btn-sm rounded-pill px-3 fw-bold btn-touch" style="min-height: 42px;">
                            <i class="fa-solid fa-right-to-bracket me-1"></i> Login Civitas / Petugas
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- 2. HERO SECTION -->
    <section id="beranda" class="hero-section">
        <div class="container text-center" style="max-width: 1240px;">
            <span class="badge-pill-tech d-inline-block mb-3">
                <i class="fa-solid fa-qrcode me-1 text-cyan"></i> SISTEM GERBANG &amp; PARKIR BERBASIS SCAN QR CODE &bull; UINSSC
            </span>
            <h1 class="display-4 fw-black text-white mb-3" style="font-weight: 800; letter-spacing: -0.02em;">
                Smart Gate &amp; Parking <span style="background: linear-gradient(135deg, #6366f1, #06b6d4); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">SIBER-GATE</span>
            </h1>
            <p class="lead mx-auto mb-4" style="max-width: 760px; font-size: 1.05rem; color: var(--text-body);">
                Cukup pindai kode QR KTM Digital atau ID Card Sivitas Kampus (Mahasiswa, Dosen, Staff) di gerbang. Palang otomatis terbuka, kuota parkir Sepeda Motor &amp; Mobil terhitung presisi secara <em>real-time</em>.
            </p>

            <div class="d-flex flex-wrap justify-content-center gap-3 mb-5">
                <a href="#slot-parkir" class="btn btn-gradient-indigo px-4 py-2 rounded-pill fw-bold shadow btn-touch">
                    <i class="fa-solid fa-gauge-high me-1"></i> Pantau Sisa Slot
                </a>
                @auth
                    @if(auth()->user()->isCivitas())
                        <a href="{{ route('civitas.portal') }}" class="btn btn-warning px-4 py-2 rounded-pill fw-bold text-dark btn-touch">
                            <i class="fa-solid fa-qrcode me-1"></i> Buka QR &amp; Portal Saya
                        </a>
                    @else
                        <a href="{{ route('dashboard') }}" class="btn btn-warning px-4 py-2 rounded-pill fw-bold text-dark btn-touch">
                            <i class="fa-solid fa-chart-pie me-1"></i> Dashboard Admin
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn btn-warning px-4 py-2 rounded-pill fw-bold text-dark btn-touch">
                        <i class="fa-solid fa-right-to-bracket me-1"></i> Login Civitas (Akses QR)
                    </a>
                @endauth
                <a href="#cek-civitas" class="btn btn-outline-light px-4 py-2 rounded-pill fw-bold btn-touch" style="border-color: var(--border-subtle); color: #cbd5e1;">
                    <i class="fa-solid fa-magnifying-glass me-1"></i> Cek Status ID
                </a>
                <a href="#registrasi" class="btn btn-outline-info px-4 py-2 rounded-pill fw-bold btn-touch" style="border-color: rgba(6, 182, 212, 0.3); color: #22d3ee;">
                    <i class="fa-solid fa-id-card me-1"></i> Registrasi Kendaraan
                </a>
            </div>

            <!-- KPI Mini Cards (Total & Terpisah) -->
            <div class="row g-3 justify-content-center" style="max-width: 980px; margin: 0 auto;">
                <div class="col-6 col-md-3">
                    <div class="card-custom p-3 text-center border-start border-warning border-4">
                        <small class="text-secondary fw-semibold">SISA MOTOR</small>
                        <h3 class="fw-bold text-warning mb-0 mt-1 font-mono" id="kpiSisaMotor">{{ $quota->sisa_motor }}</h3>
                        <small class="text-muted font-mono" style="font-size: 0.75rem;">Slot Sepeda Motor</small>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card-custom p-3 text-center border-start border-4" style="border-left-color: #6366f1 !important;">
                        <small class="text-secondary fw-semibold">SISA MOBIL</small>
                        <h3 class="fw-bold mb-0 mt-1 font-mono" style="color: #818cf8;" id="kpiSisaMobil">{{ $quota->sisa_mobil }}</h3>
                        <small class="text-muted font-mono" style="font-size: 0.75rem;">Slot Roda Empat</small>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card-custom p-3 text-center border-start border-4" style="border-left-color: #06b6d4 !important;">
                        <small class="text-secondary fw-semibold">TOTAL SISA</small>
                        <h3 class="fw-bold mb-0 mt-1 font-mono" style="color: #22d3ee;" id="kpiTotalSisa">{{ $quota->total_sisa }}</h3>
                        <small class="text-muted font-mono" style="font-size: 0.75rem;">Dari {{ $quota->total_kapasitas }} Slot</small>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card-custom p-3 text-center border-start border-4" style="border-left-color: #10b981 !important;">
                        <small class="text-secondary fw-semibold">CIVITAS AKTIF</small>
                        <h3 class="fw-bold text-success mb-0 mt-1 font-mono">{{ $totalCivitas }}</h3>
                        <small class="text-muted font-mono" style="font-size: 0.75rem;">ID Terdaftar</small>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. KONDISI LIVE SLOT PARKIR (REAL-TIME DIPISAH MOTOR & MOBIL) -->
    <section id="slot-parkir" class="py-5 border-top border-secondary border-opacity-10">
        <div class="container" style="max-width: 1240px;">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="fw-bold text-white mb-1 d-flex align-items-center gap-2">
                        <i class="fa-solid fa-square-parking text-indigo" style="color: #818cf8;"></i> Ketersediaan Slot Parkir Real-time
                    </h3>
                    <p class="text-secondary small mb-0">Kapasitas dan sisa slot dihitung otomatis dan dipisah spesifik antara Motor dan Mobil.</p>
                </div>
                <div class="d-flex align-items-center gap-2 mt-2 mt-md-0">
                    <div class="pulse-live"></div>
                    <span class="small text-secondary fw-semibold">LIVE SYNC: <span id="clockStatus" class="text-white font-mono">Memperbarui...</span></span>
                </div>
            </div>

            <div class="row g-4">
                <!-- Card Slot Motor -->
                <div class="col-lg-6">
                    <div class="card-custom p-4 h-100 border-top border-warning border-4">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h4 class="fw-bold text-white mb-1">
                                    <i class="fa-solid fa-motorcycle text-warning me-2"></i> Area Sepeda Motor
                                </h4>
                                <span class="badge bg-secondary text-uppercase small">Roda Dua &bull; Mahasiswa / Dosen / Staff</span>
                            </div>
                            <span class="badge bg-{{ $quota->status_motor_badge }} px-3 py-2 fw-bold fs-6 font-mono" id="badgeMotor">
                                {{ $quota->persen_motor }}% Terisi
                            </span>
                        </div>

                        <div class="row text-center my-3 py-3 rounded-3" style="background: rgba(11, 15, 25, 0.6); border: 1px solid rgba(148, 163, 184, 0.1);">
                            <div class="col-4 border-end border-secondary border-opacity-25">
                                <small class="text-secondary d-block">Kapasitas</small>
                                <span class="fs-4 fw-bold text-white font-mono" id="capMotor">{{ $quota->kapasitas_motor }}</span>
                            </div>
                            <div class="col-4 border-end border-secondary border-opacity-25">
                                <small class="text-secondary d-block">Terisi</small>
                                <span class="fs-4 fw-bold text-danger font-mono" id="countMotor">{{ $quota->terisi_motor }}</span>
                            </div>
                            <div class="col-4">
                                <small class="text-secondary d-block">Sisa Kosong</small>
                                <span class="fs-4 fw-bold text-success font-mono" id="availMotor">{{ $quota->sisa_motor }}</span>
                            </div>
                        </div>

                        <div class="mt-2">
                            <div class="d-flex justify-content-between small text-secondary mb-1">
                                <span>Tingkat Keterisian Motor</span>
                                <span class="fw-bold text-white font-mono" id="pctTextMotor">{{ $quota->persen_motor }}%</span>
                            </div>
                            <div class="progress" style="height: 10px; background-color: #0b0f19; border-radius: 6px;">
                                <div class="progress-bar bg-warning" id="barMotor" style="width: {{ $quota->persen_motor }}%; border-radius: 6px;"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card Slot Mobil -->
                <div class="col-lg-6">
                    <div class="card-custom p-4 h-100 border-top border-4" style="border-top-color: #6366f1 !important;">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h4 class="fw-bold text-white mb-1">
                                    <i class="fa-solid fa-car me-2" style="color: #818cf8;"></i> Area Mobil
                                </h4>
                                <span class="badge bg-secondary text-uppercase small">Roda Empat &bull; Mahasiswa / Dosen / Tamu</span>
                            </div>
                            <span class="badge bg-{{ $quota->status_mobil_badge }} px-3 py-2 fw-bold fs-6 font-mono" id="badgeMobil">
                                {{ $quota->persen_mobil }}% Terisi
                            </span>
                        </div>

                        <div class="row text-center my-3 py-3 rounded-3" style="background: rgba(11, 15, 25, 0.6); border: 1px solid rgba(148, 163, 184, 0.1);">
                            <div class="col-4 border-end border-secondary border-opacity-25">
                                <small class="text-secondary d-block">Kapasitas</small>
                                <span class="fs-4 fw-bold text-white font-mono" id="capMobil">{{ $quota->kapasitas_mobil }}</span>
                            </div>
                            <div class="col-4 border-end border-secondary border-opacity-25">
                                <small class="text-secondary d-block">Terisi</small>
                                <span class="fs-4 fw-bold text-danger font-mono" id="countMobil">{{ $quota->terisi_mobil }}</span>
                            </div>
                            <div class="col-4">
                                <small class="text-secondary d-block">Sisa Kosong</small>
                                <span class="fs-4 fw-bold text-success font-mono" id="availMobil">{{ $quota->sisa_mobil }}</span>
                            </div>
                        </div>

                        <div class="mt-2">
                            <div class="d-flex justify-content-between small text-secondary mb-1">
                                <span>Tingkat Keterisian Mobil</span>
                                <span class="fw-bold text-white font-mono" id="pctTextMobil">{{ $quota->persen_mobil }}%</span>
                            </div>
                            <div class="progress" style="height: 10px; background-color: #0b0f19; border-radius: 6px;">
                                <div class="progress-bar" id="barMobil" style="width: {{ $quota->persen_mobil }}%; background: linear-gradient(90deg, #6366f1, #06b6d4); border-radius: 6px;"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. CEK STATUS IDENTITAS & KENDARAAN (INTERAKTIF) -->
    <section id="cek-civitas" class="py-5 border-top border-secondary border-opacity-10" style="background: rgba(11, 15, 25, 0.5);">
        <div class="container" style="max-width: 1240px;">
            <div class="text-center mb-4">
                <span class="badge px-3 py-1.5 rounded-pill fw-bold mb-2 font-mono" style="background: rgba(99, 102, 241, 0.15); color: #a5b4fc; border: 1px solid rgba(99, 102, 241, 0.3);">VERIFIKASI &amp; NOTIFIKASI DIGITAL</span>
                <h3 class="fw-bold text-white mb-1">Cek Status ID Civitas &amp; Kendaraan</h3>
                <p class="text-secondary small mb-3">Ketik NIM Mahasiswa, NIP Dosen/Staff, atau data QR Code Anda untuk mengecek status verifikasi dan aktifkan notifikasi gerbang langsung ke browser HP/laptop.</p>
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1.5 rounded-pill" style="background: rgba(6, 182, 212, 0.1); border: 1px solid rgba(6, 182, 212, 0.25);">
                    <i class="fa-solid fa-lightbulb text-cyan small"></i>
                    <span class="small text-secondary" style="font-size: 0.8rem;">Sudah punya akun? Masuk ke <a href="{{ route('login') }}" class="fw-bold text-cyan text-decoration-none">Portal Civitas</a> untuk akses ID QR resmi &amp; notifikasi otomatis tanpa input manual.</span>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-7">
                    <!-- Banner Status Tracking Notifikasi Aktif -->
                    <div id="trackedNotifBanner" class="p-3 rounded-4 mb-3 d-none align-items-center justify-content-between" style="background: rgba(99, 102, 241, 0.12); border: 1px solid rgba(99, 102, 241, 0.35);">
                        <div class="d-flex align-items-center gap-2">
                            <div class="pulse-live"></div>
                            <div>
                                <small class="text-secondary d-block" style="font-size: 0.72rem;">STATUS NOTIFIKASI GERBANG AKTIF</small>
                                <span class="text-white small">Memantau ID: <strong class="font-mono" id="trackedNimDisplay" style="color: #38bdf8;">-</strong></span>
                            </div>
                        </div>
                        <button type="button" class="btn btn-outline-danger btn-sm rounded-pill px-3 fw-bold" onclick="disableGateNotification()" style="font-size: 0.75rem;">
                            <i class="fa-solid fa-bell-slash me-1"></i> Nonaktifkan
                        </button>
                    </div>

                    <div class="search-box-wrap d-flex align-items-center mb-2">
                        <i class="fa-solid fa-qrcode text-warning me-2 fs-5"></i>
                        <input type="text" id="inputCheckCivitas" class="form-control border-0 bg-transparent text-white fw-bold font-mono" placeholder="Contoh: 2388010051 atau 2388010051_JIBRIL..." style="box-shadow: none;">
                        <button class="btn btn-gradient-indigo rounded-pill px-4 py-2 fw-bold btn-touch" onclick="doCheckCivitas()">
                            <span id="btnCheckText">Periksa ID</span>
                            <i class="fa-solid fa-spinner fa-spin d-none ms-1" id="btnCheckSpinner"></i>
                        </button>
                    </div>

                    <div class="d-flex justify-content-between align-items-center px-2 mb-4">
                        <small class="text-muted" style="font-size: 0.75rem;">Tekan Enter untuk cek status ID</small>
                        <button type="button" class="btn btn-link text-decoration-none p-0 small fw-bold" id="btnQuickTrackCurrent" onclick="enableGateNotificationFromInput()" style="color: #818cf8; font-size: 0.78rem;">
                            <i class="fa-solid fa-bell me-1"></i> Aktifkan Notifikasi Gerbang (Tanpa Login)
                        </button>
                    </div>

                    <!-- Hasil Pencarian -->
                    <div id="checkResultBox" class="card-custom p-4 d-none"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. ALUR KERJA SISTEM SCAN QR CODE -->
    <section id="cara-kerja" class="py-5 border-top border-secondary border-opacity-10">
        <div class="container" style="max-width: 1240px;">
            <div class="text-center mb-5">
                <span class="badge px-3 py-1.5 rounded-pill fw-bold mb-2 font-mono" style="background: rgba(6, 182, 212, 0.15); color: #22d3ee; border: 1px solid rgba(6, 182, 212, 0.3);">WORKFLOW GERBANG KAMPUS</span>
                <h3 class="fw-bold text-white mb-2">Alur Akses Parkir SIBER-GATE</h3>
                <p class="text-secondary small mx-auto" style="max-width: 650px;">
                    Integrasi pemindai QR Code di pos gerbang kampus dengan palang otomatis untuk menjamin efisiensi dan keamanan civitas UINSSC.
                </p>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="card-custom p-4 h-100 text-center">
                        <div class="step-circle mx-auto"><i class="fa-solid fa-mobile-screen fs-5"></i></div>
                        <h5 class="fw-bold text-white mb-2" style="font-size: 1.05rem;">1. Buka ID Digital</h5>
                        <p class="text-secondary small mb-0">Civitas membuka aplikasi kampus atau KTM yang memuat QR Code identitas terdaftar.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="card-custom p-4 h-100 text-center">
                        <div class="step-circle mx-auto"><i class="fa-solid fa-qrcode fs-5"></i></div>
                        <h5 class="fw-bold text-white mb-2" style="font-size: 1.05rem;">2. Pindai di Scanner</h5>
                        <p class="text-secondary small mb-0">Arahkan QR ke kamera scanner Pos Security. Universal parser mengekstrak NIM/NIP secara instan.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="card-custom p-4 h-100 text-center">
                        <div class="step-circle mx-auto"><i class="fa-solid fa-server fs-5"></i></div>
                        <h5 class="fw-bold text-white mb-2" style="font-size: 1.05rem;">3. Validasi &amp; Kuota</h5>
                        <p class="text-secondary small mb-0">Sistem memverifikasi status civitas dan ketersediaan slot kendaraan (Motor/Mobil).</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="card-custom p-4 h-100 text-center">
                        <div class="step-circle mx-auto"><i class="fa-solid fa-door-open fs-5"></i></div>
                        <h5 class="fw-bold text-white mb-2" style="font-size: 1.05rem;">4. Palang Terbuka</h5>
                        <p class="text-secondary small mb-0">Palang gerbang terbuka otomatis. Jika scan saat keluar, durasi parkir dihitung otomatis.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. FORM REGISTRASI KENDARAAN CIVITAS -->
    <section id="registrasi" class="py-5 border-top border-secondary border-opacity-10" style="background: rgba(11, 15, 25, 0.5);">
        <div class="container" style="max-width: 1240px;">
            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <div class="card-custom p-4 p-md-5">
                        <div class="text-center mb-4">
                            <span class="badge bg-warning text-dark px-3 py-1 rounded-pill fw-bold mb-2">PENDAFTARAN MANDIRI</span>
                            <h3 class="fw-bold text-white mb-1">Registrasi Civitas &amp; Kendaraan Kampus</h3>
                            <p class="text-secondary small">
                                Daftarkan kendaraan Anda agar QR Code KTM / ID Digital Anda dapat digunakan untuk membuka palang gerbang secara otomatis.
                            </p>
                        </div>

                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show mb-4 border-0" role="alert" style="background: rgba(16, 185, 129, 0.15); color: #34d399; border-left: 4px solid #10b981 !important;">
                                <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show mb-4 border-0" role="alert" style="background: rgba(244, 63, 94, 0.15); color: #fb7185; border-left: 4px solid #f43f5e !important;">
                                <i class="fa-solid fa-circle-exclamation me-2"></i> {{ session('error') }}
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <form action="{{ route('public.submit_vehicle') }}" method="POST">
                            @csrf
                            <div class="row g-3">
                                <div class="col-12">
                                    <h6 class="fw-bold mb-2 border-bottom border-secondary border-opacity-25 pb-2" style="color: #a5b4fc;">
                                        <i class="fa-solid fa-user me-1"></i> Data Identitas Civitas
                                    </h6>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small text-secondary">Nama Lengkap</label>
                                    <input type="text" name="nama_lengkap" class="form-control form-control-custom" placeholder="Contoh: Muhammad Jibril Judex" value="{{ old('nama_lengkap') }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small text-secondary">NIM / NIP (Sesuai ID Card)</label>
                                    <input type="text" name="nim_nip" class="form-control form-control-custom font-mono" placeholder="Contoh: 2388010051" value="{{ old('nim_nip') }}" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small text-secondary">Peran (Role)</label>
                                    <select name="role" class="form-select form-select-custom" required>
                                        <option value="mahasiswa" {{ old('role') == 'mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
                                        <option value="dosen" {{ old('role') == 'dosen' ? 'selected' : '' }}>Dosen</option>
                                        <option value="staff" {{ old('role') == 'staff' ? 'selected' : '' }}>Staff / Tenaga Pendidik</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small text-secondary">Email Kampus / Aktif</label>
                                    <input type="email" name="email" class="form-control form-control-custom" placeholder="nama@uinssc.ac.id" value="{{ old('email') }}" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small text-secondary">Nomor WhatsApp / HP</label>
                                    <input type="text" name="phone_number" class="form-control form-control-custom font-mono" placeholder="0821xxxxxxxx" value="{{ old('phone_number') }}" required>
                                </div>

                                <div class="col-12 mt-4">
                                    <h6 class="fw-bold mb-2 border-bottom border-secondary border-opacity-25 pb-2" style="color: #a5b4fc;">
                                        <i class="fa-solid fa-car-side me-1"></i> Data Kendaraan Utama
                                    </h6>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small text-secondary">Nomor Plat Polisi</label>
                                    <input type="text" name="plat_nomor" class="form-control form-control-custom text-uppercase fw-bold font-mono" placeholder="Contoh: E 5678 SS atau B 1234 XYZ" value="{{ old('plat_nomor') }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small text-secondary">Jenis Kendaraan</label>
                                    <select name="jenis_kendaraan" class="form-select form-select-custom" required>
                                        <option value="motor" {{ old('jenis_kendaraan') == 'motor' ? 'selected' : '' }}>Sepeda Motor</option>
                                        <option value="mobil" {{ old('jenis_kendaraan') == 'mobil' ? 'selected' : '' }}>Mobil</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small text-secondary">Merk / Tipe Kendaraan</label>
                                    <input type="text" name="brand_model" class="form-control form-control-custom" placeholder="Contoh: Honda Vario 160 / Avanza" value="{{ old('brand_model') }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small text-secondary">Warna Kendaraan</label>
                                    <input type="text" name="color" class="form-control form-control-custom" placeholder="Contoh: Hitam / Putih" value="{{ old('color') }}" required>
                                </div>

                                <div class="col-12 mt-4">
                                    <button type="submit" class="btn btn-gradient-indigo w-100 py-3 fw-bold rounded-pill shadow btn-touch" style="font-size: 1rem;">
                                        <i class="fa-solid fa-paper-plane me-2"></i> Kirim Pendaftaran Kendaraan Saya
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. FOOTER -->
    <footer class="footer-modern pt-5 pb-4">
        <div class="container" style="max-width: 1240px;">
            <div class="row g-4 pb-4">
                <!-- Kolom 1: Identitas Brand -->
                <div class="col-lg-4 col-md-6">
                    <a href="{{ route('home') }}" class="text-decoration-none d-inline-block mb-3">
                        <x-brand-logo size="sm" />
                    </a>
                    <p class="mb-3" style="color: #94a3b8; font-size: 0.875rem; line-height: 1.65;">
                        Sistem manajemen gerbang otomatis dan pemantauan kuota parkir kampus berbasis pemindaian QR Code KTM/ID Digital secara <em>real-time</em> di lingkungan UIN Siber Syekh Nurjati Cirebon.
                    </p>
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <span class="footer-tech-pill" title="QR Code Scanner">
                            <i class="fa-solid fa-qrcode text-info"></i>
                        </span>
                        <span class="footer-tech-pill" title="Keamanan Gerbang">
                            <i class="fa-solid fa-shield-halved text-warning"></i>
                        </span>
                        <span class="footer-tech-pill" title="Integrasi Server & IoT">
                            <i class="fa-solid fa-microchip" style="color: #818cf8;"></i>
                        </span>
                        <span class="footer-tech-pill" title="Kampus UINSSC">
                            <i class="fa-solid fa-building-columns text-success"></i>
                        </span>
                    </div>
                </div>

                <!-- Kolom 2: Navigasi -->
                <div class="col-lg-2 col-md-6">
                    <h6 class="footer-heading mb-3">NAVIGASI</h6>
                    <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
                        <li>
                            <a href="#beranda" class="footer-link">Beranda</a>
                        </li>
                        <li>
                            <a href="#slot-parkir" class="footer-link">Kondisi Slot</a>
                        </li>
                        <li>
                            <a href="#cek-civitas" class="footer-link">Cek Status ID</a>
                        </li>
                        <li>
                            <a href="#cara-kerja" class="footer-link">Cara Kerja Sistem</a>
                        </li>
                    </ul>
                </div>

                <!-- Kolom 3: Fitur Utama -->
                <div class="col-lg-3 col-md-6">
                    <h6 class="footer-heading mb-3">FITUR UTAMA</h6>
                    <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
                        <li class="footer-feature-item">
                            <i class="fa-solid fa-check text-info" style="font-size: 0.75rem;"></i>
                            <span>Scan QR KTM Instan</span>
                        </li>
                        <li class="footer-feature-item">
                            <i class="fa-solid fa-check text-info" style="font-size: 0.75rem;"></i>
                            <span>Kuota Parkir Real-Time</span>
                        </li>
                        <li class="footer-feature-item">
                            <i class="fa-solid fa-check text-info" style="font-size: 0.75rem;"></i>
                            <span>Otomasi Palang Gerbang</span>
                        </li>
                        <li class="footer-feature-item">
                            <i class="fa-solid fa-check text-info" style="font-size: 0.75rem;"></i>
                            <span>Notifikasi Akses Civitas</span>
                        </li>
                        <li class="footer-feature-item">
                            <i class="fa-solid fa-check text-info" style="font-size: 0.75rem;"></i>
                            <span>Progressive Web App (PWA)</span>
                        </li>
                    </ul>
                </div>

                <!-- Kolom 4: Akses & Layanan -->
                <div class="col-lg-3 col-md-6">
                    <h6 class="footer-heading mb-3">AKSES &amp; LAYANAN</h6>
                    <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
                        <li>
                            <a href="{{ route('login') }}" class="footer-link">
                                <i class="fa-solid fa-right-to-bracket" style="font-size: 0.78rem; color: #818cf8;"></i>
                                <span>Portal Login Civitas / Petugas</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('public.register_vehicle') }}" class="footer-link">
                                <i class="fa-solid fa-id-card" style="font-size: 0.78rem; color: #22d3ee;"></i>
                                <span>Registrasi Kendaraan Baru</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('public.slots') }}" class="footer-link">
                                <i class="fa-solid fa-gauge-high" style="font-size: 0.78rem; color: #34d399;"></i>
                                <span>Pantau Ketersediaan Slot</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('security.gate') }}" class="footer-link">
                                <i class="fa-solid fa-shield-halved" style="font-size: 0.78rem; color: #fbbf24;"></i>
                                <span>Pos Keamanan Gerbang</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Bottom Copyright Bar -->
            <div class="pt-4 mt-2 d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 text-center text-md-start" style="border-top: 1px solid rgba(148, 163, 184, 0.12);">
                <p class="mb-0" style="color: #94a3b8; font-size: 0.82rem;">
                    &copy; 2026 <strong style="color: #f8fafc;">SIBER-GATE</strong> UINSSC. Seluruh Hak Cipta Dilindungi.
                </p>
                <p class="mb-0" style="color: #94a3b8; font-size: 0.82rem;">
                    Sistem Gerbang &amp; Parkir Pintar &bull; UIN Siber Syekh Nurjati Cirebon
                </p>
            </div>
        </div>
    </footer>

    <!-- Toast Alert Realtime Notifikasi Gerbang -->
    <div class="position-fixed top-0 end-0 p-3" style="z-index: 1090;">
        <div id="gateLiveToast" class="toast align-items-center text-white border-0 shadow-lg" role="alert" aria-live="assertive" aria-atomic="true" style="background: #131a2a; border: 1px solid rgba(99, 102, 241, 0.4) !important; border-radius: 14px; min-width: 320px;">
            <div class="d-flex p-2">
                <div class="toast-body d-flex align-items-center gap-3 w-100" id="gateToastBody">
                    <i class="fa-solid fa-bell text-warning fs-4"></i>
                    <div>
                        <strong class="d-block text-white mb-0" style="font-size: 0.85rem;">SIBER-GATE Notifikasi</strong>
                        <span class="small text-secondary" style="font-size: 0.78rem;" id="gateToastMsg">Notifikasi aktif.</span>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Polling Slot Real-time, Check Civitas JS, & Notifikasi Gerbang Publik -->
    <script>
        // ==========================================
        // 1. POLLING KONDISI SLOT PARKIR
        // ==========================================
        function fetchLiveStatus() {
            fetch("{{ url('/api/v1/slots/status') }}")
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'success') {
                        document.getElementById('clockStatus').innerText = data.time + ' WIB';
                        const q = data.quota;

                        document.getElementById('kpiSisaMotor').innerText = q.sisa_motor;
                        document.getElementById('kpiSisaMobil').innerText = q.sisa_mobil;
                        document.getElementById('kpiTotalSisa').innerText = q.total_sisa;

                        // Motor display
                        document.getElementById('countMotor').innerText = q.terisi_motor;
                        document.getElementById('availMotor').innerText = q.sisa_motor;
                        document.getElementById('pctTextMotor').innerText = q.persen_motor + '%';
                        document.getElementById('barMotor').style.width = q.persen_motor + '%';
                        document.getElementById('badgeMotor').innerText = q.persen_motor + '% Terisi';
                        document.getElementById('badgeMotor').className = 'badge px-3 py-2 fw-bold fs-6 font-mono bg-' + q.badge_motor;

                        // Mobil display
                        document.getElementById('countMobil').innerText = q.terisi_mobil;
                        document.getElementById('availMobil').innerText = q.sisa_mobil;
                        document.getElementById('pctTextMobil').innerText = q.persen_mobil + '%';
                        document.getElementById('barMobil').style.width = q.persen_mobil + '%';
                        document.getElementById('badgeMobil').innerText = q.persen_mobil + '% Terisi';
                        document.getElementById('badgeMobil').className = 'badge px-3 py-2 fw-bold fs-6 font-mono bg-' + q.badge_mobil;
                    }
                })
                .catch(err => console.error(err));
        }

        setInterval(fetchLiveStatus, 4000);
        fetchLiveStatus();

        // ==========================================
        // 2. CEK IDENTITAS CIVITAS
        // ==========================================
        function doCheckCivitas() {
            const input = document.getElementById('inputCheckCivitas').value.trim();
            if (!input) {
                alert('Silakan ketik NIM, NIP, atau data QR terlebih dahulu.');
                return;
            }

            const btnText = document.getElementById('btnCheckText');
            const spinner = document.getElementById('btnCheckSpinner');
            const resultBox = document.getElementById('checkResultBox');

            btnText.innerText = 'Memeriksa...';
            spinner.classList.remove('d-none');

            fetch("{{ url('/api/v1/check-civitas') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({ nim_nip: input })
            })
            .then(res => res.json())
            .then(data => {
                resultBox.classList.remove('d-none');
                if (data.status === 'not_found' || data.status === 'error') {
                    resultBox.innerHTML = `
                        <div class="d-flex align-items-center gap-3">
                            <div class="p-3 rounded-circle" style="background: rgba(239, 68, 68, 0.15); color: #fca5a5;">
                                <i class="fa-solid fa-circle-xmark fs-2"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold text-white mb-1">Data Tidak Ditemukan</h5>
                                <p class="text-secondary small mb-2">${data.message}</p>
                                <a href="#registrasi" class="btn btn-warning btn-sm rounded-pill fw-bold text-dark btn-touch" style="min-height: 38px;">
                                    <i class="fa-solid fa-plus me-1"></i> Daftarkan Kendaraan Anda Sekarang
                                </a>
                            </div>
                        </div>
                    `;
                } else if (data.status === 'found') {
                    const badgeVerif = data.is_verified 
                        ? `<span class="badge" style="background: rgba(16, 185, 129, 0.15); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.3);"><i class="fa-solid fa-circle-check me-1"></i> ID Terverifikasi</span>` 
                        : `<span class="badge" style="background: rgba(245, 158, 11, 0.15); color: #fbbf24; border: 1px solid rgba(245, 158, 11, 0.3);"><i class="fa-solid fa-clock me-1"></i> Menunggu Verifikasi Admin</span>`;

                    let vehiclesHtml = '';
                    if (data.vehicles && data.vehicles.length > 0) {
                        vehiclesHtml = data.vehicles.map(v => `
                            <span class="badge-plate me-1 mb-1 p-2">
                                ${v.plat_nomor} (${v.jenis_kendaraan}) ${v.is_primary ? '<span class="text-warning">&#9733; Utama</span>' : ''}
                            </span>
                        `).join('');
                    } else {
                        vehiclesHtml = '<span class="text-muted small">Belum ada kendaraan terdaftar</span>';
                    }

                    const parkedStatus = data.is_parked 
                        ? `<div class="p-3 rounded-3 mt-3" style="background: rgba(16, 185, 129, 0.12); border: 1px solid rgba(16, 185, 129, 0.25); color: #34d399;">
                                <i class="fa-solid fa-square-parking me-1"></i> <strong>Sedang Berada di Dalam Parkir</strong> (Plat: <span class="font-mono">${data.parked_info.plat_nomor}</span> &bull; Masuk: <span class="font-mono">${data.parked_info.waktu_masuk}</span> &bull; <span class="font-mono">${data.parked_info.durasi}</span>).
                           </div>`
                        : `<div class="p-3 rounded-3 mt-3 text-light" style="background: rgba(148, 163, 184, 0.08); border: 1px solid rgba(148, 163, 184, 0.15);">
                                <i class="fa-solid fa-circle-info me-1" style="color: #38bdf8;"></i> Kendaraan saat ini <strong>berada di luar area kampus</strong>.
                           </div>`;

                    resultBox.innerHTML = `
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h5 class="fw-bold text-white mb-0">${data.nama_lengkap}</h5>
                                <span class="badge bg-warning text-dark font-mono">${data.nim_nip}</span>
                                <span class="badge" style="background: rgba(99, 102, 241, 0.25); color: #a5b4fc;">${data.role}</span>
                            </div>
                            <div>${badgeVerif}</div>
                        </div>
                        <div class="small text-secondary mb-2">Kendaraan Terdaftar:</div>
                        <div class="mb-2">${vehiclesHtml}</div>
                        ${parkedStatus}
                        <div class="mt-3 pt-3 border-top" style="border-color: var(--border-subtle) !important;">
                            <button type="button" class="btn btn-sm rounded-pill fw-bold text-white w-100 btn-touch" onclick="enableGateNotification('${data.nim_nip}')" style="background: linear-gradient(135deg, #6366f1, #06b6d4); border: none; min-height: 42px;">
                                <i class="fa-solid fa-bell me-1"></i> Aktifkan Notifikasi Masuk/Keluar Gerbang untuk ID Ini
                            </button>
                        </div>
                    `;
                }
            })
            .catch(err => {
                alert('Terjadi kesalahan saat memeriksa data.');
            })
            .finally(() => {
                btnText.innerText = 'Periksa ID';
                spinner.classList.add('d-none');
            });
        }

        document.getElementById('inputCheckCivitas').addEventListener('keypress', function (e) {
            if (e.key === 'Enter') {
                doCheckCivitas();
            }
        });

        // ==========================================
        // 3. FITUR NOTIFIKASI GERBANG TANPA LOGIN
        // ==========================================
        let trackedNim = localStorage.getItem('sibergate_tracked_nim') || null;
        let lastSeenLogKey = localStorage.getItem('sibergate_last_log_key') || null;

        function updateNotifUI() {
            const banner = document.getElementById('trackedNotifBanner');
            const display = document.getElementById('trackedNimDisplay');
            if (trackedNim) {
                display.innerText = trackedNim;
                banner.classList.remove('d-none');
                banner.classList.add('d-flex');
            } else {
                banner.classList.add('d-none');
                banner.classList.remove('d-flex');
            }
        }

        async function requestNotificationPermission() {
            if (!("Notification" in window)) {
                return false;
            }
            if (Notification.permission === "granted") {
                return true;
            }
            if (Notification.permission !== "denied") {
                const permission = await Notification.requestPermission();
                return permission === "granted";
            }
            return false;
        }

        async function enableGateNotification(nim) {
            if (!nim) return;
            const granted = await requestNotificationPermission();
            trackedNim = nim.trim();
            localStorage.setItem('sibergate_tracked_nim', trackedNim);
            updateNotifUI();

            showInAppToast(`Pemantauan gerbang aktif untuk ID ${trackedNim}. Notifikasi akan muncul saat kendaraan Anda masuk atau keluar.`, true);

            if (granted) {
                try {
                    new Notification("SIBER-GATE: Notifikasi Gerbang Aktif", {
                        body: `Sistem sedang memantau transaksi keluar/masuk untuk NIM/NIP ${trackedNim}.`,
                        icon: "{{ asset('images/icon-192x192.png') }}"
                    });
                } catch (e) {}
            }

            // Langsung periksa status awal agar tidak memicu notifikasi palsu di detik ke-0
            pollTrackedNim(true);
        }

        function enableGateNotificationFromInput() {
            const inputVal = document.getElementById('inputCheckCivitas').value.trim();
            if (!inputVal) {
                alert('Silakan ketik NIM atau NIP Anda pada kolom pencarian terlebih dahulu.');
                document.getElementById('inputCheckCivitas').focus();
                return;
            }
            const nimOnly = inputVal.includes('_') ? inputVal.split('_')[0].trim() : inputVal;
            enableGateNotification(nimOnly);
        }

        function disableGateNotification() {
            localStorage.removeItem('sibergate_tracked_nim');
            localStorage.removeItem('sibergate_last_log_key');
            trackedNim = null;
            lastSeenLogKey = null;
            updateNotifUI();
            showInAppToast("Notifikasi gerbang telah dinonaktifkan.", false);
        }

        function showInAppToast(message, isSuccess = true) {
            const toastEl = document.getElementById('gateLiveToast');
            const bodyEl = document.getElementById('gateToastBody');
            const icon = isSuccess ? '<i class="fa-solid fa-circle-check fs-4 text-success"></i>' : '<i class="fa-solid fa-bell-slash fs-4 text-warning"></i>';
            bodyEl.innerHTML = `
                ${icon}
                <div>
                    <strong class="d-block text-white mb-0" style="font-size: 0.85rem;">SIBER-GATE Notifikasi</strong>
                    <span class="small text-secondary" style="font-size: 0.78rem;">${message}</span>
                </div>
            `;
            const toast = new bootstrap.Toast(toastEl, { delay: 6000 });
            toast.show();
        }

        function pollTrackedNim(isFirstCheck = false) {
            if (!trackedNim) return;

            fetch("{{ url('/api/v1/check-civitas') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({ nim_nip: trackedNim })
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'found' && data.latest_log) {
                    const log = data.latest_log;
                    const currentKey = `${log.id}_${log.status}`;

                    if (lastSeenLogKey && lastSeenLogKey !== currentKey && !isFirstCheck) {
                        lastSeenLogKey = currentKey;
                        localStorage.setItem('sibergate_last_log_key', currentKey);

                        const actionText = log.status === 'IN' ? 'MASUK' : 'KELUAR';
                        const notifTitle = `SIBER-GATE: Gerbang Kampus UINSSC`;
                        const notifBody = `Kendaraan Anda (${log.plat_nomor}) baru saja ${actionText} gerbang UINSSC (${log.waktu}).`;

                        // 1. Browser/PWA Notification
                        if ("Notification" in window && Notification.permission === "granted") {
                            try {
                                new Notification(notifTitle, {
                                    body: notifBody,
                                    icon: "{{ asset('images/icon-192x192.png') }}",
                                    badge: "{{ asset('images/icon-192x192.png') }}"
                                });
                            } catch (e) {
                                console.warn("Browser notification error:", e);
                            }
                        }

                        // 2. Alert Toast di Layar
                        showInAppToast(notifBody, log.status === 'IN');

                        // 3. Audio Chime (Zero-dependency Web Audio API)
                        try {
                            const ctx = new (window.AudioContext || window.webkitAudioContext)();
                            const osc = ctx.createOscillator();
                            const gain = ctx.createGain();
                            osc.connect(gain);
                            gain.connect(ctx.destination);
                            osc.type = 'sine';
                            osc.frequency.setValueAtTime(659.25, ctx.currentTime);
                            osc.frequency.setValueAtTime(880, ctx.currentTime + 0.12);
                            gain.gain.setValueAtTime(0.3, ctx.currentTime);
                            gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.5);
                            osc.start();
                            osc.stop(ctx.currentTime + 0.5);
                        } catch (e) {}

                    } else if (!lastSeenLogKey || isFirstCheck) {
                        lastSeenLogKey = currentKey;
                        localStorage.setItem('sibergate_last_log_key', currentKey);
                    }
                }
            })
            .catch(() => {});
        }

        // Polling tracking setiap 4 detik
        setInterval(() => {
            pollTrackedNim(false);
        }, 4000);

        document.addEventListener("DOMContentLoaded", () => {
            updateNotifUI();
            if (trackedNim) {
                pollTrackedNim(false);
            }
        });
    </script>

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
</body>
</html>
