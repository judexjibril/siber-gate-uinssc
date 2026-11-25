@extends('layouts.app')

@section('title', 'SIBER-GATE — Dashboard Monitoring & Kuota')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-8">
        <div class="d-flex align-items-center gap-2 mb-1">
            <h3 class="fw-bold text-white mb-0">Dashboard Monitoring Parkir</h3>
            <span class="badge badge-soft-success font-mono">SIBER-GATE</span>
        </div>
        <p class="text-secondary mb-0">Pemantauan real-time sisa slot parkir Motor &amp; Mobil serta log gerbang berbasis Scan QR Code.</p>
    </div>
    <div class="col-md-4 text-md-end mt-3 mt-md-0 d-flex justify-content-md-end gap-2">
        <a href="{{ route('security.gate') }}" class="btn btn-sm rounded-pill fw-bold shadow-sm text-white px-3 py-2" style="background: linear-gradient(135deg, #6366f1, #06b6d4); border: none;">
            <i class="fa-solid fa-qrcode me-1"></i> Buka Scanner Gerbang
        </a>
    </div>
</div>

<!-- 4 Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card p-3 border-start border-warning border-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-secondary small fw-semibold text-uppercase">Sisa Slot Motor</span>
                    <h3 class="fw-bold text-warning mt-1 mb-0 font-mono">{{ $quota->sisa_motor }}</h3>
                </div>
                <div class="bg-warning bg-opacity-10 text-warning p-3 rounded-circle">
                    <i class="fa-solid fa-motorcycle fs-4"></i>
                </div>
            </div>
            <small class="text-muted mt-2 d-block font-mono">{{ $quota->terisi_motor }} dari {{ $quota->kapasitas_motor }} terisi</small>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card p-3 border-start border-4" style="border-left-color: #6366f1 !important;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-secondary small fw-semibold text-uppercase">Sisa Slot Mobil</span>
                    <h3 class="fw-bold mt-1 mb-0 font-mono" style="color: #818cf8;">{{ $quota->sisa_mobil }}</h3>
                </div>
                <div class="p-3 rounded-circle" style="background: rgba(99, 102, 241, 0.15); color: #818cf8;">
                    <i class="fa-solid fa-car fs-4"></i>
                </div>
            </div>
            <small class="text-muted mt-2 d-block font-mono">{{ $quota->terisi_mobil }} dari {{ $quota->kapasitas_mobil }} terisi</small>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card p-3 border-start border-success border-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-secondary small fw-semibold text-uppercase">Total Sisa Slot</span>
                    <h3 class="fw-bold text-success mt-1 mb-0 font-mono">{{ $quota->total_sisa }}</h3>
                </div>
                <div class="bg-success bg-opacity-10 text-success p-3 rounded-circle">
                    <i class="fa-solid fa-square-parking fs-4"></i>
                </div>
            </div>
            <small class="text-muted mt-2 d-block font-mono">Dari {{ $quota->total_kapasitas }} kapasitas kampus</small>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card p-3 border-start border-4" style="border-left-color: #06b6d4 !important;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-secondary small fw-semibold text-uppercase">Total Civitas</span>
                    <h3 class="fw-bold text-light mt-1 mb-0 font-mono">{{ $totalCivitas }}</h3>
                </div>
                <div class="p-3 rounded-circle" style="background: rgba(6, 182, 212, 0.15); color: #06b6d4;">
                    <i class="fa-solid fa-users fs-4"></i>
                </div>
            </div>
            <small class="text-muted mt-2 d-block font-mono">{{ $totalMahasiswa }} Mhs &bull; {{ $totalDosenStaff }} Dosen/Staff</small>
        </div>
    </div>
</div>

