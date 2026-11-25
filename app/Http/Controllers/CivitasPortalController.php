<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ParkingLog;
use Carbon\Carbon;

class CivitasPortalController extends Controller
{
    /**
     * Tampilkan Portal Civitas Kampus
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        // Ambil daftar kendaraan terdaftar milik civitas
        $vehicles = $user->vehicles()->orderBy('is_primary', 'desc')->get();

        // Ambil riwayat aktivitas parkir pribadi civitas
        $parkingLogs = $user->parkingLogs()->latest('waktu_masuk')->paginate(10);

        // Ambil status log parkir aktif jika kendaraan sedang di dalam kampus
        $activeLog = $user->activeParkingLog;

        return view('civitas.dashboard', compact('user', 'vehicles', 'parkingLogs', 'activeLog'));
    }

    /**
     * Endpoint API status real-time untuk polling notifikasi gerbang (setiap 4 detik)
     */
    public function myStatus(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['status' => 'unauthenticated'], 401);
        }

        $activeLog = $user->activeParkingLog;
        $latestLog = $user->parkingLogs()->latest('id')->first();

        $parkedInfo = null;
        if ($activeLog) {
            $parkedInfo = [
                'plat_nomor'   => $activeLog->plat_nomor,
                'jenis'        => $activeLog->jenis_kendaraan,
                'waktu_masuk'  => $activeLog->waktu_masuk ? $activeLog->waktu_masuk->format('H:i:s d/m/Y') : '-',
                'durasi'       => $activeLog->durasi_menit . ' menit',
            ];
        }

        $formattedLatestLog = null;
        if ($latestLog) {
            $formattedLatestLog = [
                'id'           => $latestLog->id,
                'plat_nomor'   => $latestLog->plat_nomor,
                'jenis'        => $latestLog->jenis_kendaraan,
                'status'       => $latestLog->status, // 'IN' atau 'OUT'
                'waktu'        => $latestLog->status === 'IN'
                    ? ($latestLog->waktu_masuk ? $latestLog->waktu_masuk->format('H:i:s d/m/Y') : '-')
                    : ($latestLog->waktu_keluar ? $latestLog->waktu_keluar->format('H:i:s d/m/Y') : ($latestLog->updated_at ? $latestLog->updated_at->format('H:i:s d/m/Y') : '-')),
                'durasi_menit' => $latestLog->durasi_menit,
            ];
        }

        return response()->json([
            'status'      => 'ok',
            'nim_nip'     => $user->nim_nip,
            'nama'        => $user->nama_lengkap ?? $user->name,
            'is_parked'   => (bool) $activeLog,
            'parked_info' => $parkedInfo,
            'latest_log'  => $formattedLatestLog,
        ]);
    }
}
