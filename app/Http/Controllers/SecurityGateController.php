<?php

namespace App\Http\Controllers;

use App\Models\ParkingQuota;
use App\Models\ParkingLog;
use App\Models\User;
use App\Models\Vehicle;
use App\Http\Controllers\Api\GateApiController;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class SecurityGateController extends Controller
{
    public function index()
    {
        $quota = ParkingQuota::current();
        $recentParked = ParkingLog::with(['civitas.vehicles', 'vehicle'])
            ->where('status', 'IN')
            ->latest('waktu_masuk')
            ->get();

        $latestLog = ParkingLog::with(['civitas', 'vehicle'])
            ->latest('id')
            ->first();

        return view('security.gate_monitor', compact('quota', 'recentParked', 'latestLog'));
    }

    /**
     * Layar Kiosk Full-Screen di Gerbang Fisik
     */
    public function gateDisplay()
    {
        $quota = ParkingQuota::current();
        $latestLog = ParkingLog::with(['civitas', 'vehicle'])
            ->latest('id')
            ->first();

        return view('security.gate_display', compact('quota', 'latestLog'));
    }

    /**
     * Input Manual Kendaraan Tamu oleh Security
     */
    public function quickEntry(Request $request)
    {
        $validated = $request->validate([
            'nama_pengendara' => 'required|string|max:100',
            'plat_nomor'      => 'required|string|max:30',
            'jenis_kendaraan' => 'required|in:motor,mobil',
            'notes'           => 'nullable|string|max:255',
        ]);

        $quota = ParkingQuota::current();
        $cleanPlate = strtoupper(trim($validated['plat_nomor']));

        if ($validated['jenis_kendaraan'] === 'motor') {
            if ($quota->terisi_motor >= $quota->kapasitas_motor) {
                return back()->with('error', 'Kapasitas parkir motor sudah penuh!');
            }
            $quota->increment('terisi_motor');
        } else {
            if ($quota->terisi_mobil >= $quota->kapasitas_mobil) {
                return back()->with('error', 'Kapasitas parkir mobil sudah penuh!');
            }
            $quota->increment('terisi_mobil');
        }

        ParkingLog::create([
            'civitas_id'         => null,
            'vehicle_id'         => null,
            'nama_pengendara'    => $validated['nama_pengendara'],
            'plat_nomor'         => $cleanPlate,
            'jenis_kendaraan'    => $validated['jenis_kendaraan'],
            'tipe_pengguna'      => 'tamu',
            'waktu_masuk'        => Carbon::now(),
            'status'             => 'IN',
            'manual_override_by' => auth()->id(),
            'notes'              => $validated['notes'] ?? 'Tamu / Drop-off Pos Security',
        ]);

        // Pancarkan sinyal buka gerbang
        GateApiController::emitGateSignal(
            'OPEN',
            $validated['nama_pengendara'],
            'TAMU',
            $validated['jenis_kendaraan'],
            'MASUK',
            $cleanPlate
        );

        return back()->with('success', "Gerbang dibuka untuk Tamu: {$validated['nama_pengendara']} ({$cleanPlate}).");
    }

    /**
     * Checkout Manual oleh Security
     */
    public function quickExit($id)
    {
        $log = ParkingLog::findOrFail($id);

        if ($log->status === 'OUT') {
            return back()->with('error', 'Kendaraan ini sudah checkout sebelumnya.');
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
            'notes'              => trim(($log->notes ?? '') . ' | Checkout manual pos security'),
        ]);

        // Pancarkan sinyal buka gerbang keluar
        GateApiController::emitGateSignal(
            'OPEN',
            $log->nama_pengendara,
            ($log->civitas?->nim_nip ?? 'TAMU'),
            $log->jenis_kendaraan,
            'KELUAR',
            $log->plat_nomor ?? '-'
        );

        return back()->with('success', "Kendaraan {$log->plat_nomor} ({$log->nama_pengendara}) berhasil checkout keluar.");
    }
}
