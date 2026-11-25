@extends('layouts.app')

@section('title', 'SIBER-GATE — Data Kendaraan Civitas')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-6">
        <div class="d-flex align-items-center gap-2 mb-1">
            <h3 class="fw-bold text-white mb-0">Data Kendaraan Civitas</h3>
            <span class="badge badge-soft-success font-mono">SIBER-GATE</span>
        </div>
        <p class="text-secondary mb-0">Kelola dan verifikasi kendaraan sivitas kampus (Mahasiswa, Dosen, Staff) untuk akses QR-Gate.</p>
    </div>
    <div class="col-md-6 text-md-end mt-3 mt-md-0 d-flex gap-2 justify-content-md-end">
        <button class="btn btn-outline-light btn-sm rounded-pill px-3 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#importCsvModal" style="border-color: var(--border-subtle); color: #cbd5e1;">
            <i class="fa-solid fa-file-csv me-1" style="color: #06b6d4;"></i> Import CSV
        </button>
        <a href="{{ route('vehicles.create') }}" class="btn btn-sm rounded-pill px-3 fw-bold shadow-sm text-white" style="background: linear-gradient(135deg, #6366f1, #06b6d4); border: none;">
            <i class="fa-solid fa-plus me-1"></i> Tambah Kendaraan
        </a>
    </div>
</div>

<!-- Filter & Search Card -->
<div class="card p-3 mb-4 shadow-sm">
    <form action="{{ route('vehicles.index') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-md-4">
            <div class="input-group input-group-sm">
                <span class="input-group-text" style="background: #0e1524; border-color: var(--border-subtle); color: #94a3b8;"><i class="fa-solid fa-magnifying-glass"></i></span>
                <input type="text" name="search" class="form-control" placeholder="Cari Plat / Nama / NIM / NIP..." value="{{ request('search') }}" style="background: #0b0f19; border-color: var(--border-subtle); color: #f8fafc;">
            </div>
        </div>
        <div class="col-md-3">
            <select name="status" class="form-select form-select-sm" style="background: #0b0f19; border-color: var(--border-subtle); color: #f8fafc;">
                <option value="">-- Semua Status Verifikasi --</option>
                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Disetujui (Approved)</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Tertunda (Pending)</option>
                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Ditolak (Rejected)</option>
            </select>
        </div>
        <div class="col-md-3">
            <select name="type" class="form-select form-select-sm" style="background: #0b0f19; border-color: var(--border-subtle); color: #f8fafc;">
                <option value="">-- Semua Jenis Kendaraan --</option>
                <option value="motor" {{ request('type') == 'motor' ? 'selected' : '' }}>Sepeda Motor</option>
                <option value="mobil" {{ request('type') == 'mobil' ? 'selected' : '' }}>Mobil</option>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-sm w-100 rounded-pill fw-semibold text-white" style="background: linear-gradient(135deg, #6366f1, #06b6d4); border: none;">Filter</button>
        </div>
    </form>
</div>

<!-- Table Card -->
<div class="card p-4 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="small" style="background: rgba(148, 163, 184, 0.05); color: #94a3b8;">
                <tr>
                    <th>Plat Nomor</th>
                    <th>Pemilik (Civitas)</th>
                    <th>Jenis &amp; Model</th>
                    <th>Status Utama (QR Auto-Gate)</th>
                    <th>Verifikasi</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($vehicles as $v)
                    <tr>
                        <td>
                            <span class="badge-plate fs-6 px-3 py-1">{{ $v->plat_nomor }}</span>
                        </td>
                        <td>
                            <div class="fw-bold text-light">{{ $v->civitas?->nama_lengkap ?? '-' }}</div>
                            <small class="text-muted"><span class="font-mono">{{ $v->civitas?->nim_nip ?? '-' }}</span> &bull; <span class="badge text-capitalize" style="background: #0e1524; color: #818cf8; border: 1px solid var(--border-subtle);">{{ $v->civitas?->role ?? 'civitas' }}</span></small>
                        </td>
                        <td>
                            @if($v->jenis_kendaraan === 'motor')
                                <span class="badge bg-warning text-dark text-uppercase"><i class="fa-solid fa-motorcycle me-1"></i> Motor</span>
                            @else
                                <span class="badge bg-primary text-uppercase" style="background: #6366f1 !important;"><i class="fa-solid fa-car me-1"></i> Mobil</span>
                            @endif
                            <div class="small fw-semibold mt-1 text-secondary">{{ $v->brand_model ?? '-' }} ({{ $v->color ?? '-' }})</div>
                        </td>
                        <td>
                            @if($v->is_primary)
                                <span class="badge badge-soft-success px-2 py-1">
                                    <i class="fa-solid fa-star me-1"></i> Kendaraan Utama
                                </span>
                            @else
                                <form action="{{ route('vehicles.primary', $v->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-light rounded-pill py-0 px-2" style="font-size: 0.75rem; border-color: var(--border-subtle); color: #94a3b8;">
                                        Jadikan Utama
                                    </button>
                                </form>
                            @endif
                        </td>
                        <td>
                            @if($v->verification_status == 'approved')
                                <span class="badge badge-soft-success"><i class="fa-solid fa-check me-1"></i> Disetujui</span>
                            @elseif($v->verification_status == 'pending')
                                <span class="badge badge-soft-warning"><i class="fa-solid fa-clock me-1"></i> Menunggu</span>
                            @else
                                <span class="badge badge-soft-danger"><i class="fa-solid fa-xmark me-1"></i> Ditolak</span>
                            @endif
                        </td>
                        <td class="text-end">
                            @if($v->verification_status == 'pending')
                                <form action="{{ route('vehicles.verify', [$v->id, 'approved']) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success rounded-pill px-2" title="Setujui">
                                        <i class="fa-solid fa-check"></i>
                                    </button>
                                </form>
                                <form action="{{ route('vehicles.verify', [$v->id, 'rejected']) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-danger rounded-pill px-2" title="Tolak">
                                        <i class="fa-solid fa-xmark"></i>
                                    </button>
                                </form>
                            @endif

                            <form action="{{ route('vehicles.destroy', $v->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kendaraan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2" title="Hapus">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Belum ada data kendaraan yang cocok dengan pencarian.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $vehicles->withQueryString()->links('pagination::bootstrap-5') }}
    </div>
