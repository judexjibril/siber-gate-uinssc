<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CounterCalibration extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'jenis_kendaraan',
        'old_count',
        'new_count',
        'reason',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'old_count'  => 'integer',
        'new_count'  => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
