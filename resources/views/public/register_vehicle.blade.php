<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIBER-GATE — Registrasi Kendaraan Civitas</title>
    <!-- PWA Meta & Manifest -->
    <meta name="theme-color" content="#6366f1">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="SIBER-GATE">
    <link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="icon" type="image/png" href="{{ asset('images/icon-192x192.png') }}">
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts: Plus Jakarta Sans & JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-midnight: #0b0f19;
            --surface-slate: #131a2a;
            --border-subtle: rgba(148, 163, 184, 0.14);
            --accent-indigo: #6366f1;
            --accent-cyan: #06b6d4;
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
            color: #f8fafc;
            min-height: 100vh;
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
        .font-mono {
            font-family: 'JetBrains Mono', monospace !important;
        }
        .text-cyan {
            color: #22d3ee !important;
        }
        .text-indigo {
            color: #818cf8 !important;
        }
        .header-gradient {
            background: rgba(11, 15, 25, 0.95);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border-subtle);
        }
        .container {
            padding-left: clamp(12px, 2.5vw, 20px) !important;
            padding-right: clamp(12px, 2.5vw, 20px) !important;
        }
        .form-card {
            background: var(--surface-slate);
            border: 1px solid var(--border-subtle);
            border-radius: clamp(16px, 3vw, 24px);
            padding: clamp(1.2rem, 3.5vw, 2.75rem) !important;
            box-shadow: 0 20px 40px -15px rgba(2, 6, 23, 0.7);
        }
        h4 {
            font-size: clamp(1.15rem, 2.5vw, 1.5rem) !important;
        }
        .form-control, .form-select {
            background-color: #0b0f19;
            border: 1px solid rgba(148, 163, 184, 0.18);
            color: #fff;
            min-height: 48px;
            border-radius: 12px;
            padding: 10px 14px;
            transition: all 0.2s ease;
        }
        .form-control:focus, .form-select:focus {
            background-color: #0b0f19;
            border-color: var(--accent-indigo);
            color: #fff;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.25);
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
        .form-control::placeholder {
            color: #94a3b8 !important;
            opacity: 1;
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
        .form-card .text-muted,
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
<body class="d-flex flex-column min-vh-100">

    <!-- Header Publik SIBER-GATE -->
    <header class="header-gradient py-3 sticky-top">
        <div class="container d-flex justify-content-between align-items-center" style="max-width: 1240px;">
            <a href="{{ route('home') }}" class="text-decoration-none">
                <x-brand-logo size="md" />
            </a>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('public.slots') }}" class="btn btn-outline-light btn-sm rounded-pill px-3 fw-semibold btn-touch" style="min-height: 40px; border-color: var(--border-subtle); color: #cbd5e1;">
                    <i class="fa-solid fa-gauge-high me-1"></i> Kondisi Slot
                </a>
                <a href="{{ route('login') }}" class="btn btn-gradient-indigo btn-sm rounded-pill px-3 fw-bold btn-touch" style="min-height: 40px;">
                    <i class="fa-solid fa-right-to-bracket me-1"></i> Login
                </a>
            </div>
        </div>
    </header>

    <main class="container py-4 py-md-5 flex-grow-1" style="max-width: 900px;">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="card form-card p-4 p-md-5">
                    <div class="d-flex align-items-center gap-3 mb-4 border-bottom border-secondary border-opacity-10 pb-3">
                        <a href="{{ route('home') }}" class="btn btn-outline-light btn-sm rounded-circle" style="width: 44px; height: 44px; display: flex; align-items: center; justify-content: center; border-color: var(--border-subtle); color: #cbd5e1;">
                            <i class="fa-solid fa-arrow-left"></i>
                        </a>
                        <div>
                            <div class="d-flex align-items-center gap-2">
                                <h4 class="fw-bold mb-0 text-white">Registrasi Civitas &amp; Kendaraan</h4>
                                <span class="badge font-mono" style="background: rgba(99, 102, 241, 0.2); color: #a5b4fc; border: 1px solid rgba(99, 102, 241, 0.3);">SIBER-GATE</span>
                            </div>
                            <p class="text-secondary small mb-0">UINSSC &bull; Sistem Akses Gerbang Otomatis &amp; Parkir Terpadu</p>
                        </div>
                    </div>

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show border-0 mb-4" role="alert" style="background: rgba(244, 63, 94, 0.15); color: #fb7185; border-left: 4px solid #f43f5e !important;">
                            <i class="fa-solid fa-circle-exclamation me-1"></i> {{ session('error') }}
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show border-0 mb-4 small" role="alert" style="background: rgba(244, 63, 94, 0.15); color: #fb7185; border-left: 4px solid #f43f5e !important;">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('public.submit_vehicle') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-12">
                                <h6 class="fw-bold mb-2" style="color: #a5b4fc;"><i class="fa-solid fa-user me-1"></i> Data Identitas Civitas</h6>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small text-secondary">Nama Lengkap</label>
                                <input type="text" name="nama_lengkap" class="form-control" placeholder="Contoh: Muhammad Jibril Judex" value="{{ old('nama_lengkap') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small text-secondary">NIM / NIP (Sesuai ID Card)</label>
                                <input type="text" name="nim_nip" class="form-control font-mono" placeholder="Contoh: 2388010051" value="{{ old('nim_nip') }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small text-secondary">Peran (Role)</label>
                                <select name="role" class="form-select" required>
                                    <option value="mahasiswa" {{ old('role') == 'mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
                                    <option value="dosen" {{ old('role') == 'dosen' ? 'selected' : '' }}>Dosen</option>
                                    <option value="staff" {{ old('role') == 'staff' ? 'selected' : '' }}>Staff / Tenaga Kependidikan</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small text-secondary">Email Kampus / Aktif</label>
                                <input type="email" name="email" class="form-control" placeholder="nama@uinssc.ac.id" value="{{ old('email') }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small text-secondary">Nomor WhatsApp / HP</label>
                                <input type="text" name="phone_number" class="form-control font-mono" placeholder="0821xxxxxxxx" value="{{ old('phone_number') }}" required>
                            </div>

                            <div class="col-12 mt-4">
                                <h6 class="fw-bold mb-2" style="color: #a5b4fc;"><i class="fa-solid fa-car-side me-1"></i> Data Kendaraan Utama</h6>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small text-secondary">Nomor Plat Polisi</label>
                                <input type="text" name="plat_nomor" class="form-control text-uppercase fw-bold font-mono" placeholder="Contoh: E 5678 SS" value="{{ old('plat_nomor') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small text-secondary">Jenis Kendaraan</label>
                                <select name="jenis_kendaraan" class="form-select" required>
                                    <option value="motor" {{ old('jenis_kendaraan') == 'motor' ? 'selected' : '' }}>Sepeda Motor</option>
                                    <option value="mobil" {{ old('jenis_kendaraan') == 'mobil' ? 'selected' : '' }}>Mobil</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small text-secondary">Merk / Tipe Kendaraan</label>
                                <input type="text" name="brand_model" class="form-control" placeholder="Contoh: Honda Vario 160 / Avanza" value="{{ old('brand_model') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small text-secondary">Warna Kendaraan</label>
                                <input type="text" name="color" class="form-control" placeholder="Contoh: Hitam / Putih" value="{{ old('color') }}" required>
                            </div>

                            <div class="col-12 mt-4">
                                <button type="submit" class="btn btn-gradient-indigo w-100 py-3 fw-bold rounded-pill shadow btn-touch" style="font-size: 1rem;">
                                    <i class="fa-solid fa-paper-plane me-2"></i> Kirim Pendaftaran Kendaraan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer-modern pt-5 pb-4 mt-auto">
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
                            <a href="{{ route('home') }}#beranda" class="footer-link">Beranda</a>
                        </li>
                        <li>
                            <a href="{{ route('home') }}#slot-parkir" class="footer-link">Kondisi Slot</a>
                        </li>
                        <li>
                            <a href="{{ route('home') }}#cek-civitas" class="footer-link">Cek Status ID</a>
                        </li>
                        <li>
                            <a href="{{ route('home') }}#cara-kerja" class="footer-link">Cara Kerja Sistem</a>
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
