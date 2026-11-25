<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIBER-GATE — Ketersediaan Slot Parkir Real-time</title>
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
            --accent-cyan: #06b6d4;
            --accent-amber: #f59e0b;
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
        .container {
            padding-left: clamp(12px, 2.5vw, 20px) !important;
            padding-right: clamp(12px, 2.5vw, 20px) !important;
        }
        .header-gradient {
            background: rgba(11, 15, 25, 0.95);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border-subtle);
        }
        .slot-card {
            background: var(--surface-card);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid var(--border-subtle);
            border-radius: clamp(14px, 2.5vw, 18px);
            padding: clamp(1rem, 2.2vw, 1.5rem);
            transition: transform 0.25s, box-shadow 0.25s, border-color 0.25s;
        }
        .display-5 {
            font-size: clamp(2rem, 5vw, 3rem) !important;
        }
        h2 {
            font-size: clamp(1.35rem, 3.2vw, 2rem) !important;
        }
        .slot-card:hover {
            transform: translateY(-4px);
            border-color: rgba(99, 102, 241, 0.35);
            box-shadow: 0 16px 36px rgba(2, 6, 23, 0.7);
        }
        .pulse-indicator {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background-color: #10b981;
            box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
            animation: pulse 1.8s infinite;
        }
        @keyframes pulse {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
            70% { transform: scale(1); box-shadow: 0 0 0 8px rgba(16, 185, 129, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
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
        .slot-card .text-muted,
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
                <a href="{{ route('home') }}" class="btn btn-outline-light btn-sm rounded-pill px-3 fw-semibold btn-touch" style="min-height: 40px; border-color: var(--border-subtle); color: #cbd5e1;">
                    <i class="fa-solid fa-home me-1"></i> Beranda
                </a>
                <a href="{{ route('login') }}" class="btn btn-warning btn-sm rounded-pill px-3 fw-bold text-dark btn-touch" style="min-height: 40px;">
                    <i class="fa-solid fa-lock me-1"></i> Petugas
                </a>
            </div>
        </div>
    </header>

    <div class="container py-4 flex-grow-1" style="max-width: 1240px;">
        <!-- Live Status Bar -->
        <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom border-secondary border-opacity-10">
            <div class="d-flex align-items-center gap-2">
                <div class="pulse-indicator"></div>
                <span class="small text-secondary fw-semibold">PEMBARUAN OTOMATIS: <span id="lastUpdated" class="text-white font-mono">Memuat...</span></span>
            </div>
            <button class="btn btn-sm btn-outline-secondary rounded-pill py-1 px-3 text-white fw-semibold" onclick="refreshSlots()" style="border-color: var(--border-subtle);">
                <i class="fa-solid fa-rotate me-1" id="refreshIcon"></i> Refresh
            </button>
        </div>

        <!-- Total Overview Card Glassmorphism Midnight-Indigo -->
        <div class="card p-4 mb-4 border-0 text-white rounded-4 shadow" style="background: linear-gradient(135deg, rgba(99, 102, 241, 0.85), rgba(6, 182, 212, 0.85)); backdrop-filter: blur(16px);">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <span class="badge text-white mb-2 px-3 py-1 fw-bold font-mono" style="background: rgba(11, 15, 25, 0.4);">TOTAL KAPASITAS KAMPUS</span>
                    <h2 class="fw-bold mb-1"><span id="overviewAvailable" class="font-mono">{{ $quota->total_sisa }}</span> Slot Kosong</h2>
                    <p class="mb-0 small" style="color: #f1f5f9;">
                        Dari total <span id="overviewCapacity" class="font-mono fw-bold">{{ $quota->total_kapasitas }}</span> slot, sebanyak <span id="overviewParked" class="font-mono fw-bold">{{ $quota->total_terisi }}</span> kendaraan sedang berada di area parkir.
                    </p>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <div class="display-5 fw-bold text-warning font-mono" id="overviewPercentage">
                        {{ $quota->total_kapasitas > 0 ? round(($quota->total_terisi / $quota->total_kapasitas) * 100) : 0 }}%
                    </div>
                    <small style="color: #f1f5f9;">Tingkat Okupansi Total</small>
                </div>
            </div>
        </div>

        <!-- Per Area Cards (Motor vs Mobil) -->
        <h5 class="fw-bold mb-3 d-flex align-items-center gap-2 text-white">
            <i class="fa-solid fa-layer-group text-indigo" style="color: #818cf8;"></i> Kondisi Terpisah per Jenis Kendaraan
        </h5>

        <div class="row g-3">
            <!-- Motor -->
            <div class="col-md-6">
                <div class="card slot-card p-4 border-top border-warning border-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h5 class="fw-bold text-white mb-1">
                                <i class="fa-solid fa-motorcycle text-warning me-2"></i> Area Sepeda Motor
                            </h5>
                            <span class="badge bg-secondary text-uppercase small">Roda Dua &bull; Kapasitas {{ $quota->kapasitas_motor }} Unit</span>
                        </div>
                        <span class="badge bg-{{ $quota->status_motor_badge }} px-3 py-2 fw-bold font-mono" id="badgeMotor">
                            {{ $quota->persen_motor }}% Terisi
                        </span>
                    </div>

                    <div class="row text-center my-3 py-3 rounded-3" style="background: rgba(11, 15, 25, 0.6); border: 1px solid rgba(148, 163, 184, 0.1);">
                        <div class="col-4 border-end border-secondary border-opacity-25">
                            <div class="small text-secondary">Kapasitas</div>
                            <div class="fs-4 fw-bold font-mono text-white">{{ $quota->kapasitas_motor }}</div>
                        </div>
                        <div class="col-4 border-end border-secondary border-opacity-25">
                            <div class="small text-secondary">Terisi</div>
                            <div class="fs-4 fw-bold text-danger font-mono" id="countMotor">{{ $quota->terisi_motor }}</div>
                        </div>
                        <div class="col-4">
                            <div class="small text-secondary">Sisa Kosong</div>
                            <div class="fs-4 fw-bold text-success font-mono" id="availMotor">{{ $quota->sisa_motor }}</div>
                        </div>
                    </div>

                    <div class="progress" style="height: 10px; background-color: #0b0f19; border-radius: 6px;">
                        <div class="progress-bar bg-warning" id="progMotor" style="width: {{ $quota->persen_motor }}%; border-radius: 6px;"></div>
                    </div>
                </div>
            </div>

            <!-- Mobil -->
            <div class="col-md-6">
                <div class="card slot-card p-4 border-top border-4" style="border-top-color: #6366f1 !important;">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h5 class="fw-bold text-white mb-1">
                                <i class="fa-solid fa-car me-2" style="color: #818cf8;"></i> Area Mobil
                            </h5>
                            <span class="badge bg-secondary text-uppercase small">Roda Empat &bull; Kapasitas {{ $quota->kapasitas_mobil }} Unit</span>
                        </div>
                        <span class="badge bg-{{ $quota->status_mobil_badge }} px-3 py-2 fw-bold font-mono" id="badgeMobil">
                            {{ $quota->persen_mobil }}% Terisi
                        </span>
                    </div>

                    <div class="row text-center my-3 py-3 rounded-3" style="background: rgba(11, 15, 25, 0.6); border: 1px solid rgba(148, 163, 184, 0.1);">
                        <div class="col-4 border-end border-secondary border-opacity-25">
                            <div class="small text-secondary">Kapasitas</div>
                            <div class="fs-4 fw-bold font-mono text-white">{{ $quota->kapasitas_mobil }}</div>
                        </div>
                        <div class="col-4 border-end border-secondary border-opacity-25">
                            <div class="small text-secondary">Terisi</div>
                            <div class="fs-4 fw-bold text-danger font-mono" id="countMobil">{{ $quota->terisi_mobil }}</div>
                        </div>
                        <div class="col-4">
                            <div class="small text-secondary">Sisa Kosong</div>
                            <div class="fs-4 fw-bold text-success font-mono" id="availMobil">{{ $quota->sisa_mobil }}</div>
                        </div>
                    </div>

                    <div class="progress" style="height: 10px; background-color: #0b0f19; border-radius: 6px;">
                        <div class="progress-bar" id="progMobil" style="width: {{ $quota->persen_mobil }}%; background: linear-gradient(90deg, #6366f1, #06b6d4); border-radius: 6px;"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- CTA Registrasi Mandiri -->
        <div class="card slot-card p-4 mt-4 text-center">
            <h5 class="fw-bold text-white mb-2">Ingin Menggunakan QR Code KTM / ID Digital Anda?</h5>
            <p class="text-secondary small mb-3">
                Daftarkan kendaraan civitas Anda (Mahasiswa/Dosen/Staff) agar sistem gerbang kampus dapat mengenali identitas dan membuka palang otomatis.
            </p>
            <div>
                <a href="{{ route('public.register_vehicle') }}" class="btn btn-gradient-indigo rounded-pill px-4 fw-bold btn-touch" style="min-height: 46px;">
                    <i class="fa-solid fa-id-card me-1"></i> Form Registrasi Kendaraan
                </a>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer-modern pt-5 pb-4 mt-5">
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

    <!-- Script Auto Refresh Live Slot -->
    <script>
        function refreshSlots() {
            const icon = document.getElementById('refreshIcon');
            icon.classList.add('fa-spin');

            fetch("{{ url('/api/v1/slots/status') }}")
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'success') {
                        document.getElementById('lastUpdated').innerText = data.time + ' WIB';
                        const q = data.quota;

                        document.getElementById('overviewCapacity').innerText = q.total_kapasitas;
                        document.getElementById('overviewParked').innerText = q.total_terisi;
                        document.getElementById('overviewAvailable').innerText = q.total_sisa;
                        const pct = q.total_kapasitas > 0 ? Math.round((q.total_terisi / q.total_kapasitas) * 100) : 0;
                        document.getElementById('overviewPercentage').innerText = pct + '%';

                        // Motor
                        document.getElementById('countMotor').innerText = q.terisi_motor;
                        document.getElementById('availMotor').innerText = q.sisa_motor;
                        document.getElementById('progMotor').style.width = q.persen_motor + '%';
                        document.getElementById('badgeMotor').innerText = q.persen_motor + '% Terisi';
                        document.getElementById('badgeMotor').className = 'badge px-3 py-2 fw-bold font-mono bg-' + q.badge_motor;

                        // Mobil
                        document.getElementById('countMobil').innerText = q.terisi_mobil;
                        document.getElementById('availMobil').innerText = q.sisa_mobil;
                        document.getElementById('progMobil').style.width = q.persen_mobil + '%';
                        document.getElementById('badgeMobil').innerText = q.persen_mobil + '% Terisi';
                        document.getElementById('badgeMobil').className = 'badge px-3 py-2 fw-bold font-mono bg-' + q.badge_mobil;
                    }
                })
                .catch(err => console.error(err))
                .finally(() => {
                    setTimeout(() => icon.classList.remove('fa-spin'), 500);
                });
        }

        setInterval(refreshSlots, 4000);
        refreshSlots();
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
