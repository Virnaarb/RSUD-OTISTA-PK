<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #111827; }
        .title { font-size: 18px; font-weight: 700; margin-bottom: 4px; }
        .subtitle { font-size: 12px; color: #374151; margin-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #e5e7eb; padding: 8px; vertical-align: top; }
        th { background: #f3f4f6; text-align: left; }
        .num { text-align: center; }
        .nowrap { white-space: nowrap; }
        .summary { margin: 10px 0 14px; }
        .summary span { display: inline-block; margin-right: 14px; }
    </style>
</head>
<body>
    <div class="title">Rekap Penilaian</div>

    @php
        $mulai = data_get($meta ?? null, 'mulai') ?? ($tanggal_mulai ?? '-');
        $selesai = data_get($meta ?? null, 'selesai') ?? ($tanggal_selesai ?? '-');
        $rows = $rows ?? collect();

        $total = (int) ($rows->sum('total') ?? 0);
        // Label disamakan dengan pilihan di halaman penilaian:
        // baik = Ramah, biasa = Kurang Ramah, buruk = Tidak Ramah
        $ramah = (int) ($rows->sum('baik') ?? 0);
        $kurangRamah = (int) ($rows->sum('biasa') ?? 0);
        $tidakRamah = (int) ($rows->sum('buruk') ?? 0);
    @endphp

    <div class="subtitle">Periode: <span class="nowrap">{{ $mulai }}</span> s/d <span class="nowrap">{{ $selesai }}</span></div>

    <div class="summary">
        <span><strong>Total:</strong> {{ $total }}</span>
        <span><strong>Ramah:</strong> {{ $ramah }}</span>
        <span><strong>Kurang Ramah:</strong> {{ $kurangRamah }}</span>
        <span><strong>Tidak Ramah:</strong> {{ $tidakRamah }}</span>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 38%;">Nama</th>
                <th style="width: 22%;">Jabatan</th>
                <th class="num" style="width: 10%;">Ramah</th>
                <th class="num nowrap" style="width: 10%;">Kurang Ramah</th>
                <th class="num nowrap" style="width: 10%;">Tidak Ramah</th>
                <th class="num" style="width: 10%;">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rows as $r)
                <tr>
                    <td>{{ data_get($r, 'nama') }}</td>
                    <td>{{ data_get($r, 'jabatan') }}</td>
                    <td class="num">{{ (int) data_get($r, 'baik') }}</td>
                    <td class="num">{{ (int) data_get($r, 'biasa') }}</td>
                    <td class="num">{{ (int) data_get($r, 'buruk') }}</td>
                    <td class="num"><strong>{{ (int) data_get($r, 'total') }}</strong></td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="num">Belum ada data.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>