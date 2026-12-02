<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Terima Kasih - RSUD Otista Bandung</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&display=swap" rel="stylesheet"/>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>body { font-family: 'Nunito', sans-serif; }</style>
</head>
<body class="min-h-screen bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 flex flex-col">

    {{-- Header --}}
    <div class="bg-white shadow-sm">
        <div class="max-w-4xl mx-auto px-4 py-3 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="w-9 h-9 bg-blue-600 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                              d="M12 4v4m0 0v4m0-4h4m-4 0H8M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div class="leading-tight">
                    <div class="text-sm font-extrabold text-gray-800">RSUD Otista</div>
                    <div class="text-xs text-gray-400">Bandung</div>
                </div>
            </div>
            <div class="flex items-center gap-1.5 bg-blue-50 border border-blue-200 rounded-full px-3 py-1.5">
                <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span class="text-xs font-bold text-blue-600">Periode Penilaian {{ date('Y') }}</span>
            </div>
        </div>
    </div>

    {{-- Konten utama --}}
    <div class="flex-1 flex items-center justify-center px-4 py-12">
        <div class="bg-white rounded-3xl shadow-xl p-10 max-w-md w-full text-center">

            {{-- Ikon sukses dengan bintang --}}
            <div class="relative inline-block mb-6">
                {{-- Bintang kiri atas --}}
                <div class="absolute -top-3 -left-3 text-2xl animate-bounce" style="animation-delay: 0.1s">⭐</div>
                {{-- Bintang kanan atas --}}
                <div class="absolute -top-3 -right-3 text-2xl animate-bounce" style="animation-delay: 0.3s">⭐</div>
                {{-- Lingkaran centang --}}
                <div class="w-24 h-24 bg-teal-100 rounded-full flex items-center justify-center mx-auto">
                    <div class="w-16 h-16 bg-teal-500 rounded-full flex items-center justify-center shadow-lg">
                        <svg class="w-9 h-9 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                </div>
                {{-- Bintang bawah --}}
                <div class="absolute -bottom-2 left-1/2 -translate-x-1/2 text-2xl animate-bounce" style="animation-delay: 0.2s">⭐</div>
            </div>

            <h1 class="text-3xl font-black text-gray-800 mb-2 mt-4">Terima Kasih!</h1>
            <p class="text-gray-500 text-sm mb-8">Penilaian Anda telah berhasil dikirim</p>

            {{-- Dekorasi hati --}}
            <div class="flex justify-center gap-2 mb-8">
                <span class="text-pink-400">♥</span>
                <span class="text-pink-300 text-sm">♥</span>
                <span class="text-pink-400">♥</span>
            </div>

            {{-- Tombol kembali --}}
            <a href="{{ route('pilih-departemen') }}"
               class="inline-flex items-center justify-center gap-2 w-full bg-teal-500 hover:bg-teal-600
                      text-white font-extrabold py-4 rounded-2xl shadow-md hover:shadow-lg
                      transition-all duration-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                          d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                Kembali ke Menu Utama
            </a>

            {{-- Ilustrasi RS kecil --}}
            <div class="mt-6 flex justify-center gap-2 text-2xl opacity-30 select-none">
                🌳🏥🌳
            </div>
        </div>
    </div>

    {{-- Footer --}}
    <div class="text-center py-4 text-xs text-gray-300">
        © {{ date('Y') }} RSUD Otista Bandung - Sistem Penilaian Karyawan
    </div>
</body>
</html>
