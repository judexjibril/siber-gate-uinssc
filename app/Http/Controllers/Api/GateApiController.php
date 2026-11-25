<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ParkingQuota;
use App\Models\ParkingLog;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Carbon\Carbon;

class GateApiController extends Controller
{
    /**
     * Pemrosesan Scan QR Code KTM / ID Digital Civitas
     */
    public function scanQr(Request $request)
    {
        $validated = $request->validate([
            'qr_data'         => 'required|string',
            'jenis_kendaraan' => 'nullable|in:motor,mobil',
        ]);

        // Universal Parser: format NIM_NAMA atau NIP_NAMA atau NIM/NIP murni
        $rawInput = trim($validated['qr_data']);
        $nimNip = str_contains($rawInput, '_') ? trim(explode('_', $rawInput)[0]) : $rawInput;
        $nimNip = preg_replace('/[^A-Za-z0-9]/', '', $nimNip);

        if ($nimNip === '') {
            return response()->json([
                'status'  => 'error',
                'action'  => 'HOLD_GATE',
                'message' => 'Format data QR tidak valid atau kosong.',
                'nim_nip' => '',
            ], 404);
        }

        return DB::transaction(function () use ($nimNip, $validated) {
            // 1. Cari data Civitas
            $user = User::where('nim_nip', $nimNip)->first();

            if (!$user) {
                return response()->json([
                    'status'   => 'error',
                    'action'   => 'HOLD_GATE',
                    'message'  => "NIM / NIP '{$nimNip}' tidak terdaftar dalam database civitas kampus.",
                    'nim_nip'  => $nimNip,
                ], 404);
            }

            // 2. Cek verifikasi akun
            if (!$user->is_verified) {
                return response()->json([
                    'status'   => 'warning',
                    'action'   => 'HOLD_GATE',
                    'message'  => "Akun civitas atas nama '{$user->nama_lengkap}' belum diverifikasi oleh Administrator.",
                    'civitas'  => [
                        'nama'    => $user->nama_lengkap,
                        'nim_nip' => $user->nim_nip,
                        'role'    => ucfirst($user->role),
                    ],
                ], 403);
            }

            // 3. Penguncian Anti-Double Scan (Jeda Minimal 5 Detik per Civitas)
            $cooldownKey = 'scan_cooldown_' . $user->nim_nip;
            $lastScan = Cache::get($cooldownKey);
            if ($lastScan && (time() - (int) $lastScan) < 5) {
                $sisa = max(1, 5 - (time() - (int) $lastScan));
                return response()->json([
                    'status'   => 'warning',
                    'action'   => 'HOLD_GATE',
                    'message'  => "Pemindaian terlalu cepat! Mohon tunggu {$sisa} detik sebelum memindai ulang untuk {$user->nama_lengkap}.",
                    'cooldown' => $sisa,
                    'civitas'  => [
                        'nama'    => $user->nama_lengkap,
                        'nim_nip' => $user->nim_nip,
                        'role'    => ucfirst($user->role),
                    ],
                ], 429);
            }

            // Cek log transaksi terakhir: cegah double scan jika baru saja tercatat masuk/keluar dalam selisih < 5 detik
            $recentLog = ParkingLog::where('civitas_id', $user->id)
                ->where(function ($q) {
                    $q->where('waktu_masuk', '>=', now()->subSeconds(5))
                      ->orWhere('waktu_keluar', '>=', now()->subSeconds(5));
                })
                ->latest('id')
                ->first();

            if ($recentLog) {
                $refTime = ($recentLog->status === 'OUT' && $recentLog->waktu_keluar)
                    ? $recentLog->waktu_keluar
                    : $recentLog->waktu_masuk;

                if ($refTime) {
                    $diffSec = (int) floor(abs($refTime->diffInSeconds(now())));

                    if ($diffSec < 5) {
                        $sisa = max(1, 5 - $diffSec);
                        return response()->json([
                            'status'   => 'warning',
                            'action'   => 'HOLD_GATE',
                            'message'  => "Anti-Double Scan: Transaksi {$recentLog->status} baru saja tercatat {$diffSec} detik lalu. Tunggu {$sisa} detik.",
                            'cooldown' => $sisa,
                            'civitas'  => [
                                'nama'    => $user->nama_lengkap,
                                'nim_nip' => $user->nim_nip,
                                'role'    => ucfirst($user->role),
                            ],
                        ], 429);
                    }
                }
            }

            $quota = ParkingQuota::current();

            // 4. Cek apakah civitas sedang parkir (Status == 'IN')
            $activeLog = ParkingLog::where('civitas_id', $user->id)
                ->where('status', 'IN')
                ->latest('waktu_masuk')
                ->first();

            // ==========================================
            // KASUS A: KENDARAAN KELUAR (EXIT / OUT)
            // ==========================================
            if ($activeLog) {
                // Pastikan selisih waktu masuk ke keluar minimal 5 detik
                $durasiDetik = $activeLog->waktu_masuk
                    ? (int) floor(abs($activeLog->waktu_masuk->diffInSeconds(now())))
                    : 5;
                if ($durasiDetik < 5) {
                    $sisa = max(1, 5 - $durasiDetik);
                    return response()->json([
                        'status'   => 'warning',
                        'action'   => 'HOLD_GATE',
                        'message'  => "Kendaraan baru saja masuk {$durasiDetik} detik lalu. Mohon tunggu {$sisa} detik untuk checkout keluar.",
                        'cooldown' => $sisa,
                        'civitas'  => [
                            'nama'    => $user->nama_lengkap,
                            'nim_nip' => $user->nim_nip,
                            'role'    => ucfirst($user->role),
                        ],
                    ], 429);
                }

                $now = Carbon::now();
                $durasiMenit = $activeLog->waktu_masuk
                    ? max(0, (int) abs($activeLog->waktu_masuk->diffInMinutes($now)))
                    : 0;

                $activeLog->update([
                    'waktu_keluar' => $now,
                    'status'       => 'OUT',
                ]);

                // Kurangi counter terisi sesuai jenis kendaraan
                if ($activeLog->jenis_kendaraan === 'motor' && $quota->terisi_motor > 0) {
                    $quota->decrement('terisi_motor');
                } elseif ($activeLog->jenis_kendaraan === 'mobil' && $quota->terisi_mobil > 0) {
                    $quota->decrement('terisi_mobil');
                }
                $quota->refresh();

                // Set cooldown cache
                Cache::put($cooldownKey, time(), now()->addSeconds(10));

                // Pancarkan sinyal hardware barrier gate (KELUAR)
                $signal = self::emitGateSignal(
                    'OPEN',
                    $user->nama_lengkap,
                    $user->nim_nip,
                    $activeLog->jenis_kendaraan,
                    'KELUAR',
                    $activeLog->plat_nomor
                );

                return response()->json([
                    'status'        => 'success',
                    'action'        => 'OPEN_GATE',
                    'direction'     => 'OUT',
                    'signal'        => $signal,
                    'message'       => "Akses keluar diberikan. Sampai jumpa, {$user->nama_lengkap}!",
                    'civitas'       => [
                        'nama'            => $user->nama_lengkap,
                        'nim_nip'         => $user->nim_nip,
                        'role'            => ucfirst($user->role),
                        'plat_nomor'      => $activeLog->plat_nomor,
                        'jenis_kendaraan' => ucfirst($activeLog->jenis_kendaraan),
                        'waktu_masuk'     => $activeLog->waktu_masuk->format('H:i:s d/m/Y'),
                        'waktu_keluar'    => $now->format('H:i:s d/m/Y'),
                        'durasi_menit'    => $durasiMenit,
                    ],
                    'quotas'        => [
                        'sisa_motor'   => $quota->sisa_motor,
                        'terisi_motor' => $quota->terisi_motor,
                        'sisa_mobil'   => $quota->sisa_mobil,
                        'terisi_mobil' => $quota->terisi_mobil,
                    ]
                ]);
            }

            // ==========================================
            // KASUS B: KENDARAAN MASUK (ENTRY / IN)
            // ==========================================
            // Cari kendaraan civitas yang sudah disetujui (approved)
            $vehicle = $user->vehicles()->where('verification_status', 'approved')->where('is_primary', true)->first() 
                    ?? $user->vehicles()->where('verification_status', 'approved')->first();

            // Jika tidak ada kendaraan yang approved, cek apakah ada yang pending/rejected
            if (!$vehicle) {
                $anyVehicle = $user->vehicles()->first();
                if ($anyVehicle && $anyVehicle->verification_status === 'pending') {
                    return response()->json([
                        'status'   => 'warning',
                        'action'   => 'HOLD_GATE',
                        'message'  => "Kendaraan dengan plat '{$anyVehicle->plat_nomor}' masih berstatus PENDING (menunggu persetujuan Administrator).",
                        'civitas'  => [
                            'nama'    => $user->nama_lengkap,
                            'nim_nip' => $user->nim_nip,
                            'role'    => ucfirst($user->role),
                        ],
                    ], 403);
                } elseif ($anyVehicle && $anyVehicle->verification_status === 'rejected') {
                    return response()->json([
                        'status'   => 'error',
                        'action'   => 'HOLD_GATE',
                        'message'  => "Pendaftaran kendaraan dengan plat '{$anyVehicle->plat_nomor}' DITOLAK oleh Administrator.",
                        'civitas'  => [
                            'nama'    => $user->nama_lengkap,
                            'nim_nip' => $user->nim_nip,
                            'role'    => ucfirst($user->role),
                        ],
                    ], 403);
                } else {
                    return response()->json([
                        'status'   => 'warning',
                        'action'   => 'HOLD_GATE',
                        'message'  => "Civitas {$user->nama_lengkap} belum memiliki data kendaraan yang disetujui.",
                        'civitas'  => [
                            'nama'    => $user->nama_lengkap,
                            'nim_nip' => $user->nim_nip,
                            'role'    => ucfirst($user->role),
                        ],
                    ], 403);
                }
            }

            $jenisKendaraan = $validated['jenis_kendaraan'] 
                           ?? $vehicle->jenis_kendaraan 
                           ?? 'motor';
            $platNomor = $vehicle->plat_nomor ?? '-';

            // Cek kuota kapasitas
            if ($jenisKendaraan === 'motor' && $quota->terisi_motor >= $quota->kapasitas_motor) {
                return response()->json([
                    'status'  => 'error',
                    'action'  => 'HOLD_GATE',
                    'message' => 'Area parkir sepeda motor telah penuh!',
                ], 422);
            }
            if ($jenisKendaraan === 'mobil' && $quota->terisi_mobil >= $quota->kapasitas_mobil) {
                return response()->json([
                    'status'  => 'error',
                    'action'  => 'HOLD_GATE',
                    'message' => 'Area parkir mobil telah penuh!',
                ], 422);
            }

            // Tambah counter terisi
            if ($jenisKendaraan === 'motor') {
                $quota->increment('terisi_motor');
            } else {
                $quota->increment('terisi_mobil');
            }
            $quota->refresh();

            // Catat Log Masuk
            $log = ParkingLog::create([
                'civitas_id'      => $user->id,
                'vehicle_id'      => $vehicle?->id,
                'nama_pengendara' => $user->nama_lengkap,
                'plat_nomor'      => $platNomor,
                'jenis_kendaraan' => $jenisKendaraan,
                'tipe_pengguna'   => 'civitas',
                'waktu_masuk'     => Carbon::now(),
                'status'          => 'IN',
                'notes'           => 'Akses Scan QR KTM/ID Digital',
            ]);

            // Set cooldown cache
            Cache::put($cooldownKey, time(), now()->addSeconds(10));

            // Pancarkan sinyal hardware barrier gate (MASUK)
            $signal = self::emitGateSignal(
                'OPEN',
                $user->nama_lengkap,
                $user->nim_nip,
                $jenisKendaraan,
                'MASUK',
                $platNomor
            );

            return response()->json([
                'status'        => 'success',
                'action'        => 'OPEN_GATE',
                'direction'     => 'IN',
                'signal'        => $signal,
                'message'       => "Akses masuk diberikan. Selamat datang, {$user->nama_lengkap}!",
                'civitas'       => [
                    'nama'            => $user->nama_lengkap,
                    'nim_nip'         => $user->nim_nip,
                    'role'            => ucfirst($user->role),
                    'plat_nomor'      => $platNomor,
                    'jenis_kendaraan' => ucfirst($jenisKendaraan),
                    'waktu_masuk'     => $log->waktu_masuk->format('H:i:s d/m/Y'),
                ],
                'quotas'        => [
                    'sisa_motor'   => $quota->sisa_motor,
                    'terisi_motor' => $quota->terisi_motor,
                    'sisa_mobil'   => $quota->sisa_mobil,
                    'terisi_mobil' => $quota->terisi_mobil,
                ]
            ]);
        });
    }

