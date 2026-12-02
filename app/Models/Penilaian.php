<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Penilaian extends Model
{
    protected $fillable = [
        'bidang_id',   // ini sebenarnya departemen_id (punyamu namanya bidang_id)
        'device_id',
        'ip_hash',
        'saran',
        'tanggal',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function details(): HasMany
    {
        return $this->hasMany(Rating::class, 'penilaian_id');
    }
}
