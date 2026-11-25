@extends('layouts.app')

@section('title', 'Portal Civitas - SIBER-GATE')

@push('styles')
<style>
    .qr-card-container {
        max-width: min(220px, 65vw);
        margin: 0 auto;
    }
    .civitas-info-row {
        font-size: clamp(0.78rem, 1.8vw, 0.92rem);
    }
    .civitas-heading {
        font-size: clamp(1.15rem, 2.5vw, 1.5rem);
    }
    .btn-action-qr {
        min-height: 44px;
        font-size: clamp(0.75rem, 1.8vw, 0.88rem);
    }
</style>
@endpush

@section('content')
<div class="container-fluid px-2 px-sm-3" style="max-width: 1320px;">

    <!-- TOP HEADER: Sapaan Civitas & Toggle Notifikasi Gerbang -->
    <div class="card p-3 p-sm-4 mb-4" style="background: linear-gradient(135deg, #131a2a 0%, #172033 100%); border: 1px solid var(--border-subtle);">
        <div class="row align-items-center g-3">
            <div class="col-lg-7">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <span class="badge" style="background: rgba(99, 102, 241, 0.2); color: #a5b4fc; border: 1px solid rgba(99, 102, 241, 0.35);">
                        <i class="fa-solid fa-graduation-cap me-1"></i> PORTAL CIVITAS KAMPUS
                    </span>
                    <span class="badge text-uppercase font-mono" style="background: rgba(6, 182, 212, 0.15); color: #22d3ee;">
                        {{ $user->role }}
                    </span>
                    @if($user->is_verified)
                        <span class="badge-soft-success">
                            <i class="fa-solid fa-circle-check"></i> Terverifikasi
                        </span>
                    @else
                        <span class="badge-soft-warning">
                            <i class="fa-solid fa-clock"></i> Pending
                        </span>
                    @endif
                </div>

                <h2 class="fs-4 fw-bold text-white mb-1">
                    Selamat Datang, {{ $user->nama_lengkap ?? $user->name }}
                </h2>
                <p class="small text-secondary mb-0" style="font-size: 0.85rem;">
                    Identitas digital, QR gerbang otomatis, pantau slot &amp; kendaraan, serta terima notifikasi instan saat masuk/keluar kampus UINSSC.
                </p>
            </div>

            <!-- Tombol Notifikasi & Status Realtime -->
            <div class="col-lg-5 text-lg-end mt-2 mt-lg-0">
                <div class="d-flex flex-column align-items-stretch align-items-lg-end gap-2">
                    <div class="d-flex flex-wrap align-items-center justify-content-start justify-content-lg-end gap-2">
                        <span id="notifStatusBadge" class="badge-soft-secondary py-2 px-3 text-wrap text-start">
                            <i class="fa-solid fa-bell-slash"></i> Memeriksa Notifikasi...
                        </span>
                        <button type="button" id="btnToggleGateNotif" class="btn btn-sm rounded-pill fw-bold text-white px-3" onclick="requestAndEnableNotif()" style="background: linear-gradient(135deg, #6366f1, #06b6d4); border: none; min-height: 42px;">
                            <i class="fa-solid fa-bell me-1"></i> <span id="btnNotifText">Aktifkan Notifikasi Gerbang</span>
                        </button>
                    </div>
                    <small class="text-muted font-mono" style="font-size: 0.72rem;">
                        <i class="fa-solid fa-circle-info me-1"></i> Polling auto-sync tiap 4 detik (Layar &amp; Audio Aktif)
                    </small>
                </div>
            </div>
        </div>

        <!-- Banner Kondisi Parkir Aktif (Jika Sedang di Dalam Kampus) -->
        <div id="liveParkedBanner" class="{{ $activeLog ? '' : 'd-none' }} mt-3 pt-3 border-top" style="border-color: rgba(148, 163, 184, 0.15) !important;">
            <div class="p-3 rounded-3 d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-3" style="background: rgba(16, 185, 129, 0.12); border: 1px solid rgba(16, 185, 129, 0.3);">
                <div class="d-flex align-items-center gap-3">
                    <div class="pulse-live flex-shrink-0"></div>
                    <div>
                        <span class="badge bg-success text-white font-mono small mb-1">KENDARAAN DI DALAM PARKIR</span>
                        <div class="text-white small" style="line-height: 1.5;">
                            Plat: <strong class="badge-plate py-0 px-2 font-mono" id="bannerPlatNomor">{{ $activeLog ? $activeLog->plat_nomor : '-' }}</strong>
                            &bull; Masuk: <span class="font-mono text-cyan" id="bannerWaktuMasuk">{{ $activeLog && $activeLog->waktu_masuk ? $activeLog->waktu_masuk->format('H:i:s - d/m/Y') : '-' }}</span>
                            &bull; Durasi: <span class="font-mono text-warning" id="bannerDurasi">{{ $activeLog ? $activeLog->durasi_menit . ' Menit' : '-' }}</span>
                        </div>
                    </div>
                </div>
                <div>
                    <span class="badge" style="background: rgba(16, 185, 129, 0.2); color: #34d399;">
                        <i class="fa-solid fa-square-parking me-1"></i> Slot Terpakai
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- ======================================================== -->
        <!-- KOLOM KIRI (col-lg-5): KARTU ID DIGITAL & QR CODE RESMI -->
        <!-- ======================================================== -->
        <div class="col-lg-5">
            <!-- Kartu ID Digital SIBER-GATE -->
            <div class="card mb-4" style="border: 1px solid rgba(99, 102, 241, 0.3); background: linear-gradient(180deg, #131a2a 0%, #0d1320 100%);">
                <!-- Header Kartu -->
                <div class="p-4 pb-3 border-bottom d-flex justify-content-between align-items-center" style="border-color: var(--border-subtle) !important;">
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-3 d-flex align-items-center justify-content-center text-white" style="width: 34px; height: 34px; background: linear-gradient(135deg, #6366f1, #06b6d4); border-radius: 10px !important;">
                            <i class="fa-solid fa-qrcode fs-6"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-white mb-0" style="font-size: 0.95rem;">ID DIGITAL CIVITAS</h6>
                            <small class="text-cyan font-mono" style="font-size: 0.68rem; color: #38bdf8;">SIBER-GATE GATEWAY ACCESS</small>
                        </div>
                    </div>
                    <span class="badge font-mono" style="background: rgba(99, 102, 241, 0.2); color: #818cf8; border: 1px solid rgba(99, 102, 241, 0.3);">
                        UINSSC
                    </span>
                </div>

                <!-- Body Kartu: QR Code & Detail Civitas -->
                <div class="p-3 p-sm-4 text-center">
                    <!-- Wadah QR Code Interaktif -->
                    <div class="d-inline-block p-2 p-sm-3 rounded-4 mb-3 position-relative" style="background: #ffffff; box-shadow: 0 10px 25px rgba(2, 6, 23, 0.6); border: 2px solid #818cf8; max-width: 100%; cursor: pointer;" onclick="showQrModal()" title="Klik / Sentuh untuk Memperbesar QR">
                        @php
                            // Format data QR yang kompatibel 100% dengan universal scanner Pos Security
                            $qrPayload = $user->nim_nip . '_' . ($user->nama_lengkap ?? $user->name);
                            $qrUrl = "https://api.qrserver.com/v1/create-qr-code/?size=200x200&margin=4&data=" . urlencode($qrPayload);
                        @endphp
                        <img src="{{ $qrUrl }}" alt="QR Code Civitas {{ $user->nim_nip }}" id="qrCodeImage" class="img-fluid rounded-2" style="width: 190px; height: 190px; max-width: 100%; height: auto; aspect-ratio: 1/1; display: block; margin: 0 auto;" onerror="this.onerror=null; this.src='https://chart.googleapis.com/chart?chs=200x200&cht=qr&chl={{ urlencode($qrPayload) }}';">
                    </div>

                    <!-- Petunjuk Scan & Sentuh Layar -->
                    <div class="mb-3 d-flex flex-column gap-1 align-items-center">
                        <span class="badge" style="background: rgba(6, 182, 212, 0.15); color: #22d3ee; font-size: 0.75rem;">
                            <i class="fa-solid fa-camera me-1"></i> Arahkan ke Scanner Kamera di Pos Gerbang
                        </span>
                        <small class="text-secondary" style="font-size: 0.72rem;">
                            <i class="fa-solid fa-hand-pointer text-indigo me-1"></i> Sentuh gambar QR di atas untuk perbesar layar penuh.
                        </small>
                    </div>

                    <!-- Informasi Identitas Civitas -->
                    <div class="p-3 rounded-3 text-start mb-3" style="background: #090e17; border: 1px solid rgba(148, 163, 184, 0.12);">
                        <div class="row g-2">
                            <div class="col-6">
                                <small class="text-secondary d-block" style="font-size: 0.72rem;">NIM / NIP</small>
                                <span class="fw-bold text-warning font-mono" style="font-size: 0.95rem;">{{ $user->nim_nip ?? '-' }}</span>
                            </div>
                            <div class="col-6">
                                <small class="text-secondary d-block" style="font-size: 0.72rem;">PERAN (ROLE)</small>
                                <span class="fw-bold text-white text-uppercase" style="font-size: 0.85rem;">{{ $user->role }}</span>
                            </div>
                            <div class="col-12 mt-2 pt-2 border-top" style="border-color: rgba(148, 163, 184, 0.08) !important;">
                                <small class="text-secondary d-block" style="font-size: 0.72rem;">NAMA LENGKAP</small>
                                <span class="fw-bold text-white" style="font-size: 0.95rem;">{{ $user->nama_lengkap ?? $user->name }}</span>
                            </div>
                            <div class="col-12">
                                <small class="text-secondary d-block" style="font-size: 0.72rem;">EMAIL CIVITAS</small>
                                <span class="text-light small font-mono" style="word-break: break-all;">{{ $user->email }}</span>
                            </div>
                            <div class="col-12">
                                <small class="text-secondary d-block" style="font-size: 0.72rem;">NO. WHATSAPP / TELEPON</small>
                                <span class="text-light small font-mono" style="word-break: break-all;">{{ $user->phone_number ?? '-' }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Aksi Cepat QR -->
                    <div class="d-flex gap-2">
                        <a href="{{ $qrUrl }}" target="_blank" download="QR_SIBERGATE_{{ $user->nim_nip }}.png" class="btn btn-outline-light btn-sm w-100 rounded-pill fw-semibold btn-touch" style="min-height: 44px; border-color: var(--border-subtle); color: #cbd5e1;">
                            <i class="fa-solid fa-download me-1"></i> Simpan Gambar QR
                        </a>
                        <button type="button" class="btn btn-outline-info btn-sm rounded-pill fw-semibold px-3 btn-touch" onclick="showQrModal()" title="Perbesar QR Code" style="min-height: 44px;">
                            <i class="fa-solid fa-expand"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Kartu Bantuan / Panduan Gerbang -->
            <div class="card p-4" style="background: var(--surface-slate);">
                <h6 class="fw-bold text-white mb-3 d-flex align-items-center gap-2">
                    <i class="fa-solid fa-circle-question text-warning"></i> Panduan Masuk &amp; Keluar Gerbang
                </h6>
                <ul class="text-secondary small ps-3 mb-0" style="line-height: 1.6;">
                    <li class="mb-2">Saat mendekati palang gerbang, tunjukkan QR Code pada layar HP ke kamera scanner di Pos Security.</li>
                    <li class="mb-2">Kamera membaca QR secara instan. Sistem memverifikasi plat nomor dan status aktif Anda.</li>
                    <li class="mb-2">Palang pintu akan terbuka secara otomatis dan sistem mencatat waktu transaksi secara presisi.</li>
                    <li>Notifikasi transaksi (Masuk / Keluar) akan langsung dikirimkan ke perangkat ini secara real-time.</li>
                </ul>
            </div>
        </div>

        <!-- =================================================================== -->
        <!-- KOLOM KANAN (col-lg-7): KENDARAAN TERDAFTAR & RIWAYAT PARKIR -->
        <!-- =================================================================== -->
        <div class="col-lg-7">
            <!-- 1. KARTU KENDARAAN TERDAFTAR -->
            <div class="card mb-4" style="background: var(--surface-slate);">
                <div class="card-header bg-transparent py-3 px-4 d-flex justify-content-between align-items-center border-bottom" style="border-color: var(--border-subtle) !important;">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fa-solid fa-car-side text-cyan"></i>
                        <h6 class="fw-bold text-white mb-0">Kendaraan Terdaftar</h6>
                        <span class="badge rounded-pill font-mono" style="background: rgba(99, 102, 241, 0.25); color: #a5b4fc;">
                            {{ $vehicles->count() }} Unit
                        </span>
                    </div>
                    <a href="{{ route('public.register_vehicle') }}" class="btn btn-sm btn-outline-light rounded-pill px-3 fw-semibold" style="border-color: var(--border-subtle); color: #cbd5e1;">
                        <i class="fa-solid fa-plus me-1"></i> Tambah Kendaraan
                    </a>
                </div>

                <div class="card-body p-4">
                    @if($vehicles->isEmpty())
                        <div class="text-center py-4 text-muted">
                            <i class="fa-solid fa-motorcycle fs-1 mb-3 opacity-25"></i>
                            <h6 class="fw-bold text-white mb-1">Belum Ada Kendaraan Terdaftar</h6>
                            <p class="small text-secondary mb-3">Daftarkan plat nomor kendaraan Anda agar dikenali sistem saat scan di gerbang.</p>
                            <a href="{{ route('public.register_vehicle') }}" class="btn btn-sm btn-warning rounded-pill fw-bold px-4 text-dark">
                                <i class="fa-solid fa-plus me-1"></i> Daftarkan Kendaraan Sekarang
                            </a>
                        </div>
                    @else
                        <div class="row g-3">
                            @foreach($vehicles as $v)
                                <div class="col-md-6">
                                    <div class="p-3 rounded-3 h-100 position-relative" style="background: #0d1424; border: 1px solid rgba(148, 163, 184, 0.12);">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <span class="badge-plate font-mono fs-6">{{ $v->plat_nomor }}</span>
                                            <div>
                                                @php
                                                    $vStatus = strtolower((string) $v->verification_status);
                                                @endphp
                                                @if(in_array($vStatus, ['approved', 'verified']))
                                                    <span class="badge-soft-success" title="Kendaraan Terverifikasi">
                                                        <i class="fa-solid fa-circle-check"></i> ACC
                                                    </span>
                                                @elseif($vStatus === 'rejected')
                                                    <span class="badge-soft-danger" title="Pendaftaran Ditolak">
                                                        <i class="fa-solid fa-circle-xmark"></i> Tolak
                                                    </span>
                                                @else
                                                    <span class="badge-soft-warning" title="Menunggu Konfirmasi Admin">
                                                        <i class="fa-solid fa-clock"></i> Pending
                                                    </span>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="d-flex align-items-center gap-2 mb-1">
                                            <span class="badge text-capitalize" style="background: rgba(148, 163, 184, 0.15); color: #cbd5e1; font-size: 0.72rem;">
                                                <i class="fa-solid {{ $v->jenis_kendaraan === 'mobil' ? 'fa-car' : 'fa-motorcycle' }} me-1"></i> {{ $v->jenis_kendaraan }}
                                            </span>
                                            @if($v->is_primary)
                                                <span class="badge" style="background: rgba(245, 158, 11, 0.2); color: #fbbf24; font-size: 0.7rem; border: 1px solid rgba(245, 158, 11, 0.3);">
                                                    <i class="fa-solid fa-star me-1"></i> Utama
                                                </span>
                                            @endif
                                        </div>

                                        <div class="text-white small fw-bold">{{ $v->brand_model ?? '-' }}</div>
                                        <div class="text-secondary small" style="font-size: 0.75rem;">Warna: {{ $v->color ?? '-' }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <!-- 2. KARTU RIWAYAT AKTIVITAS PARKIR PRIBADI -->
            <div class="card" style="background: var(--surface-slate);">
                <div class="card-header bg-transparent py-3 px-4 d-flex justify-content-between align-items-center border-bottom" style="border-color: var(--border-subtle) !important;">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fa-solid fa-clock-rotate-left text-warning"></i>
                        <h6 class="fw-bold text-white mb-0">Riwayat Aktivitas Parkir Saya</h6>
                    </div>
                    <span class="small text-secondary font-mono" style="font-size: 0.75rem;">
                        Realtime Data Log
                    </span>
                </div>

                <div class="card-body p-0">
                    @if($parkingLogs->isEmpty())
                        <div class="text-center py-5 text-muted">
                            <i class="fa-solid fa-clock-rotate-left fs-1 mb-3 opacity-25"></i>
                            <h6 class="fw-bold text-white mb-1">Belum Ada Riwayat Parkir</h6>
                            <p class="small text-secondary mb-0">Data transaksi masuk dan keluar gerbang akan otomatis tercatat di tabel ini.</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover mb-0" id="personalLogsTable">
                                <thead class="table-light">
                                    <tr>
                                        <th>Waktu Masuk</th>
                                        <th>Waktu Keluar</th>
                                        <th>Plat Nomor</th>
                                        <th>Jenis</th>
                                        <th>Durasi</th>
                                        <th class="text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($parkingLogs as $log)
                                        <tr>
                                            <td class="font-mono small">
                                                {{ $log->waktu_masuk ? $log->waktu_masuk->format('d/m/Y H:i') : '-' }}
                                            </td>
                                            <td class="font-mono small">
                                                {{ $log->waktu_keluar ? $log->waktu_keluar->format('d/m/Y H:i') : '-' }}
                                            </td>
                                            <td>
                                                <span class="badge-plate py-1 px-2 font-mono small">{{ $log->plat_nomor }}</span>
                                            </td>
                                            <td class="text-capitalize small">
                                                {{ $log->jenis_kendaraan }}
                                            </td>
                                            <td class="font-mono small">
                                                @if($log->status === 'IN')
                                                    <span class="text-warning fw-bold">{{ $log->durasi_menit }} Menit</span>
                                                @else
                                                    {{ $log->durasi_menit }} Menit
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if($log->status === 'IN')
                                                    <span class="badge-soft-success">
                                                        <i class="fa-solid fa-arrow-right-to-bracket"></i> MASUK
                                                    </span>
                                                @else
                                                    <span class="badge-soft-secondary">
                                                        <i class="fa-solid fa-arrow-right-from-bracket"></i> KELUAR
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination Links -->
                        <div class="p-3 border-top d-flex justify-content-end" style="border-color: var(--border-subtle) !important;">
                            {{ $parkingLogs->links('pagination::bootstrap-5') }}
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Modal QR Code Besar -->
<div class="modal fade" id="qrModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 90vw; margin: 1.5rem auto;">
        <div class="modal-content text-center p-3 p-sm-4">
            <div class="modal-header border-0 pb-0 justify-content-end">
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body pt-0">
                <div class="p-2 p-sm-3 bg-white rounded-4 d-inline-block mb-3 border border-indigo border-3 shadow" style="max-width: 100%;">
                    <img src="{{ $qrUrl }}" alt="QR Code Besar" class="img-fluid" style="width: 240px; max-width: 100%; height: auto; aspect-ratio: 1/1;">
                </div>
                <h5 class="fw-bold text-white mb-1">{{ $user->nama_lengkap ?? $user->name }}</h5>
                <span class="badge bg-warning text-dark font-mono fs-6">{{ $user->nim_nip }}</span>
                <p class="small text-secondary mt-3 mb-0" style="font-size: 0.8rem;">Tunjukkan layar ini langsung ke arah kamera pemindai di pos security gerbang.</p>
            </div>
        </div>
    </div>
</div>

<!-- Toast Alert Realtime Notifikasi Gerbang -->
<div class="position-fixed top-0 end-0 p-2 p-sm-3" style="z-index: 1090; max-width: 100vw;">
    <div id="civitasGateToast" class="toast align-items-center text-white border-0 shadow-lg" role="alert" aria-live="assertive" aria-atomic="true" style="background: #131a2a; border: 1px solid rgba(99, 102, 241, 0.4) !important; border-radius: 14px; min-width: 280px; max-width: calc(100vw - 20px);">
        <div class="d-flex p-2">
            <div class="toast-body d-flex align-items-center gap-2 gap-sm-3 w-100" id="civitasToastBody">
                <i class="fa-solid fa-bell text-warning fs-4 flex-shrink-0"></i>
                <div class="min-w-0">
                    <strong class="d-block text-white mb-0" style="font-size: 0.85rem;">SIBER-GATE Notifikasi</strong>
                    <span class="small text-secondary text-break" style="font-size: 0.78rem;" id="civitasToastMessage">Memeriksa status...</span>
                </div>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // ========================================================
    // NOTIFIKASI REAL-TIME BERBASIS AKUN LOGIN CIVITAS
    // Polling tiap 4 detik ke GET /api/civitas/my-status
    // Mendukung Konteks Lokal (HTTP LAN di HP Android) & HTTPS
    // ========================================================
    let lastKnownLogKey = null;
    let notifPermissionGranted = false;
    let audioUnlocked = false;
    let audioCtx = null;

    // Deteksi konteks keamanan browser (Secure Context vs Local HTTP LAN)
    const isSecureContext = window.isSecureContext || 
                            window.location.hostname === 'localhost' || 
                            window.location.hostname === '127.0.0.1';
    const supportsPushNotif = isSecureContext && ('Notification' in window) && typeof Notification.requestPermission === 'function';

    // Buka kunci AudioContext saat ada interaksi pertama di layar (Wajib untuk mobile Android)
    function unlockAudio() {
        if (!audioUnlocked) {
            try {
                if (!audioCtx) {
                    audioCtx = new (window.AudioContext || window.webkitAudioContext)();
                }
                if (audioCtx.state === 'suspended') {
                    audioCtx.resume();
                }
                audioUnlocked = true;
            } catch(e) {}
        }
    }
    document.addEventListener('touchstart', unlockAudio, { once: true, passive: true });
    document.addEventListener('click', unlockAudio, { once: true, passive: true });

    // Cek status izin notifikasi browser
    function checkNotificationStatus() {
        const badge = document.getElementById('notifStatusBadge');
        const btn = document.getElementById('btnToggleGateNotif');
        const btnText = document.getElementById('btnNotifText');
        if (!badge || !btn || !btnText) return;

        if (!supportsPushNotif) {
            // Mode Akses Lokal / HP LAN tanpa SSL (192.168.1.4 / non-secure)
            badge.className = "badge-soft-info py-2 px-3 text-wrap text-start";
            badge.innerHTML = '<i class="fa-solid fa-bell me-1"></i> Notifikasi In-App &amp; Suara Aktif';
            btn.className = "btn btn-sm rounded-pill fw-semibold btn-outline-info px-3";
            btnText.innerHTML = '<i class="fa-solid fa-volume-high me-1"></i> Suara &amp; Layar Aktif';
            btn.title = "Akses LAN HP: pop-up toast layar dan audio chime gerbang aktif 100%!";
            return;
        }

        if (Notification.permission === "granted") {
            notifPermissionGranted = true;
            badge.className = "badge-soft-success py-2 px-3 text-wrap text-start";
            badge.innerHTML = '<i class="fa-solid fa-bell me-1"></i> Notifikasi HP &amp; Audio Aktif';
            btn.classList.add('d-none');
        } else if (Notification.permission === "denied") {
            notifPermissionGranted = false;
            badge.className = "badge-soft-warning py-2 px-3 text-wrap text-start";
            badge.innerHTML = '<i class="fa-solid fa-bell-slash me-1"></i> Notifikasi In-App &amp; Suara Aktif';
            btn.classList.remove('d-none');
            btn.className = "btn btn-sm rounded-pill fw-semibold btn-outline-warning px-3";
            btnText.innerHTML = '<i class="fa-solid fa-circle-exclamation me-1"></i> Izin Notifikasi Diblokir';
        } else {
            notifPermissionGranted = false;
            badge.className = "badge-soft-secondary py-2 px-3 text-wrap text-start";
            badge.innerHTML = '<i class="fa-solid fa-bell text-info me-1"></i> Notifikasi In-App &amp; Suara Aktif';
            btn.classList.remove('d-none');
            btn.className = "btn btn-sm rounded-pill fw-bold text-white px-3";
            btn.style.background = "linear-gradient(135deg, #6366f1, #06b6d4)";
            btnText.innerHTML = '<i class="fa-solid fa-bell me-1"></i> Aktifkan Notifikasi HP';
        }
    }

    async function requestAndEnableNotif() {
        unlockAudio();

        if (!supportsPushNotif) {
            showToast("Alert pop-up layar dan audio dering gerbang aktif 100% untuk memantau status masuk/keluar kendaraan!", true);
            return;
        }

        try {
            const permission = await Notification.requestPermission();
            if (permission === "granted") {
                notifPermissionGranted = true;
                checkNotificationStatus();
                showToast("Notifikasi gerbang berhasil diaktifkan. Anda akan diberi tahu setiap kali kendaraan masuk atau keluar.", true);
                
                // Kirim notifikasi sambutan
                try {
                    new Notification("SIBER-GATE: Notifikasi Aktif", {
                        body: "Akun {{ $user->nim_nip }} kini terhubung dengan sistem gerbang otomatis UINSSC.",
                        icon: "{{ asset('images/icon-192x192.png') }}"
                    });
                } catch(e) {}
            } else {
                showToast("Izin notifikasi ditolak di browser. Alert pop-up layar dan audio gerbang tetap aktif 100%.", false);
                checkNotificationStatus();
            }
        } catch (e) {
            showToast("Notifikasi pop-up layar dan dering audio gerbang tetap aktif secara real-time.", true);
        }
    }

    function showToast(message, isSuccess = true) {
        const toastEl = document.getElementById('civitasGateToast');
        const bodyEl = document.getElementById('civitasToastBody');
        const icon = isSuccess 
            ? '<i class="fa-solid fa-circle-check fs-4 text-success flex-shrink-0"></i>' 
            : '<i class="fa-solid fa-triangle-exclamation fs-4 text-warning flex-shrink-0"></i>';

        bodyEl.innerHTML = `
            ${icon}
            <div class="min-w-0">
                <strong class="d-block text-white mb-0" style="font-size: 0.85rem;">SIBER-GATE Civitas</strong>
                <span class="small text-secondary text-break" style="font-size: 0.78rem;">${message}</span>
            </div>
        `;
        const toast = new bootstrap.Toast(toastEl, { delay: 6000 });
        toast.show();
    }

    function playChime() {
        try {
            if (!audioCtx) {
                audioCtx = new (window.AudioContext || window.webkitAudioContext)();
            }
            if (audioCtx.state === 'suspended') {
                audioCtx.resume();
            }
            const osc = audioCtx.createOscillator();
            const gain = audioCtx.createGain();
            osc.connect(gain);
            gain.connect(audioCtx.destination);
            osc.type = 'sine';
            osc.frequency.setValueAtTime(659.25, audioCtx.currentTime);
            osc.frequency.setValueAtTime(880, audioCtx.currentTime + 0.12);
            gain.gain.setValueAtTime(0.3, audioCtx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.01, audioCtx.currentTime + 0.5);
            osc.start();
            osc.stop(audioCtx.currentTime + 0.5);
        } catch (e) {}
    }

    // Polling Endpoint Status Civitas
    function pollCivitasStatus(isFirstCheck = false) {
        fetch("{{ route('civitas.my_status') }}", {
            headers: {
                "Accept": "application/json",
                "X-Requested-With": "XMLHttpRequest"
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'ok') {
                // Update Live Parked Banner di Atas
                const liveBanner = document.getElementById('liveParkedBanner');
                if (data.is_parked && data.parked_info) {
                    liveBanner.classList.remove('d-none');
                    document.getElementById('bannerPlatNomor').innerText = data.parked_info.plat_nomor;
                    document.getElementById('bannerWaktuMasuk').innerText = data.parked_info.waktu_masuk;
                    document.getElementById('bannerDurasi').innerText = data.parked_info.durasi;
                } else {
                    liveBanner.classList.add('d-none');
                }

                // Cek log transaksi terbaru
                if (data.latest_log) {
                    const log = data.latest_log;
                    const currentKey = `${log.id}_${log.status}`;

                    if (lastKnownLogKey && lastKnownLogKey !== currentKey && !isFirstCheck) {
                        lastKnownLogKey = currentKey;

                        const action = log.status === 'IN' ? 'MASUK' : 'KELUAR';
                        const notifTitle = `SIBER-GATE: Gerbang Kampus UINSSC`;
                        const notifBody = `Kendaraan Anda (${log.plat_nomor}) baru saja ${action} gerbang UINSSC (${log.waktu}).`;

                        // 1. Browser/PWA Push Notification (Jika context mendukung)
                        if (notifPermissionGranted && supportsPushNotif) {
                            try {
                                if (navigator.serviceWorker && navigator.serviceWorker.ready) {
                                    navigator.serviceWorker.ready.then(reg => {
                                        reg.showNotification(notifTitle, {
                                            body: notifBody,
                                            icon: "{{ asset('images/icon-192x192.png') }}",
                                            badge: "{{ asset('images/icon-192x192.png') }}",
                                            vibrate: [200, 100, 200]
                                        });
                                    }).catch(() => {
                                        try {
                                            new Notification(notifTitle, {
                                                body: notifBody,
                                                icon: "{{ asset('images/icon-192x192.png') }}"
                                            });
                                        } catch (e) {}
                                    });
                                } else {
                                    new Notification(notifTitle, {
                                        body: notifBody,
                                        icon: "{{ asset('images/icon-192x192.png') }}"
                                    });
                                }
                            } catch (e) {}
                        }

                        // 2. Efek Getar HP Android (Haptic Feedback)
                        if ('vibrate' in navigator) {
                            try {
                                navigator.vibrate([200, 100, 200]);
                            } catch (e) {}
                        }

                        // 3. Layar Toast Alert (Selalu Aktif di Desktop & HP)
                        showToast(notifBody, log.status === 'IN');

                        // 4. Audio Chime (Selalu Berbunyi)
                        playChime();

                        // Reload tabel riwayat setelah 2.5 detik agar data terbaru muncul
                        setTimeout(() => {
                            window.location.reload();
                        }, 2500);

                    } else if (!lastKnownLogKey || isFirstCheck) {
                        lastKnownLogKey = currentKey;
                    }
                }
            }
        })
        .catch(() => {});
    }

    function showQrModal() {
        const modal = new bootstrap.Modal(document.getElementById('qrModal'));
        modal.show();
    }

    document.addEventListener("DOMContentLoaded", () => {
        checkNotificationStatus();
        pollCivitasStatus(true);

        // Polling setiap 4 detik
        setInterval(() => {
            pollCivitasStatus(false);
        }, 4000);
    });
</script>
@endpush
