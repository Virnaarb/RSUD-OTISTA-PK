<?php

namespace App\Filament\Widgets;

use App\Filament\Pages\RekapPenilaian;
use App\Models\PenilaianDetail;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Livewire\Attributes\Reactive;

/**
 * Kartu ringkasan di atas tabel Rekap Penilaian.
 * Hanya dipakai di halaman Rekap Penilaian (tidak muncul di Dasbor).
 */
class RekapPenilaianStats extends StatsOverviewWidget
{
    protected static bool $isDiscovered = false;

    protected ?string $pollingInterval = null;

    /**
     * Filter tabel dari halaman Rekap Penilaian (periode tanggal).
     */
    #[Reactive]
    public ?array $tableFilters = null;

    protected function getColumns(): int|array|null
    {
        return 4;
    }

    protected function getStats(): array
    {
        [$mulai, $selesai] = RekapPenilaian::periodeDariFilter($this->tableFilters);

        $query = PenilaianDetail::query()
            ->join('penilaians', 'penilaians.id', '=', 'penilaian_details.penilaian_id');

        $ringkasan = RekapPenilaian::terapkanPeriode($query, $mulai, $selesai)
            ->toBase()
            ->selectRaw("
                COUNT(*) as total,
                COUNT(DISTINCT penilaian_details.penilaian_id) as responden,
                COUNT(DISTINCT penilaian_details.karyawan_id) as karyawan,
                SUM(CASE WHEN penilaian_details.nilai = 'baik' THEN 1 ELSE 0 END) as baik,
                SUM(CASE WHEN penilaian_details.nilai = 'biasa' THEN 1 ELSE 0 END) as biasa,
                SUM(CASE WHEN penilaian_details.nilai = 'buruk' THEN 1 ELSE 0 END) as buruk
            ")
            ->first();

        $total = (int) ($ringkasan->total ?? 0);
        $angka = fn (int $nilai): string => number_format($nilai, 0, ',', '.');
        $persen = fn (int $nilai): string => $total > 0
            ? round(($nilai / $total) * 100).'% dari total penilaian'
            : 'Belum ada penilaian';

        return [
            Stat::make('Total Penilaian', $angka($total))
                ->description('Dari '.$angka((int) ($ringkasan->responden ?? 0)).' pengunjung untuk '.$angka((int) ($ringkasan->karyawan ?? 0)).' karyawan')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('primary'),

            Stat::make('Ramah', $angka((int) ($ringkasan->baik ?? 0)))
                ->description($persen((int) ($ringkasan->baik ?? 0)))
                ->descriptionIcon('heroicon-m-face-smile')
                ->color('success'),

            Stat::make('Kurang Ramah', $angka((int) ($ringkasan->biasa ?? 0)))
                ->description($persen((int) ($ringkasan->biasa ?? 0)))
                ->descriptionIcon('heroicon-m-minus-circle')
                ->color('warning'),

            Stat::make('Tidak Ramah', $angka((int) ($ringkasan->buruk ?? 0)))
                ->description($persen((int) ($ringkasan->buruk ?? 0)))
                ->descriptionIcon('heroicon-m-face-frown')
                ->color('danger'),
        ];
    }
}
