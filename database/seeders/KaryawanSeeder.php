<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Karyawan;
use App\Models\Departemen;

class KaryawanSeeder extends Seeder
{
    public function run(): void
    {
        $bidang = Departemen::first();

        if (!$bidang) {
            return;
        }

        Karyawan::create([
            'nama' => 'Dr. Andi Saputra',
            'jabatan' => 'Dokter Anak',
            'gelar' => 'Sp.A',
            'departemen_id' => $bidang->id,
            'status' => 'aktif',
        ]);

        Karyawan::create([
            'nama' => 'Siti Rahmawati',
            'jabatan' => 'Perawat',
            'gelar' => 'S.Kep',
            'departemen_id' => $bidang->id,
            'status' => 'aktif',
        ]);
    }
}
