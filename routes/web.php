<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PublicSlotController;
use App\Http\Controllers\SecurityGateController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\ParkingLogController;
use App\Http\Controllers\CivitasPortalController;

// 1. Beranda Utama Terpadu (All-in-One Portal)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/check-civitas', [HomeController::class, 'checkCivitas'])->name('check.civitas');

// Pendaftaran Kendaraan Mandiri & Info Slot
Route::get('/daftar-kendaraan', [PublicSlotController::class, 'registerVehicleForm'])->name('public.register_vehicle');
Route::post('/daftar-kendaraan', [PublicSlotController::class, 'submitVehicleRegistration'])->name('public.submit_vehicle');
Route::get('/register-vehicle', [PublicSlotController::class, 'registerVehicleForm'])->name('public.register_vehicle_alias');
Route::post('/register-vehicle', [PublicSlotController::class, 'submitVehicleRegistration'])->name('public.submit_vehicle_alias');
Route::get('/slots', [PublicSlotController::class, 'index'])->name('public.slots');

// Layar Kiosk Gerbang Full-Screen Realtime (Bisa diakses kiosk terminal/display luar)
Route::get('/security/gate-display', [SecurityGateController::class, 'gateDisplay'])->name('security.gate_display');

// 2. Autentikasi Pengguna (Admin, Security, & Civitas)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// 3. Portal Civitas Kampus (Mahasiswa, Dosen, Staff) - Hanya butuh Login
Route::middleware('auth')->group(function () {
    Route::get('/portal-civitas', [CivitasPortalController::class, 'index'])->name('civitas.portal');
    Route::get('/api/civitas/my-status', [CivitasPortalController::class, 'myStatus'])->name('civitas.my_status');
});

// 4. Panel Akses Khusus Petugas (Admin & Security Saja) - Dilindungi Middleware Staff
Route::middleware(['auth', 'staff'])->group(function () {
    // Dashboard Admin
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Monitoring Pos Security (QR Scanner & Gerbang)
    Route::get('/security/gate', [SecurityGateController::class, 'index'])->name('security.gate');
    Route::post('/security/quick-entry', [SecurityGateController::class, 'quickEntry'])->name('security.quick_entry');
    Route::post('/security/quick-exit/{id}', [SecurityGateController::class, 'quickExit'])->name('security.quick_exit');

    // Manajemen Kendaraan Civitas
    Route::get('/vehicles', [VehicleController::class, 'index'])->name('vehicles.index');
    Route::get('/vehicles/create', [VehicleController::class, 'create'])->name('vehicles.create');
    Route::post('/vehicles', [VehicleController::class, 'store'])->name('vehicles.store');
    Route::post('/vehicles/{id}/primary', [VehicleController::class, 'setPrimary'])->name('vehicles.primary');
    Route::post('/vehicles/{id}/verify/{status}', [VehicleController::class, 'verify'])->name('vehicles.verify');
    Route::delete('/vehicles/{id}', [VehicleController::class, 'destroy'])->name('vehicles.destroy');
    Route::post('/vehicles/import-csv', [VehicleController::class, 'importCsv'])->name('vehicles.import_csv');

    // Riwayat Log Parkir & Kalibrasi
    Route::get('/logs', [ParkingLogController::class, 'index'])->name('logs.index');
    Route::get('/logs/export-csv', [ParkingLogController::class, 'exportCsv'])->name('logs.export');
    Route::get('/logs/print', [ParkingLogController::class, 'printReport'])->name('logs.print');
    Route::post('/logs/calibrate', [ParkingLogController::class, 'calibrate'])->name('logs.calibrate');
});
