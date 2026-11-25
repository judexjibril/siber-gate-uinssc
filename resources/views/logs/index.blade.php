@extends('layouts.app')

@section('title', 'SIBER-GATE — Log & Laporan Riwayat Parkir')

@push('styles')
<style>
    @media print {
        .navbar-custom, footer, .no-print, .pagination, .btn {
            display: none !important;
        }
        body {
            background-color: #fff !important;
            color: #0f172a !important;
        }
        .card {
            border: none !important;
            box-shadow: none !important;
            padding: 0 !important;
            background: transparent !important;
        }
        .table {
            font-size: 0.75rem !important;
        }
    }
</style>
@endpush

@section('content')
<div class="row mb-4 align-items-center no-print">
    <div class="col-md-7">
        <div class="d-flex align-items-center gap-2 mb-1">
            <h3 class="fw-bold text-white mb-0">Riwayat &amp; Log Gerbang Parkir</h3>
            <span class="badge badge-soft-success font-mono">SIBER-GATE</span>
        </div>
        <p class="text-secondary mb-0">Catatan transaksi keluar-masuk civitas dan tamu kampus berbasis Scan QR Code KTM/ID Digital.</p>
    </div>
    <div class="col-md-5 text-md-end mt-3 mt-md-0 d-flex gap-2 justify-content-md-end">
        <a href="{{ route('logs.export', request()->query()) }}" class="btn btn-outline-light btn-sm rounded-pill px-3 shadow-sm fw-semibold" style="border-color: var(--border-subtle); color: #cbd5e1;">
            <i class="fa-solid fa-file-csv me-1" style="color: #06b6d4;"></i> Export CSV
        </a>
        <a href="{{ route('logs.print', request()->query()) }}" target="_blank" class="btn btn-sm rounded-pill px-3 shadow-sm fw-semibold text-white" style="background: linear-gradient(135deg, #6366f1, #06b6d4); border: none;">
            <i class="fa-solid fa-print me-1"></i> Cetak Laporan
        </a>
    </div>
</div>

<!-- Filter Card -->
<div class="card p-3 mb-4 shadow-sm no-print">
    <form action="{{ route('logs.index') }}" method="GET">
        <div class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-semibold text-secondary mb-1">Pencarian:</label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text" style="background: #0e1524; border-color: var(--border-subtle); color: #94a3b8;"><i class="fa-solid fa-magnifying-glass"></i></span>
                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Plat / Nama / NIM..." value="{{ request('search') }}" style="background: #0b0f19; border-color: var(--border-subtle); color: #f8fafc;">
                </div>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold text-secondary mb-1">Tipe Pengguna:</label>
                <select name="tipe_pengguna" class="form-select form-select-sm" style="background: #0b0f19; border-color: var(--border-subtle); color: #f8fafc;">
                    <option value="">-- Semua Pengguna --</option>
                    <option value="civitas" {{ request('tipe_pengguna') == 'civitas' ? 'selected' : '' }}>Civitas Kampus</option>
                    <option value="tamu" {{ request('tipe_pengguna') == 'tamu' ? 'selected' : '' }}>Tamu / Umum</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold text-secondary mb-1">Jenis Kendaraan:</label>
                <select name="jenis_kendaraan" class="form-select form-select-sm" style="background: #0b0f19; border-color: var(--border-subtle); color: #f8fafc;">
                    <option value="">-- Semua Jenis --</option>
                    <option value="motor" {{ request('jenis_kendaraan') == 'motor' ? 'selected' : '' }}>Sepeda Motor</option>
                    <option value="mobil" {{ request('jenis_kendaraan') == 'mobil' ? 'selected' : '' }}>Mobil</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold text-secondary mb-1">Status Parkir:</label>
                <select name="status" class="form-select form-select-sm" style="background: #0b0f19; border-color: var(--border-subtle); color: #f8fafc;">
                    <option value="">-- Semua Status --</option>
                    <option value="IN" {{ request('status') == 'IN' ? 'selected' : '' }}>Sedang Parkir (IN)</option>
                    <option value="OUT" {{ request('status') == 'OUT' ? 'selected' : '' }}>Sudah Keluar (OUT)</option>
                </select>
            </div>
            <div class="col-md-3">
                <div class="row g-1">
                    <div class="col-6">
                        <label class="form-label small fw-semibold text-secondary mb-1">Dari Tanggal:</label>
                        <input type="date" name="start_date" class="form-control form-control-sm" value="{{ request('start_date') }}" style="background: #0b0f19; border-color: var(--border-subtle); color: #f8fafc;">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold text-secondary mb-1">Sampai Tanggal:</label>
                        <input type="date" name="end_date" class="form-control form-control-sm" value="{{ request('end_date') }}" style="background: #0b0f19; border-color: var(--border-subtle); color: #f8fafc;">
                    </div>
                </div>
            </div>
        </div>
        <div class="d-flex justify-content-between align-items-center mt-3 pt-2 border-top" style="border-color: var(--border-subtle) !important;">
            <div class="small text-secondary">
                Ditemukan: <strong class="text-light">{{ $totalLogs }}</strong> transaksi &bull; Sedang Parkir: <span class="badge badge-soft-success">{{ $totalIn }}</span> &bull; Selesai: <span class="badge badge-soft-secondary">{{ $totalOut }}</span>
            </div>
            <div class="d-flex gap-2">
                @if(request()->anyFilled(['search', 'tipe_pengguna', 'jenis_kendaraan', 'status', 'start_date', 'end_date', 'date']))
                    <a href="{{ route('logs.index') }}" class="btn btn-outline-light btn-sm px-3 rounded-pill" style="border-color: var(--border-subtle); color: #94a3b8;">
                        <i class="fa-solid fa-rotate-left me-1"></i> Reset
                    </a>
                @endif
                <button type="submit" class="btn btn-sm px-4 rounded-pill text-white fw-bold" style="background: linear-gradient(135deg, #6366f1, #06b6d4); border: none;">
                    <i class="fa-solid fa-filter me-1"></i> Terapkan Filter
                </button>
            </div>
        </div>
    </form>