    /**
     * Input Tamu Manual dari Security (Masuk)
     */
    public function guestEntry(Request $request)
    {
        $validated = $request->validate([
            'nama_pengendara' => 'required|string|max:100',
            'plat_nomor'      => 'required|string|max:30',
            'jenis_kendaraan' => 'required|in:motor,mobil',
            'notes'           => 'nullable|string|max:255',
        ]);

        $cleanPlate = strtoupper(trim($validated['plat_nomor']));
        $quota = ParkingQuota::current();

        if ($validated['jenis_kendaraan'] === 'motor') {
            if ($quota->terisi_motor >= $quota->kapasitas_motor) {
                return response()->json(['status' => 'error', 'message' => 'Parkir motor penuh.'], 422);
            }
            $quota->increment('terisi_motor');
        } else {
            if ($quota->terisi_mobil >= $quota->kapasitas_mobil) {
                return response()->json(['status' => 'error', 'message' => 'Parkir mobil penuh.'], 422);
            }
            $quota->increment('terisi_mobil');
        }

        $log = ParkingLog::create([
            'civitas_id'         => null,
            'vehicle_id'         => null,
            'nama_pengendara'    => $validated['nama_pengendara'],
            'plat_nomor'         => $cleanPlate,
            'jenis_kendaraan'    => $validated['jenis_kendaraan'],
            'tipe_pengguna'      => 'tamu',
            'waktu_masuk'        => Carbon::now(),
            'status'             => 'IN',
            'manual_override_by' => auth()->id(),
            'notes'              => $validated['notes'] ?? 'Tamu / Umum',
        ]);

        // Pancarkan sinyal hardware barrier gate (MASUK TAMU)
        $signal = self::emitGateSignal(
            'OPEN',
            $validated['nama_pengendara'],
            'TAMU',
            $validated['jenis_kendaraan'],
            'MASUK',
            $cleanPlate
        );

        return response()->json([
            'status'  => 'success',
            'action'  => 'OPEN_GATE',
            'signal'  => $signal,
            'message' => "Gerbang dibuka untuk Tamu: {$validated['nama_pengendara']}",
            'log'     => $log,
        ]);
    }

