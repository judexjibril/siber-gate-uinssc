<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParkingQuota extends Model
{
    use HasFactory;

    protected $table = 'parking_quotas';

    protected $fillable = [
        'nama_area',
        'kapasitas_motor',
        'terisi_motor',
        'kapasitas_mobil',
        'terisi_mobil',
        'is_active',
    ];

    protected $casts = [
        'kapasitas_motor' => 'integer',
        'terisi_motor'    => 'integer',
        'kapasitas_mobil' => 'integer',
        'terisi_mobil'    => 'integer',
        'is_active'       => 'boolean',
    ];

    public static function current(): self
    {
        return static::firstOrCreate(
            ['is_active' => true],
            [
                'nama_area'       => 'Area Parkir Terpadu Kampus UINSSC',
                'kapasitas_motor' => 150,
                'terisi_motor'    => 0,
                'kapasitas_mobil' => 40,
                'terisi_mobil'    => 0,
            ]
        );
    }

    public function getSisaMotorAttribute(): int
    {
        return max(0, $this->kapasitas_motor - $this->terisi_motor);
    }

    public function getSisaMobilAttribute(): int
    {
        return max(0, $this->kapasitas_mobil - $this->terisi_mobil);
    }

    public function getTotalKapasitasAttribute(): int
    {
        return $this->kapasitas_motor + $this->kapasitas_mobil;
    }

    public function getTotalTerisiAttribute(): int
    {
        return $this->terisi_motor + $this->terisi_mobil;
    }

    public function getTotalSisaAttribute(): int
    {
        return $this->sisa_motor + $this->sisa_mobil;
    }

    public function getPersenMotorAttribute(): int
    {
        return $this->kapasitas_motor > 0 ? (int)round(($this->terisi_motor / $this->kapasitas_motor) * 100) : 0;
    }

    public function getPersenMobilAttribute(): int
    {
        return $this->kapasitas_mobil > 0 ? (int)round(($this->terisi_mobil / $this->kapasitas_mobil) * 100) : 0;
    }

    public function getStatusMotorBadgeAttribute(): string
    {
        $pct = $this->persen_motor;
        return $pct >= 90 ? 'danger' : ($pct >= 75 ? 'warning' : 'success');
    }

    public function getStatusMobilBadgeAttribute(): string
    {
        $pct = $this->persen_mobil;
        return $pct >= 90 ? 'danger' : ($pct >= 75 ? 'warning' : 'success');
    }
}