</div>

<!-- Table Logs -->
<div class="card p-4 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="small" style="background: rgba(148, 163, 184, 0.05); color: #94a3b8;">
                <tr>
                    <th style="width: 45px;">No</th>
                    <th>Tanggal</th>
                    <th>Nama Pengendara</th>
                    <th>NIM / NIP / Status</th>
                    <th>Plat Nomor</th>
                    <th>Jenis Kendaraan</th>
                    <th>Jam Masuk</th>
                    <th>Jam Keluar</th>
                    <th>Durasi Parkir</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $index => $log)
                    <tr>
                        <td class="text-muted small font-mono">{{ $logs->firstItem() + $index }}</td>
                        <td>
                            <div class="fw-semibold small font-mono text-light">{{ $log->waktu_masuk ? $log->waktu_masuk->format('d/m/Y') : '-' }}</div>
                        </td>
                        <td>
                            <div class="fw-bold text-light">{{ $log->nama_pengendara }}</div>
                            @if($log->notes)
                                <small class="text-muted" style="font-size: 0.72rem;">{{ $log->notes }}</small>
                            @endif
                        </td>
                        <td>
                            @if($log->civitas)
                                <span class="fw-semibold font-mono" style="color: #818cf8;">{{ $log->civitas->nim_nip }}</span>
                                <small class="d-block text-muted text-capitalize">({{ $log->civitas->role }})</small>
                            @else
                                <span class="badge badge-soft-warning" style="font-size: 0.72rem;">Tamu / Umum</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge-plate fs-6 px-2 py-1">{{ $log->plat_nomor ?? '-' }}</span>
                        </td>
                        <td>
                            @if($log->jenis_kendaraan === 'motor')
                                <span class="badge bg-warning text-dark text-uppercase"><i class="fa-solid fa-motorcycle me-1"></i> Motor</span>
                            @else
                                <span class="badge text-uppercase" style="background: #6366f1; color: #fff;"><i class="fa-solid fa-car me-1"></i> Mobil</span>
                            @endif
                        </td>
                        <td>
                            <div class="font-mono small text-light">{{ $log->waktu_masuk ? $log->waktu_masuk->format('H:i') . ' WIB' : '-' }}</div>
                        </td>
                        <td>
                            <div class="font-mono small text-secondary">{{ $log->waktu_keluar ? $log->waktu_keluar->format('H:i') . ' WIB' : '-' }}</div>
                        </td>
                        <td>
                            @if($log->status === 'OUT' && $log->waktu_keluar)
                                <span class="badge small font-mono" style="background: #0e1524; border: 1px solid var(--border-subtle); color: #cbd5e1;">{{ $log->durasi_menit }} Menit</span>
                            @else
                                <span class="badge badge-soft-success font-mono">Sedang Berjalan</span>
                            @endif
                        </td>
                        <td>
                            @if($log->status === 'IN')
                                <span class="badge badge-soft-success"><i class="fa-solid fa-circle me-1 small"></i> Sedang Parkir</span>
                            @else
                                <span class="badge badge-soft-secondary"><i class="fa-solid fa-check me-1 small"></i> Selesai (Keluar)</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="text-center py-4 text-muted">Belum ada catatan log aktivitas yang cocok dengan kriteria.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3 no-print">
        {{ $logs->withQueryString()->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
