<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Penilaian - {{ $bidang->nama }}</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50">
    <div class="max-w-6xl mx-auto p-4 md:p-8">
        <div class="flex items-center justify-between gap-4 mb-6">
            <div>
                <a href="{{ route('penilaian.index') }}" class="text-sm text-slate-600 hover:text-slate-900">← Kembali</a>
                <h1 class="text-2xl md:text-3xl font-bold text-slate-900 mt-1">Bidang: {{ $bidang->nama }}</h1>
                <p class="text-slate-600">Pilih karyawan untuk dinilai</p>
            </div>
        </div>

        <div class="rounded-2xl bg-white shadow-sm border border-slate-200 p-4 md:p-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @forelse($karyawans as $k)
                    <div class="rounded-2xl border border-slate-200 p-5">
                        <div class="flex items-center gap-4">
                            <div class="h-16 w-16 rounded-full overflow-hidden bg-slate-100 border border-slate-200 shrink-0">
                                @if($k->foto)
                                    <img src="{{ asset('storage/'.$k->foto) }}" class="h-full w-full object-cover" alt="Foto {{ $k->nama }}">
                                @else
                                    <div class="h-full w-full flex items-center justify-center text-slate-400 text-sm">No Photo</div>
                                @endif
                            </div>
                            <div>
                                <div class="font-semibold text-slate-900">{{ $k->nama }}</div>
                                <div class="text-sm text-slate-600">{{ $k->jabatan }}</div>
                            </div>
                        </div>

                        <div class="mt-5 grid grid-cols-3 gap-2">
                            <button class="rounded-xl px-3 py-2 border border-slate-200 hover:bg-slate-50 text-sm">Baik</button>
                            <button class="rounded-xl px-3 py-2 border border-slate-200 hover:bg-slate-50 text-sm">Biasa</button>
                            <button class="rounded-xl px-3 py-2 border border-slate-200 hover:bg-slate-50 text-sm">Buruk</button>
                        </div>
                    </div>
                @empty
                    <div class="text-slate-600">Tidak ada karyawan aktif di bidang ini.</div>
                @endforelse
            </div>
        </div>
    </div>
</body>
</html>
