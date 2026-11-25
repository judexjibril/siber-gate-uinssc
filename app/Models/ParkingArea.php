<?php

namespace App\Models;

/**
 * Backward compatibility alias for ParkingQuota
 */
class ParkingArea extends ParkingQuota
{
    protected $table = 'parking_quotas';

    public function getCapacityAttribute(): int
    {
        return $this->total_kapasitas;
    }

    public function getCurrentCountAttribute(): int
    {
        return $this->total_terisi;
    }

    public function getAvailableSlotsAttribute(): int
    {
        return $this->total_sisa;
    }

    public function getNameAttribute(): string
    {
        return $this->nama_area;
    }
}
