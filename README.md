# SIBER-GATE: Sistem Manajemen Gerbang Otomatis & Monitoring Parkir Kampus Berbasis QR Code

**UIN Siber Syekh Nurjati Cirebon (UINSSC) &bull; Program Studi Informatika**  
**Pengembang:** Muhammad Jibril Judex Facti Aliyudin (NIM: `2388010051`)  
**Repository:** [https://github.com/judexjibril/siber-gate-uinssc.git](https://github.com/judexjibril/siber-gate-uinssc.git)

---

## Ringkasan Sistem

**SIBER-GATE (UINSSC Smart Gateway)** adalah aplikasi web dan Progressive Web App (PWA) untuk otomasi akses gerbang parkir kampus berbasis pemindaian **QR Code KTM / ID Digital Civitas** serta pemantauan kuota parkir **Sepeda Motor & Mobil** secara *real-time*.

### Fitur Utama
- **Universal QR Parser & Scanner Kamera Web (`html5-qrcode`):** Mendukung format `NIM_NAMA`, `NIP_NAMA`, maupun `NIM/NIP` murni, lengkap dengan *auto-detect* webcam USB (`devicechange`), fallback file gambar QR, dan input barcode scanner.
- **Anti-Double Scan Cooldown (5 Detik):** Penguncian ganda berbasis cache dan stempel waktu log transaksi untuk mencegah pembacaan berulang.
- **Manajemen Kuota Terpisah (Motor vs Mobil):** Pemantauan kapasitas total, terisi, dan sisa slot *real-time* beserta fitur kalibrasi counter oleh Administrator.
- **Dual-Mode Authentication:** Jalur masuk *passwordless* (cukup NIM/NIP) bagi Civitas untuk mengakses KTM Digital & notifikasi gerbang, serta kredensial email/kata sandi terenkripsi untuk Petugas Security dan Administrator.
- **Hardware Signal API & Layar Kiosk Gerbang:** Endpoint `/api/gate/signal` siap integrasi mikrokontroler/relay palang pintu dan tampilan Kiosk Display (`/security/gate-display`) dengan audio chime.
- **Notifikasi Real-Time & PWA:** Mendukung *in-app toast*, Web Audio API *chime*, getaran *haptic* Android, dan Service Worker *Network-First*.

---

## Tech Stack

- **Backend:** PHP 8.3+, Laravel 13.x (MVC & Eloquent ORM)
- **Database:** MySQL 8.x (`users`, `vehicles`, `parking_quotas`, `parking_logs`, `counter_calibrations`, `sessions`, `cache`, `jobs`)
- **Frontend:** Blade Templates, Bootstrap 5.3, Font Awesome 6.5, Plus Jakarta Sans & JetBrains Mono
- **Scanner & PWA:** `html5-qrcode`, Service Worker (`public/sw.js`), Web App Manifest (`public/manifest.json`)

---

## Cara Instalasi Lokal (Laragon / XAMPP)

1. **Siapkan Kode Sumber:**
   - Jika menggunakan paket **ZIP Google Drive**, ekstrak langsung ke `C:\laragon\www\parkir-kampus\` (atau `C:\xampp\htdocs\parkir-kampus\`). Folder `vendor/` sudah tersedia (*plug-and-play*).
   - Jika *clone* dari GitHub:
     ```bash
     git clone https://github.com/judexjibril/siber-gate-uinssc.git parkir-kampus
     cd parkir-kampus
     composer install
     copy .env.example .env
     php artisan key:generate
     ```
2. **Konfigurasi & Impor Database MySQL:**
   - Buat database baru bernama `parkir_kampus`.
   - Impor file `siber_gate_final.sql` yang tersedia di root proyek:
     ```bash
     mysql -u root parkir_kampus < siber_gate_final.sql
     ```
   - Sesuaikan kredensial database pada file `.env`:
     ```env
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=parkir_kampus
     DB_USERNAME=root
     DB_PASSWORD=
     ```
3. **Jalankan Aplikasi:**
   - Aktifkan Apache & MySQL di Laragon/XAMPP lalu buka: `http://localhost/parkir-kampus/public`
   - Atau jalankan `php artisan serve` dan buka `http://127.0.0.1:8000`.

---

## Daftar Akun Uji Coba & QR Code Valid (`APPROVED`)

### 1. Akun Petugas (Tab Login *Petugas*)
| Peran | Email | Kata Sandi | ID |
| :--- | :--- | :--- | :--- |
| **Administrator** | `admin@uinssc.ac.id` | `password` | `ADM-001` |
| **Petugas Security** | `security@uinssc.ac.id` | `password` | `SEC-002` |

### 2. Akun Civitas Kampus (Tab Login *Civitas* — Cukup NIM/NIP)
| Nama Lengkap | Peran | NIM / NIP | Format QR Scanner | Kendaraan (`approved`) |
| :--- | :--- | :--- | :--- | :--- |
| **Muhammad Jibril Judex Facti Aliyudin** | Mahasiswa | `2388010051` | `2388010051_MUHAMMAD JIBRIL JUDEX FACTI ALIYUDIN` | `E 5678 SS` (Motor, Utama), `B 1234 XYZ` (Mobil) |
| **Dr. Hendra, M.Kom** | Dosen | `198501102010121001` | `198501102010121001_DR HENDRA M KOM` | `D 8888 ABC` (Mobil, Utama) |
| **Siti Rahmawati, S.Kom** | Staff | `199003152015041002` | `199003152015041002_SITI RAHMAWATI S KOM` | `E 1290 XY` (Motor, Utama) |
| **Muhamad Mahbub** | Mahasiswa | `2388010014` | `2388010014` | `E 3455 PCA` (Mobil, Utama) |
| **Dicky Dermawan** | Mahasiswa | `2388010023` | `2388010023` | `E 2133 KT` (Motor, Utama) |

---

## Navigasi Halaman Utama

| Halaman | Path URL | Keterangan |
| :--- | :--- | :--- |
| **Portal Utama / Beranda** | `/` | Ringkasan kuota real-time, cek ID civitas, dan pendaftaran kendaraan |
| **Pemantauan Kuota Publik** | `/slots` | Monitor kapasitas motor & mobil terpisah (*auto-refresh*) |
| **Registrasi Kendaraan** | `/register-vehicle` | Formulir pendaftaran kendaraan mandiri civitas |
| **Login Dual-Mode** | `/login` | Portal autentikasi Civitas (NIM/NIP) dan Petugas |
| **Portal Civitas & QR KTM** | `/portal-civitas` | Kartu ID Digital, QR Code KTM, dan notifikasi gerbang |
| **Dashboard Administrator** | `/dashboard` | Statistik operasional & kalibrasi kuota |
| **Data Kendaraan** | `/vehicles` | Verifikasi kendaraan (`approved`/`rejected`), set utama, import CSV |
| **Pos Security (QR Gate)** | `/security/gate` | Scanner kamera `html5-qrcode`, simulator palang, input tamu |
| **Layar Kiosk Gerbang** | `/security/gate-display` | Display layar penuh pengemudi di gerbang |
| **Log & Laporan Parkir** | `/logs` | Filter riwayat transaksi, export CSV, dan cetak resmi |
