<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'civitas_id',
        'plat_nomor',
        'jenis_kendaraan',
        'brand_model',
        'color',
        'is_primary',
        'verification_status',
    ];

    protected $casts = [
        'is_primary' => 'boolean',
    ];

    public function setPlatNomorAttribute($value): void
    {
        $this->attributes['plat_nomor'] = strtoupper(trim($value));
    }

    public function getPlateNumberAttribute(): string
    {
        return $this->attributes['plat_nomor'] ?? '';
    }

    public function getVehicleTypeAttribute(): string
    {
        return $this->attributes['jenis_kendaraan'] ?? 'motor';
    }

    public function civitas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'civitas_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'civitas_id');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(ParkingLog::class, 'vehicle_id');
    }
}
