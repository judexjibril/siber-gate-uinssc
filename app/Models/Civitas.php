<?php

namespace App\Models;

class Civitas extends User
{
    protected $table = 'users';

    protected static function booted()
    {
        static::addGlobalScope('civitas', function ($builder) {
            $builder->whereIn('role', ['mahasiswa', 'dosen', 'staff']);
        });
    }
}
