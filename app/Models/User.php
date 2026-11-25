<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'nim_nip',
        'nama_lengkap',
        'name',
        'email',
        'password',
        'role',
        'is_verified',
        'phone_number',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_verified' => 'boolean',
        ];
    }

    public function setNamaLengkapAttribute($value): void
    {
        $this->attributes['nama_lengkap'] = $value;
        if (empty($this->attributes['name'])) {
            $this->attributes['name'] = $value;
        }
    }

    public function getNameAttribute($value): string
    {
        return $value ?: ($this->attributes['nama_lengkap'] ?? '');
    }

    public function getNamaLengkapAttribute($value): string
    {
        return $value ?: ($this->attributes['name'] ?? '');
    }

    public function vehicles(): HasMany
    {
        return $this->hasMany(Vehicle::class, 'civitas_id');
    }

    public function primaryVehicle(): HasOne
    {
        return $this->hasOne(Vehicle::class, 'civitas_id')->where('is_primary', true);
    }

    public function parkingLogs(): HasMany
    {
        return $this->hasMany(ParkingLog::class, 'civitas_id');
    }

    public function activeParkingLog(): HasOne
    {
        return $this->hasOne(ParkingLog::class, 'civitas_id')->where('status', 'IN')->latest('waktu_masuk');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isSecurity(): bool
    {
        return $this->role === 'security';
    }

    public function isCivitas(): bool
    {
        return in_array($this->role, ['mahasiswa', 'dosen', 'staff', 'civitas']);
    }

    public function isMahasiswa(): bool
    {
        return $this->role === 'mahasiswa';
    }

    public function isDosen(): bool
    {
        return $this->role === 'dosen';
    }

    public function isStaff(): bool
    {
        return $this->role === 'staff';
    }
}