<!-- Kondisi Kapasitas Terpisah & Tombol Kalibrasi -->
<div class="row g-4 mb-4">
    <!-- Area Motor -->
    <div class="col-lg-6">
        <div class="card p-4 h-100 shadow-sm border-top border-warning border-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="fw-bold mb-0">
                        <i class="fa-solid fa-motorcycle text-warning me-2"></i> Area Parkir Sepeda Motor
                    </h5>
                    <small class="text-muted">Kapasitas Maksimal: {{ $quota->kapasitas_motor }} Unit</small>
                </div>
                <button class="btn btn-sm btn-outline-warning text-warning rounded-pill" data-bs-toggle="modal" data-bs-target="#calibrateMotorModal">
                    <i class="fa-solid fa-sliders me-1"></i> Kalibrasi
                </button>
            </div>

            <div class="row text-center my-2 p-3 rounded-3" style="background: #0e1524; border: 1px solid var(--border-subtle);">
                <div class="col-4 border-end" style="border-color: var(--border-subtle) !important;">
                    <small class="text-muted">Kapasitas</small>
                    <h5 class="fw-bold mb-0 text-light font-mono">{{ $quota->kapasitas_motor }}</h5>
                </div>
                <div class="col-4 border-end" style="border-color: var(--border-subtle) !important;">
                    <small class="text-muted">Terisi</small>
                    <h5 class="fw-bold text-danger mb-0 font-mono">{{ $quota->terisi_motor }}</h5>
                </div>
                <div class="col-4">
                    <small class="text-muted">Sisa Kosong</small>
                    <h5 class="fw-bold text-success mb-0 font-mono">{{ $quota->sisa_motor }}</h5>
                </div>
            </div>

            <div class="mt-3">
                <div class="d-flex justify-content-between small text-muted mb-1">
                    <span>Tingkat Keterisian</span>
                    <span class="fw-bold font-mono">{{ $quota->persen_motor }}%</span>
                </div>
                <div class="progress" style="height: 10px; background: #0e1524; border-radius: 6px;">
                    <div class="progress-bar bg-warning" style="width: {{ $quota->persen_motor }}%; border-radius: 6px;"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Area Mobil -->
    <div class="col-lg-6">
        <div class="card p-4 h-100 shadow-sm border-top border-4" style="border-top-color: #6366f1 !important;">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="fw-bold mb-0">
                        <i class="fa-solid fa-car me-2" style="color: #6366f1;"></i> Area Parkir Mobil
                    </h5>
                    <small class="text-muted">Kapasitas Maksimal: {{ $quota->kapasitas_mobil }} Unit</small>
                </div>
                <button class="btn btn-sm btn-outline-light rounded-pill" data-bs-toggle="modal" data-bs-target="#calibrateMobilModal" style="border-color: var(--border-subtle); color: #818cf8;">
                    <i class="fa-solid fa-sliders me-1"></i> Kalibrasi
                </button>
            </div>

            <div class="row text-center my-2 p-3 rounded-3" style="background: #0e1524; border: 1px solid var(--border-subtle);">
                <div class="col-4 border-end" style="border-color: var(--border-subtle) !important;">
                    <small class="text-muted">Kapasitas</small>
                    <h5 class="fw-bold mb-0 text-light font-mono">{{ $quota->kapasitas_mobil }}</h5>
                </div>
                <div class="col-4 border-end" style="border-color: var(--border-subtle) !important;">
                    <small class="text-muted">Terisi</small>
                    <h5 class="fw-bold text-danger mb-0 font-mono">{{ $quota->terisi_mobil }}</h5>
                </div>
                <div class="col-4">
                    <small class="text-muted">Sisa Kosong</small>
                    <h5 class="fw-bold text-success mb-0 font-mono">{{ $quota->sisa_mobil }}</h5>
                </div>
            </div>

            <div class="mt-3">
                <div class="d-flex justify-content-between small text-muted mb-1">
                    <span>Tingkat Keterisian</span>
                    <span class="fw-bold font-mono">{{ $quota->persen_mobil }}%</span>
                </div>
                <div class="progress" style="height: 10px; background: #0e1524; border-radius: 6px;">
                    <div class="progress-bar" style="width: {{ $quota->persen_mobil }}%; background: linear-gradient(90deg, #6366f1, #06b6d4); border-radius: 6px;"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Kalibrasi Motor -->
<div class="modal fade" id="calibrateMotorModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="background: #131a2a; border: 1px solid var(--border-subtle); color: #f8fafc; border-radius: 16px;">
            <form action="{{ route('logs.calibrate') }}" method="POST">
                @csrf
                <input type="hidden" name="jenis_kendaraan" value="motor">
                <div class="modal-header border-bottom" style="border-color: var(--border-subtle) !important;">
                    <h5 class="modal-title fw-bold"><i class="fa-solid fa-motorcycle text-warning me-2"></i> Kalibrasi Counter Sepeda Motor</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="text-secondary small">
                        Sesuaikan jumlah motor aktual di lapangan jika terjadi perbedaan hitungan sistem.
                    </p>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Jumlah Terisi Nyata (Saat Ini)</label>
                        <input type="number" name="new_count" class="form-control font-mono" value="{{ $quota->terisi_motor }}" min="0" max="{{ $quota->kapasitas_motor }}" required style="background: #0b0f19; border: 1px solid var(--border-subtle); color: #f8fafc;">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Alasan Kalibrasi</label>
                        <input type="text" name="reason" class="form-control" placeholder="Contoh: Koreksi motor keluar tanpa scan QR" required style="background: #0b0f19; border: 1px solid var(--border-subtle); color: #f8fafc;">
                    </div>
                </div>
                <div class="modal-footer border-top" style="border-color: var(--border-subtle) !important;">
                    <button type="button" class="btn btn-outline-light btn-sm rounded-pill px-3" data-bs-dismiss="modal" style="border-color: var(--border-subtle);">Batal</button>
                    <button type="submit" class="btn btn-warning btn-sm fw-bold rounded-pill text-dark px-3">Simpan Kalibrasi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Kalibrasi Mobil -->
