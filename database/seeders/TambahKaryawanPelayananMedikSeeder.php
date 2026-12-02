<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Departemen;
use App\Models\Karyawan;

class TambahKaryawanPelayananMedikSeeder extends Seeder
{
    public function run(): void
    {
        $dept = Departemen::find(13); // Bagian Pelayanan Medik
        
        if (!$dept) {
            $this->command->error('❌ Departemen ID 13 tidak ditemukan!');
            return;
        }

        $karyawans = [
            ['nama' => 'dr. Retno Wulandari',   'jabatan' => 'Kepala Bagian Pelayanan Medik', 'gelar' => 'M.Kes'],
            ['nama' => 'dr. Arif Setiawan',     'jabatan' => 'Koordinator Pelayanan Rawat Inap', 'gelar' => 'Sp.PD'],
            ['nama' => 'dr. Lina Kusuma',       'jabatan' => 'Koordinator Pelayanan Rawat Jalan', 'gelar' => ''],
            ['nama' => 'Ns. Siti Nurhaliza',    'jabatan' => 'Kepala Ruang Perawatan', 'gelar' => 'S.Kep'],
            ['nama' => 'Budi Prasetyo',         'jabatan' => 'Administrasi Pelayanan', 'gelar' => 'S.Sos'],
            ['nama' => 'Rina Marlina',          'jabatan' => 'Perawat Pelayanan', 'gelar' => 'Amd.Kep'],
            ['nama' => 'Agus Salim',            'jabatan' => 'Perawat Pelayanan', 'gelar' => 'Amd.Kep'],
            ['nama' => 'Dewi Anggraini',        'jabatan' => 'Petugas Administrasi Medis', 'gelar' => 'Amd.RMIK'],
            ['nama' => 'Hendra Gunawan',        'jabatan' => 'Koordinator Mutu Pelayanan', 'gelar' => 'S.K.M'],
            ['nama' => 'Yanti Susilowati',      'jabatan' => 'Petugas Rekam Medis', 'gelar' => 'Amd.RMIK'],
        ];

        foreach ($karyawans as $k) {
            Karyawan::firstOrCreate(
                ['nama' => $k['nama'], 'departemen_id' => $dept->id],
                [
                    'jabatan'       => $k['jabatan'],
                    'gelar'         => $k['gelar'],
                    'departemen_id' => $dept->id,
                    'status'        => 'Aktif',
                    'foto'          => null,
                ]
            );
        }

        $this->command->info('✅ Berhasil menambahkan ' . count($karyawans) . " karyawan ke {$dept->nama}");
    }
}
