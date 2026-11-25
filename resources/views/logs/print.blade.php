<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIBER-GATE — Laporan Riwayat Akses Gerbang Parkir</title>
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="icon" type="image/png" href="{{ asset('images/icon-192x192.png') }}">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #1e293b;
            background: #fff;
            padding: 24px;
        }
        .header-uin {
            border-bottom: 3px double #0f172a;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }
        .table-print th {
            background-color: #f1f5f9 !important;
            color: #0f172a !important;
            font-size: 0.8rem;
            text-transform: uppercase;
            border: 1px solid #cbd5e1 !important;
        }
        .table-print td {
            font-size: 0.82rem;
            border: 1px solid #e2e8f0 !important;
            vertical-align: middle;
        }
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                padding: 0;
            }
            @page {
                size: A4 landscape;
                margin: 1.2cm;
            }
        }
    </style>
</head>
<body>

    <!-- Tombol Aksi Layar (Disembunyikan saat cetak) -->
    <div class="no-print mb-4 d-flex justify-content-between align-items-center bg-light p-3 rounded border">
        <div>
            <a href="{{ route('logs.index') }}" class="btn btn-outline-secondary btn-sm me-2">
                <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Log
            </a>
            <span class="small text-muted">Pratinjau Cetak Laporan Resmi Gerbang Parkir UINSSC</span>
        </div>
        <div>
            <a href="{{ route('logs.export', request()->query()) }}" class="btn btn-success btn-sm me-2">
                <i class="fa-solid fa-file-csv me-1"></i> Unduh File CSV
            </a>
            <button onclick="window.print()" class="btn btn-primary btn-sm">
                <i class="fa-solid fa-print me-1"></i> Cetak / Simpan PDF
            </button>
        </div>
    </div>

    <!-- Kop Surat Resmi -->
    <div class="header-uin d-flex align-items-center justify-content-between mb-3 pb-3">
        <div class="me-3 flex-shrink-0">
            <x-brand-logo size="lg" :monochrome="true" />
        </div>
        <div class="text-center flex-grow-1">
            <h4 class="fw-bold mb-1 tracking-wide">KEMENTERIAN AGAMA REPUBLIK INDONESIA</h4>
            <h5 class="fw-bold mb-1">UNIVERSITAS ISLAM NEGERI SIBER SYEKH NURJATI CIREBON (UINSSC)</h5>
            <p class="small text-muted mb-0">UPT PUSAT TEKNOLOGI INFORMASI &amp; PANGKALAN DATA &bull; SUBBAGIAN KEAMANAN &amp; KETERTIBAN</p>
            <p class="small text-muted mb-0">Jl. Perjuangan By Pass Sunyaragi, Cirebon, Jawa Barat 45132 &bull; Website: www.uinssc.ac.id</p>
        </div>
    </div>

    <!-- Judul & Parameter Laporan -->
    <div class="text-center mb-3">
        <h5 class="fw-bold text-uppercase mb-1">Laporan Riwayat Transaksi Akses Gerbang Parkir</h5>
        <p class="small text-muted mb-0">
            @if($startDate && $endDate)
                Periode: <strong>{{ $startDate }}</strong> s/d <strong>{{ $endDate }}</strong>
            @elseif($startDate)
                Mulai Tanggal: <strong>{{ $startDate }}</strong>
            @elseif($endDate)
                Sampai Tanggal: <strong>{{ $endDate }}</strong>
            @else
                Periode: <strong>Semua Riwayat Tercatat</strong>
            @endif
            &bull; Dicetak pada: {{ now()->translatedFormat('d F Y, H:i') }} WIB
        </p>
    </div>

    <!-- Ringkasan Statistik -->
    <div class="row g-2 mb-3">
        <div class="col-3">
            <div class="border rounded p-2 text-center bg-light">
                <small class="text-muted d-block">Total Transaksi</small>
                <strong class="fs-6">{{ $totalLogs }}</strong>
            </div>
        </div>
        <div class="col-3">
            <div class="border rounded p-2 text-center bg-light">
                <small class="text-muted d-block">Sedang Parkir (IN)</small>
                <strong class="fs-6 text-success">{{ $totalIn }}</strong>
            </div>
        </div>
        <div class="col-3">
            <div class="border rounded p-2 text-center bg-light">
                <small class="text-muted d-block">Sudah Keluar (OUT)</small>
                <strong class="fs-6 text-secondary">{{ $totalOut }}</strong>
            </div>
        </div>
        <div class="col-3">
            <div class="border rounded p-2 text-center bg-light">
                <small class="text-muted d-block">Kapasitas Area</small>
                <strong class="fs-6 text-primary">{{ $quota->total_kapasitas }} Slot</strong>
            </div>
        </div>
    </div>

    <!-- Tabel Lengkap Laporan -->
    <table class="table table-bordered table-print mb-4">
        <thead>
            <tr class="text-center">
                <th style="width: 40px;">No</th>
                <th style="width: 90px;">Tanggal</th>
                <th>Nama Pengendara</th>
                <th>NIM / NIP / Status</th>
                <th style="width: 100px;">Plat Nomor</th>
                <th style="width: 90px;">Jenis</th>
                <th style="width: 85px;">Jam Masuk</th>
                <th style="width: 85px;">Jam Keluar</th>
                <th style="width: 110px;">Durasi Parkir</th>
            </tr>
        </thead>
        <tbody>
            @forelse($logs as $index => $log)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">{{ $log->waktu_masuk ? $log->waktu_masuk->format('d/m/Y') : '-' }}</td>
                    <td class="fw-semibold">{{ $log->nama_pengendara }}</td>
                    <td>
                        @if($log->civitas)
                            {{ $log->civitas->nim_nip }} ({{ ucfirst($log->civitas->role) }})
                        @else
                            <span class="text-muted">Tamu / Umum</span>
                        @endif
                    </td>
                    <td class="text-center font-monospace fw-bold">{{ $log->plat_nomor ?? '-' }}</td>
                    <td class="text-center text-capitalize">{{ $log->jenis_kendaraan }}</td>
                    <td class="text-center">{{ $log->waktu_masuk ? $log->waktu_masuk->format('H:i:s') : '-' }}</td>
                    <td class="text-center">
                        @if($log->waktu_keluar)
                            {{ $log->waktu_keluar->format('H:i:s') }}
                        @else
                            <span class="text-success fw-bold">Sedang Parkir</span>
                        @endif
                    </td>
                    <td class="text-center">
                        @if($log->waktu_keluar)
                            {{ $log->durasi_menit }} Menit
                        @else
                            <span class="text-success">{{ $log->durasi_menit }} Menit (Aktif)</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center py-4 text-muted">Tidak ada catatan data transaksi gerbang yang sesuai dengan filter.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Tanda Tangan Pengesahan -->
    <div class="row mt-4 pt-3">
        <div class="col-7"></div>
        <div class="col-5 text-center">
            <p class="mb-1 small">Cirebon, {{ now()->translatedFormat('d F Y') }}</p>
            <p class="small fw-semibold mb-5">Petugas Pos Keamanan / Verifikator Gerbang</p>
            <div class="mt-4">
                <p class="fw-bold text-decoration-underline mb-0">{{ auth()->user()?->nama_lengkap ?? auth()->user()?->name ?? 'Petugas Security UINSSC' }}</p>
                <small class="text-muted">NIP/ID: {{ auth()->user()?->nim_nip ?? 'SEC-UINSSC-01' }}</small>
            </div>
        </div>
    </div>

</body>
</html>
