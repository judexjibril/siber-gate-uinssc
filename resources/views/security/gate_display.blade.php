<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIBER-GATE — Layar Kiosk Gerbang Utama</title>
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
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@500;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-dark: #0b0f19;
            --card-dark: #131a2a;
            --surface-elevated: #172033;
            --border-dark: rgba(148, 163, 184, 0.14);
            --border-subtle: rgba(148, 163, 184, 0.12);
            --led-red: #ef4444;
            --led-green: #10b981;
            --accent-indigo: #6366f1;
            --accent-cyan: #06b6d4;
            --accent-yellow: #f59e0b;
            --bs-secondary-color: #cbd5e1;
            --bs-tertiary-color: #94a3b8;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-dark);
            color: #f8fafc;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            overflow-x: hidden;
            user-select: none;
        }

        .font-mono {
            font-family: 'JetBrains Mono', monospace;
        }

        /* Top Bar Kiosk */
        .kiosk-header {
            background: rgba(19, 26, 42, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border-dark);
            padding: 16px 28px;
        }

        .campus-badge {
            background: #0e1524;
            border: 1px solid var(--border-subtle);
            border-radius: 12px;
            padding: 8px 16px;
        }

        /* Simulator Stage */
        .kiosk-stage-card {
            background: var(--card-dark);
            border: 1px solid var(--border-dark);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px -5px rgba(2, 6, 23, 0.5);
            position: relative;
        }

        .kiosk-scene {
            background: linear-gradient(180deg, #172033 0%, #0e1524 55%, #080c14 100%);
            height: 320px;
            position: relative;
            overflow: hidden;
            border-radius: 18px;
            border: 1px solid var(--border-subtle);
        }

        .kiosk-road {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 130px;
            background: #141b2b;
            border-top: 4px solid #232f45;
        }

        .kiosk-road-lines {
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 4px;
            background: repeating-linear-gradient(90deg, #94a3b8, #94a3b8 35px, transparent 35px, transparent 70px);
            transform: translateY(-50%);
            opacity: 0.4;
        }

        .kiosk-loop-sensor {
            position: absolute;
            bottom: 20px;
            left: 170px;
            width: 200px;
            height: 85px;
            border: 3px dashed #f59e0b;
            border-radius: 10px;
            background: rgba(245, 158, 11, 0.08);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fde047;
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 1px;
            transition: all 0.3s ease;
        }

        .kiosk-loop-sensor.active {
            border-color: #10b981;
            background: rgba(16, 185, 129, 0.2);
            color: #a7f3d0;
            box-shadow: 0 0 25px rgba(16, 185, 129, 0.4);
        }

        /* Barrier Housing */
        .kiosk-housing {
            position: absolute;
            bottom: 22px;
            left: 80px;
            width: 58px;
            height: 180px;
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            border-radius: 10px 10px 0 0;
            border: 2px solid #b45309;
            box-shadow: 4px 6px 20px rgba(0,0,0,0.6), inset 2px 2px 3px rgba(255,255,255,0.3);
            z-index: 10;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding-top: 14px;
        }

        .kiosk-led-box {
            background: #0b0f19;
            padding: 8px 6px;
            border-radius: 20px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            box-shadow: inset 0 2px 5px rgba(0,0,0,0.9);
            border: 1px solid rgba(148, 163, 184, 0.2);
        }

        .kiosk-led {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            transition: all 0.3s ease;
        }

        .kiosk-led-red.active {
            background: #ef4444;
            box-shadow: 0 0 22px #ef4444, 0 0 8px #fca5a5;
        }
        .kiosk-led-red.inactive {
            background: #450a0a;
            box-shadow: none;
            opacity: 0.25;
        }

        .kiosk-led-green.active {
            background: #10b981;
            box-shadow: 0 0 25px #10b981, 0 0 10px #6ee7b7;
        }
        .kiosk-led-green.inactive {
            background: #064e3b;
            box-shadow: none;
            opacity: 0.25;
        }

        .kiosk-pivot {
            position: absolute;
            top: 48px;
            right: -12px;
            width: 32px;
            height: 32px;
            background: #1e293b;
            border: 4px solid #0f172a;
            border-radius: 50%;
            z-index: 15;
            box-shadow: 0 3px 8px rgba(0,0,0,0.6);
        }

        /* Boom Arm */
        .kiosk-boom-arm {
            position: absolute;
            top: 58px;
            left: 122px;
            width: 440px;
            height: 16px;
            background: repeating-linear-gradient(45deg, #ef4444, #ef4444 20px, #ffffff 20px, #ffffff 40px);
            border-radius: 6px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.4);
            transform-origin: 0% 50%;
            transform: rotate(0deg);
            transition: transform 0.85s cubic-bezier(0.34, 1.25, 0.64, 1);
            z-index: 12;
        }

        .kiosk-boom-arm.open {
            transform: rotate(-85deg);
        }

        .kiosk-boom-tip {
            position: absolute;
            right: 0;
            top: -2px;
            width: 12px;
            height: 20px;
            background: #0f172a;
            border-radius: 0 4px 4px 0;
        }

        /* Vehicle */
        .kiosk-vehicle {
            position: absolute;
            bottom: 35px;
            left: 190px;
            z-index: 8;
            transition: transform 2.5s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.5s ease 2s;
            transform: translateX(0);
            opacity: 1;
        }

        .kiosk-vehicle.moving {
            transform: translateX(450px);
            opacity: 0;
        }

        /* Driver Info Panel Card */
        .info-card {
            background: var(--card-dark);
            border: 1px solid var(--border-dark);
            border-radius: 20px;
            padding: 30px;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            box-shadow: 0 10px 30px -5px rgba(2, 6, 23, 0.5);
            position: relative;
        }

        /* Standby State */
        .standby-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 20px;
        }

        .qr-pulsing-box {
            width: 140px;
            height: 140px;
            border-radius: 24px;
            background: rgba(99, 102, 241, 0.08);
            border: 2px dashed #6366f1;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 24px;
            animation: pulse-border 2s infinite ease-in-out;
        }

        @keyframes pulse-border {
            0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(99, 102, 241, 0.4); }
            50% { transform: scale(1.05); box-shadow: 0 0 25px rgba(99, 102, 241, 0.3); }
            100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(99, 102, 241, 0); }
        }

        /* Triggered Active State */
        .active-state {
            display: none;
            flex-direction: column;
            height: 100%;
            justify-content: space-between;
        }

        .active-state.visible {
            display: flex;
            animation: fadeIn 0.3s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .gate-banner-open {
            padding: 16px 24px;
            border-radius: 16px;
            text-align: center;
            font-weight: 900;
            font-size: 1.8rem;
            letter-spacing: 1px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.4);
        }

        .banner-masuk {
            background: linear-gradient(135deg, #059669, #10b981);
            color: #ffffff;
            border: 2px solid #34d399;
            box-shadow: 0 0 25px rgba(16, 185, 129, 0.4);
        }

        .banner-keluar {
            background: linear-gradient(135deg, #4f46e5, #06b6d4);
            color: #ffffff;
            border: 2px solid #818cf8;
            box-shadow: 0 0 25px rgba(99, 102, 241, 0.4);
        }

        .banner-manual {
            background: linear-gradient(135deg, #d97706, #f59e0b);
            color: #0b0f19;
            border: 2px solid #fbbf24;
            box-shadow: 0 0 25px rgba(245, 158, 11, 0.4);
        }

        .countdown-circle-badge {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: #0e1524;
            border: 3px solid #6366f1;
            color: #818cf8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.2rem;
            font-weight: 900;
            box-shadow: 0 0 15px rgba(99, 102, 241, 0.3);
        }

        .kiosk-btn-back {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--border-subtle);
            color: #cbd5e1;
            transition: all 0.2s;
        }
        .kiosk-btn-back:hover {
            background: rgba(255, 255, 255, 0.12);
            color: #ffffff;
            border-color: rgba(148, 163, 184, 0.3);
        }

        .badge-plate {
            display: inline-block;
            background: #090d16;
            color: #ffffff;
            border: 2px solid rgba(148, 163, 184, 0.3);
            border-radius: 8px;
            padding: 4px 14px;
            font-family: 'JetBrains Mono', monospace;
            font-weight: 700;
            letter-spacing: 1.5px;
            box-shadow: inset 0 1px 3px rgba(0,0,0,0.8), 0 2px 6px rgba(0,0,0,0.4);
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
        .info-card .text-muted,
        .kiosk-stage-card .text-muted,
        .table .text-muted,
        label + .text-muted {
            color: #94a3b8 !important;
            opacity: 1 !important;
        }
    </style>
</head>
<body>

    <!-- Header Kiosk Layar Gerbang -->
    <header class="kiosk-header">
        <div class="container-fluid px-lg-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div class="d-flex align-items-center gap-3">
                    <x-brand-logo size="md" />
                    <span class="badge border px-2 py-1 small align-self-center d-none d-sm-inline-block" style="background: rgba(16, 185, 129, 0.15); border-color: rgba(16, 185, 129, 0.3) !important; color: #34d399; font-size: 0.65rem;">
                        <i class="fa-solid fa-circle-check me-1"></i> IOT CONNECTED
                    </span>
                </div>

                <div class="d-flex align-items-center gap-4">
                    <!-- Jam Digital Realtime -->
                    <div class="text-end campus-badge d-none d-md-block">
                        <div class="fs-4 fw-bold font-mono lh-1" id="kioskClock" style="color: #06b6d4;">--:--:-- WIB</div>
                        <small class="text-secondary" id="kioskDate">-- --- ----</small>
                    </div>

                    <!-- Audio Toggle -->
                    <button type="button" class="btn btn-sm rounded-pill kiosk-btn-back fw-semibold px-3" id="btnAudioToggle" onclick="toggleAudioChime()">
                        <i class="fa-solid fa-volume-high me-1 text-warning" id="audioIcon"></i> <span id="audioLabel">Suara Aktif</span>
                    </button>

                    <!-- Tombol Kembali ke Pos Security -->
                    <a href="{{ route('security.gate') }}" class="btn btn-sm rounded-pill kiosk-btn-back fw-semibold px-3">
                        <i class="fa-solid fa-arrow-left me-1"></i> Pos Security
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Konten Utama Layar Kiosk -->
    <main class="container-fluid px-lg-4 py-4">
        <div class="row g-4 align-items-stretch">
            
            <!-- Kolom Kiri: Visual Simulator Portal Barrier Gate -->
            <div class="col-lg-7">
                <div class="kiosk-stage-card p-4 h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge text-white px-3 py-2 fw-bold" style="background: linear-gradient(135deg, #6366f1, #06b6d4);">
                                    <i class="fa-solid fa-microchip me-1"></i> GATE-01 UTAMA
                                </span>
                                <span class="text-secondary small">Status Palang:</span>
                                <span class="badge bg-danger rounded-pill px-3 py-1 font-mono fw-bold" id="kioskGateStatusBadge">
                                    <i class="fa-solid fa-lock me-1"></i> CLOSED
                                </span>
                            </div>
                            <span class="text-secondary small font-mono">ESP32 POLLING: 1000ms</span>
                        </div>

                        <!-- Panggung 3D Simulasi Barrier Gate -->
                        <div class="kiosk-scene mb-4">
                            <!-- Indikator Arah Gerbang -->
                            <div class="position-absolute top-0 start-0 p-3 text-white-50 d-flex justify-content-between w-100" style="z-index: 5;">
                                <div class="badge border text-light px-3 py-2 fs-6" id="kioskDirectionBadge" style="background: #0e1524; border-color: var(--border-subtle) !important;">
                                    <i class="fa-solid fa-arrow-right-arrow-left me-1" style="color: #6366f1;"></i> STANDBY MODE
                                </div>
                                <div class="badge border px-3 py-2 font-mono small" id="kioskHardwareBadge" style="background: #0e1524; border-color: var(--border-subtle) !important; color: #94a3b8;">
                                    RELAY: OFF
                                </div>
                            </div>

                            <!-- Jalur Aspal & Marka Jalan -->
                            <div class="kiosk-road">
                                <div class="kiosk-road-lines"></div>
                            </div>

                            <!-- Sensor Loop Induksi Kendaraan -->
                            <div class="kiosk-loop-sensor" id="kioskLoopSensor">
                                <i class="fa-solid fa-rss me-2 fs-5"></i> INDUCTIVE LOOP DETECTOR
                            </div>

                            <!-- Box Mesin Portal (Housing) -->
                            <div class="kiosk-housing">
                                <div class="kiosk-led-box">
                                    <div class="kiosk-led kiosk-led-red active" id="kioskLedRed"></div>
                                    <div class="kiosk-led kiosk-led-green inactive" id="kioskLedGreen"></div>
                                </div>
                            </div>

                            <!-- Pivot & Palang Pintu (Boom Arm) -->
                            <div class="kiosk-pivot"></div>
                            <div class="kiosk-boom-arm" id="kioskBoomArm">
                                <div class="kiosk-boom-tip"></div>
                            </div>

                            <!-- Animasi Kendaraan Melintas -->
                            <div class="kiosk-vehicle" id="kioskVehicle">
                                <i class="fa-solid fa-motorcycle text-warning display-4" id="kioskVehicleIcon"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Bar Indikator Status Kuota Slot Kampus -->
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="p-3 rounded-4 d-flex justify-content-between align-items-center" style="background: #0e1524; border: 1px solid var(--border-subtle);">
                                <div>
                                    <span class="text-secondary small text-uppercase fw-bold"><i class="fa-solid fa-motorcycle text-warning me-1"></i> Parkir Motor</span>
                                    <h3 class="fw-bold mb-0 text-white mt-1"><span id="kioskSlotMotor" class="font-mono">{{ $quota->sisa_motor }}</span> <small class="fs-6 text-muted fw-normal">Slot</small></h3>
                                </div>
                                <span class="badge bg-warning text-dark fw-bold px-3 py-2 fs-6 font-mono">{{ $quota->persen_motor }}%</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 rounded-4 d-flex justify-content-between align-items-center" style="background: #0e1524; border: 1px solid var(--border-subtle);">
                                <div>
                                    <span class="text-secondary small text-uppercase fw-bold"><i class="fa-solid fa-car me-1" style="color: #6366f1;"></i> Parkir Mobil</span>
                                    <h3 class="fw-bold mb-0 text-white mt-1"><span id="kioskSlotMobil" class="font-mono">{{ $quota->sisa_mobil }}</span> <small class="fs-6 text-muted fw-normal">Slot</small></h3>
                                </div>
                                <span class="badge fw-bold px-3 py-2 fs-6 font-mono text-white" style="background: linear-gradient(135deg, #6366f1, #06b6d4);">{{ $quota->persen_mobil }}%</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Display Interaktif Pengendara -->
            <div class="col-lg-5">
                <div class="info-card">
                    
                    <!-- 1. MODE STANDBY (Menunggu Scan QR Pengendara) -->
                    <div class="standby-state" id="displayStandbyState">
                        <div class="qr-pulsing-box">
                            <i class="fa-solid fa-qrcode display-3" style="color: #818cf8;"></i>
                        </div>
                        <h3 class="fw-bold text-white mb-2">SILAKAN SCAN IDENTITAS</h3>
                        <p class="text-secondary mb-4 px-3">
                            Arahkan QR Code KTM / Kartu Pegawai Digital civitas Anda pada kamera scanner pos gerbang.
                        </p>

                        <div class="p-3 rounded-4 w-100 text-start" style="background: #0e1524; border: 1px solid var(--border-subtle);">
                            <div class="d-flex align-items-center gap-3">
                                <div class="p-2 rounded-3 d-flex align-items-center justify-content-center" style="background: rgba(99, 102, 241, 0.15);">
                                    <x-brand-logo size="sm" :onlyIcon="true" />
                                </div>
                                <div>
                                    <h6 class="fw-bold text-white mb-1">Akses Khusus Civitas & Tamu</h6>
                                    <small class="text-muted">Palang otomatis terbuka instan setelah verifikasi ID kampus.</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 2. MODE AKTIF (Palang Terbuka & Tampilan Data Pengendara) -->
                    <div class="active-state" id="displayActiveState">
                        <!-- Banner Status Akses Besar -->
                        <div class="gate-banner-open banner-masuk mb-4" id="kioskAccessBanner">
                            <i class="fa-solid fa-circle-check me-2"></i> SILAKAN MASUK
                        </div>

                        <!-- Kartu Profil Pengendara -->
                        <div class="p-4 rounded-4 mb-4 shadow" style="background: #0e1524; border: 1px solid var(--border-subtle);">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <span class="badge bg-warning text-dark px-3 py-1 fw-bold text-uppercase mb-2" id="kioskDriverRole">
                                        Mahasiswa
                                    </span>
                                    <h2 class="fw-bold text-white mb-1" id="kioskDriverName">MUHAMMAD JIBRIL JUDEX FACTI ALIYUDIN</h2>
                                    <h5 class="font-mono mb-0" id="kioskDriverId" style="color: #818cf8;">2388010051</h5>
                                </div>
                            </div>

                            <hr style="border-color: var(--border-subtle);" class="my-3">

                            <div class="row g-2">
                                <div class="col-6">
                                    <small class="text-muted d-block">Nomor Plat Kendaraan:</small>
                                    <span class="badge-plate fs-5" id="kioskDriverPlate">B 1234 ABC</span>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted d-block">Jenis Kendaraan:</small>
                                    <span class="fs-5 fw-bold text-light text-capitalize" id="kioskDriverVehicle">Sepeda Motor</span>
                                </div>
                            </div>
                        </div>

                        <!-- Loop Detector Auto-Close Countdown Panel -->
                        <div class="p-3 rounded-4 d-flex align-items-center justify-content-between" style="background: #0e1524; border: 1px solid rgba(99, 102, 241, 0.4);">
                            <div class="d-flex align-items-center gap-3">
                                <div class="countdown-circle-badge font-mono" id="kioskCountdownCircle">4</div>
                                <div>
                                    <div class="fw-bold text-white fs-6">SENSOR LOOP DETECTOR AKTIF</div>
                                    <small style="color: #818cf8;">Palang pintu otomatis turun setelah kendaraan lewat...</small>
                                </div>
                            </div>
                            <div class="spinner-grow" role="status" style="color: #6366f1;"></div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </main>

    <!-- Script Polling Sinyal API Real-Time & Web Audio API -->
    <script>
        // State Sistem
        let lastTriggerId = null;
        let isGateOpen = false;
        let autoCloseCountdown = null;
        let isAudioMuted = false;

        // Inisialisasi Jam & Polling
        document.addEventListener("DOMContentLoaded", () => {
            updateClock();
            setInterval(updateClock, 1000);

            // Polling berkala ke API sinyal hardware gerbang setiap 1000ms
            setInterval(pollGateSignal, 1000);
        });

        // Jam Digital Realtime
        function updateClock() {
            const now = new Date();
            const timeStr = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' }) + ' WIB';
            const dateStr = now.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
            
            const clockEl = document.getElementById('kioskClock');
            const dateEl = document.getElementById('kioskDate');
            if (clockEl) clockEl.innerText = timeStr;
            if (dateEl) dateEl.innerText = dateStr;
        }

        // Toggle Audio Chime
        function toggleAudioChime() {
            isAudioMuted = !isAudioMuted;
            const icon = document.getElementById('audioIcon');
            const label = document.getElementById('audioLabel');
            if (isAudioMuted) {
                icon.className = 'fa-solid fa-volume-xmark me-1 text-danger';
                label.innerText = 'Suara Mati';
            } else {
                icon.className = 'fa-solid fa-volume-high me-1 text-warning';
                label.innerText = 'Suara Aktif';
                playGateChime('success');
            }
        }

        // Sintesis Audio Bell / Chime Harmonis (Zero Dependency)
        function playGateChime(type = 'success') {
            if (isAudioMuted) return;
            try {
                const AudioCtx = window.AudioContext || window.webkitAudioContext;
                if (!AudioCtx) return;
                const ctx = new AudioCtx();
                
                if (type === 'success') {
                    // Nada Ganda Harmonis "Ding-Dong"
                    const now = ctx.currentTime;

                    // Bell 1: E5 (659.25 Hz)
                    const osc1 = ctx.createOscillator();
                    const gain1 = ctx.createGain();
                    osc1.type = 'sine';
                    osc1.frequency.setValueAtTime(659.25, now);
                    gain1.gain.setValueAtTime(0.3, now);
                    gain1.gain.exponentialRampToValueAtTime(0.001, now + 0.6);
                    osc1.connect(gain1);
                    gain1.connect(ctx.destination);
                    osc1.start(now);
                    osc1.stop(now + 0.6);

                    // Bell 2: A5 (880 Hz) sedikit tertunda
                    const osc2 = ctx.createOscillator();
                    const gain2 = ctx.createGain();
                    osc2.type = 'sine';
                    osc2.frequency.setValueAtTime(880, now + 0.15);
                    gain2.gain.setValueAtTime(0.35, now + 0.15);
                    gain2.gain.exponentialRampToValueAtTime(0.001, now + 0.8);
                    osc2.connect(gain2);
                    gain2.connect(ctx.destination);
                    osc2.start(now + 0.15);
                    osc2.stop(now + 0.8);
                }
            } catch(e) {
                console.warn('Audio Web API diblokir kebijakan browser sebelum interaksi user.');
            }
        }

        // Polling Ringan ke Endpoint Sinyal Hardware Gerbang
        function pollGateSignal() {
            fetch("{{ url('/api/gate/signal') }}", {
                headers: { "Accept": "application/json" }
            })
            .then(res => res.json())
            .then(data => {
                if (data.command === 'OPEN') {
                    // Deteksi sinyal baru
                    if (data.trigger_id && data.trigger_id !== lastTriggerId) {
                        lastTriggerId = data.trigger_id;
                        triggerKioskOpen(data);
                    }
                } else if (data.command === 'CLOSED') {
                    if (isGateOpen && !autoCloseCountdown) {
                        triggerKioskClose();
                    }
                }
            })
            .catch(err => {
                console.warn("Polling gerbang gagal:", err);
            });
        }

        // Pemicu Animasi & Display Palang Terbuka
        function triggerKioskOpen(data) {
            isGateOpen = true;
            playGateChime('success');

            // 1. Update Elemen Palang & Lampu LED
            const boomArm = document.getElementById('kioskBoomArm');
            const ledRed = document.getElementById('kioskLedRed');
            const ledGreen = document.getElementById('kioskLedGreen');
            const statusBadge = document.getElementById('kioskGateStatusBadge');
            const dirBadge = document.getElementById('kioskDirectionBadge');
            const hwBadge = document.getElementById('kioskHardwareBadge');
            const loopSensor = document.getElementById('kioskLoopSensor');
            const vehicle = document.getElementById('kioskVehicle');
            const vehicleIcon = document.getElementById('kioskVehicleIcon');

            boomArm.classList.add('open');
            ledRed.classList.remove('active');
            ledRed.classList.add('inactive');
            ledGreen.classList.remove('inactive');
            ledGreen.classList.add('active');
            loopSensor.classList.add('active');

            statusBadge.className = 'badge bg-success rounded-pill px-3 py-1 font-mono fw-bold';
            statusBadge.innerHTML = '<i class="fa-solid fa-lock-open me-1"></i> OPEN';

            hwBadge.innerText = 'RELAY: ON (12V)';
            hwBadge.className = 'badge bg-success text-white px-3 py-2 font-mono small';

            const arah = (data.arah || 'MASUK').toUpperCase();
            dirBadge.className = arah === 'MASUK' 
                ? 'badge bg-success border border-success text-white px-3 py-2 fs-6' 
                : 'badge bg-primary border border-primary text-white px-3 py-2 fs-6';
            dirBadge.innerHTML = `<i class="fa-solid fa-arrow-right me-1"></i> ${arah}`;

            // 2. Sesuaikan Ikon Kendaraan
            const jenis = (data.jenis_kendaraan || 'motor').toLowerCase();
            if (jenis.includes('mobil') || jenis.includes('car')) {
                vehicleIcon.className = 'fa-solid fa-car-side text-primary display-4';
            } else {
                vehicleIcon.className = 'fa-solid fa-motorcycle text-warning display-4';
            }

            // Jalankan animasi kendaraan melintasi sensor
            vehicle.classList.remove('moving');
            void vehicle.offsetWidth; // Reflow
            vehicle.classList.add('moving');

            // 3. Tampilkan Data Pengendara di Panel Kanan
            const standbyState = document.getElementById('displayStandbyState');
            const activeState = document.getElementById('displayActiveState');
            const accessBanner = document.getElementById('kioskAccessBanner');
            const driverName = document.getElementById('kioskDriverName');
            const driverId = document.getElementById('kioskDriverId');
            const driverPlate = document.getElementById('kioskDriverPlate');
            const driverVehicle = document.getElementById('kioskDriverVehicle');
            const driverRole = document.getElementById('kioskDriverRole');

            standbyState.style.display = 'none';
            activeState.classList.add('visible');

            // Konfigurasi Banner Pesan Besar
            if (arah === 'MASUK') {
                accessBanner.className = 'gate-banner-open banner-masuk mb-4';
                accessBanner.innerHTML = '<i class="fa-solid fa-circle-check me-2"></i> SILAKAN MASUK';
            } else if (arah === 'KELUAR') {
                accessBanner.className = 'gate-banner-open banner-keluar mb-4';
                accessBanner.innerHTML = '<i class="fa-solid fa-road me-2"></i> TERIMA KASIH - SELAMAT JALAN';
            } else {
                accessBanner.className = 'gate-banner-open banner-manual mb-4';
                accessBanner.innerHTML = '<i class="fa-solid fa-door-open me-2"></i> GERBANG DIBUKA MANUAL';
            }

            driverName.innerText = data.nama || 'Civitas Kampus';
            driverId.innerText = data.nim_nip || 'NIM/NIP: -';
            driverPlate.innerText = data.plat_nomor || '-';
            driverVehicle.innerText = data.jenis_kendaraan || 'Sepeda Motor';
            driverRole.innerText = data.nim_nip === 'TAMU' ? 'Tamu Kampus' : (data.nim_nip === 'PETUGAS' ? 'Petugas Pos' : 'Civitas Terverifikasi');

            // 4. Hitung Mundur 4 Detik (Loop Detector Sensor Simulator)
            if (autoCloseCountdown) clearInterval(autoCloseCountdown);
            let timer = 4;
            const circle = document.getElementById('kioskCountdownCircle');
            circle.innerText = timer;

            autoCloseCountdown = setInterval(() => {
                timer--;
                if (timer > 0) {
                    circle.innerText = timer;
                } else {
                    clearInterval(autoCloseCountdown);
                    autoCloseCountdown = null;
                    triggerKioskClose();
                }
            }, 1000);
        }

        // Pemicu Penutupan Palang & Reset ke Mode Standby
        function triggerKioskClose() {
            isGateOpen = false;

            const boomArm = document.getElementById('kioskBoomArm');
            const ledRed = document.getElementById('kioskLedRed');
            const ledGreen = document.getElementById('kioskLedGreen');
            const statusBadge = document.getElementById('kioskGateStatusBadge');
            const dirBadge = document.getElementById('kioskDirectionBadge');
            const hwBadge = document.getElementById('kioskHardwareBadge');
            const loopSensor = document.getElementById('kioskLoopSensor');
            const vehicle = document.getElementById('kioskVehicle');

            boomArm.classList.remove('open');
            ledRed.classList.remove('inactive');
            ledRed.classList.add('active');
            ledGreen.classList.remove('active');
            ledGreen.classList.add('inactive');
            loopSensor.classList.remove('active');

            statusBadge.className = 'badge bg-danger rounded-pill px-3 py-1 font-mono fw-bold';
            statusBadge.innerHTML = '<i class="fa-solid fa-lock me-1"></i> CLOSED';

            hwBadge.innerText = 'RELAY: OFF';
            hwBadge.className = 'badge border px-3 py-2 font-mono small';
            hwBadge.style.background = '#0e1524';
            hwBadge.style.borderColor = 'var(--border-subtle)';
            hwBadge.style.color = '#94a3b8';

            dirBadge.className = 'badge border text-light px-3 py-2 fs-6';
            dirBadge.style.background = '#0e1524';
            dirBadge.style.borderColor = 'var(--border-subtle)';
            dirBadge.innerHTML = '<i class="fa-solid fa-arrow-right-arrow-left me-1" style="color: #6366f1;"></i> STANDBY MODE';

            vehicle.classList.remove('moving');

            // Kembalikan ke Tampilan Standby QR Prompt
            const standbyState = document.getElementById('displayStandbyState');
            const activeState = document.getElementById('displayActiveState');
            activeState.classList.remove('visible');
            standbyState.style.display = 'flex';
        }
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
