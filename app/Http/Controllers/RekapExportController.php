<?php

namespace App\Http\Controllers;

use App\Exports\RekapPenilaianExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class RekapExportController extends Controller
{
    public function excel(Request $request)
    {
        [$rows, $meta] = $this->getRows($request);
        $filename = "rekap-penilaian-{$meta['mulai']}-sd-{$meta['selesai']}.xlsx";
        return Excel::download(new RekapPenilaianExport($rows), $filename);
    }

    public function pdf(Request $request)
    {
        [$rows, $meta] = $this->getRows($request);

        $pdf = Pdf::loadView('exports.rekap-penilaian', [
            'rows' => $rows,
            'meta' => $meta,
        ])->setPaper('a4', 'portrait');

        $filename = "rekap-penilaian-{$meta['mulai']}-sd-{$meta['selesai']}.pdf";
        return $pdf->download($filename);
    }

    private function getRows(Request $request): array
    {
        $mulai = $request->date('mulai')?->toDateString() ?? now()->startOfMonth()->toDateString();
        $selesai = $request->date('selesai')?->toDateString() ?? now()->toDateString();

        // Data penilaian per karyawan ada di tabel penilaian_details (bukan ratings)
        $rows = DB::table('penilaian_details')
            ->join('penilaians', 'penilaians.id', '=', 'penilaian_details.penilaian_id')
            ->join('karyawans', 'karyawans.id', '=', 'penilaian_details.karyawan_id')
            ->whereBetween('penilaians.created_at', [$mulai . ' 00:00:00', $selesai . ' 23:59:59'])
            ->selectRaw("
                karyawans.nama as nama,
                karyawans.jabatan as jabatan,
                SUM(CASE WHEN penilaian_details.nilai='baik' THEN 1 ELSE 0 END) as baik,
                SUM(CASE WHEN penilaian_details.nilai='biasa' THEN 1 ELSE 0 END) as biasa,
                SUM(CASE WHEN penilaian_details.nilai='buruk' THEN 1 ELSE 0 END) as buruk,
                COUNT(*) as total
            ")
            ->groupBy('karyawans.nama', 'karyawans.jabatan')
            ->orderByDesc('total')
            ->get()
            ->map(fn($r) => [
                'nama' => $r->nama,
                'jabatan' => $r->jabatan,
                'baik' => (int) $r->baik,
                'biasa' => (int) $r->biasa,
                'buruk' => (int) $r->buruk,
                'total' => (int) $r->total,
            ]);

        return [$rows, ['mulai' => $mulai, 'selesai' => $selesai]];
    }
}