    /**
     * Checkout Tamu atau Civitas secara Manual oleh Security
     */
    public function manualExit($id)
    {
        $log = ParkingLog::findOrFail($id);

        if ($log->status === 'OUT') {
            return response()->json(['status' => 'warning', 'message' => 'Kendaraan sudah keluar.'], 400);
        }

        $quota = ParkingQuota::current();
        if ($log->jenis_kendaraan === 'motor' && $quota->terisi_motor > 0) {
            $quota->decrement('terisi_motor');
        } elseif ($log->jenis_kendaraan === 'mobil' && $quota->terisi_mobil > 0) {
            $quota->decrement('terisi_mobil');
        }

        $now = Carbon::now();
        $log->update([
            'waktu_keluar'       => $now,
            'status'             => 'OUT',
            'manual_override_by' => auth()->id(),
        ]);

        // Pancarkan sinyal hardware barrier gate (KELUAR MANUAL)
        $signal = self::emitGateSignal(
            'OPEN',
            $log->nama_pengendara,
            ($log->civitas?->nim_nip ?? 'TAMU'),
            $log->jenis_kendaraan,
            'KELUAR',
            $log->plat_nomor ?? '-'
        );

        return response()->json([
            'status'  => 'success',
            'action'  => 'OPEN_GATE',
            'signal'  => $signal,
            'message' => "Kendaraan {$log->plat_nomor} ({$log->nama_pengendara}) berhasil checkout keluar.",
        ]);
    }

