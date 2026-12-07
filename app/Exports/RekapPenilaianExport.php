<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

// WithStrictNullComparison: supaya angka 0 tetap tertulis "0", bukan sel kosong
class RekapPenilaianExport implements FromCollection, WithHeadings, WithMapping, WithStrictNullComparison, WithStyles
{
    public function __construct(private Collection $rows) {}

    public function collection(): Collection
    {
        return $this->rows;
    }

    public function headings(): array
    {
        return ['No', 'Nama', 'Jabatan', 'Ramah', 'Kurang Ramah', 'Tidak Ramah', 'Total'];
    }

    private int $rowNumber = 0;

    public function map($row): array
    {
        $this->rowNumber++;

        // Support both object (stdClass/Model) and array
        $get = fn($key) => is_array($row) ? ($row[$key] ?? '') : ($row->$key ?? '');

        return [
            $this->rowNumber,
            $get('nama'),
            $get('jabatan'),
            (int) $get('baik'),
            (int) $get('biasa'),
            (int) $get('buruk'),
            (int) $get('total'),
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            // Header row bold + background
            1 => [
                'font'    => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                'fill'    => ['fillType' => 'solid', 'startColor' => ['argb' => 'FF1E40AF']],
                'alignment' => ['horizontal' => 'center'],
            ],
        ];
    }
}
