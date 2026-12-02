<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Departemen extends Model
{
    protected $fillable = [
        'nama',
        'slug',
        'kode',
        'deskripsi',
        'aktif',
        'urutan',
    ];

    protected $casts = [
        'aktif' => 'boolean',
        'urutan' => 'integer',
    ];

    protected static function booted(): void
    {
        static::saving(function (self $model) {
            // Auto-generate slug dari nama, selalu update kalau nama berubah
            // atau kalau slug kosong / berisi URL (rusak)
            $slugRusak = blank($model->slug)
                || str_starts_with($model->slug, 'http')
                || str_contains($model->slug, '/')
                || str_contains($model->slug, '.');

            if ($slugRusak || $model->isDirty('nama')) {
                $base = Str::slug($model->nama);
                // Pastikan unik (kecuali record ini sendiri)
                $slug = $base;
                $i = 1;
                while (
                    static::where('slug', $slug)
                        ->when($model->exists, fn($q) => $q->where('id', '!=', $model->id))
                        ->exists()
                ) {
                    $slug = $base . '-' . $i++;
                }
                $model->slug = $slug;
            }
        });
    }

    public function karyawans(): HasMany
    {
        return $this->hasMany(Karyawan::class);
    }
}
