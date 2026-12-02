@extends('penilaian.layout', ['title' => 'Pilih Bidang'])

@section('content')
    <h2 class="text-2xl font-bold mb-2">Silakan Pilih Departemen</h2>
    <p class="text-slate-600 mb-6">Pilih departemen yang akan dinilai.</p>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($departemens as $d)
            <a href="{{ route('penilaian.show', $d->slug) }}"
               class="group rounded-2xl bg-white border border-slate-200 shadow-sm hover:shadow-md transition p-5">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-xl bg-slate-100 flex items-center justify-center text-2xl">
                        {{ $d->icon ?? '🏥' }}
                    </div>
                    <div>
                        <div class="font-semibold text-lg group-hover:text-blue-700">
                            {{ $d->nama }}
                        </div>
                        <div class="text-sm text-slate-500">
                            Tap untuk memilih
                        </div>
                    </div>
                </div>
            </a>
        @endforeach
    </div>
@endsection
