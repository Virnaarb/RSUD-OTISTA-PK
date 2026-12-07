<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Karyawan extends Model
{
    protected $fillable = [
        'nama',
        'departemen_id',
        'status',
        'foto',
    ];

    // Penting: biar foto_url ikut kebawa saat ->toArray() / JSON
    protected $appends = [
        'foto_url',
    ];

    public function departemen(): BelongsTo
    {
        return $this->belongsTo(Departemen::class);
    }

    /**
     * Status tersimpan sebagai teks ("Aktif"/"aktif"/"Nonaktif"),
     * jadi dicek tanpa membedakan huruf besar/kecil.
     */
    public function isAktif(): bool
    {
        return strcasecmp((string) $this->status, 'Aktif') === 0;
    }

    /**
     * URL foto untuk ditampilkan.
     * - Jika ada foto: URL dari storage disk "public"
     * - Jika kosong: fallback SVG avatar (data URI)
     */
    public function getFotoUrlAttribute(): string
    {
        if (!empty($this->foto)) {
            return Storage::disk('public')->url($this->foto);
        }

        return 'data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 24 24%22 fill=%22%23cbd5e0%22%3E%3Cpath d=%22M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z%22/%3E%3C/svg%3E';
    }
}
