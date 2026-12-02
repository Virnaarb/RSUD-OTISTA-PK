@php use Illuminate\Support\Facades\Storage; @endphp

@extends('penilaian.layout', ['title' => 'Penilaian - ' . $departemen->nama])

@section('content')
    <a href="{{ route('penilaian.index') }}" class="text-blue-700 font-medium">← Kembali</a>

    <div class="mt-3">
        <h2 class="text-3xl font-bold">Bidang: {{ $departemen->nama }}</h2>
        <p class="text-slate-600 mt-1">Pilih karyawan untuk dinilai</p>
    </div>

    <div class="mt-6 grid grid-cols-1 lg:grid-cols-2 gap-5">
        @forelse($karyawans as $k)
            <div class="rounded-2xl bg-white border border-slate-200 shadow-sm p-5">
                <div class="flex items-center gap-4">
                    <div class="w-20 h-20 rounded-full overflow-hidden bg-slate-100 flex items-center justify-center">
                        @if($k->foto)
                            <img src="{{ Storage::url($k->foto) }}" class="w-full h-full object-cover" alt="{{ $k->nama }}">
                        @else
                            <span class="text-slate-400 text-sm">No Photo</span>
                        @endif
                    </div>
                    <div>
                        <div class="text-xl font-bold">{{ $k->nama }}</div>
                        <div class="text-slate-600">{{ $k->jabatan }}</div>
                    </div>
                </div>

                <div class="mt-5 grid grid-cols-3 gap-3">
                    <form method="POST" action="{{ route('penilaian.vote') }}">
                        @csrf
                        <input type="hidden" name="karyawan_id" value="{{ $k->id }}">
                        <input type="hidden" name="nilai" value="baik">
                        <button class="w-full rounded-2xl border border-slate-200 hover:border-green-300 hover:bg-green-50 transition p-4">
                            <div class="text-5xl">😄</div>
                            <div class="mt-2 font-semibold">Baik</div>
                        </button>
                    </form>

                    <form method="POST" action="{{ route('penilaian.vote') }}">
                        @csrf
                        <input type="hidden" name="karyawan_id" value="{{ $k->id }}">
                        <input type="hidden" name="nilai" value="biasa">
                        <button class="w-full rounded-2xl border border-slate-200 hover:border-amber-300 hover:bg-amber-50 transition p-4">
                            <div class="text-5xl">🙂</div>
                            <div class="mt-2 font-semibold">Biasa</div>
                        </button>
                    </form>

                    <form method="POST" action="{{ route('penilaian.vote') }}">
                        @csrf
                        <input type="hidden" name="karyawan_id" value="{{ $k->id }}">
                        <input type="hidden" name="nilai" value="buruk">
                        <button class="w-full rounded-2xl border border-slate-200 hover:border-red-300 hover:bg-red-50 transition p-4">
                            <div class="text-5xl">😡</div>
                            <div class="mt-2 font-semibold">Buruk</div>
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="rounded-2xl bg-white border border-slate-200 p-6 text-slate-600">
                Belum ada karyawan aktif pada bidang ini.
            </div>
        @endforelse
    </div>
@endsection
