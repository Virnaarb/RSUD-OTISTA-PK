<div class="min-h-screen bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 pb-12">

    {{-- ===== HEADER ===== --}}
    <div class="bg-white shadow-sm sticky top-0 z-10">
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

    <div class="max-w-4xl mx-auto px-4 pt-6">

        @if(empty($karyawans))
            {{-- Departemen kosong --}}
            <div class="bg-white rounded-3xl shadow-lg p-10 text-center">
                <div class="text-5xl mb-4">🏥</div>
                <h2 class="text-xl font-extrabold text-gray-700 mb-2">Belum ada karyawan aktif</h2>
                <p class="text-gray-400 text-sm mb-6">Tambahkan karyawan dari panel Admin dan pastikan status = Aktif.</p>
                <a href="{{ route('pilih-departemen') }}"
                   class="inline-flex items-center gap-2 bg-blue-600 text-white px-6 py-3 rounded-2xl font-bold hover:bg-blue-700 transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Kembali
                </a>
            </div>

        @else

        {{-- ===== STEP 1: PILIH KARYAWAN ===== --}}
        <div class="bg-white rounded-3xl shadow-lg p-6 mb-5">
            <div class="flex items-center gap-2 mb-1">
                <a href="{{ route('pilih-departemen') }}" class="text-blue-500 hover:text-blue-700 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                </a>
                <h2 class="text-lg font-extrabold text-gray-800">Pilih Salah Satu Karyawan</h2>
            </div>
            <p class="text-sm text-gray-400 mb-5 ml-7">
                dari Departemen <span class="font-bold text-gray-600">{{ $departemen->nama ?? '-' }}</span>
            </p>

            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                @foreach($karyawans as $k)
                @php $sudahDinilai = isset($ratings[$k['id']]); @endphp
                <button wire:click="$set('selectedKaryawanId', {{ $k['id'] }})"
                        class="group rounded-2xl border-2 p-4 flex flex-col items-center text-center transition-all duration-200
                               hover:shadow-lg hover:-translate-y-1
                               {{ $selectedKaryawanId == $k['id']
                                   ? 'border-blue-500 bg-blue-50 shadow-lg -translate-y-1'
                                   : ($sudahDinilai ? 'border-green-400 bg-green-50' : 'border-gray-200 bg-white hover:border-blue-300') }}">
                    <div class="relative mb-2">
                        <div class="w-16 h-16 rounded-full overflow-hidden bg-gray-100
                                    {{ $selectedKaryawanId == $k['id'] ? 'ring-4 ring-blue-400' : ($sudahDinilai ? 'ring-4 ring-green-400' : '') }}">
                            <img src="{{ $k['foto_url'] }}" alt="{{ $k['nama'] }}" class="w-full h-full object-cover"
                                 onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 24 24%22 fill=%22%23cbd5e0%22%3E%3Cpath d=%22M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z%22/%3E%3C/svg%3E'">
                        </div>
                        @if($sudahDinilai)
                        <div class="absolute -top-1 -right-1 w-5 h-5 bg-green-500 rounded-full flex items-center justify-center">
                            <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        @endif
                    </div>
                    <div class="text-xs font-extrabold text-gray-800 leading-tight mb-1">{{ $k['nama'] }}</div>
                    @if(!empty($k['jabatan']))
                    <div class="text-xs text-gray-400 leading-tight">{{ $k['jabatan'] }}</div>
                    @endif
                    <div class="mt-2 text-xs font-bold px-3 py-1 rounded-full
                                {{ $sudahDinilai
                                    ? 'bg-green-500 text-white'
                                    : 'bg-blue-600 text-white group-hover:bg-blue-700 transition-all' }}">
                        {{ $sudahDinilai ? '✓ Dinilai' : 'Pilih' }}
                    </div>
                </button>
                @endforeach
            </div>
        </div>

        {{-- ===== STEP 2: FORM RATING (Alpine.js — instant, no lag) ===== --}}
        @php
            $selectedKaryawan = null;
            foreach ($karyawans as $k) {
                if ($k['id'] == $selectedKaryawanId) {
                    $selectedKaryawan = $k;
                    break;
                }
            }
        @endphp

        @if($selectedKaryawan)

            @if(isset($ratings[$selectedKaryawan['id']]))
            {{-- Sudah dinilai --}}
            <div class="bg-green-50 border border-green-200 rounded-3xl p-5 mb-5 text-center">
                <div class="text-3xl mb-2">✅</div>
                <p class="font-extrabold text-green-700">{{ $selectedKaryawan['nama'] }} sudah dinilai!</p>
                <p class="text-sm text-green-600 mt-1">Pilih karyawan lain di atas untuk melanjutkan.</p>
            </div>

            @else
            {{-- Form rating dengan Alpine.js untuk animasi instant --}}
            <div class="bg-white rounded-3xl shadow-lg p-6 mb-5"
                 x-data="{
                     pilihan: null,
                     loading: false,
                     pilih(nilai) {
                         if (this.loading) return;
                         this.pilihan = nilai;
                     },
                     kirim() {
                         if (!this.pilihan || this.loading) return;
                         this.loading = true;
                         // Jeda animasi 600ms sebelum kirim ke Livewire
                         setTimeout(() => {
                             $wire.pilihRating({{ $selectedKaryawan['id'] }}, this.pilihan);
                         }, 600);
                     }
                 }"
                 x-init="$el.scrollIntoView({ behavior: 'smooth', block: 'nearest' })">

                {{-- Info karyawan --}}
                <div class="flex items-center gap-4 mb-6 pb-5 border-b border-gray-100">
                    <div class="w-16 h-16 rounded-full overflow-hidden bg-gray-100 ring-4 ring-blue-200 flex-shrink-0">
                        <img src="{{ $selectedKaryawan['foto_url'] }}" alt="{{ $selectedKaryawan['nama'] }}"
                             class="w-full h-full object-cover"
                             onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 24 24%22 fill=%22%23cbd5e0%22%3E%3Cpath d=%22M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z%22/%3E%3C/svg%3E'">
                    </div>
                    <div class="flex-1 min-w-0">
                        <h3 class="text-lg font-extrabold text-gray-800 truncate">{{ $selectedKaryawan['nama'] }}</h3>
                        @if(!empty($selectedKaryawan['jabatan']))
                        <p class="text-sm text-gray-500">{{ $selectedKaryawan['jabatan'] }}</p>
                        @endif
                        <div class="flex items-center gap-1 mt-1">
                            <svg class="w-3.5 h-3.5 text-blue-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            </svg>
                            <span class="text-xs text-blue-500 font-semibold truncate">{{ $departemen->nama }}</span>
                        </div>
                    </div>
                    <div class="text-4xl opacity-20 select-none flex-shrink-0">📋</div>
                </div>

                {{-- Pertanyaan --}}
                <div class="text-center mb-6">
                    <h4 class="text-base font-extrabold text-gray-700">Bagaimana pendapat Anda?</h4>
                    <p class="text-sm text-gray-400 mt-1">Pilih salah satu ekspresi berikut sesuai penilaian Anda</p>
                </div>

                {{-- Tombol emot (Alpine — instant feedback) --}}
                <div class="grid grid-cols-3 gap-4 mb-6">

                    {{-- Ramah --}}
                    <button @click="pilih('Ramah')" type="button"
                            :class="pilihan === 'Ramah'
                                ? 'border-yellow-400 bg-yellow-50 shadow-lg scale-110'
                                : 'border-gray-200 hover:border-yellow-300 hover:bg-yellow-50 hover:shadow-md'"
                            class="flex flex-col items-center p-4 rounded-2xl border-2 transition-all duration-200 cursor-pointer select-none">
                        <span class="text-5xl mb-2 transition-transform duration-200"
                              :class="pilihan === 'Ramah' ? 'scale-125' : ''">😊</span>
                        <span class="text-sm font-extrabold text-gray-700">Ramah</span>
                    </button>

                    {{-- Kurang Ramah --}}
                    <button @click="pilih('Kurang Ramah')" type="button"
                            :class="pilihan === 'Kurang Ramah'
                                ? 'border-gray-400 bg-gray-100 shadow-lg scale-110'
                                : 'border-gray-200 hover:border-gray-400 hover:bg-gray-50 hover:shadow-md'"
                            class="flex flex-col items-center p-4 rounded-2xl border-2 transition-all duration-200 cursor-pointer select-none">
                        <span class="text-5xl mb-2 transition-transform duration-200"
                              :class="pilihan === 'Kurang Ramah' ? 'scale-125' : ''">😐</span>
                        <span class="text-sm font-extrabold text-gray-700">Kurang Ramah</span>
                    </button>

                    {{-- Tidak Ramah --}}
                    <button @click="pilih('Tidak Ramah')" type="button"
                            :class="pilihan === 'Tidak Ramah'
                                ? 'border-red-400 bg-red-50 shadow-lg scale-110'
                                : 'border-gray-200 hover:border-red-300 hover:bg-red-50 hover:shadow-md'"
                            class="flex flex-col items-center p-4 rounded-2xl border-2 transition-all duration-200 cursor-pointer select-none">
                        <span class="text-5xl mb-2 transition-transform duration-200"
                              :class="pilihan === 'Tidak Ramah' ? 'scale-125' : ''">😠</span>
                        <span class="text-sm font-extrabold text-red-500">Tidak Ramah</span>
                    </button>

                </div>

                {{-- Tombol Kirim — hanya muncul setelah emot dipilih --}}
                <div x-show="pilihan !== null" x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
                    <button @click="kirim()" type="button"
                            :disabled="loading"
                            :class="loading ? 'opacity-60 cursor-not-allowed' : 'hover:bg-teal-600 hover:shadow-xl'"
                            class="w-full bg-teal-500 text-white font-extrabold text-base py-4 rounded-2xl
                                   shadow-lg transition-all duration-200 flex items-center justify-center gap-2">
                        <template x-if="!loading">
                            <span class="flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                          d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                                </svg>
                                Kirim Penilaian
                            </span>
                        </template>
                        <template x-if="loading">
                            <span class="flex items-center gap-2">
                                <svg class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/>
                                </svg>
                                Mengirim...
                            </span>
                        </template>
                    </button>
                </div>

            </div>
            @endif

        @endif

        {{-- ===== PROGRESS & KIRIM SEMUA ===== --}}
        @if(!empty($ratings))
        <div class="bg-white rounded-3xl shadow-lg p-5 mb-5">
            <div class="flex items-center justify-between mb-3">
                <div>
                    <div class="text-sm font-extrabold text-gray-700">Progress Penilaian</div>
                    <div class="text-xs text-gray-400">
                        {{ count($ratings) }} dari {{ count($karyawans) }} karyawan sudah dinilai
                    </div>
                </div>
                <div class="text-2xl">🎯</div>
            </div>
            <div class="w-full bg-gray-100 rounded-full h-2.5 mb-4">
                <div class="bg-teal-500 h-2.5 rounded-full transition-all duration-500"
                     style="width: {{ (count($ratings) / max(count($karyawans), 1)) * 100 }}%"></div>
            </div>
            <button wire:click="submit" wire:loading.attr="disabled"
                    class="w-full bg-teal-500 hover:bg-teal-600 text-white font-extrabold py-3.5 rounded-2xl
                           shadow-md hover:shadow-lg transition-all duration-200 flex items-center justify-center gap-2
                           disabled:opacity-60 disabled:cursor-not-allowed">
                <span wire:loading.remove wire:target="submit" class="flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                              d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                    </svg>
                    Kirim Semua Penilaian ({{ count($ratings) }})
                </span>
                <span wire:loading wire:target="submit" class="flex items-center gap-2">
                    <svg class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/>
                    </svg>
                    Mengirim...
                </span>
            </button>
        </div>
        @endif

        @endif {{-- end karyawans --}}

        <div class="text-center mt-4">
            <a href="{{ route('pilih-departemen') }}"
               class="inline-flex items-center gap-1.5 text-sm text-gray-400 hover:text-blue-500 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali ke Pilih Departemen
            </a>
        </div>
    </div>
</div>
