<?php

namespace App\Filament\Pages;

use App\Exports\RekapPenilaianExport;
use App\Filament\Widgets\RekapPenilaianStats;
use App\Models\PenilaianDetail;
use BackedEnum;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Pages\Page;
use Filament\Schemas\Components\EmbeddedTable;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;
use Filament\Tables;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\Indicator;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RekapPenilaian extends Page implements HasTable
{
    use InteractsWithTable;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-chart-bar';

    protected static ?string $navigationLabel = 'Rekap Penilaian';

    protected static ?string $title = 'Rekap Penilaian';

    /*
    |--------------------------------------------------------------------------
    | Layout halaman: kartu ringkasan (widget) + tabel rekap
    |--------------------------------------------------------------------------
    */

    public function getSubheading(): ?string
    {
        [$mulai, $selesai] = static::periodeDariFilter($this->tableFilters);

        return 'Hasil penilaian keramahan karyawan oleh pengunjung, '.static::labelPeriode($mulai, $selesai).'.';
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            EmbeddedTable::make(),
        ]);
    }

    protected function getHeaderWidgets(): array
    {
        return [
            RekapPenilaianStats::class,
        ];
    }

    public function getHeaderWidgetsColumns(): int|array
    {
        return 1;
    }

    /**
     * Kirim filter periode ke widget ringkasan supaya angkanya ikut berubah.
     */
    public function getWidgetData(): array
    {
        return [
            'tableFilters' => $this->tableFilters,
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('exportExcel')
                ->label('Export Excel')
                ->icon('heroicon-o-table-cells')
                ->color('success')
                ->action(fn (): BinaryFileResponse => $this->exportExcel()),

            Action::make('exportPdf')
                ->label('Export PDF')
                ->icon('heroicon-o-document-arrow-down')
                ->color('danger')
                ->action(fn (): StreamedResponse => $this->exportPdf()),
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Periode (dipakai tabel, widget, dan export)
    |--------------------------------------------------------------------------
    */

    /**
     * @return array{0: ?Carbon, 1: ?Carbon}
     */
    public static function periodeDariFilter(?array $filters): array
    {
        $data = $filters['periode'] ?? [];

        $mulai = filled($data['mulai'] ?? null) ? Carbon::parse($data['mulai'])->startOfDay() : null;
        $selesai = filled($data['selesai'] ?? null) ? Carbon::parse($data['selesai'])->endOfDay() : null;

        return [$mulai, $selesai];
    }

    public static function terapkanPeriode(Builder $query, ?Carbon $mulai, ?Carbon $selesai): Builder
    {
        return $query
            ->when($mulai, fn (Builder $q) => $q->where('penilaians.created_at', '>=', $mulai))
            ->when($selesai, fn (Builder $q) => $q->where('penilaians.created_at', '<=', $selesai));
    }

    public static function labelPeriode(?Carbon $mulai, ?Carbon $selesai): string
    {
        $format = fn (Carbon $tanggal): string => $tanggal->translatedFormat('j M Y');

        return match (true) {
            $mulai && $selesai => 'periode '.$format($mulai).' s/d '.$format($selesai),
            (bool) $mulai => 'sejak '.$format($mulai),
            (bool) $selesai => 'sampai '.$format($selesai),
            default => 'semua periode',
        };
    }

    /*
    |--------------------------------------------------------------------------
    | Query rekap: 1 baris per karyawan
    |--------------------------------------------------------------------------
    */

    protected function rekapQuery(): Builder
    {
        return PenilaianDetail::query()
            ->join('karyawans', 'karyawans.id', '=', 'penilaian_details.karyawan_id')
            ->join('penilaians', 'penilaians.id', '=', 'penilaian_details.penilaian_id')
            ->leftJoin('departemens', 'departemens.id', '=', 'karyawans.departemen_id')
            ->selectRaw("
                karyawans.id as row_key,
                karyawans.nama as nama,
                karyawans.jabatan as jabatan,
                departemens.nama as departemen,

                SUM(CASE WHEN penilaian_details.nilai = 'baik' THEN 1 ELSE 0 END) as baik,
                SUM(CASE WHEN penilaian_details.nilai = 'biasa' THEN 1 ELSE 0 END) as biasa,
                SUM(CASE WHEN penilaian_details.nilai = 'buruk' THEN 1 ELSE 0 END) as buruk,

                COUNT(*) as total
            ")
            ->groupBy('karyawans.id', 'karyawans.nama', 'karyawans.jabatan', 'departemens.nama');
    }

    /**
     * Signature disesuaikan dengan kontrak Filament terbaru (Model|array).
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
        $urutkan = fn (string $kolom) => fn (Builder $query, string $direction): Builder => $query->orderBy($kolom, $direction);

        return $table
            ->query(fn (): Builder => $this->rekapQuery())
            ->columns([
                Tables\Columns\TextColumn::make('no')
                    ->label('No')
                    ->rowIndex()
                    ->width('1%'),

                Tables\Columns\TextColumn::make('nama')
                    ->label('Karyawan')
                    ->description(fn ($record): ?string => $record->jabatan ?: null)
                    ->weight(FontWeight::Medium)
                    ->searchable(query: fn (Builder $query, string $search): Builder => $query->where(
                        fn (Builder $q) => $q
                            ->where('karyawans.nama', 'like', "%{$search}%")
                            ->orWhere('karyawans.jabatan', 'like', "%{$search}%")
                    ))
                    ->sortable(query: $urutkan('nama'))
                    ->wrap(),

                Tables\Columns\TextColumn::make('departemen')
                    ->label('Departemen')
                    ->placeholder('-')
                    ->searchable(query: fn (Builder $query, string $search): Builder => $query->where('departemens.nama', 'like', "%{$search}%"))
                    ->sortable(query: $urutkan('departemen'))
                    ->toggleable(),

                Tables\Columns\TextColumn::make('baik')
                    ->label('Ramah')
                    ->badge()
                    ->color('success')
                    ->alignCenter()
                    ->sortable(query: $urutkan('baik')),

                Tables\Columns\TextColumn::make('biasa')
                    ->label('Kurang Ramah')
                    ->badge()
                    ->color('warning')
                    ->alignCenter()
                    ->sortable(query: $urutkan('biasa')),

                Tables\Columns\TextColumn::make('buruk')
                    ->label('Tidak Ramah')
                    ->badge()
                    ->color('danger')
                    ->alignCenter()
                    ->sortable(query: $urutkan('buruk')),

                Tables\Columns\TextColumn::make('total')
                    ->label('Total')
                    ->alignCenter()
                    ->weight(FontWeight::Bold)
                    ->sortable(query: $urutkan('total')),

                Tables\Columns\TextColumn::make('persen_ramah')
                    ->label('% Ramah')
                    ->state(fn ($record): int => (int) $record->total > 0
                        ? (int) round(((int) $record->baik / (int) $record->total) * 100)
                        : 0)
                    ->formatStateUsing(fn (int $state): string => "{$state}%")
                    ->badge()
                    ->color(fn (int $state): string => match (true) {
                        $state >= 80 => 'success',
                        $state >= 60 => 'warning',
                        default => 'danger',
                    })
                    ->alignCenter()
                    ->sortable(query: fn (Builder $query, string $direction): Builder => $query->orderByRaw(
                        "SUM(CASE WHEN penilaian_details.nilai = 'baik' THEN 1 ELSE 0 END) / COUNT(*) {$direction}"
                    )),
            ])
            ->filters([
                Filter::make('periode')
                    ->schema([
                        DatePicker::make('mulai')
                            ->label('Dari tanggal')
                            ->default(now()->startOfMonth())
                            ->maxDate(now())
                            ->native(false)
                            ->displayFormat('d M Y')
                            ->closeOnDateSelection(),

                        DatePicker::make('selesai')
                            ->label('Sampai tanggal')
                            ->default(now())
                            ->maxDate(now())
                            ->native(false)
                            ->displayFormat('d M Y')
                            ->closeOnDateSelection(),
                    ])
                    ->columns(2)
                    ->columnSpanFull()
                    ->query(function (Builder $query, array $data): Builder {
                        [$mulai, $selesai] = static::periodeDariFilter(['periode' => $data]);

                        return static::terapkanPeriode($query, $mulai, $selesai);
                    })
                    ->indicateUsing(function (array $data): array {
                        [$mulai, $selesai] = static::periodeDariFilter(['periode' => $data]);

                        $indikator = [];

                        if ($mulai) {
                            $indikator[] = Indicator::make('Dari '.$mulai->translatedFormat('j M Y'))->removeField('mulai');
                        }

                        if ($selesai) {
                            $indikator[] = Indicator::make('Sampai '.$selesai->translatedFormat('j M Y'))->removeField('selesai');
                        }

                        return $indikator;
                    }),
            ])
            ->filtersLayout(FiltersLayout::AboveContent)
            ->filtersFormColumns(1)
            ->defaultSort('total', 'desc')
            ->searchPlaceholder('Cari karyawan / departemen')
            ->emptyStateIcon('heroicon-o-chart-bar')
            ->emptyStateHeading('Belum ada penilaian')
            ->emptyStateDescription('Tidak ada penilaian pada periode yang dipilih. Coba ubah rentang tanggal.')
            ->paginated([10, 25, 50])
            ->defaultPaginationPageOption(10)
            ->striped();
    }

    /*
    |--------------------------------------------------------------------------
    | Export (mengikuti filter periode & pencarian yang sedang aktif)
    |--------------------------------------------------------------------------
    */

    protected function rowsUntukExport(): Collection
    {
        return $this->getFilteredTableQuery()
            ->reorder()
            ->orderByDesc('total')
            ->get();
    }

    /**
     * @return array{mulai: string, selesai: string}
     */
    protected function metaExport(): array
    {
        [$mulai, $selesai] = static::periodeDariFilter($this->tableFilters);

        return [
            'mulai' => $mulai?->translatedFormat('j F Y') ?? '-',
            'selesai' => $selesai?->translatedFormat('j F Y') ?? '-',
        ];
    }

    protected function namaFileExport(string $ekstensi): string
    {
        [$mulai, $selesai] = static::periodeDariFilter($this->tableFilters);

        return 'rekap-penilaian-'
            .($mulai?->toDateString() ?? 'awal').'-sd-'
            .($selesai?->toDateString() ?? now()->toDateString())
            .'.'.$ekstensi;
    }

    public function exportExcel(): BinaryFileResponse
    {
        return Excel::download(
            new RekapPenilaianExport($this->rowsUntukExport()),
            $this->namaFileExport('xlsx'),
        );
    }

    public function exportPdf(): StreamedResponse
    {
        $pdf = Pdf::loadView('exports.rekap-penilaian', [
            'rows' => $this->rowsUntukExport(),
            'meta' => $this->metaExport(),
        ])->setPaper('a4', 'portrait');

        return response()->streamDownload(
            fn () => print ($pdf->output()),
            $this->namaFileExport('pdf'),
        );
    }
}
