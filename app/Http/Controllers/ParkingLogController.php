<?php

namespace App\Http\Controllers;

use App\Models\ParkingLog;
use App\Models\ParkingQuota;
use App\Models\CounterCalibration;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ParkingLogController extends Controller
{
    /**
     * Query Builder Helper untuk filter konsisten
     */
    protected function buildFilterQuery(Request $request)
    {
        $query = ParkingLog::with(['civitas', 'vehicle', 'overrideBy'])->latest('id');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('tipe_pengguna')) {
            $query->where('tipe_pengguna', $request->tipe_pengguna);
        }

        if ($request->filled('jenis_kendaraan')) {
            $query->where('jenis_kendaraan', $request->jenis_kendaraan);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('plat_nomor', 'like', "%{$search}%")
                  ->orWhere('nama_pengendara', 'like', "%{$search}%")
                  ->orWhereHas('civitas', function ($cq) use ($search) {
                      $cq->where('nim_nip', 'like', "%{$search}%");
                  });
            });
        }

        // Filter Rentang Tanggal (start_date & end_date)
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('waktu_masuk', [
                Carbon::parse($request->start_date)->startOfDay(),
                Carbon::parse($request->end_date)->endOfDay(),
            ]);
        } elseif ($request->filled('start_date')) {
            $query->where('waktu_masuk', '>=', Carbon::parse($request->start_date)->startOfDay());
        } elseif ($request->filled('end_date')) {
            $query->where('waktu_masuk', '<=', Carbon::parse($request->end_date)->endOfDay());
        } elseif ($request->filled('date')) {
            $query->whereDate('waktu_masuk', $request->date);
        }

        return $query;
    }

    public function index(Request $request)
    {
        $query = $this->buildFilterQuery($request);
        $logs = $query->paginate(20);
        $quota = ParkingQuota::current();

        $totalLogs = (clone $this->buildFilterQuery($request))->count();
        $totalIn   = (clone $this->buildFilterQuery($request))->where('status', 'IN')->count();
        $totalOut  = (clone $this->buildFilterQuery($request))->where('status', 'OUT')->count();

        return view('logs.index', compact('logs', 'quota', 'totalLogs', 'totalIn', 'totalOut'));
    }

    /**
     * Export Log Parkir ke Format CSV dengan Kolom Lengkap
     */
    public function exportCsv(Request $request)
    {
        $query = $this->buildFilterQuery($request);
        $logs = $query->get();

        $filename = 'laporan_parkir_uinssc_' . date('Ymd_His') . '.csv';
        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ];

        $callback = function () use ($logs) {
            $file = fopen('php://output', 'w');
            // Menuliskan BOM UTF-8 agar kompatibel dengan Microsoft Excel
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            // Header Kolom Lengkap sesuai Instruksi
            fputcsv($file, [
                'No',
                'Tanggal',
                'Nama Pengendara',
                'NIM/NIP/Status',
                'Plat Nomor',
                'Jenis Kendaraan',
                'Jam Masuk',
                'Jam Keluar',
                'Durasi Parkir',
            ]);

            $no = 1;
            foreach ($logs as $log) {
                $nimStatus = $log->civitas
                    ? $log->civitas->nim_nip . ' (' . ucfirst($log->civitas->role) . ')'
                    : 'Tamu / Umum';

                $durasi = $log->waktu_keluar
                    ? $log->durasi_menit . ' Menit'
                    : $log->durasi_menit . ' Menit (Sedang Parkir)';

                fputcsv($file, [
                    $no++,
                    $log->waktu_masuk ? $log->waktu_masuk->format('d/m/Y') : '-',
                    $log->nama_pengendara,
                    $nimStatus,
                    $log->plat_nomor ?? '-',
                    ucfirst($log->jenis_kendaraan),
                    $log->waktu_masuk ? $log->waktu_masuk->format('H:i:s') : '-',
                    $log->waktu_keluar ? $log->waktu_keluar->format('H:i:s') : 'Sedang Parkir (IN)',
                    $durasi,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Tampilan Cetak Laporan Resmi UINSSC (Print-Ready)
     */
    public function printReport(Request $request)
    {
        $query = $this->buildFilterQuery($request);
        $logs = $query->get();
        $quota = ParkingQuota::current();

        $totalLogs = $logs->count();
        $totalIn   = $logs->where('status', 'IN')->count();
        $totalOut  = $logs->where('status', 'OUT')->count();

        $startDate = $request->start_date ? Carbon::parse($request->start_date)->format('d/m/Y') : null;
        $endDate   = $request->end_date ? Carbon::parse($request->end_date)->format('d/m/Y') : null;

        return view('logs.print', compact('logs', 'quota', 'totalLogs', 'totalIn', 'totalOut', 'startDate', 'endDate'));
    }

    /**
     * Kalibrasi Counter oleh Admin
     */
    public function calibrate(Request $request)
    {
        $validated = $request->validate([
            'jenis_kendaraan' => 'required|in:motor,mobil',
            'new_count'       => 'required|integer|min:0',
            'reason'          => 'required|string|max:255',
        ]);

        $quota = ParkingQuota::current();
        $isMotor = $validated['jenis_kendaraan'] === 'motor';
        $oldCount = $isMotor ? $quota->terisi_motor : $quota->terisi_mobil;
        $maxCap   = $isMotor ? $quota->kapasitas_motor : $quota->kapasitas_mobil;

        if ($validated['new_count'] > $maxCap) {
            return back()->with('error', "Jumlah terisi tidak boleh melebihi kapasitas ({$maxCap}).");
        }

        CounterCalibration::create([
            'user_id'         => auth()->id(),
            'jenis_kendaraan' => $validated['jenis_kendaraan'],
            'old_count'       => $oldCount,
            'new_count'       => $validated['new_count'],
            'reason'          => $validated['reason'],
        ]);

        if ($isMotor) {
            $quota->update(['terisi_motor' => $validated['new_count']]);
        } else {
            $quota->update(['terisi_mobil' => $validated['new_count']]);
        }

        return back()->with('success', "Counter parkir " . ucfirst($validated['jenis_kendaraan']) . " berhasil dikalibrasi dari {$oldCount} menjadi {$validated['new_count']}.");
    }
}