    /**
     * Helper: Memancarkan sinyal gerbang ke Cache (Hardware-Ready ESP32/Relay)
     */
    public static function emitGateSignal($command, $nama = 'Pengendara', $nimNip = '-', $jenisKendaraan = 'Motor', $arah = 'MASUK', $platNomor = '-')
    {
        $signal = [
            'trigger_id'      => 'gate_' . (string) Str::uuid(),
            'command'         => strtoupper($command), // "OPEN" atau "CLOSED"
            'nama'            => $nama,
            'nim_nip'         => $nimNip,
            'jenis_kendaraan' => ucfirst($jenisKendaraan),
            'arah'            => strtoupper($arah), // "MASUK", "KELUAR", atau "MANUAL"
            'plat_nomor'      => $platNomor,
            'triggered_at'    => Carbon::now()->toDateTimeString(),
            'timestamp'       => time(),
        ];

        Cache::put('latest_gate_signal', $signal, now()->addMinutes(1));
        return $signal;
    }

    /**
     * Endpoint API: GET /api/gate/signal
     * Mengembalikan status sinyal palang pintu terkini.
     * Jika dalam 5 detik terakhir ada pemicu OPEN, kembalikan data pemicu.
     * Jika tidak ada atau sudah lewat 5 detik, kembalikan CLOSED (Standby).
     */
    public function getGateSignal()
    {
        $signal = Cache::get('latest_gate_signal');

        if ($signal && isset($signal['timestamp'])) {
            $diff = time() - $signal['timestamp'];
            if ($diff <= 5 && ($signal['command'] ?? '') === 'OPEN') {
                return response()->json([
                    'status'          => 'active',
                    'command'         => 'OPEN',
                    'trigger_id'      => $signal['trigger_id'],
                    'nama'            => $signal['nama'],
                    'nim_nip'         => $signal['nim_nip'],
                    'jenis_kendaraan' => $signal['jenis_kendaraan'],
                    'arah'            => $signal['arah'],
                    'plat_nomor'      => $signal['plat_nomor'] ?? '-',
                    'triggered_at'    => $signal['triggered_at'],
                    'seconds_elapsed' => $diff,
                ]);
            }
        }

        return response()->json([
            'status'          => 'standby',
            'command'         => 'CLOSED',
            'trigger_id'      => null,
            'nama'            => null,
            'nim_nip'         => null,
            'jenis_kendaraan' => null,
            'arah'            => null,
            'plat_nomor'      => null,
            'message'         => 'Palang pintu tertutup (standby).',
            'triggered_at'    => Carbon::now()->toDateTimeString(),
        ]);
    }

