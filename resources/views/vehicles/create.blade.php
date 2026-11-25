@extends('layouts.app')

@section('title', 'SIBER-GATE — Tambah Kendaraan Civitas')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card p-4 p-md-5 shadow-sm">
            <div class="d-flex align-items-center gap-3 mb-4 border-bottom pb-3" style="border-color: var(--border-subtle) !important;">
                <a href="{{ route('vehicles.index') }}" class="btn btn-outline-light btn-sm rounded-circle" style="width: 38px; height: 38px; display: flex; align-items: center; justify-content: center; border-color: var(--border-subtle); color: #cbd5e1;">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
                <div>
                    <div class="d-flex align-items-center gap-2">
                        <h4 class="fw-bold mb-0 text-light">Tambah Kendaraan Civitas</h4>
                        <span class="badge badge-soft-success font-mono">SIBER-GATE</span>
                    </div>
                    <small class="text-secondary">Hubungkan plat kendaraan ke akun civitas (Mahasiswa, Dosen, atau Staff)</small>
                </div>
            </div>

            @if($errors->any())
                <div class="alert alert-danger py-2 small" style="background: rgba(239, 68, 68, 0.15); border: 1px solid rgba(239, 68, 68, 0.3); color: #fca5a5;">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('vehicles.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-12">
                        <label class="form-label small fw-semibold text-secondary">Pilih Pemilik (Civitas Terdaftar)</label>
                        <select name="civitas_id" class="form-select" required style="background: #0b0f19; border-color: var(--border-subtle); color: #f8fafc;">
                            <option value="">-- Pilih Civitas Kampus --</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ old('civitas_id') == $user->id ? 'selected' : '' }}>
                                    {{ $user->nama_lengkap }} ({{ $user->nim_nip ?? 'No-ID' }} &bull; {{ ucfirst($user->role) }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Nomor Plat Polisi</label>
                        <input type="text" name="plat_nomor" class="form-control text-uppercase fw-bold font-mono" placeholder="Contoh: E 5678 SS" value="{{ old('plat_nomor') }}" required style="background: #0b0f19; border-color: var(--border-subtle); color: #f8fafc;">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Jenis Kendaraan</label>
                        <select name="jenis_kendaraan" class="form-select" required style="background: #0b0f19; border-color: var(--border-subtle); color: #f8fafc;">
                            <option value="motor" {{ old('jenis_kendaraan') == 'motor' ? 'selected' : '' }}>Sepeda Motor</option>
                            <option value="mobil" {{ old('jenis_kendaraan') == 'mobil' ? 'selected' : '' }}>Mobil</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Merk &amp; Tipe Kendaraan</label>
                        <input type="text" name="brand_model" class="form-control" placeholder="Contoh: Honda Vario 160 / Avanza" value="{{ old('brand_model') }}" style="background: #0b0f19; border-color: var(--border-subtle); color: #f8fafc;">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Warna Kendaraan</label>
                        <input type="text" name="color" class="form-control" placeholder="Contoh: Hitam Metalik" value="{{ old('color') }}" style="background: #0b0f19; border-color: var(--border-subtle); color: #f8fafc;">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Jadikan Kendaraan Utama?</label>
                        <select name="is_primary" class="form-select" style="background: #0b0f19; border-color: var(--border-subtle); color: #f8fafc;">
                            <option value="1">Ya, Jadikan Kendaraan Utama</option>
                            <option value="0">Tidak (Kendaraan Tambahan)</option>
                        </select>
                        <small class="text-muted" style="font-size: 0.72rem;">Kendaraan utama langsung terhubung saat civitas scan QR di gerbang.</small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-secondary">Status Awal</label>
                        <select name="verification_status" class="form-select" style="background: #0b0f19; border-color: var(--border-subtle); color: #f8fafc;">
                            <option value="approved">Disetujui Langsung (Approved)</option>
                            <option value="pending">Menunggu Verifikasi (Pending)</option>
                        </select>
                    </div>

                    <div class="col-12 mt-4">
                        <button type="submit" class="btn w-100 py-3 fw-bold rounded-pill shadow-sm text-white" style="background: linear-gradient(135deg, #6366f1, #06b6d4); border: none; min-height: 48px;">
                            <i class="fa-solid fa-save me-1"></i> Simpan Data Kendaraan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