<div class="modal fade" id="calibrateMobilModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="background: #131a2a; border: 1px solid var(--border-subtle); color: #f8fafc; border-radius: 16px;">
            <form action="{{ route('logs.calibrate') }}" method="POST">
                @csrf
                <input type="hidden" name="jenis_kendaraan" value="mobil">
                <div class="modal-header border-bottom" style="border-color: var(--border-subtle) !important;">
                    <h5 class="modal-title fw-bold"><i class="fa-solid fa-car me-2" style="color: #6366f1;"></i> Kalibrasi Counter Mobil</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="text-secondary small">
                        Sesuaikan jumlah mobil aktual di lapangan jika terjadi perbedaan hitungan sistem.
                    </p>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Jumlah Terisi Nyata (Saat Ini)</label>
                        <input type="number" name="new_count" class="form-control font-mono" value="{{ $quota->terisi_mobil }}" min="0" max="{{ $quota->kapasitas_mobil }}" required style="background: #0b0f19; border: 1px solid var(--border-subtle); color: #f8fafc;">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Alasan Kalibrasi</label>
                        <input type="text" name="reason" class="form-control" placeholder="Contoh: Koreksi mobil drop-off / keluar darurat" required style="background: #0b0f19; border: 1px solid var(--border-subtle); color: #f8fafc;">
                    </div>
                </div>
                <div class="modal-footer border-top" style="border-color: var(--border-subtle) !important;">
                    <button type="button" class="btn btn-outline-light btn-sm rounded-pill px-3" data-bs-dismiss="modal" style="border-color: var(--border-subtle);">Batal</button>
                    <button type="submit" class="btn btn-sm fw-bold rounded-pill text-white px-3" style="background: linear-gradient(135deg, #6366f1, #06b6d4); border: none;">Simpan Kalibrasi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Log Aktivitas Terbaru -->
<div class="card p-4 shadow-sm">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Aktivitas Gerbang Terbaru (Scan QR &amp; Tamu)</h5>
        <a href="{{ route('logs.index') }}" class="btn btn-outline-light btn-sm rounded-pill px-3" style="border-color: var(--border-subtle); color: #818cf8;">
            Lihat Semua Riwayat <i class="fa-solid fa-arrow-right ms-1"></i>
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="small" style="background: rgba(148, 163, 184, 0.05); color: #94a3b8;">
                <tr>
                    <th>Waktu Masuk</th>
                    <th>Nama Pengendara</th>
                    <th>Plat &amp; Jenis</th>
                    <th>Tipe Pengguna</th>
                    <th>Status</th>
                    <th>Durasi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentLogs as $log)
                    <tr>
                        <td>
                            <div class="fw-bold font-mono">{{ $log->waktu_masuk?->format('H:i:s') ?? '-' }}</div>
                            <small class="text-muted font-mono">{{ $log->waktu_masuk?->format('d M Y') ?? '-' }}</small>
                        </td>
                        <td>
                            <div class="fw-bold text-light">{{ $log->nama_pengendara }}</div>
                            @if($log->civitas)
                                <small class="text-muted font-mono">{{ $log->civitas->nim_nip }} ({{ ucfirst($log->civitas->role) }})</small>
                            @else
                                <span class="badge badge-soft-warning" style="font-size: 0.7rem;">Tamu</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge-plate fs-6 px-2 py-1">{{ $log->plat_nomor ?? '-' }}</span>
                            <span class="badge text-capitalize ms-1" style="background: #1e293b; color: #94a3b8; border: 1px solid var(--border-subtle);">{{ $log->jenis_kendaraan }}</span>
                        </td>
                        <td>
                            @if($log->tipe_pengguna === 'civitas')
                                <span class="badge" style="background: rgba(99, 102, 241, 0.15); color: #818cf8; border: 1px solid rgba(99, 102, 241, 0.3);">Civitas Kampus</span>
                            @else
                                <span class="badge badge-soft-warning">Tamu / Umum</span>
                            @endif
                        </td>
                        <td>
                            @if($log->status === 'IN')
                                <span class="badge badge-soft-success"><i class="fa-solid fa-circle-check me-1"></i> Sedang Parkir (IN)</span>
                            @else
                                <span class="badge badge-soft-secondary"><i class="fa-solid fa-circle-arrow-left me-1"></i> Sudah Keluar (OUT)</span>
                            @endif
                        </td>
                        <td>
                            <small class="text-muted font-mono">{{ $log->durasi_menit }} Menit</small>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Belum ada catatan aktivitas masuk/keluar gerbang.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
