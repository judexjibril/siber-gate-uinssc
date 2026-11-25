<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class VehicleController extends Controller
{
    public function index(Request $request)
    {
        $query = Vehicle::with('civitas')->latest('id');

        if ($request->filled('status')) {
            $query->where('verification_status', $request->status);
        }

        if ($request->filled('type')) {
            $query->where('jenis_kendaraan', $request->type);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('plat_nomor', 'like', "%{$search}%")
                  ->orWhereHas('civitas', function ($cq) use ($search) {
                      $cq->where('nama_lengkap', 'like', "%{$search}%")
                        ->orWhere('nim_nip', 'like', "%{$search}%");
                  });
            });
        }

        $vehicles = $query->paginate(15);

        return view('vehicles.index', compact('vehicles'));
    }

    public function create()
    {
        $users = User::whereIn('role', ['mahasiswa', 'dosen', 'staff'])->orderBy('nama_lengkap')->get();
        return view('vehicles.create', compact('users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'civitas_id'          => 'required|exists:users,id',
            'plat_nomor'          => 'required|string|max:20',
            'jenis_kendaraan'     => 'required|in:motor,mobil',
            'brand_model'         => 'nullable|string|max:100',
            'color'               => 'nullable|string|max:50',
            'is_primary'          => 'nullable|boolean',
            'verification_status' => 'required|in:pending,approved,rejected',
        ]);

        $cleanPlate = strtoupper(trim($validated['plat_nomor']));

        if (Vehicle::where('plat_nomor', $cleanPlate)->exists()) {
            return back()->withInput()->with('error', "Plat nomor {$cleanPlate} sudah terdaftar.");
        }

        $isPrimary = $request->boolean('is_primary');
        // Jika belum ada kendaraan, otomatis jadikan primary
        $existingCount = Vehicle::where('civitas_id', $validated['civitas_id'])->count();
        if ($existingCount === 0) {
            $isPrimary = true;
        } elseif ($isPrimary) {
            // Unset primary lama
            Vehicle::where('civitas_id', $validated['civitas_id'])->update(['is_primary' => false]);
        }

        Vehicle::create([
            'civitas_id'          => $validated['civitas_id'],
            'plat_nomor'          => $cleanPlate,
            'jenis_kendaraan'     => $validated['jenis_kendaraan'],
            'brand_model'         => $validated['brand_model'],
            'color'               => $validated['color'],
            'is_primary'          => $isPrimary,
            'verification_status' => $validated['verification_status'],
        ]);

        return redirect()->route('vehicles.index')->with('success', 'Kendaraan berhasil didaftarkan.');
    }

    public function setPrimary($id)
    {
        $vehicle = Vehicle::findOrFail($id);
        Vehicle::where('civitas_id', $vehicle->civitas_id)->update(['is_primary' => false]);
        $vehicle->update(['is_primary' => true]);

        return back()->with('success', "Kendaraan {$vehicle->plat_nomor} dijadikan kendaraan utama.");
    }

    public function verify($id, $status)
    {
        if (!in_array($status, ['approved', 'rejected'])) {
            return back()->with('error', 'Status tidak valid.');
        }

        $vehicle = Vehicle::findOrFail($id);
        $vehicle->update(['verification_status' => $status]);

        if ($status === 'approved' && $vehicle->civitas) {
            $vehicle->civitas->update(['is_verified' => true]);
        }

        $msg = $status === 'approved' ? "Kendaraan {$vehicle->plat_nomor} ({$vehicle->civitas?->nama_lengkap}) berhasil disetujui & diverifikasi!" : "Kendaraan {$vehicle->plat_nomor} ditolak.";
        return back()->with('success', $msg);
    }

    public function destroy($id)
    {
        $vehicle = Vehicle::findOrFail($id);
        $vehicle->delete();
        return back()->with('success', 'Kendaraan berhasil dihapus.');
    }

    /**
     * Import Kendaraan Civitas via CSV
     * Format: NIM_NIP,Nama,Email,NoHP,Role,PlatNomor,Jenis,Merk,Warna
     */
    public function importCsv(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:5120',
        ]);

        $file = $request->file('csv_file');
        $handle = fopen($file->getRealPath(), 'r');
        if ($handle === false) {
            return back()->with('error', 'Gagal membuka file CSV.');
        }
        $header = fgetcsv($handle, 1000, ',');

        $imported = 0;
        $skipped = 0;

        while (($row = fgetcsv($handle, 1000, ',')) !== false) {
            if (count($row) < 6) {
                continue;
            }

            $nimNip = trim($row[0] ?? '');
            $name   = trim($row[1] ?? '');
            $email  = trim($row[2] ?? '');
            $phone  = trim($row[3] ?? '');
            $role   = strtolower(trim($row[4] ?? 'mahasiswa'));
            $plate  = strtoupper(trim($row[5] ?? ''));
            $type   = strtolower(trim($row[6] ?? 'motor')) === 'mobil' ? 'mobil' : 'motor';
            $brand  = trim($row[7] ?? '-');
            $color  = trim($row[8] ?? '-');

            if (!in_array($role, ['mahasiswa', 'dosen', 'staff'])) {
                $role = 'mahasiswa';
            }

            if (empty($nimNip) || empty($email) || empty($plate)) {
                $skipped++;
                continue;
            }

            if (Vehicle::where('plat_nomor', $plate)->exists()) {
                $skipped++;
                continue;
            }

            $user = User::where('nim_nip', $nimNip)->orWhere('email', $email)->first();

            if ($user && !$user->isCivitas()) {
                $skipped++;
                continue;
            }

            if (!$user) {
                $user = User::create([
                    'nim_nip'      => $nimNip,
                    'nama_lengkap' => $name ?: 'Civitas Kampus',
                    'name'         => $name ?: 'Civitas Kampus',
                    'email'        => $email,
                    'phone_number' => $phone,
                    'password'     => Hash::make('password123'),
                    'role'         => $role,
                    'is_verified'  => true,
                ]);
            }

            $hasVehicle = Vehicle::where('civitas_id', $user->id)->exists();

            Vehicle::create([
                'civitas_id'          => $user->id,
                'plat_nomor'          => $plate,
                'jenis_kendaraan'     => $type,
                'brand_model'         => $brand,
                'color'               => $color,
                'is_primary'          => !$hasVehicle,
                'verification_status' => 'approved',
            ]);

            $imported++;
        }

        fclose($handle);

        return back()->with('success', "Import selesai! {$imported} kendaraan berhasil ditambahkan, {$skipped} dilewati (sudah ada/tidak valid).");
    }
}
