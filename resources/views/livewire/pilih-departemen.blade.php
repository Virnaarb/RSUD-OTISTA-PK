<div class="min-h-screen bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 pb-12">

    {{-- ===== HEADER ===== --}}
    <div class="bg-white shadow-sm sticky top-0 z-10">
        <div class="max-w-4xl mx-auto px-4 py-3 flex items-center justify-between">
            {{-- Logo kiri --}}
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
            {{-- Badge periode --}}
            <div class="flex items-center gap-1.5 bg-blue-50 border border-blue-200 rounded-full px-3 py-1.5">
                <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span class="text-xs font-bold text-blue-600">Periode Penilaian {{ date('Y') }}</span>
            </div>
        </div>
    </div>

    <div class="max-w-4xl mx-auto px-4 pt-8">

        {{-- ===== HERO GREETING ===== --}}
        <div class="text-center mb-8">
            <div class="text-4xl mb-2">👋</div>
            <h1 class="text-3xl font-black text-gray-800 mb-1">Halo, Sahabat RS!</h1>
            <p class="text-gray-500 text-sm">Mari berikan penilaian untuk rekan kerja kita 😊</p>
        </div>

        {{-- ===== PANEL PILIH DEPARTEMEN ===== --}}
        <div class="bg-white rounded-3xl shadow-lg p-6 mb-6">
            <div class="flex items-center gap-2 mb-5">
                <div class="w-7 h-7 bg-blue-100 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                              d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <h2 class="text-base font-extrabold text-gray-700">Pilih Departemen</h2>
            </div>

            @php
            $tipeGroups = [
                'Direktur'        => collect($direktur)->merge(collect($wakilDirektur)),
                'Klinik'          => collect($bagianBidang)->filter(fn($d) => str_contains(strtolower($d['nama']), 'klinik')),
                'Bagian & Bidang' => collect($bagianBidang)->filter(fn($d) =>
                    !str_contains(strtolower($d['nama']), 'klinik') &&
                    !str_contains(strtolower($d['nama']), 'farmasi') &&
                    !str_contains(strtolower($d['nama']), 'kasir') &&
                    !str_contains(strtolower($d['nama']), 'laboratorium') &&
                    !str_contains(strtolower($d['nama']), 'radiologi') &&
                    !str_contains(strtolower($d['nama']), 'igd') &&
                    !str_contains(strtolower($d['nama']), 'pendaftaran')
                ),
                'Administrasi'  => collect($bagianBidang)->filter(fn($d) =>
                    str_contains(strtolower($d['nama']), 'kasir') ||
                    str_contains(strtolower($d['nama']), 'pendaftaran')
                ),
                'Penunjang'     => collect($bagianBidang)->filter(fn($d) =>
                    str_contains(strtolower($d['nama']), 'farmasi') ||
                    str_contains(strtolower($d['nama']), 'laboratorium') ||
                    str_contains(strtolower($d['nama']), 'radiologi') ||
                    str_contains(strtolower($d['nama']), 'igd')
                ),
            ];

            $tipeCards = [
                ['label' => 'Pimpinan',       'anchor' => 'pimpinan',       'count' => $tipeGroups['Direktur']->count(),       'icon' => '🏛️', 'bg' => 'bg-teal-400',   'text' => 'text-white'],
                ['label' => 'Klinik',         'anchor' => 'klinik',         'count' => $tipeGroups['Klinik']->count(),         'icon' => '🩺', 'bg' => 'bg-pink-400',   'text' => 'text-white'],
                ['label' => 'Bagian & Bidang','anchor' => 'bagian',         'count' => $tipeGroups['Bagian & Bidang']->count(),'icon' => '🏢', 'bg' => 'bg-violet-400', 'text' => 'text-white'],
                ['label' => 'Administrasi',   'anchor' => 'administrasi',   'count' => $tipeGroups['Administrasi']->count(),   'icon' => '📋', 'bg' => 'bg-green-400',  'text' => 'text-white'],
                ['label' => 'Unit Penunjang', 'anchor' => 'unit-penunjang', 'count' => $tipeGroups['Penunjang']->count(),      'icon' => '🔬', 'bg' => 'bg-orange-400', 'text' => 'text-white'],
            ];

            // Hanya tampilkan kartu yang punya isi
            $tipeCards = array_filter($tipeCards, fn($tc) => $tc['count'] > 0);
            @endphp

            {{-- Kartu ringkasan per tipe — klik untuk scroll ke seksinya --}}
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 mb-2">
                @foreach($tipeCards as $tc)
                <button type="button"
                   onclick="document.getElementById('seksi-{{ $tc['anchor'] }}').scrollIntoView({behavior:'smooth', block:'start'})"
                   class="{{ $tc['bg'] }} {{ $tc['text'] }} rounded-2xl px-4 py-3 flex items-center justify-between shadow-sm
                          hover:opacity-90 hover:shadow-md active:scale-95 transition-all duration-150 cursor-pointer w-full text-left">
                    <div>
                        <div class="text-xs font-semibold opacity-80">{{ $tc['label'] }}</div>
                        <div class="text-lg font-black">{{ $tc['count'] }} <span class="text-xs font-semibold opacity-80">Dept</span></div>
                    </div>
                    <div class="text-2xl opacity-90">{{ $tc['icon'] }}</div>
                </button>
                @endforeach
            </div>
        </div>

        {{-- ===== DAFTAR DEPARTEMEN LENGKAP ===== --}}
        <div class="bg-white rounded-3xl shadow-lg p-6">
            <h3 class="text-sm font-extrabold text-gray-500 uppercase tracking-widest mb-5">Semua Departemen</h3>

            @php
            $grupKartu = [];
            foreach (collect($direktur)->merge(collect($wakilDirektur)) as $d) {
                $grupKartu['pimpinan'][] = $d;
            }
            foreach ($bagianBidang as $d) {
                if (str_contains(strtolower($d['nama']), 'klinik')) {
                    $grupKartu['klinik'][] = $d;
                } elseif (
                    str_contains(strtolower($d['nama']), 'igd') ||
                    str_contains(strtolower($d['nama']), 'farmasi') ||
                    str_contains(strtolower($d['nama']), 'laboratorium') ||
                    str_contains(strtolower($d['nama']), 'radiologi')
                ) {
                    $grupKartu['unit_penunjang'][] = $d;
                } elseif (
                    str_contains(strtolower($d['nama']), 'kasir') ||
                    str_contains(strtolower($d['nama']), 'pendaftaran')
                ) {
                    $grupKartu['administrasi'][] = $d;
                } else {
                    $grupKartu['bagian'][] = $d;
                }
            }

            $cardColors = [
                'pimpinan'       => ['#059669','#10b981','#34d399'],
                'klinik'         => ['#2563eb','#0284c7','#7c3aed','#db2777','#d97706','#dc2626','#0d9488','#ea580c','#0891b2','#6d28d9'],
                'unit_penunjang' => ['#7c3aed','#ea580c','#0d9488','#0284c7'],
                'administrasi'   => ['#059669','#0284c7'],
                'bagian'         => ['#1d4ed8','#0d9488','#d97706','#7c3aed','#dc2626','#059669','#ea580c','#db2777'],
            ];
            @endphp

            @foreach($grupKartu as $tipe => $items)
            @php
            $label = match($tipe) {
                'pimpinan'       => 'Pimpinan',
                'klinik'         => 'Klinik',
                'unit_penunjang' => 'Unit Penunjang',
                'administrasi'   => 'Administrasi',
                default          => 'Bagian & Bidang',
            };
            $anchorId = match($tipe) {
                'pimpinan'       => 'pimpinan',
                'klinik'         => 'klinik',
                'unit_penunjang' => 'unit-penunjang',
                'administrasi'   => 'administrasi',
                default          => 'bagian',
            };
            $colors = $cardColors[$tipe] ?? $cardColors['bagian'];
            @endphp

            <div class="mb-6">
                <p id="seksi-{{ $anchorId }}"
                   class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-3 scroll-mt-24">{{ $label }}</p>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                    @foreach($items as $i => $d)
                    @php $color = $colors[$i % count($colors)]; @endphp
                    <a href="{{ route('penilaian-karyawan', ['departemenId' => $d['id']]) }}"
                       class="group rounded-2xl text-white flex flex-col items-start justify-between p-4 shadow-md
                              hover:shadow-xl hover:-translate-y-1 transition-all duration-200 min-h-[100px]"
                       style="background: linear-gradient(135deg, {{ $color }}, {{ $color }}cc);">
                        {{-- Avatar placeholder --}}
                        <div class="w-10 h-10 rounded-full bg-white/25 flex items-center justify-center mb-2">
                            <div class="w-5 h-5 rounded-full bg-white/60"></div>
                        </div>
                        <div>
                            <div class="text-sm font-extrabold leading-tight">{{ $d['nama'] }}</div>
                            <div class="mt-2 inline-flex items-center gap-1 text-xs font-semibold
                                        bg-white/20 rounded-full px-3 py-1 group-hover:bg-white/30 transition-all">
                                <span>Mulai Penilaian</span>
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                                </svg>
                            </div>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
            @endforeach

            <div class="text-center text-gray-300 text-xs mt-4">
                © {{ date('Y') }} RSUD Otista Bandung
            </div>
        </div>
    </div>
</div>
