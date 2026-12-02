<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Departemen;
use App\Models\Karyawan;
use App\Models\Penilaian;
use App\Models\Rating;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        // ─── 1. DEPARTEMEN ────────────────────────────────────────────────
        $departemens = [
            // Pimpinan
            ['nama' => 'Direktur',          'slug' => 'direktur',          'icon' => '🏛️',  'tipe' => 'pimpinan',       'urutan' => 1,  'aktif' => true],
            // Klinik
            ['nama' => 'Klinik Anak',       'slug' => 'klinik-anak',       'icon' => '👶',  'tipe' => 'klinik',         'urutan' => 2,  'aktif' => true],
            ['nama' => 'Klinik Jantung',    'slug' => 'klinik-jantung',    'icon' => '❤️',  'tipe' => 'klinik',         'urutan' => 3,  'aktif' => true],
            ['nama' => 'Klinik Paru',       'slug' => 'klinik-paru',       'icon' => '🫁',  'tipe' => 'klinik',         'urutan' => 4,  'aktif' => true],
            ['nama' => 'Klinik Saraf',      'slug' => 'klinik-saraf',      'icon' => '🧠',  'tipe' => 'klinik',         'urutan' => 5,  'aktif' => true],
            ['nama' => 'Klinik Mata',       'slug' => 'klinik-mata',       'icon' => '👁️',  'tipe' => 'klinik',         'urutan' => 6,  'aktif' => true],
            ['nama' => 'Klinik THT',        'slug' => 'klinik-tht',        'icon' => '👂',  'tipe' => 'klinik',         'urutan' => 7,  'aktif' => true],
            ['nama' => 'Klinik Gigi',       'slug' => 'klinik-gigi',       'icon' => '🦷',  'tipe' => 'klinik',         'urutan' => 8,  'aktif' => true],
            ['nama' => 'Klinik Ortopedi',   'slug' => 'klinik-ortopedi',   'icon' => '🦴',  'tipe' => 'klinik',         'urutan' => 9,  'aktif' => true],
            ['nama' => 'Klinik Obgyn',      'slug' => 'klinik-obgyn',      'icon' => '🤰',  'tipe' => 'klinik',         'urutan' => 10, 'aktif' => true],
            // Unit Penunjang
            ['nama' => 'IGD',               'slug' => 'igd',               'icon' => '🚑',  'tipe' => 'unit_penunjang', 'urutan' => 11, 'aktif' => true],
            ['nama' => 'Farmasi',           'slug' => 'farmasi',           'icon' => '💊',  'tipe' => 'unit_penunjang', 'urutan' => 12, 'aktif' => true],
            ['nama' => 'Laboratorium',      'slug' => 'laboratorium',      'icon' => '🔬',  'tipe' => 'unit_penunjang', 'urutan' => 13, 'aktif' => true],
            ['nama' => 'Radiologi',         'slug' => 'radiologi',         'icon' => '🩻',  'tipe' => 'unit_penunjang', 'urutan' => 14, 'aktif' => true],
            // Administrasi
            ['nama' => 'Kasir',             'slug' => 'kasir',             'icon' => '💳',  'tipe' => 'administrasi',   'urutan' => 15, 'aktif' => true],
            ['nama' => 'Pendaftaran',       'slug' => 'pendaftaran',       'icon' => '📋',  'tipe' => 'administrasi',   'urutan' => 16, 'aktif' => true],
        ];

        foreach ($departemens as $d) {
            Departemen::firstOrCreate(['slug' => $d['slug']], $d);
        }

        // ─── 2. KARYAWAN ──────────────────────────────────────────────────
        $karyawanData = [
            // Direktur
            'direktur' => [
                ['nama' => 'dr. Hendra Kusuma',     'jabatan' => 'Direktur Utama',         'gelar' => 'M.Kes'],
                ['nama' => 'dr. Rina Andriani',     'jabatan' => 'Wakil Direktur Medis',   'gelar' => 'Sp.PD'],
                ['nama' => 'Drs. Budi Santoso',     'jabatan' => 'Wakil Direktur Umum',    'gelar' => 'M.M'],
            ],
            // Klinik Anak
            'klinik-anak' => [
                ['nama' => 'dr. Andi Saputra',      'jabatan' => 'Dokter Spesialis Anak',  'gelar' => 'Sp.A'],
                ['nama' => 'Siti Rahmawati',        'jabatan' => 'Perawat',                'gelar' => 'S.Kep'],
                ['nama' => 'Dewi Lestari',          'jabatan' => 'Bidan',                  'gelar' => 'Amd.Keb'],
                ['nama' => 'Rudi Hermawan',         'jabatan' => 'Perawat',                'gelar' => 'Amd.Kep'],
            ],
            // Klinik Jantung
            'klinik-jantung' => [
                ['nama' => 'dr. Fajar Nugroho',     'jabatan' => 'Dokter Spesialis Jantung','gelar' => 'Sp.JP'],
                ['nama' => 'Nita Sari',             'jabatan' => 'Perawat Kardiovaskular',  'gelar' => 'S.Kep'],
                ['nama' => 'Agus Prasetyo',         'jabatan' => 'Teknisi EKG',             'gelar' => 'Amd.TEM'],
            ],
            // Klinik Paru
            'klinik-paru' => [
                ['nama' => 'dr. Sri Wahyuni',       'jabatan' => 'Dokter Spesialis Paru',  'gelar' => 'Sp.P'],
                ['nama' => 'Bambang Sugiarto',      'jabatan' => 'Perawat',                'gelar' => 'Amd.Kep'],
                ['nama' => 'Lina Marlina',          'jabatan' => 'Fisioterapis',            'gelar' => 'S.Ft'],
            ],
            // Klinik Saraf
            'klinik-saraf' => [
                ['nama' => 'dr. Doni Ardiansyah',   'jabatan' => 'Dokter Spesialis Saraf', 'gelar' => 'Sp.S'],
                ['nama' => 'Yuni Astuti',           'jabatan' => 'Perawat',                'gelar' => 'S.Kep'],
            ],
            // Klinik Mata
            'klinik-mata' => [
                ['nama' => 'dr. Mega Pratiwi',      'jabatan' => 'Dokter Spesialis Mata',  'gelar' => 'Sp.M'],
                ['nama' => 'Rini Susanti',          'jabatan' => 'Perawat Mata',            'gelar' => 'Amd.Kep'],
                ['nama' => 'Hasan Basri',           'jabatan' => 'Optometris',              'gelar' => 'Amd.RO'],
            ],
            // Klinik THT
            'klinik-tht' => [
                ['nama' => 'dr. Wahyu Hidayat',     'jabatan' => 'Dokter Spesialis THT',   'gelar' => 'Sp.THT'],
                ['nama' => 'Erna Wulandari',        'jabatan' => 'Perawat',                'gelar' => 'Amd.Kep'],
            ],
            // Klinik Gigi
            'klinik-gigi' => [
                ['nama' => 'drg. Sari Indah',       'jabatan' => 'Dokter Gigi',             'gelar' => 'Sp.KG'],
                ['nama' => 'drg. Rizky Ramadhan',   'jabatan' => 'Dokter Gigi',             'gelar' => ''],
                ['nama' => 'Tuti Handayani',        'jabatan' => 'Perawat Gigi',            'gelar' => 'Amd.KG'],
            ],
            // Klinik Ortopedi
            'klinik-ortopedi' => [
                ['nama' => 'dr. Irfan Maulana',     'jabatan' => 'Dokter Spesialis Ortopedi','gelar' => 'Sp.OT'],
                ['nama' => 'Andi Wijaya',           'jabatan' => 'Perawat',                 'gelar' => 'S.Kep'],
                ['nama' => 'Desi Purnama',          'jabatan' => 'Fisioterapis',             'gelar' => 'S.Ft'],
            ],
            // Klinik Obgyn
            'klinik-obgyn' => [
                ['nama' => 'dr. Fitri Handayani',   'jabatan' => 'Dokter Spesialis Kandungan','gelar' => 'Sp.OG'],
                ['nama' => 'Mira Agustina',         'jabatan' => 'Bidan',                   'gelar' => 'S.Tr.Keb'],
                ['nama' => 'Suci Rahayu',           'jabatan' => 'Perawat',                 'gelar' => 'Amd.Kep'],
            ],
            // IGD
            'igd' => [
                ['nama' => 'dr. Bayu Setiawan',     'jabatan' => 'Dokter IGD',              'gelar' => ''],
                ['nama' => 'dr. Nurul Hidayah',     'jabatan' => 'Dokter IGD',              'gelar' => ''],
                ['nama' => 'Galih Permana',         'jabatan' => 'Perawat IGD',             'gelar' => 'Amd.Kep'],
                ['nama' => 'Putri Rahayu',          'jabatan' => 'Perawat IGD',             'gelar' => 'S.Kep'],
                ['nama' => 'Teguh Santoso',         'jabatan' => 'Petugas Ambulans',        'gelar' => ''],
            ],
            // Farmasi
            'farmasi' => [
                ['nama' => 'Apt. Diana Kusuma',     'jabatan' => 'Apoteker',                'gelar' => 'S.Farm'],
                ['nama' => 'Apt. Reza Pratama',     'jabatan' => 'Apoteker',                'gelar' => 'S.Farm'],
                ['nama' => 'Wulan Sari',            'jabatan' => 'Asisten Apoteker',        'gelar' => 'Amd.Farm'],
                ['nama' => 'Dedi Kurniawan',        'jabatan' => 'Asisten Apoteker',        'gelar' => 'Amd.Farm'],
            ],
            // Laboratorium
            'laboratorium' => [
                ['nama' => 'Hendra Wijaya',         'jabatan' => 'Analis Laboratorium',     'gelar' => 'S.Si'],
                ['nama' => 'Ika Setyawati',         'jabatan' => 'Analis Laboratorium',     'gelar' => 'Amd.AK'],
                ['nama' => 'Fauzi Rahman',          'jabatan' => 'Analis Laboratorium',     'gelar' => 'Amd.AK'],
            ],
            // Radiologi
            'radiologi' => [
                ['nama' => 'dr. Laras Puspita',     'jabatan' => 'Dokter Radiologi',        'gelar' => 'Sp.Rad'],
                ['nama' => 'Arif Budiman',          'jabatan' => 'Radiografer',             'gelar' => 'Amd.Rad'],
                ['nama' => 'Shinta Dewi',           'jabatan' => 'Radiografer',             'gelar' => 'Amd.Rad'],
            ],
            // Kasir
            'kasir' => [
                ['nama' => 'Novi Anggraini',        'jabatan' => 'Petugas Kasir',           'gelar' => 'S.Ak'],
                ['nama' => 'Yusuf Hakim',           'jabatan' => 'Petugas Kasir',           'gelar' => ''],
                ['nama' => 'Lia Amalia',            'jabatan' => 'Petugas Kasir',           'gelar' => ''],
            ],
            // Pendaftaran
            'pendaftaran' => [
                ['nama' => 'Anisa Fitria',          'jabatan' => 'Petugas Pendaftaran',     'gelar' => 'S.Kom'],
                ['nama' => 'Rendi Prayoga',         'jabatan' => 'Petugas Pendaftaran',     'gelar' => ''],
                ['nama' => 'Maya Sari',             'jabatan' => 'Petugas Pendaftaran',     'gelar' => ''],
                ['nama' => 'Bima Sakti',            'jabatan' => 'Admin Rekam Medis',       'gelar' => 'Amd.RMIK'],
            ],
        ];

        foreach ($karyawanData as $slug => $karyawans) {
            $dept = Departemen::where('slug', $slug)->first();
            if (!$dept) continue;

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
        }

        // ─── 3. PENILAIAN DUMMY ───────────────────────────────────────────
        $tanggals = [
            now()->subDays(6)->toDateString(),
            now()->subDays(5)->toDateString(),
            now()->subDays(4)->toDateString(),
            now()->subDays(3)->toDateString(),
            now()->subDays(2)->toDateString(),
            now()->subDays(1)->toDateString(),
            now()->toDateString(),
        ];

        $semuaDept = Departemen::with('karyawans')->get();

        foreach ($tanggals as $tgl) {
            // Buat 3-5 penilaian per hari dari departemen berbeda
            $deptSample = $semuaDept->random(min(5, $semuaDept->count()));

            foreach ($deptSample as $dept) {
                if ($dept->karyawans->isEmpty()) continue;

                // Simulasi beberapa penilai per departemen
                $jumlahPenilai = rand(3, 8);
                for ($i = 0; $i < $jumlahPenilai; $i++) {
                    $deviceId = (string) Str::uuid();

                    $penilaian = Penilaian::create([
                        'bidang_id' => $dept->id,
                        'device_id' => $deviceId,
                        'ip_hash'   => sha1('192.168.' . rand(1, 254) . '.' . rand(1, 254)),
                        'tanggal'   => $tgl,
                    ]);

                    // Rating untuk setiap karyawan di departemen tsb
                    foreach ($dept->karyawans as $karyawan) {
                        // Distribusi: 70% Ramah, 20% Kurang Ramah, 10% Tidak Ramah
                        $rand = rand(1, 10);
                        $nilai = match(true) {
                            $rand <= 7  => 1, // Ramah
                            $rand <= 9  => 2, // Kurang Ramah
                            default     => 3, // Tidak Ramah
                        };

                        Rating::create([
                            'penilaian_id' => $penilaian->id,
                            'karyawan_id'  => $karyawan->id,
                            'nilai'        => $nilai,
                        ]);
                    }
                }
            }
        }

        $this->command->info('✅ Data dummy berhasil dibuat!');
        $this->command->info('   - ' . Departemen::count() . ' departemen');
        $this->command->info('   - ' . Karyawan::count() . ' karyawan');
        $this->command->info('   - ' . Penilaian::count() . ' penilaian');
        $this->command->info('   - ' . Rating::count() . ' rating');
    }
}
