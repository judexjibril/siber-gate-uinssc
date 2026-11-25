<?php

namespace App\Http\Controllers;

use App\Models\ParkingQuota;
use App\Models\Vehicle;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PublicSlotController extends Controller
{
    /**
     * Halaman Publik Cek Slot Parkir (Mobile / PWA Ready)
     */
    public function index()
    {
        $quota = ParkingQuota::current();
        return view('public.slots', compact('quota'));
    }

    /**
     * Endpoint JSON untuk auto-refresh kartu slot
     */
    public function getLiveSlotsJson()
    {
        $quota = ParkingQuota::current();

        return response()->json([
            'status' => 'success',
            'quota'  => [
                'nama_area'       => $quota->nama_area,
                'kapasitas_motor' => $quota->kapasitas_motor,
                'terisi_motor'    => $quota->terisi_motor,
                'sisa_motor'      => $quota->sisa_motor,
                'persen_motor'    => $quota->persen_motor,
                'badge_motor'     => $quota->status_motor_badge,
                'kapasitas_mobil' => $quota->kapasitas_mobil,
                'terisi_mobil'    => $quota->terisi_mobil,
                'sisa_mobil'      => $quota->sisa_mobil,
                'persen_mobil'    => $quota->persen_mobil,
                'badge_mobil'     => $quota->status_mobil_badge,
                'total_kapasitas' => $quota->total_kapasitas,
                'total_terisi'    => $quota->total_terisi,
                'total_sisa'      => $quota->total_sisa,
            ],
            'time'   => now()->format('H:i:s'),
        ]);
    }

    /**
     * Form Pendaftaran Kendaraan Mandiri oleh Sivitas
     */
    public function registerVehicleForm()
    {
        return view('public.register_vehicle');
    }

    public function submitVehicleRegistration(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap'    => 'required|string|max:255',
            'nim_nip'         => 'required|string|max:50',
            'email'           => 'required|email|max:255',
            'phone_number'    => 'required|string|max:20',
            'role'            => 'required|in:mahasiswa,dosen,staff',
            'plat_nomor'      => 'required|string|max:20',
            'jenis_kendaraan' => 'required|in:motor,mobil',
            'brand_model'     => 'required|string|max:100',
            'color'           => 'required|string|max:50',
        ]);

        $cleanPlate = strtoupper(trim($validated['plat_nomor']));
        $cleanNimNip = trim($validated['nim_nip']);

        // Cek apakah plat nomor sudah terdaftar
        if (Vehicle::where('plat_nomor', $cleanPlate)->exists()) {
            return back()->withInput()->with('error', "Plat nomor {$cleanPlate} sudah terdaftar di sistem.");
        }

        // Cari atau buat Akun Civitas berdasarkan NIM/NIP atau Email
        $user = User::where('nim_nip', $cleanNimNip)->orWhere('email', $validated['email'])->first();

        if ($user && !$user->isCivitas()) {
            return back()->withInput()->with('error', 'NIM/NIP atau Email tersebut terdaftar sebagai akun Petugas/Administrator dan tidak dapat dipakai mendaftarkan kendaraan civitas.');
        }

        if (!$user) {
            $user = User::create([
                'nim_nip'      => $cleanNimNip,
                'nama_lengkap' => $validated['nama_lengkap'],
                'name'         => $validated['nama_lengkap'],
                'email'        => $validated['email'],
                'phone_number' => $validated['phone_number'],
                'password'     => Hash::make('civitas123'),
                'role'         => $validated['role'],
                'is_verified'  => false, // Menunggu persetujuan admin
            ]);
        }

        // Cek apakah ini kendaraan pertama untuk civitas ini
        $isFirst = !Vehicle::where('civitas_id', $user->id)->exists();

        Vehicle::create([
            'civitas_id'          => $user->id,
            'plat_nomor'          => $cleanPlate,
            'jenis_kendaraan'     => $validated['jenis_kendaraan'],
            'brand_model'         => $validated['brand_model'],
            'color'               => $validated['color'],
            'is_primary'          => $isFirst,
            'verification_status' => 'pending', // Wajib disetujui Admin sebelum aktif
        ]);

        return redirect()->route('home')->with('success', "Pendaftaran kendaraan {$cleanPlate} atas nama {$user->nama_lengkap} berhasil dikirim! Status kendaraan saat ini: PENDING (menunggu persetujuan Administrator di Pos Data Kendaraan sebelum dapat digunakan di gerbang).");
    }
}
