<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class ParkingLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'civitas_id',
        'vehicle_id',
        'nama_pengendara',
        'plat_nomor',
        'jenis_kendaraan',
        'tipe_pengguna',
        'waktu_masuk',
        'waktu_keluar',
        'status',
        'manual_override_by',
        'notes',
    ];

    protected $casts = [
        'waktu_masuk'  => 'datetime',
        'waktu_keluar' => 'datetime',
    ];

    public function civitas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'civitas_id');
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class, 'vehicle_id');
    }

    public function overrideBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'manual_override_by');
    }

    // Compatibility accessors for existing views
    public function getTimeInAttribute()
    {
        return $this->waktu_masuk;
    }

    public function getTimeOutAttribute()
    {
        return $this->waktu_keluar;
    }

    public function getPlateNumberAttribute(): string
    {
        return $this->plat_nomor ?? '-';
    }

    public function getVehicleTypeAttribute(): string
    {
        return $this->jenis_kendaraan;
    }

    public function getDurasiMenitAttribute(): int
    {
        if (! $this->waktu_masuk) {
            return 0;
        }

        $akhir = $this->waktu_keluar ?? Carbon::now();

        return max(0, (int) abs($this->waktu_masuk->diffInMinutes($akhir)));
    }
}