    /**
     * Endpoint API: POST /api/gate/manual-control
     * Kontrol manual palang pintu (Buka Darurat / Tutup) oleh petugas
     */
    public function manualControl(Request $request)
    {
        $validated = $request->validate([
            'command' => 'required|in:OPEN,CLOSE',
            'reason'  => 'nullable|string|max:100',
        ]);

        if ($validated['command'] === 'OPEN') {
            $signal = self::emitGateSignal(
                'OPEN',
                'Kontrol Petugas Security',
                'PETUGAS',
                'Umum',
                'MANUAL',
                '-'
            );

            return response()->json([
                'status'  => 'success',
                'command' => 'OPEN',
                'message' => 'Palang pintu berhasil dibuka manual oleh Petugas.',
                'signal'  => $signal,
            ]);
        } else {
            $signal = [
                'trigger_id'      => 'gate_' . (string) Str::uuid(),
                'command'         => 'CLOSED',
                'nama'            => 'Petugas Security',
                'nim_nip'         => 'PETUGAS',
                'jenis_kendaraan' => '-',
                'arah'            => 'MANUAL',
                'plat_nomor'      => '-',
                'triggered_at'    => Carbon::now()->toDateTimeString(),
                'timestamp'       => time(),
            ];
            Cache::put('latest_gate_signal', $signal, now()->addMinutes(1));

            return response()->json([
                'status'  => 'success',
                'command' => 'CLOSED',
                'message' => 'Palang pintu ditutup oleh Petugas.',
                'signal'  => $signal,
            ]);
        }
    }

    /**
     * Ambil event terbaru gerbang untuk polling live
     */
    public function getLatestEvent()
    {
        $latestLog = ParkingLog::with(['civitas', 'vehicle'])->latest('id')->first();
        $quota = ParkingQuota::current();

        return response()->json([
            'status' => 'success',
            'log'    => $latestLog,
            'quotas' => [
                'sisa_motor'   => $quota->sisa_motor,
                'terisi_motor' => $quota->terisi_motor,
                'sisa_mobil'   => $quota->sisa_mobil,
                'terisi_mobil' => $quota->terisi_mobil,
            ]
        ]);
    }
}
