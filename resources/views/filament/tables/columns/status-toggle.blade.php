{{--
    Kolom status karyawan berbentuk toggle (on/off).
    Klik ditangani oleh action "ubahStatus" di KaryawanResource,
    jadi tampilan ini hanya visual (memakai class toggle bawaan Filament).
--}}
@php
    use Filament\Support\View\Components\ToggleComponent;

    $aktif = $getRecord()->isAktif();
    $warna = \Filament\Support\get_component_color_classes(ToggleComponent::class, $aktif ? 'success' : 'gray');
@endphp

<div class="fi-ta-toggle" style="display: inline-flex; align-items: center; gap: 0.625rem;">
    <div
        aria-hidden="true"
        @class([
            'fi-toggle',
            'fi-toggle-on' => $aktif,
            'fi-toggle-off' => ! $aktif,
            ...$warna,
        ])
    >
        <div>
            <div aria-hidden="true"></div>
            <div aria-hidden="true"></div>
        </div>
    </div>

    <x-filament::badge :color="$aktif ? 'success' : 'gray'" size="sm">
        {{ $aktif ? 'Aktif' : 'Nonaktif' }}
    </x-filament::badge>
</div>
