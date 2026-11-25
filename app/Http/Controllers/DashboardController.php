<?php

namespace App\Http\Controllers;

use App\Models\ParkingQuota;
use App\Models\ParkingLog;
use App\Models\Vehicle;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $quota = ParkingQuota::current();

        $todayLogsCount = ParkingLog::whereDate('waktu_masuk', Carbon::today())->count();
        $totalCivitas = User::whereIn('role', ['mahasiswa', 'dosen', 'staff'])->count();
        $totalMahasiswa = User::where('role', 'mahasiswa')->count();
        $totalDosenStaff = User::whereIn('role', ['dosen', 'staff'])->count();
        $totalVehicles = Vehicle::count();
        $pendingVehiclesCount = Vehicle::where('verification_status', 'pending')->count();

        // 10 Log parkir terbaru
        $recentLogs = ParkingLog::with(['civitas', 'vehicle'])
            ->latest('id')
            ->take(10)
            ->get();

        return view('dashboard.index', compact(
            'quota',
            'todayLogsCount',
            'totalCivitas',
            'totalMahasiswa',
            'totalDosenStaff',
            'totalVehicles',
            'pendingVehiclesCount',
            'recentLogs'
        ));
    }
}
