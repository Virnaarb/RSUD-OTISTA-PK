<?php

namespace App\Filament\Resources\KaryawanResource\Pages;

use App\Filament\Resources\KaryawanResource;
use Filament\Resources\Pages\CreateRecord;

class CreateKaryawan extends CreateRecord
{
    protected static string $resource = KaryawanResource::class;

    /**
     * Field status sudah tidak ada di form, jadi karyawan baru otomatis Aktif.
     * Untuk menonaktifkan, pakai toggle di tabel daftar karyawan.
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['status'] = 'Aktif';

        return $data;
    }
}
