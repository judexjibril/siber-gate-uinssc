<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk | SIBER-GATE — Sistem Gerbang & Parkir QR UINSSC</title>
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
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    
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
            background-image: 
                radial-gradient(circle at 15% 20%, rgba(99, 102, 241, 0.12) 0%, transparent 40%),
                radial-gradient(circle at 85% 25%, rgba(6, 182, 212, 0.10) 0%, transparent 45%),
                radial-gradient(circle at 50% 85%, rgba(99, 102, 241, 0.08) 0%, transparent 50%);
            min-height: 100vh;
            color: var(--text-heading);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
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

        /* Fluid Typography & Container scaling with clamp() */
        .display-5 {
            font-size: clamp(1.75rem, 3.8vw, 3rem) !important;
        }

        .fs-5 {
            font-size: clamp(1rem, 2vw, 1.25rem) !important;
        }

        .auth-card {
            background: var(--surface-slate);
            border: 1px solid var(--border-subtle);
            border-radius: clamp(16px, 3vw, 24px);
            padding: clamp(1.1rem, 3.2vw, 2.5rem);
            box-shadow: 0 20px 40px -15px rgba(2, 6, 23, 0.7);
            max-width: 100%;
            width: 100%;
        }

        @media (max-width: 576px) {
            .mode-tab-btn {
                font-size: clamp(0.72rem, 2vw, 0.8rem) !important;
                padding: 8px 6px !important;
                min-height: 44px;
            }
            .demo-chip {
                padding: 6px 4px !important;
                min-height: 52px;
                display: flex;
                flex-direction: column;
                justify-content: center;
                align-items: center;
            }
            .demo-chip span {
                font-size: 0.68rem !important;
            }
        }

        .font-mono {
            font-family: 'JetBrains Mono', monospace;
        }

        .brand-badge {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, #6366f1, #06b6d4);
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 20px rgba(99, 102, 241, 0.35);
        }

        .hero-preview-card {
            background: linear-gradient(180deg, #131a2a 0%, #0d1320 100%);
            border: 1px solid var(--border-subtle);
            border-radius: 20px;
            overflow: hidden;
            position: relative;
        }

        .benefit-card {
            background: var(--surface-slate);
            border: 1px solid var(--border-subtle);
            border-radius: 16px;
            padding: 14px 16px;
            transition: all 0.25s ease;
        }

        .benefit-card:hover {
            transform: translateY(-3px);
            border-color: rgba(99, 102, 241, 0.35);
            box-shadow: 0 10px 24px -4px rgba(2, 6, 23, 0.6);
        }

        .benefit-icon-wrap {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: rgba(99, 102, 241, 0.15);
            color: #818cf8;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: all 0.25s ease;
        }

        .benefit-card:hover .benefit-icon-wrap {
            background: linear-gradient(135deg, #6366f1, #06b6d4);
            color: #ffffff;
            transform: scale(1.05);
        }

        /* Mode Selector Pills */
        .mode-switch-wrap {
            background: #090e1a;
            border: 1px solid var(--border-subtle);
            border-radius: 50px;
            padding: 4px;
            display: flex;
            gap: 4px;
        }

        .mode-tab-btn {
            border: none;
            background: transparent;
            color: var(--text-body);
            border-radius: 50px;
            font-size: 0.84rem;
            font-weight: 700;
            padding: 8px 16px;
            transition: all 0.2s ease;
            flex: 1;
            text-align: center;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            cursor: pointer;
        }

        .mode-tab-btn.active {
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            color: #ffffff;
            box-shadow: 0 4px 14px rgba(99, 102, 241, 0.4);
        }

        /* Form Inputs */
        .form-control-midnight {
            background-color: #0b0f19;
            border: 1px solid rgba(148, 163, 184, 0.18);
            color: #f8fafc;
            min-height: 48px;
            font-size: 0.95rem;
            border-radius: 12px;
            padding: 10px 14px;
            transition: all 0.2s ease;
        }

        .form-control-midnight:focus {
            background-color: #0b0f19;
            border-color: var(--accent-indigo);
            color: #ffffff;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
        }

        .form-control-midnight::placeholder {
            color: var(--text-muted);
        }

        .input-group-text-midnight {
            background-color: #0b0f19;
            border: 1px solid rgba(148, 163, 184, 0.18);
            border-right: none;
            color: var(--text-muted);
            border-radius: 12px 0 0 12px;
            padding-left: 16px;
            padding-right: 14px;
        }

        .btn-toggle-pw {
            background-color: #0b0f19;
            border: 1px solid rgba(148, 163, 184, 0.18);
            border-left: none;
            color: var(--text-muted);
            border-radius: 0 12px 12px 0;
            padding: 0 16px;
            cursor: pointer;
            transition: color 0.2s;
        }

        .btn-toggle-pw:hover {
            color: var(--accent-cyan);
        }

        /* Submit Button */
        .btn-primary-indigo {
            background: linear-gradient(135deg, #6366f1 0%, #4f46e5 50%, #06b6d4 100%);
            border: none;
            color: #ffffff;
            min-height: 48px;
            font-size: 0.95rem;
            font-weight: 700;
            border-radius: 12px;
            transition: all 0.2s ease;
            box-shadow: 0 8px 24px -4px rgba(99, 102, 241, 0.4);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-primary-indigo:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px -4px rgba(99, 102, 241, 0.55);
            color: #ffffff;
        }

        .btn-primary-indigo:active {
            transform: translateY(0);
        }

        /* Demo Selector Pills */
        .demo-chip {
            background: #0d1424;
            border: 1px solid var(--border-subtle);
            border-radius: 12px;
            padding: 8px 10px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .demo-chip:hover {
            transform: translateY(-2px);
            background: #172033;
            border-color: rgba(99, 102, 241, 0.4);
        }

        .pulse-live {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: #10b981;
            box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
            animation: pulse-ring 1.8s infinite;
        }

        @keyframes pulse-ring {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
            70% { transform: scale(1); box-shadow: 0 0 0 8px rgba(16, 185, 129, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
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
        .auth-card .text-muted,
        .hero-preview-card .text-muted,
        .benefit-card .text-muted,
        .table .text-muted,
        label + .text-muted,
        [style*="#64748b"] {
            color: #94a3b8 !important;
            opacity: 1 !important;
        }
    </style>
</head>
<body>

    <!-- Navigasi Minimalis Atas -->
    <header class="py-3 px-4">
        <div class="container-fluid" style="max-width: 1240px;">
            <div class="d-flex justify-content-between align-items-center">
                <a href="{{ route('home') }}" class="text-decoration-none">
                    <x-brand-logo size="sm" />
                </a>
                <div>
                    <a href="{{ route('home') }}" class="btn btn-outline-light btn-sm rounded-pill px-3 fw-semibold" style="border-color: var(--border-subtle); color: var(--text-body);">
                        <i class="fa-solid fa-arrow-left me-1"></i> Beranda Publik
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Konten Utama: Split Screen Ergonomis -->
    <main class="flex-grow-1 d-flex align-items-center py-4">
        <div class="container" style="max-width: 1240px;">
            <div class="row g-4 g-lg-5 align-items-center">
                
                <!-- KOLOM KIRI (7 Kolom): Branding, Value Proposition, & Hero Showcase -->
                <div class="col-lg-7 d-none d-lg-block">
                    <div class="pe-xl-4">
                        <div class="d-inline-flex align-items-center gap-2 px-3 py-1.5 rounded-pill mb-3" style="background: rgba(99, 102, 241, 0.12); border: 1px solid rgba(99, 102, 241, 0.25);">
                            <span class="pulse-live"></span>
                            <span class="small fw-bold" style="color: #a5b4fc; font-size: 0.78rem;">SISTEM AKSES GERBANG DIGITAL KAMPUS</span>
                        </div>

                        <h1 class="display-5 fw-black text-white mb-2" style="font-weight: 800; letter-spacing: -0.02em;">
                            SIBER<span style="background: linear-gradient(135deg, #6366f1, #06b6d4); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">-GATE</span>
                        </h1>

                        <h2 class="fs-5 fw-bold mb-3" style="color: #cbd5e1;">
                            Smart Campus Parking &amp; Barrier Gate QR Gateway
                        </h2>

                        <p class="mb-4" style="color: var(--text-body); max-width: 580px; font-size: 0.95rem; line-height: 1.6;">
                            Media terintegrasi pemantauan ketersediaan slot parkir Motor &amp; Mobil secara real-time dan kontrol otomatis palang gerbang kampus berbasis Scan QR Code KTM / ID Digital civitas UINSSC.
                        </p>

                        <!-- Hero Preview Box (Visual Showcase Gerbang) -->
                        <div class="hero-preview-card p-4 mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge" style="background: rgba(99, 102, 241, 0.2); color: #818cf8; border: 1px solid rgba(99, 102, 241, 0.3);">
                                        <i class="fa-solid fa-microchip me-1"></i> IOT CONTROLLER ACTIVE
                                    </span>
                                    <span class="badge" style="background: rgba(6, 182, 212, 0.15); color: #22d3ee;">
                                        <i class="fa-solid fa-bolt me-1"></i> SUB-SECOND LATENCY
                                    </span>
                                </div>
                                <span class="small font-mono" style="color: #94a3b8; font-size: 0.75rem;">UINSSC &bull; CIREBON</span>
                            </div>

                            <div class="row g-3">
                                <div class="col-6">
                                    <div class="p-3 rounded-3" style="background: rgba(11, 15, 25, 0.7); border: 1px solid rgba(148, 163, 184, 0.1);">
                                        <small class="d-block text-secondary mb-1" style="font-size: 0.72rem;">AREA SEPEDA MOTOR</small>
                                        <div class="d-flex align-items-baseline gap-2">
                                            <span class="fs-4 fw-bold font-mono text-warning">TERSEDIA</span>
                                            <small class="text-muted font-mono">Live Sync</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-3 rounded-3" style="background: rgba(11, 15, 25, 0.7); border: 1px solid rgba(148, 163, 184, 0.1);">
                                        <small class="d-block text-secondary mb-1" style="font-size: 0.72rem;">AREA MOBIL &amp; TAMU</small>
                                        <div class="d-flex align-items-baseline gap-2">
                                            <span class="fs-4 fw-bold font-mono text-info">TERSEDIA</span>
                                            <small class="text-muted font-mono">Real-Time</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 3 Kartu Nilai Layanan (Benefit Cards) -->
                        <div class="row g-2.5">
                            <div class="col-4">
                                <div class="benefit-card h-100">
                                    <div class="d-flex align-items-center gap-2 mb-1">
                                        <div class="benefit-icon-wrap">
                                            <i class="fa-solid fa-qrcode fs-6"></i>
                                        </div>
                                        <h6 class="fw-bold mb-0 text-white" style="font-size: 0.85rem;">Scan QR Instan</h6>
                                    </div>
                                    <small class="d-block" style="color: var(--text-muted); font-size: 0.75rem;">Deteksi sub-detik kamera web</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="benefit-card h-100">
                                    <div class="d-flex align-items-center gap-2 mb-1">
                                        <div class="benefit-icon-wrap">
                                            <i class="fa-solid fa-square-parking fs-6"></i>
                                        </div>
                                        <h6 class="fw-bold mb-0 text-white" style="font-size: 0.85rem;">Kapasitas Live</h6>
                                    </div>
                                    <small class="d-block" style="color: var(--text-muted); font-size: 0.75rem;">Presisi hitungan slot 24/7</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="benefit-card h-100">
                                    <div class="d-flex align-items-center gap-2 mb-1">
                                        <div class="benefit-icon-wrap">
                                            <i class="fa-solid fa-road-barrier fs-6"></i>
                                        </div>
                                        <h6 class="fw-bold mb-0 text-white" style="font-size: 0.85rem;">Palang Otomatis</h6>
                                    </div>
                                    <small class="d-block" style="color: var(--text-muted); font-size: 0.75rem;">Sinyal relay &amp; loop detector</small>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- KOLOM KANAN (5 Kolom): Formulir Login Dual-Mode & Akses Cepat Demo -->
                <div class="col-lg-5">
                    <div class="auth-card p-3 p-sm-4 p-md-5">
                        <div class="text-center mb-4">
                            <div class="mb-3 d-flex justify-content-center">
                                <x-brand-logo size="lg" :showWordmark="false" />
                            </div>
                            <h3 class="fw-bold text-white mb-0" style="font-size: 1.35rem;">
                                Masuk ke SIBER-GATE
                            </h3>
                        </div>

                        <!-- TAB SELECTOR MODE: Civitas (NIM/NIP Tanpa Sandi) vs Petugas -->
                        <div class="mode-switch-wrap mb-4">
                            <button type="button" class="mode-tab-btn active" id="tabCivitasBtn" onclick="switchLoginMode('civitas')">
                                <i class="fa-solid fa-graduation-cap"></i>
                                <span>Civitas (NIM/NIP)</span>
                            </button>
                            <button type="button" class="mode-tab-btn" id="tabPetugasBtn" onclick="switchLoginMode('petugas')">
                                <i class="fa-solid fa-shield-halved"></i>
                                <span>Petugas (Admin/Security)</span>
                            </button>
                        </div>

                        @if($errors->any())
                            <div class="alert alert-danger py-2 px-3 small rounded-3 border-0 mb-3" style="background-color: rgba(239, 68, 68, 0.15); color: #fca5a5; border-left: 4px solid #ef4444 !important;">
                                <i class="fa-solid fa-circle-exclamation me-1"></i> {{ $errors->first() }}
                            </div>
                        @endif

                        <!-- FORM 1: LOGIN CIVITAS (CUKUP NIM/NIP TANPA PASSWORD) -->
                        <form action="{{ route('login.post') }}" method="POST" id="civitasForm">
                            @csrf
                            <input type="hidden" name="login_type" value="civitas">
                            
                            <div class="mb-3">
                                <label class="form-label small fw-bold mb-1" style="color: #cbd5e1; font-size: 0.82rem;">
                                    NIM Mahasiswa / NIP Dosen / NIP Staff
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text input-group-text-midnight">
                                        <i class="fa-solid fa-id-card text-warning"></i>
                                    </span>
                                    <input type="text" name="nim_nip" id="nimInput" class="form-control form-control-midnight font-mono fw-bold" placeholder="Contoh: 2388010051" value="{{ old('nim_nip', '2388010051') }}" required style="border-radius: 0 12px 12px 0;">
                                </div>
                                <div class="d-flex align-items-center gap-1.5 mt-2" style="font-size: 0.76rem; color: #34d399;">
                                    <i class="fa-solid fa-circle-check"></i>
                                    <span>Akses instan tanpa kata sandi untuk seluruh Civitas UINSSC.</span>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary-indigo w-100 mb-3" id="btnSubmitCivitas">
                                <span>Masuk ke Portal Civitas</span>
                                <i class="fa-solid fa-arrow-right"></i>
                            </button>
                        </form>

                        <!-- FORM 2: LOGIN PETUGAS (EMAIL & PASSWORD WAJIB) -->
                        <form action="{{ route('login.post') }}" method="POST" id="petugasForm" class="d-none">
                            @csrf
                            <input type="hidden" name="login_type" value="petugas">
                            
                            <!-- Field Email -->
                            <div class="mb-3">
                                <label class="form-label small fw-bold mb-1" style="color: #cbd5e1; font-size: 0.82rem;">Email Petugas</label>
                                <div class="input-group">
                                    <span class="input-group-text input-group-text-midnight">
                                        <i class="fa-solid fa-envelope"></i>
                                    </span>
                                    <input type="email" name="email" id="emailInput" class="form-control form-control-midnight" placeholder="admin@uinssc.ac.id" value="{{ old('email', 'admin@uinssc.ac.id') }}" style="border-radius: 0 12px 12px 0;">
                                </div>
                            </div>

                            <!-- Field Password -->
                            <div class="mb-3">
                                <label class="form-label small fw-bold mb-1" style="color: #cbd5e1; font-size: 0.82rem;">Kata Sandi</label>
                                <div class="input-group">
                                    <span class="input-group-text input-group-text-midnight">
                                        <i class="fa-solid fa-lock"></i>
                                    </span>
                                    <input type="password" name="password" id="passwordInput" class="form-control form-control-midnight" placeholder="Masukkan kata sandi" value="password" style="border-radius: 0;">
                                    <button type="button" class="btn-toggle-pw" onclick="togglePasswordVisibility()" title="Tampilkan / Sembunyikan Password">
                                        <i class="fa-solid fa-eye" id="togglePwIcon"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Remember Me -->
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="form-check">
                                    <input type="checkbox" name="remember" class="form-check-input" id="rememberMe" style="background-color: #0b0f19; border-color: rgba(148, 163, 184, 0.3);">
                                    <label class="form-check-label small" for="rememberMe" style="color: var(--text-body); font-size: 0.8rem;">Ingat Sesi</label>
                                </div>
                                <div class="d-flex align-items-center gap-1.5" style="color: #818cf8; font-size: 0.75rem;">
                                    <i class="fa-solid fa-shield-cat"></i>
                                    <span class="fw-semibold">Portal Petugas Terproteksi</span>
                                </div>
                            </div>

                            <!-- Tombol Submit Petugas -->
                            <button type="submit" class="btn btn-primary-indigo w-100 mb-3" id="btnSubmitPetugas">
                                <span>Masuk sebagai Petugas</span>
                                <i class="fa-solid fa-arrow-right"></i>
                            </button>
                        </form>

                        <!-- Akses Cepat Akun Demo (1-Klik Isi & Masuk) -->
                        <div class="pt-3 border-top mt-2" style="border-color: var(--border-subtle) !important;">
                            <div class="d-flex justify-content-between align-items-center mb-2 px-1">
                                <span class="small fw-bold" style="color: #a5b4fc; font-size: 0.75rem;">
                                    <i class="fa-solid fa-bolt me-1 text-warning"></i> Akses Cepat Demo:
                                </span>
                                <span class="small" style="color: var(--text-muted); font-size: 0.7rem;">1-Klik Langsung Masuk</span>
                            </div>
                            
                            <div class="row g-2">
                                <div class="col-4">
                                    <div class="demo-chip text-center p-2" onclick="setDemoCivitas('2388010051')" title="Klik untuk masuk langsung sebagai Mahasiswa">
                                        <span class="badge font-mono d-block mb-1" style="background: rgba(99, 102, 241, 0.25); color: #a5b4fc; font-size: 0.62rem;">CIVITAS</span>
                                        <span class="d-block text-white fw-bold text-truncate" style="font-size: 0.72rem;">M. Jibril</span>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="demo-chip text-center p-2" onclick="setDemoPetugas('admin@uinssc.ac.id', 'password')" title="Klik untuk isi demo Admin">
                                        <span class="badge font-mono d-block mb-1" style="background: rgba(239, 68, 68, 0.2); color: #fca5a5; font-size: 0.62rem;">ADMIN</span>
                                        <span class="d-block text-white fw-bold text-truncate" style="font-size: 0.72rem;">Admin</span>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="demo-chip text-center p-2" onclick="setDemoPetugas('security@uinssc.ac.id', 'password')" title="Klik untuk isi demo Security">
                                        <span class="badge font-mono d-block mb-1" style="background: rgba(245, 158, 11, 0.2); color: #fde047; font-size: 0.62rem;">SECURITY</span>
                                        <span class="d-block text-white fw-bold text-truncate" style="font-size: 0.72rem;">Security</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </main>

    <!-- Footer Minimalis -->
    <footer class="py-3 px-4 border-top text-center" style="border-color: var(--border-subtle) !important;">
        <div class="container-fluid" style="max-width: 1240px;">
            <p class="mb-0 small" style="color: var(--text-muted); font-size: 0.78rem;">
                &copy; 2026 <strong>SIBER-GATE</strong> &bull; UIN Siber Syekh Nurjati Cirebon
            </p>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Interaksi Dual-Mode & Demo Fast Login -->
    <script>
        function switchLoginMode(mode) {
            const civitasBtn = document.getElementById('tabCivitasBtn');
            const petugasBtn = document.getElementById('tabPetugasBtn');
            const civitasForm = document.getElementById('civitasForm');
            const petugasForm = document.getElementById('petugasForm');

            if (mode === 'civitas') {
                civitasBtn.classList.add('active');
                petugasBtn.classList.remove('active');
                civitasForm.classList.remove('d-none');
                petugasForm.classList.add('d-none');
                document.getElementById('nimInput').focus();
            } else {
                petugasBtn.classList.add('active');
                civitasBtn.classList.remove('active');
                petugasForm.classList.remove('d-none');
                civitasForm.classList.add('d-none');
                document.getElementById('emailInput').focus();
            }
        }

        // Demo Civitas: Beralih ke tab Civitas, isi NIM, dan auto-submit
        function setDemoCivitas(nim) {
            switchLoginMode('civitas');
            const nimInput = document.getElementById('nimInput');
            nimInput.value = nim;
            nimInput.style.borderColor = '#6366f1';
            
            // Otomatis submit form setelah animasi highlight 300ms
            setTimeout(() => {
                document.getElementById('civitasForm').submit();
            }, 300);
        }

        // Demo Petugas: Beralih ke tab Petugas, isi kredensial, dan auto-submit
        function setDemoPetugas(email, password) {
            switchLoginMode('petugas');
            const emailInput = document.getElementById('emailInput');
            const passwordInput = document.getElementById('passwordInput');
            emailInput.value = email;
            passwordInput.value = password;
            
            emailInput.style.borderColor = '#6366f1';
            passwordInput.style.borderColor = '#6366f1';

            // Otomatis submit form setelah animasi highlight 300ms
            setTimeout(() => {
                document.getElementById('petugasForm').submit();
            }, 300);
        }

        function togglePasswordVisibility() {
            const passInput = document.getElementById('passwordInput');
            const icon = document.getElementById('togglePwIcon');
            if (passInput.type === 'password') {
                passInput.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                passInput.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            @if($errors->has('email') || old('login_type') === 'petugas')
                switchLoginMode('petugas');
            @endif
        });
    </script>
</body>
</html>
