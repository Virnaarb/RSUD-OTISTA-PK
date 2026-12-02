<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Penilaian Pelayanan Karyawan' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50">
    <div class="bg-gradient-to-r from-blue-700 to-blue-900 text-white py-10">
        <div class="max-w-6xl mx-auto px-6">
            <h1 class="text-4xl md:text-5xl font-bold tracking-tight">
                Penilaian Pelayanan Karyawan
            </h1>
            <p class="opacity-90 mt-2">RSUD Otista</p>
        </div>
    </div>

    <main class="max-w-6xl mx-auto px-6 py-8">
        @if(session('warning'))
            <div class="mb-6 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-amber-900">
                {{ session('warning') }}
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
