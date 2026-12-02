<?php

namespace App\Livewire;

use App\Models\Departemen;
use App\Models\Karyawan;
use App\Models\Penilaian;
use App\Models\Rating;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Livewire\Component;

class PenilaianKaryawan extends Component
{
    public int $departemenId;

    public ?Departemen $departemen = null;

    /** @var array<int,array{id:int,nama:string,foto_url:string,foto_path:?string}> */
    public array $karyawans = [];

    /**
     * ratings[karyawan_id] = 1|2|3
     * 1 = Ramah, 2 = Kurang Ramah, 3 = Tidak Ramah
     * @var array<int,int>
     */
    public array $ratings = [];

    /** ID karyawan yang sedang dipilih untuk dinilai */
    public ?int $selectedKaryawanId = null;

    public function mount(int $departemenId): void
    {
        $this->departemenId = $departemenId;

        $this->departemen = Departemen::query()
            ->whereKey($departemenId)
            ->where('aktif', true)
            ->firstOrFail();

        $this->karyawans = Karyawan::query()
            ->where('departemen_id', $this->departemen->id)
            ->where('status', 'Aktif')
            ->orderBy('nama')
            ->get(['id', 'nama', 'jabatan', 'foto'])
            ->map(fn (Karyawan $k) => [
                'id'        => $k->id,
                'nama'      => $k->nama,
                'jabatan'   => $k->jabatan ?? '',
                'foto_url'  => $k->foto_url,
                'foto_path' => $k->foto,
            ])
            ->toArray();
    }

    public function pilihRating(int $id, string $value): void
    {
        $map = [
            'Ramah'        => 1,  // ✅ Ramah = 1
            'Kurang Ramah' => 2,  // ✅ Kurang Ramah = 2
            'Tidak Ramah'  => 3,  // ✅ Tidak Ramah = 3
        ];

        if (!isset($map[$value])) {
            return;
        }

        $this->ratings[$id] = $map[$value];
    }

    public function submit(Request $request): mixed
    {
        if (empty($this->ratings)) {
            session()->flash('ok', 'Pilih minimal 1 penilaian dulu ya 🙂');
            return null;
        }

        $deviceId = $request->cookie('device_id');
        if (!$deviceId) {
            $deviceId = (string) Str::uuid();
            cookie()->queue(cookie('device_id', $deviceId, 60 * 24 * 365));
        }

        $tanggal = now()->toDateString();

        $penilaian = Penilaian::firstOrCreate(
            [
                'bidang_id' => $this->departemen->id,
                'device_id' => $deviceId,
                'tanggal'   => $tanggal,
            ],
            [
                'ip_hash' => sha1($request->ip() ?? ''),
            ]
        );

        foreach ($this->ratings as $karyawanId => $nilaiKode) {
            $exists = Rating::query()
                ->where('penilaian_id', $penilaian->id)
                ->where('karyawan_id', $karyawanId)
                ->exists();

            if ($exists) {
                continue;
            }

            Rating::create([
                'penilaian_id' => $penilaian->id,
                'karyawan_id'  => $karyawanId,
                'nilai'        => $nilaiKode,
            ]);
        }

        session()->flash('ok', 'Terima kasih! Penilaian berhasil dikirim ✅');
        $this->ratings = [];
        $this->selectedKaryawanId = null;
        return redirect()->to('/terima-kasih');
    }

    public function render()
    {
        return view('livewire.penilaian-karyawan', [
            'departemenId' => $this->departemenId,
        ]);
    }
}