</div>

<!-- Modal Import CSV -->
<div class="modal fade" id="importCsvModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="background: #131a2a; border: 1px solid var(--border-subtle); color: #f8fafc; border-radius: 16px;">
            <form action="{{ route('vehicles.import_csv') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header border-bottom" style="border-color: var(--border-subtle) !important;">
                    <h5 class="modal-title fw-bold"><i class="fa-solid fa-file-csv me-2" style="color: #06b6d4;"></i> Import Kendaraan Civitas (CSV)</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="small text-secondary mb-2">
                        Upload file format CSV dengan urutan kolom tanpa spasi:
                    </p>
                    <div class="p-2 rounded small font-mono mb-3" style="background: #0e1524; border: 1px solid var(--border-subtle); color: #cbd5e1;">
                        NIM_NIP,Nama,Email,NoHP,Role,PlatNomor,Jenis,Merk,Warna
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Pilih File CSV</label>
                        <input type="file" name="csv_file" class="form-control" accept=".csv, .txt" required style="background: #0b0f19; border-color: var(--border-subtle); color: #f8fafc;">
                    </div>
                </div>
                <div class="modal-footer border-top" style="border-color: var(--border-subtle) !important;">
                    <button type="button" class="btn btn-outline-light btn-sm rounded-pill px-3" data-bs-dismiss="modal" style="border-color: var(--border-subtle);">Batal</button>
                    <button type="submit" class="btn btn-sm fw-bold rounded-pill text-white px-3" style="background: linear-gradient(135deg, #6366f1, #06b6d4); border: none;">Proses Import</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
