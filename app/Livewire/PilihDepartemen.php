<?php

namespace App\Livewire;

use App\Models\Departemen;
use Livewire\Component;

class PilihDepartemen extends Component
{
    /** Direktur (urutan = 1) */
    public array $direktur = [];

    /** Wakil Direktur (urutan 2–4) */
    public array $wakilDirektur = [];

    /** Bagian & Bidang (urutan >= 5) */
    public array $bagianBidang = [];

    public function mount(): void
    {
        $semua = Departemen::query()
            ->where('aktif', true)
            ->orderBy('urutan')
            ->get(['id', 'nama', 'slug', 'urutan', 'deskripsi'])
            ->toArray();

        foreach ($semua as $d) {
            $u = (int) $d['urutan'];
            if ($u === 1) {
                $this->direktur[] = $d;
            } elseif ($u >= 2 && $u <= 4) {
                $this->wakilDirektur[] = $d;
            } else {
                $this->bagianBidang[] = $d;
            }
        }
    }

    public function render()
    {
        return view('livewire.pilih-departemen');
    }
}