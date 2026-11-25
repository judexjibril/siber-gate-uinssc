<?php

namespace App\Http\Controllers;

use App\Models\ParkingQuota;
use App\Models\ParkingLog;
use App\Models\Vehicle;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class HomeController extends Controller
{
    /**
     * Halaman Beranda Utama Terpadu (Unified Portal)
     */
    public function index()
    {
        $quota = ParkingQuota::current();
        $totalVehicles = Vehicle::where('verification_status', 'approved')->count();
        $totalCivitas = User::whereIn('role', ['mahasiswa', 'dosen', 'staff'])->count();
        $todayTransactions = ParkingLog::whereDate('waktu_masuk', Carbon::today())->count();

        // 6 Aktivitas gerbang terkini
        $recentLogs = ParkingLog::with(['civitas', 'vehicle'])
            ->latest('id')
            ->take(6)
            ->get();

        return view('home', compact(
            'quota',
            'totalVehicles',
            'totalCivitas',
            'todayTransactions',
            'recentLogs'
        ));
    }

    /**
     * AJAX: Cek status civitas / kendaraan via NIM, NIP, atau Data QR
     */
    public function checkCivitas(Request $request)
    {
        $raw = trim($request->input('nim_nip') ?? $request->input('plate_number') ?? $request->input('qr_data', ''));
        
        if (empty($raw)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Silakan masukkan NIM, NIP, atau scan QR Code.',
            ], 422);
        }

        // Universal Parser: pola NIM_NAMA / NIP_NAMA atau NIM/NIP murni
        $nimNip = str_contains($raw, '_') ? trim(explode('_', $raw)[0]) : $raw;
        $cleanNimNip = preg_replace('/[^A-Za-z0-9]/', '', $nimNip);

        // 1. Cari berdasarkan NIM / NIP
        $user = $cleanNimNip !== ''
            ? User::with('vehicles')->where('nim_nip', $cleanNimNip)->first()
            : null;

        // Fallback: cari berdasarkan plat nomor jika pengguna memasukkan plat
        if (!$user) {
            $vehicle = Vehicle::with('civitas')->where('plat_nomor', 'like', "%{$raw}%")->first();
            if ($vehicle && $vehicle->civitas) {
                $user = $vehicle->civitas;
            }
        }

        if (!$user) {
            return response()->json([
                'status'  => 'not_found',
                'query'   => $raw,
                'message' => "Data civitas dengan kata kunci '{$raw}' belum terdaftar di sistem kampus.",
            ]);
        }

        // Cek apakah sedang parkir di dalam
        $activeLog = ParkingLog::where('civitas_id', $user->id)
            ->where('status', 'IN')
            ->latest('waktu_masuk')
            ->first();

        // Ambil transaksi paling terkini (baik IN maupun OUT) untuk tracking notifikasi gerbang publik
        $latestLog = ParkingLog::where('civitas_id', $user->id)
            ->latest('id')
            ->first();

        $vehiclesList = $user->vehicles->map(function ($v) {
            return [
                'plat_nomor'      => $v->plat_nomor,
                'jenis_kendaraan' => ucfirst($v->jenis_kendaraan),
                'brand_model'     => $v->brand_model ?? '-',
                'is_primary'      => $v->is_primary,
            ];
        });

        return response()->json([
            'status'        => 'found',
            'nim_nip'       => $user->nim_nip,
            'nama_lengkap'  => $user->nama_lengkap,
            'role'          => ucfirst($user->role),
            'is_verified'   => (bool) $user->is_verified,
            'vehicles'      => $vehiclesList,
            'is_parked'     => (bool) $activeLog,
            'parked_info'   => $activeLog ? [
                'plat_nomor'      => $activeLog->plat_nomor,
                'jenis_kendaraan' => ucfirst($activeLog->jenis_kendaraan),
                'waktu_masuk'     => $activeLog->waktu_masuk?->format('H:i:s d/m/Y') ?? '-',
                'durasi'          => $activeLog->waktu_masuk?->diffForHumans(null, true) ?? '-',
            ] : null,
            'latest_log'    => $latestLog ? [
                'id'              => $latestLog->id,
                'status'          => $latestLog->status,
                'plat_nomor'      => $latestLog->plat_nomor,
                'jenis_kendaraan' => ucfirst($latestLog->jenis_kendaraan),
                'waktu'           => (($latestLog->status === 'IN' ? $latestLog->waktu_masuk : ($latestLog->waktu_keluar ?? $latestLog->waktu_masuk))?->format('H:i:s d/m/Y')) ?? '-',
            ] : null,
        ]);
    }
}
