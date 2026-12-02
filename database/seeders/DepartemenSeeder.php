<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Departemen;

class DepartemenSeeder extends Seeder
{
    public function run()
    {
        $departemens = [
            ['nama' => 'Klinik Anak', 'slug' => 'klinik-anak', 'icon' => '👶', 'tipe' => 'klinik', 'urutan' => 1],
            ['nama' => 'Klinik Bedah', 'slug' => 'klinik-bedah', 'icon' => '🔪', 'tipe' => 'klinik', 'urutan' => 2],
            ['nama' => 'Klinik Bedah Anak', 'slug' => 'klinik-bedah-anak', 'icon' => '👶', 'tipe' => 'klinik', 'urutan' => 3],
            ['nama' => 'Klinik Jantung', 'slug' => 'klinik-jantung', 'icon' => '❤️', 'tipe' => 'klinik', 'urutan' => 4],
            ['nama' => 'Klinik Kulit & Kelamin', 'slug' => 'klinik-kulit-kelamin', 'icon' => '🧴', 'tipe' => 'klinik', 'urutan' => 5],
            ['nama' => 'Klinik Gigi Endodonsi', 'slug' => 'klinik-gigi-endodonsi', 'icon' => '🦷', 'tipe' => 'klinik', 'urutan' => 6],
            ['nama' => 'Klinik Gigi Prostodonsia', 'slug' => 'klinik-gigi-prostodonsia', 'icon' => '🦷', 'tipe' => 'klinik', 'urutan' => 7],
            ['nama' => 'Klinik Bedah Saraf', 'slug' => 'klinik-bedah-saraf', 'icon' => '🧠', 'tipe' => 'klinik', 'urutan' => 8],
            ['nama' => 'Klinik Saraf', 'slug' => 'klinik-saraf', 'icon' => '🧠', 'tipe' => 'klinik', 'urutan' => 9],
            ['nama' => 'Klinik Mata', 'slug' => 'klinik-mata', 'icon' => '👁️', 'tipe' => 'klinik', 'urutan' => 10],
            ['nama' => 'Klinik Obgyn', 'slug' => 'klinik-obgyn', 'icon' => '🤰', 'tipe' => 'klinik', 'urutan' => 11],
            ['nama' => 'Klinik Ortopedi', 'slug' => 'klinik-ortopedi', 'icon' => '🦴', 'tipe' => 'klinik', 'urutan' => 12],
            ['nama' => 'Klinik Paru', 'slug' => 'klinik-paru', 'icon' => '🫁', 'tipe' => 'klinik', 'urutan' => 13],
            ['nama' => 'Klinik Psikiatri', 'slug' => 'klinik-psikiatri', 'icon' => '🧠', 'tipe' => 'klinik', 'urutan' => 14],
            ['nama' => 'Klinik Rehabilitasi Medik', 'slug' => 'klinik-rehab-medik', 'icon' => '🏥', 'tipe' => 'klinik', 'urutan' => 15],
            ['nama' => 'Klinik THT', 'slug' => 'klinik-tht', 'icon' => '👂', 'tipe' => 'klinik', 'urutan' => 16],
            ['nama' => 'Klinik Urologi', 'slug' => 'klinik-urologi', 'icon' => '🩺', 'tipe' => 'klinik', 'urutan' => 17],
            ['nama' => 'Klinik Gizi', 'slug' => 'klinik-gizi', 'icon' => '🥗', 'tipe' => 'klinik', 'urutan' => 18],
            ['nama' => 'Klinik Penyakit Dalam', 'slug' => 'klinik-penyakit-dalam', 'icon' => '🩺', 'tipe' => 'klinik', 'urutan' => 19],
            ['nama' => 'IGD', 'slug' => 'igd', 'icon' => '🚑', 'tipe' => 'unit_penunjang', 'urutan' => 20],
            ['nama' => 'Farmasi', 'slug' => 'farmasi', 'icon' => '💊', 'tipe' => 'unit_penunjang', 'urutan' => 21],
            ['nama' => 'Kasir', 'slug' => 'kasir', 'icon' => '💳', 'tipe' => 'administrasi', 'urutan' => 22],
        ];

        foreach ($departemens as $dept) {
            Departemen::create($dept);
        }
    }
}