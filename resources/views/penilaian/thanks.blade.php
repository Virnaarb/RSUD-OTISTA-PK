@extends('penilaian.layout', ['title' => 'Terima kasih'])

@section('content')
    <div class="rounded-2xl bg-white border border-slate-200 shadow-sm p-10 text-center">
        <div class="text-6xl">🙏</div>
        <h2 class="text-3xl font-bold mt-3">Terima Kasih Atas Penilaian Anda!</h2>
        <p class="text-slate-600 mt-2">Penilaian Anda membantu peningkatan pelayanan.</p>

        <a href="{{ route('penilaian.index') }}"
           class="inline-flex mt-6 items-center justify-center rounded-xl bg-blue-700 text-white px-6 py-3 font-semibold hover:bg-blue-800">
            Nilai lagi
        </a>
    </div>
@endsection
