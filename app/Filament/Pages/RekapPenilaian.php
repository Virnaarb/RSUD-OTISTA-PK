<?php

namespace App\Filament\Pages;

use App\Exports\RekapPenilaianExport;
use App\Models\PenilaianDetail;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Filament\Pages\Page;
use Filament\Tables;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Filament\Tables\Concerns\InteractsWithTable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Maatwebsite\Excel\Facades\Excel;

class RekapPenilaian extends Page implements HasTable
{
    use InteractsWithTable;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-chart-bar';
    protected static ?string $navigationLabel = 'Rekap Penilaian';

    protected string $view = 'filament.pages.rekap-penilaian';

    public ?string $tanggal_mulai = null;
    public ?string $tanggal_selesai = null;

    public function mount(): void
    {
        $this->tanggal_mulai = now()->startOfMonth()->toDateString();
        $this->tanggal_selesai = now()->toDateString();
    }

    public function applyFilter(): void
    {
        $this->tanggal_mulai = Carbon::parse($this->tanggal_mulai)->toDateString();
        $this->tanggal_selesai = Carbon::parse($this->tanggal_selesai)->toDateString();

        $this->resetTable();
    }

    protected function rekapQuery(): Builder
    {
        $mulai = Carbon::parse($this->tanggal_mulai)->startOfDay();
        $selesai = Carbon::parse($this->tanggal_selesai)->endOfDay();

        return PenilaianDetail::query()
            ->join('karyawans', 'karyawans.id', '=', 'penilaian_details.karyawan_id')
            ->join('penilaians', 'penilaians.id', '=', 'penilaian_details.penilaian_id')
            ->whereBetween('penilaians.created_at', [$mulai, $selesai])
            ->selectRaw('
                CONCAT(karyawans.id, "-", karyawans.nama, "-", COALESCE(karyawans.jabatan, "")) as row_key,

                karyawans.nama as nama,
                karyawans.jabatan as jabatan,

                SUM(CASE WHEN penilaian_details.nilai = "baik" OR penilaian_details.nilai = 1 THEN 1 ELSE 0 END) as baik,
                SUM(CASE WHEN penilaian_details.nilai = "biasa" OR penilaian_details.nilai = 2 THEN 1 ELSE 0 END) as biasa,
                SUM(CASE WHEN penilaian_details.nilai = "buruk" OR penilaian_details.nilai = 3 THEN 1 ELSE 0 END) as buruk,

                COUNT(*) as total
            ')
            ->groupBy('karyawans.id', 'karyawans.nama', 'karyawans.jabatan')
            ->orderByDesc('total');
    }

    /**
     * ✅ FIX: Signature disesuaikan dengan kontrak Filament terbaru (Model|array)
     */
    public function getTableRecordKey(Model|array $record): string
    {
        if (is_array($record)) {
            return (string) ($record['row_key'] ?? '');
        }

        return (string) ($record->row_key ?? '');
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(fn () => $this->rekapQuery())
            ->searchable()
            ->columns([
                Tables\Columns\TextColumn::make('nama')
                    ->label('Nama')
                    ->searchable()
                    ->wrap(),

                Tables\Columns\TextColumn::make('jabatan')
                    ->label('Jabatan')
                    ->searchable()
                    ->wrap(),

                Tables\Columns\TextColumn::make('baik')
                    ->label('Ramah')
                    ->alignCenter()
                    ->sortable(),

                Tables\Columns\TextColumn::make('biasa')
                    ->label('Kurang Ramah')
                    ->alignCenter()
                    ->sortable(),

                Tables\Columns\TextColumn::make('buruk')
                    ->label('Tidak Ramah')
                    ->alignCenter()
                    ->sortable(),

                Tables\Columns\TextColumn::make('total')
                    ->label('Total')
                    ->alignCenter()
                    ->sortable()
                    ->weight('bold'),
            ])
            ->paginated([10, 25, 50])
            ->defaultPaginationPageOption(10)
            ->striped();
    }

    public function rows()
    {
        return $this->rekapQuery()->get();
    }

    public function exportExcel()
    {
        $rows = $this->rows();

        return Excel::download(
            new RekapPenilaianExport($rows),
            'rekap-penilaian-' . $this->tanggal_mulai . '-sd-' . $this->tanggal_selesai . '.xlsx'
        );
    }

    public function exportPdf()
    {
        $rows = $this->rows();

        $pdf = Pdf::loadView('exports.rekap-penilaian', [
            'rows' => $rows,
            'meta' => [
                'mulai' => $this->tanggal_mulai,
                'selesai' => $this->tanggal_selesai,
            ],
        ])->setPaper('a4', 'portrait');

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'rekap-penilaian-' . $this->tanggal_mulai . '-sd-' . $this->tanggal_selesai . '.pdf');
    }
}