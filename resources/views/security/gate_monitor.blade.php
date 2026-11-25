@extends('layouts.app')

@section('title', 'SIBER-GATE — Pos Security & QR-Gate Scanner')

@push('styles')
<style>
    #qr-reader {
        border-radius: 12px;
        overflow: hidden;
        border: none !important;
    }
    #qr-reader video {
        border-radius: 12px;
        object-fit: cover;
    }
    .scanner-active-border {
        border: 2px solid #22c55e !important;
        box-shadow: 0 0 15px rgba(34, 197, 94, 0.3);
    }
    .demo-chip {
        cursor: pointer;
        transition: all 0.2s;
        font-size: 0.78rem;
    }
    .demo-chip:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(0,0,0,0.3);
        border-color: rgba(99, 102, 241, 0.5) !important;
    }

    /* Barrier Gate Simulator Styling */
    .barrier-scene {
        background: linear-gradient(180deg, #172033 0%, #0e1524 55%, #080c14 100%);
        border-radius: 12px;
        position: relative;
        overflow: hidden;
        height: 185px;
        box-shadow: inset 0 2px 10px rgba(0,0,0,0.6);
        border: 1px solid var(--border-subtle);
    }
    .road-surface {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 75px;
        background: #141b2b;
        border-top: 3px solid #232f45;
    }
    .road-dash {
        position: absolute;
        top: 50%;
        left: 0;
        right: 0;
        height: 2px;
        background: repeating-linear-gradient(90deg, #94a3b8, #94a3b8 20px, transparent 20px, transparent 40px);
        transform: translateY(-50%);
        opacity: 0.35;
    }
    .loop-detector-zone {
        position: absolute;
        bottom: 12px;
        left: 100px;
        width: 130px;
        height: 50px;
        border: 2px dashed #f59e0b;
        border-radius: 6px;
        background: rgba(245, 158, 11, 0.08);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fef08a;
        font-size: 0.65rem;
        font-weight: 700;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
    }
    .loop-detector-zone.active {
        background: rgba(34, 197, 94, 0.2);
        border-color: #22c55e;
        color: #86efac;
        box-shadow: 0 0 10px rgba(34, 197, 94, 0.3);
    }
    .gate-housing {
        position: absolute;
        bottom: 15px;
        left: 45px;
        width: 38px;
        height: 110px;
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        border-radius: 6px 6px 0 0;
        box-shadow: 2px 4px 12px rgba(0,0,0,0.5), inset 1px 1px 2px rgba(255,255,255,0.4);
        z-index: 10;
        display: flex;
        flex-direction: column;
        align-items: center;
        padding-top: 8px;
        border: 1px solid #b45309;
    }
    .gate-led-housing {
        background: #0b0f19;
        padding: 4px 3px;
        border-radius: 12px;
        display: flex;
        flex-direction: column;
        gap: 5px;
        box-shadow: inset 0 1px 3px rgba(0,0,0,0.8);
        border: 1px solid rgba(148, 163, 184, 0.2);
    }
    .led-light {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        transition: all 0.3s ease;
    }
    .led-red.active {
        background: #ef4444;
        box-shadow: 0 0 14px #ef4444, 0 0 5px #f87171;
    }
    .led-red.inactive {
        background: #450a0a;
        box-shadow: none;
        opacity: 0.3;
    }
    .led-green.active {
        background: #22c55e;
        box-shadow: 0 0 16px #22c55e, 0 0 6px #86efac;
    }
    .led-green.inactive {
        background: #052e16;
        box-shadow: none;
        opacity: 0.3;
    }
    .gate-pivot {
        position: absolute;
        top: 28px;
        right: -8px;
        width: 22px;
        height: 22px;
        background: #1e293b;
        border: 3px solid #0f172a;
        border-radius: 50%;
        z-index: 15;
        box-shadow: 0 2px 4px rgba(0,0,0,0.5);
    }
    .boom-arm {
        position: absolute;
        top: 34px;
        left: 74px;
        width: 260px;
        height: 10px;
        background: repeating-linear-gradient(45deg, #ef4444, #ef4444 14px, #ffffff 14px, #ffffff 28px);
        border-radius: 4px;
        box-shadow: 0 3px 6px rgba(0,0,0,0.3);
        transform-origin: 0% 50%;
        transform: rotate(0deg);
        transition: transform 0.8s cubic-bezier(0.34, 1.25, 0.64, 1);
        z-index: 12;
    }
    .boom-arm.open {
        transform: rotate(-85deg);
    }
    .boom-tip {
        position: absolute;
        right: 0;
        top: -1px;
        width: 8px;
        height: 12px;
        background: #0f172a;
        border-radius: 0 3px 3px 0;
    }
    .vehicle-sim {
        position: absolute;
        bottom: 22px;
        left: 110px;
        z-index: 8;
        transition: transform 2.2s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.4s ease 1.8s;
        transform: translateX(0);
        opacity: 1;
    }
    .vehicle-sim.moving {
        transform: translateX(260px);
        opacity: 0;
    }
</style>
@endpush

@section('content')
<div class="row mb-3 align-items-center">
    <div class="col-md-7">
        <div class="d-flex align-items-center gap-2 mb-1">
            <h3 class="fw-bold text-light mb-0">Pos Security &amp; Scanner Gerbang</h3>
            <span class="badge badge-soft-success font-mono">SIBER-GATE</span>
        </div>
        <p class="text-secondary mb-0">Pemindaian QR Code KTM / ID Digital civitas dan kontrol palang gerbang otomatis kampus.</p>
    </div>
    <div class="col-md-5 text-md-end mt-2 mt-md-0 d-flex justify-content-md-end gap-2">
        <a href="{{ route('security.gate_display') }}" target="_blank" class="btn btn-outline-light btn-sm rounded-pill fw-bold shadow-sm" style="border-color: var(--border-subtle); color: #cbd5e1;">
            <i class="fa-solid fa-desktop me-1 text-cyan" style="color: #38bdf8;"></i> Layar Kiosk Gerbang
        </a>
        <button class="btn btn-sm rounded-pill fw-bold shadow-sm text-white" data-bs-toggle="modal" data-bs-target="#quickGuestModal" style="background: linear-gradient(135deg, #6366f1, #06b6d4); border: none;">
            <i class="fa-solid fa-user-plus me-1"></i> Input Kendaraan Tamu
        </button>
    </div>
</div>

<!-- Quota Cards Bar (Motor vs Mobil) -->
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card p-3 border-start border-warning border-4 shadow-sm">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="badge bg-warning text-dark text-uppercase mb-1"><i class="fa-solid fa-motorcycle me-1"></i> Parkir Sepeda Motor</span>
                    <div class="d-flex align-items-baseline gap-2">
                        <h4 class="fw-bold mb-0 text-light"><span id="badgeSisaMotor" class="font-mono">{{ $quota->sisa_motor }}</span> <small class="fs-6 text-muted fw-normal">Sisa Slot</small></h4>
                        <span class="text-muted small font-mono">({{ $quota->terisi_motor }} / {{ $quota->kapasitas_motor }} Terisi)</span>
                    </div>
                </div>
                <div class="text-end">
                    <span class="fs-5 fw-bold text-warning font-mono" id="badgePersenMotor">{{ $quota->persen_motor }}%</span>
                </div>
            </div>
            <div class="progress mt-2" style="height: 8px; border-radius: 4px; background: #0e1524;">
                <div class="progress-bar bg-warning" id="progBarMotor" style="width: {{ $quota->persen_motor }}%; border-radius: 4px;"></div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card p-3 border-start border-4 shadow-sm" style="border-left-color: #6366f1 !important;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="badge bg-primary text-uppercase mb-1" style="background: #6366f1 !important;"><i class="fa-solid fa-car me-1"></i> Parkir Mobil</span>
                    <div class="d-flex align-items-baseline gap-2">
                        <h4 class="fw-bold mb-0 text-light"><span id="badgeSisaMobil" class="font-mono">{{ $quota->sisa_mobil }}</span> <small class="fs-6 text-muted fw-normal">Sisa Slot</small></h4>
                        <span class="text-muted small font-mono">({{ $quota->terisi_mobil }} / {{ $quota->kapasitas_mobil }} Terisi)</span>
                    </div>
                </div>
                <div class="text-end">
                    <span class="fs-5 fw-bold font-mono" id="badgePersenMobil" style="color: #818cf8;">{{ $quota->persen_mobil }}%</span>
                </div>
            </div>
            <div class="progress mt-2" style="height: 8px; border-radius: 4px; background: #0e1524;">
                <div class="progress-bar" id="progBarMobil" style="width: {{ $quota->persen_mobil }}%; background: linear-gradient(90deg, #6366f1, #06b6d4); border-radius: 4px;"></div>
            </div>
        </div>
    </div>
</div>

<!-- Grid Utama: Kolom Kiri (Scanner & Simulator) & Kolom Kanan (Status Gerbang & Tabel Kendaraan) -->
<div class="row g-4">
    <!-- Kolom Kiri: Scanner Kamera Web & Simulator Palang Gerbang -->
    <div class="col-lg-5">
        <!-- Card 1: Scanner Kamera Web & Input Cepat -->
        <div class="card p-4 shadow-sm mb-4 border-top border-4" style="border-top-color: #06b6d4 !important;">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0 text-light d-flex align-items-center gap-2">
                    <i class="fa-solid fa-camera" style="color: #06b6d4;"></i> Scanner Kamera Web
                </h5>
                <span class="badge bg-secondary rounded-pill px-3 py-1 small" id="scannerStatusBadge">
                    <i class="fa-solid fa-circle-pause me-1"></i> STANDBY
                </span>
            </div>

            <!-- Area Video Scanner html5-qrcode -->
            <div class="bg-dark rounded-3 position-relative overflow-hidden mb-3 text-center" style="min-height: 250px;">
                <div id="qr-reader" class="w-100"></div>
                <div id="scannerPlaceholder" class="p-5 d-flex flex-column align-items-center justify-content-center text-white-50" style="min-height: 250px;">
                    <i class="fa-solid fa-qrcode fs-1 text-warning mb-3"></i>
                    <h6 class="fw-bold text-white mb-1">Kamera Scanner QR Code</h6>
                    <small class="text-muted text-center">Pilih perangkat kamera di bawah lalu klik "Nyalakan Kamera".</small>
                </div>
            </div>

            <!-- Notifikasi Cooldown / Anti-Double Scan -->
            <div id="scanCooldownNotice" class="alert alert-warning py-1 px-3 small d-none mb-3 border-0 text-center rounded-pill shadow-sm" role="alert"></div>

            <!-- Error Box Diagnostik -->
            <div id="scannerErrorAlert" class="alert alert-danger py-2 small d-none mb-3" role="alert" style="background: rgba(239, 68, 68, 0.15); border: 1px solid rgba(239, 68, 68, 0.3); color: #fca5a5;"></div>

            <!-- Dropdown Pemilihan Kamera (Multi-Camera / USB Capture / Virtual Camera support) -->
            <div class="mb-3" id="camera-select-wrapper">
                <label class="form-label small fw-semibold text-secondary mb-1 d-flex justify-content-between align-items-center">
                    <span><i class="fa-solid fa-video me-1" style="color: #6366f1;"></i> Pilih Perangkat Kamera:</span>
                    <a href="javascript:void(0)" onclick="loadCameraList(true)" class="text-decoration-none small text-muted" style="font-size: 0.72rem;">
                        <i class="fa-solid fa-rotate me-1"></i> Refresh Daftar Kamera
                    </a>
                </label>
                <div class="input-group input-group-sm">
                    <select id="camera-select" class="form-select form-select-sm" onchange="onCameraChange()" style="background: #0b0f19; border-color: var(--border-subtle); color: #f8fafc;">
                        <option value="">-- Mendeteksi Kamera Perangkat... --</option>
                    </select>
                </div>
                <!-- Catatan Fleksibilitas USB & Kamera CCTV IP -->
                <div class="mt-2 p-2 rounded-2" style="background: rgba(11, 15, 25, 0.6); border: 1px solid rgba(148, 163, 184, 0.1);">
                    <div class="d-flex align-items-center gap-1 text-info small mb-1" style="font-size: 0.72rem;">
                        <i class="fa-solid fa-bolt"></i>
                        <span class="fw-semibold">Auto-Detect USB Aktif:</span>
                        <span class="text-secondary">Webcam laptop, kamera USB eksternal, &amp; USB capture card terdeteksi otomatis saat dicolokkan.</span>
                    </div>
                    <div class="text-muted" style="font-size: 0.68rem; line-height: 1.35;">
                        <i class="fa-solid fa-network-wired me-1"></i> <em>Untuk Kamera IP/CCTV RTSP: Sambungkan via USB Video Capture, atau gunakan software virtual webcam (misal OBS Virtual Camera) agar dikenali browser.</em>
                    </div>
                </div>
            </div>

            <!-- Kontrol Tombol Kamera & Scan dari File -->
            <div class="d-flex flex-column gap-2 mb-3">
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-sm rounded-pill flex-fill fw-bold shadow-sm text-white" id="btnStartScan" onclick="startScanner()" style="background: linear-gradient(135deg, #6366f1, #06b6d4); border: none; min-height: 40px;">
                        <i class="fa-solid fa-play me-1"></i> Nyalakan Kamera
                    </button>
                    <button type="button" class="btn btn-danger btn-sm rounded-pill flex-fill fw-bold d-none shadow-sm" id="btnStopScan" onclick="stopScanner()" style="min-height: 40px;">
                        <i class="fa-solid fa-stop me-1"></i> Matikan Kamera
                    </button>
                </div>

                <!-- Tombol Cadangan: Scan dari File Gambar QR -->
                <input type="file" id="qrFileInput" accept="image/*" class="d-none" onchange="handleFileQr(this)">
                <button type="button" class="btn btn-outline-light btn-sm rounded-pill w-100 fw-semibold" onclick="document.getElementById('qrFileInput').click()" style="border-color: var(--border-subtle); color: #94a3b8; min-height: 38px;">
                    <i class="fa-solid fa-file-image me-1" style="color: #06b6d4;"></i> Scan dari File Gambar QR (Cadangan Demo)
                </button>
            </div>

            <!-- Manual Input / Scanner Barcode Hardware -->
            <div class="border-top pt-3" style="border-color: var(--border-subtle) !important;">
                <label class="form-label small fw-semibold text-secondary mb-1">
                    <i class="fa-solid fa-keyboard me-1"></i> Input Manual / Scanner USB
                </label>
                <div class="input-group">
                    <input type="text" id="manualQrInput" class="form-control form-control-sm font-mono" placeholder="Scan Barcode / Ketik NIM_NAMA..." style="background: #0b0f19; border-color: var(--border-subtle); color: #f8fafc;">
                    <button class="btn btn-sm fw-bold px-3 text-white" type="button" onclick="submitManualQr()" style="background: linear-gradient(135deg, #6366f1, #06b6d4); border: none;">
                        <i class="fa-solid fa-arrow-right"></i> Proses
                    </button>
                </div>
                <small class="text-muted" style="font-size: 0.72rem;">Format: <code>NIM_NAMA</code> atau <code>NIP_NAMA</code> atau <code>NIM/NIP</code> saja.</small>
            </div>

            <!-- Demo Pills untuk Pengujian Cepat Penguji / Dosen -->
            <div class="mt-3 pt-2 border-top" style="border-color: var(--border-subtle) !important;">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <small class="fw-bold text-secondary">Uji Coba Cepat (Simulasi Sekali Klik):</small>
                    <a href="{{ asset('images/sample_qr_jibril.png') }}" download class="small text-decoration-none" style="font-size: 0.72rem; color: #818cf8;">
                        <i class="fa-solid fa-download me-1"></i> Download QR Jibril
                    </a>
                </div>
                <div class="d-flex flex-wrap gap-1">
                    <span class="badge border demo-chip" onclick="quickTestScan('2388010051_MUHAMMAD JIBRIL JUDEX FACTI ALIYUDIN')" style="background: #0d1424; border-color: var(--border-subtle) !important; color: #cbd5e1;">
                        <i class="fa-solid fa-user-graduate me-1" style="color: #818cf8;"></i> Jibril (Mhs)
                    </span>
                    <span class="badge border demo-chip" onclick="quickTestScan('198501102010121001_DR HENDRA M KOM')" style="background: #0d1424; border-color: var(--border-subtle) !important; color: #cbd5e1;">
                        <i class="fa-solid fa-chalkboard-user text-success me-1"></i> Dr. Hendra (Dosen)
                    </span>
                    <span class="badge border demo-chip" onclick="quickTestScan('199003152015041002_SITI RAHMAWATI S KOM')" style="background: #0d1424; border-color: var(--border-subtle) !important; color: #cbd5e1;">
                        <i class="fa-solid fa-id-badge text-info me-1"></i> Siti (Staff)
                    </span>
                </div>
            </div>
        </div>

        <!-- Card 2: Simulasi Palang Pintu Gerbang (Barrier Gate Simulator) -->
        <div class="card p-4 shadow-sm mb-4 border-top border-4" style="border-top-color: #6366f1 !important;">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h5 class="fw-bold mb-0 text-light d-flex align-items-center gap-2">
                    <i class="fa-solid fa-traffic-light text-warning"></i> Simulasi Palang Pintu Gerbang
                </h5>
                <span class="badge bg-danger rounded-pill px-3 py-1 small" id="barrierStatusBadge">
                    <i class="fa-solid fa-lock me-1"></i> TERTUTUP (STANDBY)
                </span>
            </div>
            <p class="text-secondary small mb-3">Visualisasi real-time portal palang otomatis kampus berbasis sinyal hardware IoT.</p>

            <!-- Visual Stage Area Simulator -->
            <div class="barrier-scene mb-3">
                <!-- Langit & Garis sensor info -->
                <div class="position-absolute top-0 start-0 p-2 text-white-50 small d-flex justify-content-between w-100">
                    <span style="font-size: 0.7rem;"><i class="fa-solid fa-microchip text-warning me-1"></i> ESP32 RELAY ACTIVE</span>
                    <span id="barrierDirectionBadge" class="badge bg-dark border text-light" style="font-size: 0.68rem;">STANDBY</span>
                </div>

                <!-- Jalur Aspal & Marka -->
                <div class="road-surface">
                    <div class="road-dash"></div>
                </div>

                <!-- Zona Induksi Loop Detector Sensor -->
                <div class="loop-detector-zone" id="loopDetectorBox">
                    <i class="fa-solid fa-rss me-1"></i> LOOP SENSOR
                </div>

                <!-- Mesin Portal Barrier Housing -->
                <div class="gate-housing">
                    <div class="gate-led-housing">
                        <div class="led-light led-red active" id="ledRed"></div>
                        <div class="led-light led-green inactive" id="ledGreen"></div>
                    </div>
                </div>

                <!-- Pivot & Palang Pintu (Boom Arm) -->
                <div class="gate-pivot"></div>
                <div class="boom-arm" id="boomArm">
                    <div class="boom-tip"></div>
                </div>

                <!-- Kendaraan yang Melintas (Motor / Mobil) -->
                <div class="vehicle-sim" id="vehicleSim">
                    <i class="fa-solid fa-motorcycle text-warning fs-2" id="simVehicleIcon"></i>
                </div>
            </div>

            <!-- Panel Status Loop Detector & Info Pengendara -->
            <div class="p-2.5 rounded-3 mb-3" style="background: #0e1524; border: 1px solid var(--border-subtle); padding: 12px;">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <small class="fw-bold text-light" id="simDriverName">
                        <i class="fa-solid fa-id-card text-success me-1"></i> Tidak ada kendaraan aktif
                    </small>
                    <span class="badge-plate" id="simPlateNumber">-</span>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <small class="text-secondary" style="font-size: 0.72rem;" id="simStatusSubtext">Palang pintu tertutup aman.</small>
                    <span class="badge bg-dark text-warning border small" id="simTimerBadge">
                        <i class="fa-solid fa-stopwatch me-1"></i> Auto-Close: <span id="simSecondsLeft">--</span>
                    </span>
                </div>
            </div>

            <!-- Tombol Kontrol Manual Petugas Security -->
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-outline-success btn-sm rounded-pill flex-fill fw-bold" onclick="sendManualCommand('OPEN')">
                    <i class="fa-solid fa-lock-open me-1"></i> Buka Manual (Darurat)
                </button>
                <button type="button" class="btn btn-outline-danger btn-sm rounded-pill flex-fill fw-bold" onclick="sendManualCommand('CLOSE')">
                    <i class="fa-solid fa-lock me-1"></i> Tutup Palang
                </button>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Status Gerbang Terkini, Tombol Kontrol Manual/Tamu, serta Tabel Kendaraan di Dalam Parkir -->
    <div class="col-lg-7">
        <!-- Card 1: Kartu Hasil Deteksi Terkini (Visual Feedback Gerbang) -->
        <div class="card p-4 shadow-sm mb-4 border-top border-4" id="gateResultCard" style="border-top-color: #10b981 !important;">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="fw-bold text-light mb-0 d-flex align-items-center gap-2">
                        <i class="fa-solid fa-tower-broadcast text-success"></i> Status Palang Gerbang Terkini
                    </h5>
                    <small class="text-secondary">Umpan balik real-time akses gerbang &amp; pengendara</small>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-outline-success btn-sm rounded-pill fw-bold" onclick="sendManualCommand('OPEN')">
                        <i class="fa-solid fa-lock-open me-1"></i> Buka Manual
                    </button>
                    <button class="btn btn-sm rounded-pill fw-bold shadow-sm text-white" data-bs-toggle="modal" data-bs-target="#quickGuestModal" style="background: linear-gradient(135deg, #6366f1, #06b6d4); border: none;">
                        <i class="fa-solid fa-user-plus me-1"></i> Input Tamu
                    </button>
                </div>
            </div>
            
            <div id="gateStatusContainer" class="p-3 rounded-3 text-center" style="background: #0e1524; border: 1px solid var(--border-subtle);">
                @if($latestLog)
                    <div class="mb-2">
                        @if($latestLog->status === 'IN')
                            <span class="badge badge-soft-success px-3 py-2 fs-6">
                                <i class="fa-solid fa-door-open me-1"></i> OPEN GATE - MASUK KAMPUS
                            </span>
                        @else
                            <span class="badge badge-soft-info px-3 py-2 fs-6">
                                <i class="fa-solid fa-door-open me-1"></i> OPEN GATE - KELUAR KAMPUS
                            </span>
                        @endif
                    </div>
                    <h5 class="fw-bold text-light mb-1">{{ $latestLog->nama_pengendara }}</h5>
                    <p class="text-secondary small mb-2">
                        Plat: <span class="badge-plate">{{ $latestLog->plat_nomor ?? '-' }}</span> &bull;
                        Jenis: <span class="badge text-capitalize" style="background: #1e293b; color: #94a3b8; border: 1px solid var(--border-subtle);">{{ $latestLog->jenis_kendaraan }}</span> &bull;
                        Tipe: <span class="badge text-capitalize" style="background: #0d1424; color: #818cf8; border: 1px solid var(--border-subtle);">{{ $latestLog->tipe_pengguna }}</span>
                    </p>
                    <small class="text-muted d-block font-mono">Waktu: {{ $latestLog->waktu_masuk->format('H:i:s d/m/Y') }}</small>
                @else
                    <div class="text-secondary py-3">
                        <i class="fa-solid fa-barcode fs-1 mb-2 opacity-50"></i>
                        <p class="mb-0 small text-secondary">Belum ada aktivitas scan gerbang.</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Card 2: Daftar Kendaraan yang Sedang Parkir di Dalam (Status: IN) -->
        <div class="card p-4 shadow-sm">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="fw-bold text-light mb-0 d-flex align-items-center gap-2">
                        <i class="fa-solid fa-square-parking text-success"></i> Kendaraan di Dalam Parkir
                    </h5>
                    <small class="text-secondary">Total <span id="countParkedActive" class="fw-bold text-success font-mono">{{ $recentParked->count() }}</span> kendaraan aktif (Status IN)</small>
                </div>
                <span class="badge badge-soft-success p-2"><i class="fa-solid fa-circle me-1 small"></i> Status: IN</span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="small" style="background: rgba(148, 163, 184, 0.05); color: #94a3b8;">
                        <tr>
                            <th>Pengendara / Civitas</th>
                            <th>Plat &amp; Jenis</th>
                            <th>Jam Masuk</th>
                            <th>Durasi</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="parkedTableBody">
                        @forelse($recentParked as $park)
                            <tr id="row-log-{{ $park->id }}">
                                <td>
                                    <div class="fw-bold text-light">{{ $park->nama_pengendara }}</div>
                                    @if($park->tipe_pengguna === 'civitas' && $park->civitas)
                                        <small class="text-muted font-mono">{{ $park->civitas->nim_nip }} ({{ ucfirst($park->civitas->role) }})</small>
                                    @else
                                        <span class="badge badge-soft-warning" style="font-size: 0.7rem;">Tamu Kampus</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge-plate">{{ $park->plat_nomor ?? '-' }}</span>
                                    <small class="d-block text-secondary text-capitalize">{{ $park->jenis_kendaraan }}</small>
                                </td>
                                <td>
                                    <div class="fw-semibold small font-mono text-light">{{ $park->waktu_masuk->format('H:i') }} WIB</div>
                                    <small class="text-muted font-mono" style="font-size: 0.7rem;">{{ $park->waktu_masuk->format('d/m/Y') }}</small>
                                </td>
                                <td>
                                    <span class="badge small font-mono" style="background: #0d1424; border: 1px solid var(--border-subtle); color: #cbd5e1;">{{ $park->waktu_masuk->diffForHumans(null, true) }}</span>
                                </td>
                                <td class="text-end">
                                    <form action="{{ route('security.quick_exit', $park->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="return confirm('Proses checkout keluar kendaraan {{ $park->plat_nomor }}?')">
                                            <i class="fa-solid fa-arrow-right-from-bracket me-1"></i> Checkout
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr id="emptyParkedRow">
                                <td colspan="5" class="text-center py-4 text-secondary">
                                    Tidak ada kendaraan yang sedang terparkir saat ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Quick Entry Tamu -->
<div class="modal fade" id="quickGuestModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="background: #131a2a; border: 1px solid var(--border-subtle); color: #f8fafc; border-radius: 16px;">
            <form action="{{ route('security.quick_entry') }}" method="POST">
                @csrf
                <div class="modal-header border-bottom" style="border-color: var(--border-subtle) !important;">
                    <h5 class="modal-title fw-bold text-light"><i class="fa-solid fa-user-plus me-2" style="color: #06b6d4;"></i> Input Kendaraan Tamu</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Nama Pengendara / Tamu</label>
                        <input type="text" name="nama_pengendara" class="form-control" placeholder="Contoh: Drs. H. Mulyadi" required style="background: #0b0f19; border: 1px solid var(--border-subtle); color: #f8fafc;">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Plat Nomor Kendaraan</label>
                        <input type="text" name="plat_nomor" class="form-control text-uppercase fw-bold font-mono" placeholder="Contoh: B 9988 TM" required style="background: #0b0f19; border: 1px solid var(--border-subtle); color: #f8fafc;">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Jenis Kendaraan</label>
                        <select name="jenis_kendaraan" class="form-select" required style="background: #0b0f19; border: 1px solid var(--border-subtle); color: #f8fafc;">
                            <option value="motor">Sepeda Motor</option>
                            <option value="mobil" selected>Mobil</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Keperluan / Keterangan</label>
                        <input type="text" name="notes" class="form-control" placeholder="Tamu Rektorat / Pengiriman Barang" style="background: #0b0f19; border: 1px solid var(--border-subtle); color: #f8fafc;">
                    </div>
                </div>
                <div class="modal-footer border-top" style="border-color: var(--border-subtle) !important;">
                    <button type="button" class="btn btn-outline-light btn-sm rounded-pill px-3" data-bs-dismiss="modal" style="border-color: var(--border-subtle);">Batal</button>
                    <button type="submit" class="btn btn-sm fw-bold rounded-pill text-white px-3" style="background: linear-gradient(135deg, #6366f1, #06b6d4); border: none;">Buka Gerbang Tamu</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- html5-qrcode library (Local Asset dengan CDN Fallback) -->
<script src="{{ asset('js/html5-qrcode.min.js') }}"></script>
<script>
    if (typeof Html5Qrcode === 'undefined') {
        document.write('<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"><\/script>');
    }
</script>

<script>
    let html5QrCode = null;
    let isScanning = false;
    let selectedActiveCameraId = null;
    let wasNoCameraState = false;
    let isAutoStartingOnPlug = false;
    let lastScanData = '';
    let lastScanTime = 0;
    let isCooldown = false;
    let cooldownTimer = null;
    let lastSeenTriggerId = null;
    const SCAN_COOLDOWN_MS = 4000;

    function showCooldownNotice(seconds, message = null) {
        const notice = document.getElementById('scanCooldownNotice');
        if (!notice) return;
        const msg = message || `Kamera dalam jeda anti-double scan (${seconds}s). Mohon tunggu sebentar...`;
        notice.innerHTML = `<i class="fa-solid fa-hourglass-half text-warning me-1"></i> ${msg}`;
        notice.classList.remove('d-none');
        setTimeout(() => {
            notice.classList.add('d-none');
        }, 1800);
    }

    function startScanCooldown() {
        isCooldown = true;
        let sisa = Math.round(SCAN_COOLDOWN_MS / 1000);
        const badge = document.getElementById('scannerStatusBadge');
        if (cooldownTimer) clearInterval(cooldownTimer);

        if (isScanning && badge) {
            badge.className = 'badge bg-warning text-dark rounded-pill px-3 py-1 small fw-bold';
            badge.innerHTML = `<i class="fa-solid fa-clock-rotate-left fa-spin me-1"></i> COOLDOWN (${sisa}s)`;
        }

        cooldownTimer = setInterval(() => {
            sisa--;
            if (sisa > 0) {
                if (isScanning && badge) {
                    badge.innerHTML = `<i class="fa-solid fa-clock-rotate-left fa-spin me-1"></i> COOLDOWN (${sisa}s)`;
                }
            } else {
                clearInterval(cooldownTimer);
                cooldownTimer = null;
                isCooldown = false;
                if (isScanning && badge) {
                    badge.className = 'badge bg-success rounded-pill px-3 py-1 small';
                    badge.innerHTML = '<i class="fa-solid fa-video me-1"></i> SCANNER AKTIF';
                }
            }
        }, 1000);
    }

    // Inisialisasi daftar kamera saat halaman dimuat & pasang listener auto-detect USB
    document.addEventListener("DOMContentLoaded", function () {
        loadCameraList(false);

        // Auto-detect saat webcam / perangkat video USB dicolokkan atau dicabut
        if (navigator.mediaDevices && typeof navigator.mediaDevices.addEventListener === 'function') {
            navigator.mediaDevices.addEventListener('devicechange', async () => {
                await handleDeviceChange();
            });
        }
    });

    // Deteksi apakah error disebabkan oleh perangkat kamera tidak ditemukan
    function isCameraNotFoundError(err) {
        if (!err) return false;
        const name = err.name || '';
        const msg = (err.message || String(err)).toLowerCase();
        return name === 'NotFoundError' || 
               name === 'DevicesNotFoundError' || 
               name === 'OverconstrainedError' ||
               msg.includes('requested device not found') ||
               msg.includes('notfounderror') ||
               msg.includes('no camera') ||
               msg.includes('no device') ||
               msg.includes('device not found') ||
               msg.includes('kamera tidak ditemukan');
    }

    // Deteksi apakah kamera terdeteksi tetapi gagal dimulai (hardware switch mati / dipakai app lain)
    function isCameraNotReadableError(err) {
        if (!err) return false;
        const name = err.name || '';
        const msg = (err.message || String(err)).toLowerCase();
        return name === 'NotReadableError' ||
               name === 'TrackStartError' ||
               msg.includes('notreadableerror') ||
               msg.includes('trackstarterror') ||
               msg.includes('could not start video source');
    }

    // Penanganan otomatis saat perangkat video USB dicolok atau dicabut
    async function handleDeviceChange() {
        const camSelect = document.getElementById('camera-select');
        const prevHadNoCameras = !camSelect || camSelect.options.length <= 1 || !camSelect.value || wasNoCameraState;

        // Ambil daftar perangkat kamera terbaru
        const devices = await loadCameraList(false);

        if (devices && devices.length > 0) {
            wasNoCameraState = false;

            // Jika scanner sedang aktif
            if (isScanning && selectedActiveCameraId) {
                // Periksa apakah kamera yang sedang aktif masih terhubung
                const stillExists = devices.some(d => d.id === selectedActiveCameraId);
                if (!stillExists) {
                    // Kamera yang sedang aktif dicabut pengguna! Hentikan stream lama dengan aman
                    await stopScanner();
                    const errorBox = document.getElementById('scannerErrorAlert');
                    if (errorBox) {
                        errorBox.classList.remove('d-none');
                        errorBox.innerHTML = `<strong>Perangkat Video Terputus:</strong> Kamera yang sedang aktif telah dicabut.<br><small>Daftar kamera telah diperbarui otomatis. Silakan pilih kamera yang tersedia lalu klik <strong>'Nyalakan Kamera'</strong>.</small>`;
                    }
                    return;
                }
            }

            // Jika sebelumnya tidak ada kamera (atau scanner belum nyala dan baru dicolok), otomatis coba nyalakan
            if (!isScanning && prevHadNoCameras && !isAutoStartingOnPlug) {
                isAutoStartingOnPlug = true;
                try {
                    await startScanner(true); // silent auto start
                } catch (e) {
                    // Graceful fallback tanpa spam console
                } finally {
                    isAutoStartingOnPlug = false;
                }
            }
        } else {
            // Semua kamera dicabut / tidak ada perangkat video tersisa
            wasNoCameraState = true;
            if (isScanning) {
                await stopScanner();
            }
            const errorBox = document.getElementById('scannerErrorAlert');
            if (errorBox) {
                errorBox.classList.remove('d-none');
                errorBox.innerHTML = `<strong>Kamera Tidak Terdeteksi:</strong> Perangkat video/kamera telah dicabut.<br><small class="text-warning"><i class="fa-solid fa-circle-info me-1"></i> Gunakan tombol <strong>'Scan dari File Gambar QR'</strong> atau hubungkan kembali kamera USB.</small>`;
            }
        }
    }

    // Mengambil semua perangkat kamera dengan Html5Qrcode.getCameras()
    async function loadCameraList(showNotification = false) {
        const camSelect = document.getElementById('camera-select');
        const errorBox = document.getElementById('scannerErrorAlert');

        if (typeof Html5Qrcode === 'undefined') {
            if (camSelect) camSelect.innerHTML = '<option value="">Library QR belum termuat</option>';
            return [];
        }

        try {
            const devices = await Html5Qrcode.getCameras();
            if (devices && devices.length > 0) {
                wasNoCameraState = false;
                const currentVal = camSelect ? camSelect.value : '';
                if (camSelect) {
                    camSelect.innerHTML = '';
                    devices.forEach((device, index) => {
                        const opt = document.createElement('option');
                        opt.value = device.id;
                        // Mendukung laptop webcam, webcam USB, USB capture card, virtual webcam
                        opt.text = device.label || `Perangkat Video ${index + 1} (${device.id.substring(0, 8)}...)`;
                        camSelect.appendChild(opt);
                    });
                    // Pertahankan pilihan kamera jika masih ada
                    if (currentVal && devices.some(d => d.id === currentVal)) {
                        camSelect.value = currentVal;
                    }
                }
                if (errorBox) errorBox.classList.add('d-none');
                if (showNotification) {
                    alert(`Berhasil mendeteksi ${devices.length} perangkat kamera/video.`);
                }
                return devices;
            } else {
                wasNoCameraState = true;
                if (camSelect) camSelect.innerHTML = '<option value="">Kamera Tidak Terdeteksi (Mode File/Manual)</option>';
                return [];
            }
        } catch (err) {
            wasNoCameraState = true;
            if (camSelect) camSelect.innerHTML = '<option value="">Kamera Tidak Tersedia (Mode File/Manual)</option>';
            if (!isCameraNotFoundError(err)) {
                console.error("Gagal membaca daftar kamera:", err);
            }
            if (showNotification) {
                if (isCameraNotFoundError(err)) {
                    alert("Kamera tidak ditemukan pada perangkat ini. Anda dapat menggunakan fitur 'Scan dari File Gambar QR' atau Barcode Scanner.");
                } else {
                    const errMsg = (err && err.message) ? err.message : String(err);
                    alert("Gagal membaca daftar kamera: " + errMsg);
                }
            }
            return [];
        }
    }

    // Ganti kamera saat scanner sedang aktif
    function onCameraChange() {
        if (isScanning) {
            stopScanner().then(() => {
                startScanner();
            });
        }
    }

    // Fallback bertingkat untuk start kamera agar tidak memunculkan "Requested device not found"
    async function startCameraWithFallback(cameraId, config) {
        let lastReadableError = null;

        // Tier 1: Coba dengan cameraId spesifik jika ada
        if (cameraId) {
            try {
                await html5QrCode.start(cameraId, config, onScanSuccess, () => {});
                selectedActiveCameraId = cameraId;
                return;
            } catch (err1) {
                if (isCameraNotReadableError(err1)) {
                    lastReadableError = err1;
                }
            }
        }

        // Tier 2: Coba dengan { facingMode: "environment" } (Kamera Belakang / Default)
        try {
            await html5QrCode.start({ facingMode: "environment" }, config, onScanSuccess, () => {});
            selectedActiveCameraId = cameraId || 'environment';
            return;
        } catch (err2) {
            if (isCameraNotReadableError(err2)) {
                lastReadableError = lastReadableError || err2;
            }
        }

        // Tier 3: Coba dengan { facingMode: "user" } (Webcam Laptop / Kamera Depan)
        try {
            await html5QrCode.start({ facingMode: "user" }, config, onScanSuccess, () => {});
            selectedActiveCameraId = cameraId || 'user';
            return;
        } catch (err3) {
            if (isCameraNotReadableError(err3)) {
                lastReadableError = lastReadableError || err3;
            }
        }

        // Tier 4: Ambil ulang getCameras dan tetap izinkan mencoba seluruh perangkat tersedia
        const devices = await Html5Qrcode.getCameras().catch(() => []);
        if (devices && devices.length > 0) {
            for (let i = 0; i < devices.length; i++) {
                try {
                    await html5QrCode.start(devices[i].id, config, onScanSuccess, () => {});
                    const camSelect = document.getElementById('camera-select');
                    if (camSelect) camSelect.value = devices[i].id;
                    selectedActiveCameraId = devices[i].id;
                    return;
                } catch (e) {
                    if (isCameraNotReadableError(e)) {
                        lastReadableError = lastReadableError || e;
                    }
                }
            }
        }

        if (lastReadableError) {
            throw lastReadableError;
        }

        // Jika semua tier gagal dan tidak ada perangkat kamera
        const notFoundErr = new Error("Kamera tidak ditemukan pada perangkat ini.");
        notFoundErr.name = "NotFoundError";
        throw notFoundErr;
    }

    // Memulai pemindaian kamera
    async function startScanner(silent = false) {
        if (isScanning) return;

        const qrBox = document.getElementById('qr-reader');
        const placeholder = document.getElementById('scannerPlaceholder');
        const badge = document.getElementById('scannerStatusBadge');
        const btnStart = document.getElementById('btnStartScan');
        const btnStop = document.getElementById('btnStopScan');
        const camSelect = document.getElementById('camera-select');
        const errorBox = document.getElementById('scannerErrorAlert');

        errorBox.classList.add('d-none');
        errorBox.innerText = '';

        if (typeof Html5Qrcode === 'undefined') {
            const errText = "Library html5-qrcode belum selesai dimuat. Silakan periksa koneksi atau muat ulang halaman.";
            errorBox.classList.remove('d-none');
            errorBox.innerText = errText;
            if (!silent) alert(errText);
            return;
        }

        try {
            // Ambil daftar kamera jika dropdown masih kosong
            try {
                if (!camSelect.value || camSelect.options.length <= 1) {
                    const devices = await Html5Qrcode.getCameras().catch(() => []);
                    if (devices && devices.length > 0) {
                        camSelect.innerHTML = '';
                        devices.forEach((device, index) => {
                            const opt = document.createElement('option');
                            opt.value = device.id;
                            opt.text = device.label || `Perangkat Video ${index + 1}`;
                            camSelect.appendChild(opt);
                        });
                    }
                }
            } catch (e) {
                if (!isCameraNotFoundError(e)) {
                    console.error("Kesalahan pemeriksaan kamera:", e);
                }
            }

            let selectedCameraId = camSelect.value || null;

            if (!html5QrCode) {
                html5QrCode = new Html5Qrcode("qr-reader");
            }

            placeholder.classList.add('d-none');
            qrBox.classList.add('scanner-active-border');

            const config = {
                fps: 10,
                qrbox: { width: 250, height: 250 }
            };

            await startCameraWithFallback(selectedCameraId, config);

            isScanning = true;
            badge.className = 'badge bg-success rounded-pill px-3 py-1 small';
            badge.innerHTML = '<i class="fa-solid fa-video me-1"></i> SCANNER AKTIF';
            btnStart.classList.add('d-none');
            btnStop.classList.remove('d-none');

        } catch (err) {
            const isNotFound = isCameraNotFoundError(err);
            const isNotReadable = isCameraNotReadableError(err);
            if (!isNotFound && !isNotReadable) {
                console.error("Gagal memulai scanner kamera:", err);
            }

            const errMsg = (err && err.message) ? err.message : String(err);

            // Tetap izinkan fallback pemilihan perangkat kamera dari Html5Qrcode.getCameras()
            loadCameraList(false).catch(() => {});

            errorBox.classList.remove('d-none');
            if (isNotReadable) {
                errorBox.innerHTML = `<strong>Kamera Gagal Dimulai (NotReadableError):</strong> Webcam terdeteksi tetapi gagal dimulai (NotReadableError). Pastikan tombol kamera di keyboard laptop aktif, tutup aplikasi/tab lain yang memakai kamera, lalu klik <strong>Refresh Daftar Kamera</strong>.`;
                if (!silent) alert("Webcam terdeteksi tetapi gagal dimulai (NotReadableError). Pastikan tombol kamera di keyboard laptop aktif, tutup aplikasi/tab lain yang memakai kamera, lalu klik Refresh Daftar Kamera.");
            } else if (isNotFound) {
                errorBox.innerHTML = `<strong>Kamera Tidak Ditemukan:</strong> Tidak ada webcam atau perangkat video input yang terdeteksi.<br><small class="text-warning"><i class="fa-solid fa-circle-info me-1"></i> Mode Cadangan Tersedia: Anda dapat menggunakan tombol <strong>'Scan dari File Gambar QR (Cadangan Demo)'</strong> atau <strong>Input Manual / USB Barcode</strong> di samping.</small>`;
            } else {
                errorBox.innerHTML = `<strong>Kendala Kamera:</strong> ${errMsg}<br><small>Pastikan izin webcam aktif di browser, atau gunakan tombol 'Scan dari File Gambar QR' sebagai cadangan demo.</small>`;
                if (!silent) alert("Gagal mengakses kamera!\n\nPesan: " + errMsg);
            }

            stopScanner();
        }
    }

    // Menghentikan scanner kamera
    function stopScanner() {
        const qrBox = document.getElementById('qr-reader');
        const placeholder = document.getElementById('scannerPlaceholder');
        const badge = document.getElementById('scannerStatusBadge');
        const btnStart = document.getElementById('btnStartScan');
        const btnStop = document.getElementById('btnStopScan');

        selectedActiveCameraId = null;

        if (html5QrCode && isScanning) {
            return html5QrCode.stop().then(() => {
                html5QrCode.clear();
                isScanning = false;
                placeholder.classList.remove('d-none');
                qrBox.classList.remove('scanner-active-border');
                badge.className = 'badge bg-secondary rounded-pill px-3 py-1 small';
                badge.innerHTML = '<i class="fa-solid fa-circle-pause me-1"></i> STANDBY';
                btnStart.classList.remove('d-none');
                btnStop.classList.add('d-none');
            }).catch(e => {
                if (!isCameraNotFoundError(e)) {
                    console.error("Error saat menghentikan scanner:", e);
                }
                isScanning = false;
            });
        } else {
            placeholder.classList.remove('d-none');
            qrBox.classList.remove('scanner-active-border');
            badge.className = 'badge bg-secondary rounded-pill px-3 py-1 small';
            badge.innerHTML = '<i class="fa-solid fa-circle-pause me-1"></i> STANDBY';
            btnStart.classList.remove('d-none');
            btnStop.classList.add('d-none');
            return Promise.resolve();
        }
    }

    // Pemindaian Cadangan dari File Gambar QR (html5QrCode.scanFile)
    function handleFileQr(fileInput) {
        if (!fileInput.files || fileInput.files.length === 0) return;
        const file = fileInput.files[0];

        if (typeof Html5Qrcode === 'undefined') {
            alert("Library QR belum siap.");
            return;
        }

        if (!html5QrCode) {
            html5QrCode = new Html5Qrcode("qr-reader");
        }

        // Hentikan scanner live jika sedang menyala
        const stopPromise = isScanning ? stopScanner() : Promise.resolve();

        stopPromise.then(() => {
            document.getElementById('scannerPlaceholder').classList.add('d-none');
            document.getElementById('qr-reader').classList.add('scanner-active-border');

            html5QrCode.scanFile(file, true)
                .then(decodedText => {
                    onScanSuccess(decodedText);
                })
                .catch(err => {
                    console.error("Gagal membaca file gambar QR:", err);
                    const errMsg = (err && err.message) ? err.message : String(err);
                    alert("Tidak dapat mendeteksi kode QR dari gambar yang dipilih:\n" + errMsg);
                })
                .finally(() => {
                    fileInput.value = '';
                });
        });
    }

    // Callback saat QR berhasil terbaca
    function onScanSuccess(decodedText, decodedResult) {
        const now = Date.now();
        const elapsed = now - lastScanTime;

        // Cegah double scan jika sedang dalam jeda cooldown kamera minimal 4 detik
        if (isCooldown || elapsed < SCAN_COOLDOWN_MS) {
            const sisa = Math.max(1, Math.ceil((SCAN_COOLDOWN_MS - elapsed) / 1000));
            showCooldownNotice(sisa);
            return;
        }

        startScanCooldown();
        lastScanData = decodedText;
        lastScanTime = now;
        processGateQr(decodedText);
    }

    // Input manual QR / NIM / NIP
    function submitManualQr() {
        const val = document.getElementById('manualQrInput').value.trim();
        if (!val) {
            alert('Masukkan kode QR atau NIM/NIP terlebih dahulu.');
            return;
        }
        processGateQr(val);
        document.getElementById('manualQrInput').value = '';
    }

    // Chip tombol demo cepat
    function quickTestScan(data) {
        processGateQr(data);
    }

    // Sintesis Suara Beep Audio Web API
    function playBeep(type = 'success') {
        try {
            const ctx = new (window.AudioContext || window.webkitAudioContext)();
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();
            osc.connect(gain);
            gain.connect(ctx.destination);
            
            if (type === 'success') {
                // Dua nada harmonis (Ding-Dong gerbang)
                osc.type = 'sine';
                osc.frequency.setValueAtTime(587.33, ctx.currentTime); // D5
                osc.frequency.setValueAtTime(880, ctx.currentTime + 0.1); // A5
                gain.gain.setValueAtTime(0.25, ctx.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.4);
                osc.start();
                osc.stop(ctx.currentTime + 0.4);
            } else {
                osc.type = 'sawtooth';
                osc.frequency.setValueAtTime(220, ctx.currentTime);
                gain.gain.setValueAtTime(0.3, ctx.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.35);
                osc.start();
                osc.stop(ctx.currentTime + 0.35);
            }
        } catch(e) {
            console.log('Audio Web API tidak aktif atau diblokir browser.');
        }
    }

    // ==========================================
    // LOGIKA SIMULATOR PALANG PINTU (BARRIER GATE)
    // ==========================================
    let gateTimerInterval = null;

    function animateBarrierGate(opts = {}) {
        const boomArm = document.getElementById('boomArm');
        const ledRed = document.getElementById('ledRed');
        const ledGreen = document.getElementById('ledGreen');
        const badge = document.getElementById('barrierStatusBadge');
        const directionBadge = document.getElementById('barrierDirectionBadge');
        const loopDetectorBox = document.getElementById('loopDetectorBox');
        const vehicleSim = document.getElementById('vehicleSim');
        const simVehicleIcon = document.getElementById('simVehicleIcon');
        const driverName = document.getElementById('simDriverName');
        const plateNumber = document.getElementById('simPlateNumber');
        const statusSubtext = document.getElementById('simStatusSubtext');
        const secondsLeftSpan = document.getElementById('simSecondsLeft');
        const timerBadge = document.getElementById('simTimerBadge');

        const driver = opts.driverName || 'Pengendara Terverifikasi';
        const plate = opts.plateNumber || '-';
        const direction = (opts.direction || 'MASUK').toUpperCase();
        const vType = (opts.vehicleType || 'motor').toLowerCase();

        // 1. Tampilkan data pengendara
        driverName.innerHTML = `<i class="fa-solid fa-user-check text-success me-1"></i> ${driver}`;
        plateNumber.innerText = plate;
        directionBadge.innerText = direction;
        directionBadge.className = direction === 'MASUK' ? 'badge bg-success' : 'badge bg-primary';
        statusSubtext.innerText = `Akses disetujui. Kendaraan melintasi sensor loop detector.`;

        // 2. Sesuaikan ikon kendaraan (Motor vs Mobil)
        if (vType.includes('mobil') || vType.includes('car')) {
            simVehicleIcon.className = 'fa-solid fa-car-side text-primary fs-2';
        } else {
            simVehicleIcon.className = 'fa-solid fa-motorcycle text-warning fs-2';
        }

        // 3. Gerakkan Palang (Boom Arm rotate -85deg) & Lampu LED Hijau
        boomArm.classList.add('open');
        ledRed.classList.remove('active');
        ledRed.classList.add('inactive');
        ledGreen.classList.remove('inactive');
        ledGreen.classList.add('active');
        loopDetectorBox.classList.add('active');

        badge.className = 'badge bg-success rounded-pill px-3 py-1 small';
        badge.innerHTML = '<i class="fa-solid fa-lock-open me-1"></i> PALANG TERBUKA';

        // 4. Animasi kendaraan melintas maju melewati palang
        vehicleSim.classList.remove('moving');
        void vehicleSim.offsetWidth; // trigger reflow
        vehicleSim.classList.add('moving');

        // 5. Hitung mundur 4 detik (Simulasi Loop Detector)
        if (gateTimerInterval) clearInterval(gateTimerInterval);
        let count = 4;
        secondsLeftSpan.innerText = count + 's';
        timerBadge.className = 'badge bg-warning text-dark border small fw-bold';

        gateTimerInterval = setInterval(() => {
            count--;
            if (count > 0) {
                secondsLeftSpan.innerText = count + 's';
            } else {
                clearInterval(gateTimerInterval);
                gateTimerInterval = null;
                resetBarrierGate();
            }
        }, 1000);
    }

    function resetBarrierGate() {
        const boomArm = document.getElementById('boomArm');
        const ledRed = document.getElementById('ledRed');
        const ledGreen = document.getElementById('ledGreen');
        const badge = document.getElementById('barrierStatusBadge');
        const loopDetectorBox = document.getElementById('loopDetectorBox');
        const vehicleSim = document.getElementById('vehicleSim');
        const directionBadge = document.getElementById('barrierDirectionBadge');
        const statusSubtext = document.getElementById('simStatusSubtext');
        const secondsLeftSpan = document.getElementById('simSecondsLeft');
        const timerBadge = document.getElementById('simTimerBadge');

        boomArm.classList.remove('open');
        ledRed.classList.remove('inactive');
        ledRed.classList.add('active');
        ledGreen.classList.remove('active');
        ledGreen.classList.add('inactive');
        loopDetectorBox.classList.remove('active');

        badge.className = 'badge bg-danger rounded-pill px-3 py-1 small';
        badge.innerHTML = '<i class="fa-solid fa-lock me-1"></i> TERTUTUP (STANDBY)';
        directionBadge.innerText = 'STANDBY';
        directionBadge.className = 'badge bg-dark border text-light';
        statusSubtext.innerText = 'Palang pintu tertutup aman.';
        secondsLeftSpan.innerText = '--';
        timerBadge.className = 'badge bg-dark text-warning border small';

        // Kembalikan posisi kendaraan
        vehicleSim.classList.remove('moving');
    }

    // Tombol Kontrol Manual Petugas Security
    function sendManualCommand(cmd) {
        fetch("{{ url('/api/gate/manual-control') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({ command: cmd })
        })
        .then(res => res.json())
        .then(data => {
            if (cmd === 'OPEN') {
                playBeep('success');
                animateBarrierGate({
                    driverName: 'Petugas Pos Security (Buka Manual)',
                    plateNumber: 'MANUAL',
                    direction: 'MANUAL',
                    vehicleType: 'mobil'
                });
            } else {
                if (gateTimerInterval) {
                    clearInterval(gateTimerInterval);
                    gateTimerInterval = null;
                }
                resetBarrierGate();
            }
        })
        .catch(err => {
            console.error("Gagal mengirim perintah kontrol manual:", err);
            // Fallback animasi lokal
            if (cmd === 'OPEN') {
                playBeep('success');
                animateBarrierGate({
                    driverName: 'Buka Manual (Offline)',
                    plateNumber: 'MANUAL',
                    direction: 'MANUAL',
                    vehicleType: 'mobil'
                });
            } else {
                resetBarrierGate();
            }
        });
    }

    // Memproses Data QR ke Backend Laravel
    function processGateQr(qrString) {
        const container = document.getElementById('gateStatusContainer');
        container.innerHTML = `
            <div class="py-3">
                <i class="fa-solid fa-spinner fa-spin fs-2 text-warning mb-2"></i>
                <div class="fw-bold text-light">Memverifikasi Data QR...</div>
            </div>
        `;

        fetch("{{ url('/api/v1/gate/scan-qr') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({ qr_data: qrString })
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                playBeep('success');
                const isEntry = data.direction === 'IN';
                const badgeAction = isEntry 
                    ? `<span class="badge badge-soft-success px-3 py-2 fs-6"><i class="fa-solid fa-door-open me-1"></i> OPEN GATE - MASUK</span>` 
                    : `<span class="badge badge-soft-info px-3 py-2 fs-6"><i class="fa-solid fa-door-open me-1"></i> OPEN GATE - KELUAR</span>`;

                container.innerHTML = `
                    <div class="mb-2">${badgeAction}</div>
                    <h4 class="fw-bold text-light mb-1">${data.civitas.nama}</h4>
                    <p class="text-secondary small mb-1">
                        <strong class="text-light">${data.civitas.nim_nip}</strong> &bull; <span class="badge bg-warning text-dark">${data.civitas.role}</span>
                    </p>
                    <div class="p-2 rounded small my-2" style="background: #131a2a; border: 1px solid var(--border-subtle); color: #cbd5e1;">
                        Plat: <span class="badge-plate">${data.civitas.plat_nomor}</span> &bull; Kendaraan: <strong class="text-light">${data.civitas.jenis_kendaraan}</strong>
                        ${data.civitas.durasi_menit !== undefined ? ` &bull; Durasi: <strong class="text-light">${data.civitas.durasi_menit} menit</strong>` : ''}
                    </div>
                    <div class="alert alert-success py-1 px-2 small mb-0" style="background: rgba(16, 185, 129, 0.15); border: 1px solid rgba(16, 185, 129, 0.3); color: #34d399;">
                        <i class="fa-solid fa-circle-check me-1"></i> ${data.message}
                    </div>
                `;

                // Picu animasi Barrier Gate secara real-time
                animateBarrierGate({
                    driverName: data.civitas.nama,
                    plateNumber: data.civitas.plat_nomor,
                    direction: isEntry ? 'MASUK' : 'KELUAR',
                    vehicleType: data.civitas.jenis_kendaraan
                });

                // Update angka kuota di bar atas
                if (data.quotas) {
                    if (data.quotas.sisa_motor !== undefined) {
                        document.getElementById('badgeSisaMotor').innerText = data.quotas.sisa_motor;
                        document.getElementById('badgeSisaMobil').innerText = data.quotas.sisa_mobil;
                    }
                }

                // Refresh halaman halus setelah siklus animasi 4.5 detik selesai
                setTimeout(() => {
                    location.reload();
                }, 4500);

            } else if (data.status === 'warning') {
                playBeep('error');
                showCooldownNotice(data.cooldown || 5, data.message);
                container.innerHTML = `
                    <div class="mb-2">
                        <span class="badge bg-warning text-dark px-3 py-2 fs-6"><i class="fa-solid fa-clock-rotate-left me-1"></i> ANTI-DOUBLE SCAN AKTIF</span>
                    </div>
                    <h5 class="fw-bold text-warning mb-1">${data.message || 'Pemindaian Terlalu Cepat'}</h5>
                    <p class="text-secondary small mb-0">Sistem mengunci pemrosesan ganda dalam rentang 5 detik untuk keamanan barrier gate.</p>
                `;
            } else {
                playBeep('error');
                container.innerHTML = `
                    <div class="mb-2">
                        <span class="badge bg-danger px-3 py-2 fs-6"><i class="fa-solid fa-hand me-1"></i> HOLD GATE - AKSES DITOLAK</span>
                    </div>
                    <h5 class="fw-bold text-danger mb-1">${data.message || 'Verifikasi Gagal'}</h5>
                    <p class="text-secondary small mb-0">Silakan hubungi Administrator atau daftarkan kendaraan.</p>
                `;
            }
        })
        .catch(err => {
            playBeep('error');
            const errMsg = (err && err.message) ? err.message : String(err);
            container.innerHTML = `
                <div class="alert alert-danger py-2 mb-0" style="background: rgba(239, 68, 68, 0.15); border: 1px solid rgba(239, 68, 68, 0.3); color: #fca5a5;">
                    <i class="fa-solid fa-triangle-exclamation me-1"></i> Gagal menghubungi server gerbang: ${errMsg}
                </div>
            `;
        });
    }

    // Polling Sinyal Gerbang Hardware untuk Sinkronisasi Real-Time Pos Security
    function pollPosGateSignal() {
        fetch("{{ url('/api/gate/signal') }}", {
            headers: { "Accept": "application/json" }
        })
        .then(res => res.json())
        .then(data => {
            if (data.command === 'OPEN' && data.trigger_id && data.trigger_id !== lastSeenTriggerId) {
                lastSeenTriggerId = data.trigger_id;
                // Animasikan barrier gate pos jika belum dalam status buka lokal
                if (!gateTimerInterval) {
                    playBeep('success');
                    animateBarrierGate({
                        driverName: data.nama,
                        plateNumber: data.plat_nomor,
                        direction: data.arah,
                        vehicleType: data.jenis_kendaraan
                    });
                }
            }
        })
        .catch(() => {});
    }

    setInterval(pollPosGateSignal, 1500);
</script>
@endpush
