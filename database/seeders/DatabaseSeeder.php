<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ParkingQuota;
use App\Models\Vehicle;
use App\Models\ParkingLog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (User::where('email', 'admin@uinssc.ac.id')->exists()) {
            return;
        }

        // 1. Akun Pengelola & Civitas
        $admin = User::create([
            'nama_lengkap'    => 'Administrator Kampus',
            'name'            => 'Administrator Kampus',
            'email'           => 'admin@uinssc.ac.id',
            'password'        => Hash::make('password'),
            'role'            => 'admin',
            'nim_nip'         => 'ADM-001',
            'phone_number'    => '081234567890',
            'is_verified'     => true,
        ]);

        $security = User::create([
            'nama_lengkap'    => 'Petugas Gerbang Utama',
            'name'            => 'Petugas Gerbang Utama',
            'email'           => 'security@uinssc.ac.id',
            'password'        => Hash::make('password'),
            'role'            => 'security',
            'nim_nip'         => 'SEC-002',
            'phone_number'    => '081298765432',
            'is_verified'     => true,
        ]);

        $mhs1 = User::create([
            'nama_lengkap'    => 'Muhammad Jibril Judex Facti Aliyudin',
            'name'            => 'Muhammad Jibril Judex Facti Aliyudin',
            'email'           => '2388010051@student.uinssc.ac.id',
            'password'        => Hash::make('password'),
            'role'            => 'mahasiswa',
            'nim_nip'         => '2388010051',
            'phone_number'    => '082111223344',
            'is_verified'     => true,
        ]);

        $dosen = User::create([
            'nama_lengkap'    => 'Dr. Hendra, M.Kom',
            'name'            => 'Dr. Hendra, M.Kom',
            'email'           => 'hendra@uinssc.ac.id',
            'password'        => Hash::make('password'),
            'role'            => 'dosen',
            'nim_nip'         => '198501102010121001',
            'phone_number'    => '081333444555',
            'is_verified'     => true,
        ]);

        $staff = User::create([
            'nama_lengkap'    => 'Siti Rahmawati, S.Kom',
            'name'            => 'Siti Rahmawati, S.Kom',
            'email'           => 'staff@uinssc.ac.id',
            'password'        => Hash::make('password'),
            'role'            => 'staff',
            'nim_nip'         => '199003152015041002',
            'phone_number'    => '081777888999',
            'is_verified'     => true,
        ]);

        // 2. Kuota Parkir Terpisah (Motor & Mobil)
        ParkingQuota::create([
            'nama_area'       => 'Area Parkir Kampus UINSSC',
            'kapasitas_motor' => 150,
            'terisi_motor'    => 1,
            'kapasitas_mobil' => 40,
            'terisi_mobil'    => 1,
            'is_active'       => true,
        ]);

        // 3. Kendaraan Civitas (Relasi 1-to-many dengan is_primary)
        $v1_motor = Vehicle::create([
            'civitas_id'          => $mhs1->id,
            'plat_nomor'          => 'E 5678 SS',
            'jenis_kendaraan'     => 'motor',
            'brand_model'         => 'Honda Vario 160',
            'color'               => 'Hitam',
            'is_primary'          => true,
            'verification_status' => 'approved',
        ]);

        $v1_mobil = Vehicle::create([
            'civitas_id'          => $mhs1->id,
            'plat_nomor'          => 'B 1234 XYZ',
            'jenis_kendaraan'     => 'mobil',
            'brand_model'         => 'Honda HR-V',
            'color'               => 'Putih',
            'is_primary'          => false,
            'verification_status' => 'approved',
        ]);

        $v2_dosen = Vehicle::create([
            'civitas_id'          => $dosen->id,
            'plat_nomor'          => 'D 8888 ABC',
            'jenis_kendaraan'     => 'mobil',
            'brand_model'         => 'Toyota Innova Zenix',
            'color'               => 'Silver',
            'is_primary'          => true,
            'verification_status' => 'approved',
        ]);

        $v3_staff = Vehicle::create([
            'civitas_id'          => $staff->id,
            'plat_nomor'          => 'E 1290 XY',
            'jenis_kendaraan'     => 'motor',
            'brand_model'         => 'Yamaha Fazzio',
            'color'               => 'Tosca',
            'is_primary'          => true,
            'verification_status' => 'approved',
        ]);

        // 4. Sample Parking Logs
        // Log Aktif Civitas (Jibril sedang parkir motor)
        ParkingLog::create([
            'civitas_id'      => $mhs1->id,
            'vehicle_id'      => $v1_motor->id,
            'nama_pengendara' => $mhs1->nama_lengkap,
            'plat_nomor'      => $v1_motor->plat_nomor,
            'jenis_kendaraan' => 'motor',
            'tipe_pengguna'   => 'civitas',
            'waktu_masuk'     => Carbon::now()->subMinutes(45),
            'waktu_keluar'    => null,
            'status'          => 'IN',
            'notes'           => 'Akses Scan QR KTM Digital',
        ]);

        // Log Aktif Tamu Mobil
        ParkingLog::create([
            'civitas_id'         => null,
            'vehicle_id'         => null,
            'nama_pengendara'    => 'Drs. H. Mulyadi (Tamu Rektorat)',
            'plat_nomor'         => 'B 9988 TM',
            'jenis_kendaraan'    => 'mobil',
            'tipe_pengguna'      => 'tamu',
            'waktu_masuk'        => Carbon::now()->subHours(2),
            'waktu_keluar'       => null,
            'status'             => 'IN',
            'manual_override_by' => $security->id,
            'notes'              => 'Undangan Rapat Rektorat Gedung A',
        ]);

        // Log Selesai Civitas (Dr. Hendra selesai parkir)
        ParkingLog::create([
            'civitas_id'      => $dosen->id,
            'vehicle_id'      => $v2_dosen->id,
            'nama_pengendara' => $dosen->nama_lengkap,
            'plat_nomor'      => $v2_dosen->plat_nomor,
            'jenis_kendaraan' => 'mobil',
            'tipe_pengguna'   => 'civitas',
            'waktu_masuk'     => Carbon::now()->subHours(5),
            'waktu_keluar'    => Carbon::now()->subHours(1),
            'status'          => 'OUT',
            'notes'           => 'Scan QR Digital Dosen',
        ]);
    }
}
