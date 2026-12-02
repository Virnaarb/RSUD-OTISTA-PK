<x-filament::page>
    <div class="space-y-6">

        {{-- Filter --}}
        <x-filament::section>
            <div class="space-y-4">
                <p class="text-sm text-gray-500">Filter tanggal, lalu export Excel/PDF untuk rekap.</p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="text-sm font-medium text-gray-700">Tanggal Mulai</label>
                        <x-filament::input.wrapper>
                            <x-filament::input type="date" wire:model.defer="tanggal_mulai" />
                        </x-filament::input.wrapper>
                    </div>

                    <div class="space-y-1">
                        <label class="text-sm font-medium text-gray-700">Tanggal Selesai</label>
                        <x-filament::input.wrapper>
                            <x-filament::input type="date" wire:model.defer="tanggal_selesai" />
                        </x-filament::input.wrapper>
                    </div>
                </div>

                <div class="flex flex-wrap gap-3 pt-2">
                    <x-filament::button wire:click="applyFilter">
                        Terapkan Filter
                    </x-filament::button>

                    <x-filament::button color="success" wire:click="exportExcel">
                        Export Excel
                    </x-filament::button>

                    <x-filament::button color="danger" icon="heroicon-o-document-text" wire:click="exportPdf">
                        Export PDF
                    </x-filament::button>
                </div>
            </div>
        </x-filament::section>

        {{-- Tabel --}}
        <x-filament::section>
            {{ $this->table }}
        </x-filament::section>

    </div>
</x-filament::page>