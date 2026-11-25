================================================================================
SIBER-GATE: Sistem Manajemen Gerbang Otomatis & Monitoring Parkir Kampus
Berbasis Scan QR Code KTM / ID Digital
================================================================================
Instansi     : UPT TIPD / PUSTIKOM - UIN Siber Syekh Nurjati Cirebon (UINSSC)
Pengembang   : Muhammad Jibril Judex Facti Aliyudin (NIM: 2388010051)
Program Studi: Informatika (Kerja Praktik)
Repository   : https://github.com/judexjibril/siber-gate-uinssc.git
================================================================================

1. TECH STACK
--------------------------------------------------------------------------------
- Backend     : PHP 8.3+, Laravel Framework 13.x (MVC + Eloquent ORM)
- Database    : MySQL 8.x (tabel: users, vehicles, parking_quotas, parking_logs,
                counter_calibrations, sessions, cache, jobs)
- Frontend    : Blade Templates, Bootstrap 5.3, Font Awesome 6.5, Plus Jakarta Sans
                & JetBrains Mono (Tema Midnight Slate #0B0F19 & Electric Indigo)
- QR & IoT    : html5-qrcode (Web Camera / USB Webcam Auto-Detect / File QR /
                Barcode Scanner), Hardware Signal API (/api/gate/signal),
                Kiosk Gate Display (/security/gate-display), Web Audio API Chime
- PWA         : manifest.json + Service Worker Network-First (public/sw.js)

2. CARA INSTALASI LOKAL DI LARAGON / XAMPP (PLUG & PLAY)
--------------------------------------------------------------------------------
A. Jika menggunakan arsip ZIP Google Drive (sudah termasuk vendor/):
   1. Ekstrak seluruh isi arsip ke folder web server:
      - Laragon : C:\laragon\www\parkir-kampus\
      - XAMPP   : C:\xampp\htdocs\parkir-kampus\
   2. Buat database MySQL baru bernama: parkir_kampus
   3. Impor file SQL `siber_gate_final.sql` ke database `parkir_kampus` melalui
      phpMyAdmin, HeidiSQL, atau perintah CLI:
      mysql -u root parkir_kampus < siber_gate_final.sql
   4. Pastikan file `.env` sudah ada (salin dari `.env.example` jika belum ada)
      dan sesuaikan koneksi database:
      DB_CONNECTION=mysql
      DB_HOST=127.0.0.1
      DB_PORT=3306
      DB_DATABASE=parkir_kampus
      DB_USERNAME=root
      DB_PASSWORD=
   5. Jalankan Apache & MySQL di Laragon/XAMPP, lalu buka di browser:
      http://localhost/parkir-kampus/public
      (atau jalankan `php artisan serve` -> http://127.0.0.1:8000)

B. Jika clone dari GitHub (tanpa folder vendor/):
   1. git clone https://github.com/judexjibril/siber-gate-uinssc.git parkir-kampus
   2. cd parkir-kampus
   3. composer install
   4. copy .env.example .env && php artisan key:generate
   5. Impor `siber_gate_final.sql` ke database `parkir_kampus`
   6. php artisan storage:link (opsional)

3. DAFTAR AKUN UJI COBA & DATA QR VALID (STATUS APPROVED)
--------------------------------------------------------------------------------
A. Akun Petugas (Login Tab "Petugas"):
   - Administrator :
     Email    : admin@uinssc.ac.id
     Password : password
     ID       : ADM-001

   - Petugas Security :
     Email    : security@uinssc.ac.id
     Password : password
     ID       : SEC-002

B. Akun Civitas Kampus (Login Tab "Civitas" — Passwordless cukup NIM/NIP):
   1. Mahasiswa : 2388010051 (Muhammad Jibril Judex Facti Aliyudin)
      - Format QR  : 2388010051_MUHAMMAD JIBRIL JUDEX FACTI ALIYUDIN
      - Kendaraan  : E 5678 SS (Motor, Utama, APPROVED) | B 1234 XYZ (Mobil, APPROVED)

   2. Dosen     : 198501102010121001 (Dr. Hendra, M.Kom)
      - Format QR  : 198501102010121001_DR HENDRA M KOM
      - Kendaraan  : D 8888 ABC (Mobil, Utama, APPROVED)

   3. Staff     : 199003152015041002 (Siti Rahmawati, S.Kom)
      - Format QR  : 199003152015041002_SITI RAHMAWATI S KOM
      - Kendaraan  : E 1290 XY (Motor, Utama, APPROVED)

   4. Mahasiswa : 2388010014 (Muhamad Mahbub)
      - Kendaraan  : E 3455 PCA (Mobil, Utama, APPROVED)

   5. Mahasiswa : 2388010023 (Dicky Dermawan)
      - Kendaraan  : E 2133 KT (Motor, Utama, APPROVED)

4. HALAMAN UTAMA & ENDPOINT PENTING
--------------------------------------------------------------------------------
- Portal Beranda Publik   : /
- Info Kuota Slot Live    : /slots
- Registrasi Kendaraan    : /register-vehicle
- Halaman Login Dual-Mode : /login
- Portal Civitas & QR KTM : /portal-civitas
- Dashboard Administrator : /dashboard
- Manajemen Kendaraan     : /vehicles
- Pos Security & Scanner  : /security/gate
- Layar Kiosk Gerbang     : /security/gate-display
- Log & Cetak Laporan     : /logs
- API Sinyal Hardware     : GET /api/gate/signal
- API Status Kuota Live   : GET /api/v1/slots/status
================================================================================
