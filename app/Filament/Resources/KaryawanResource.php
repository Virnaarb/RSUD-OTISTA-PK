<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KaryawanResource\Pages;
use App\Models\Karyawan;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class KaryawanResource extends Resource
{
    protected static ?string $model = Karyawan::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationLabel = 'Karyawan';

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Forms\Components\TextInput::make('nama')
                ->required()
                ->maxLength(255)
                ->label('Nama'),

            Forms\Components\Select::make('departemen_id')
                ->relationship(
                    name: 'departemen',
                    titleAttribute: 'nama',
                    modifyQueryUsing: fn (Builder $query) => $query->where('aktif', true)->orderBy('urutan')
                )
                ->searchable()
                ->preload()
                ->required()
                ->label('Departemen'),

            // Status Aktif/Nonaktif tidak diatur di sini lagi,
            // tapi langsung lewat toggle di tabel daftar karyawan.

            FileUpload::make('foto')
                ->label('Foto Karyawan')
                ->disk('public')
                ->directory('karyawans')
                ->image()
                ->imageEditor()
                ->maxSize(2048)
                ->helperText('Upload JPG/PNG. Maks 2MB.')
                ->nullable(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('foto')
                    ->disk('public')
                    ->label('Foto')
                    ->circular(),

                Tables\Columns\TextColumn::make('nama')
                    ->searchable()
                    ->sortable()
                    ->label('Nama'),

                Tables\Columns\TextColumn::make('departemen.nama')
                    ->sortable()
                    ->label('Departemen'),

                Tables\Columns\ViewColumn::make('status')
                    ->label('Status')
                    ->view('filament.tables.columns.status-toggle')
                    ->tooltip(fn (Karyawan $record): string => $record->isAktif()
                        ? 'Klik untuk menonaktifkan'
                        : 'Klik untuk mengaktifkan')
                    ->action(static::ubahStatusAction()),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    /**
     * Toggle Aktif/Nonaktif di tabel.
     * Menonaktifkan wajib konfirmasi dulu (jaga-jaga tidak sengaja terklik);
     * mengaktifkan kembali langsung diproses.
     */
    protected static function ubahStatusAction(): Action
    {
        return Action::make('ubahStatus')
            ->requiresConfirmation(fn (Karyawan $record): bool => $record->isAktif())
            // Wajib: tanpa ini modal tetap muncul saat mengaktifkan (karena heading/description diisi)
            ->modalHidden(fn (Karyawan $record): bool => ! $record->isAktif())
            ->modalIcon('heroicon-o-exclamation-triangle')
            ->modalIconColor('danger')
            ->modalHeading('Nonaktifkan Karyawan?')
            ->modalDescription(fn (Karyawan $record): string => "Apakah Anda yakin ingin menonaktifkan {$record->nama}? "
                . 'Karyawan yang dinonaktifkan tidak akan ditampilkan pada halaman penilaian sampai diaktifkan kembali.')
            ->modalSubmitActionLabel('Ya, Nonaktifkan')
            ->modalCancelActionLabel('Batal')
            ->color('danger')
            ->action(function (Karyawan $record): void {
                $aktifkan = ! $record->isAktif();

                $record->update(['status' => $aktifkan ? 'Aktif' : 'Nonaktif']);

                Notification::make()
                    ->title($aktifkan ? 'Karyawan diaktifkan' : 'Karyawan dinonaktifkan')
                    ->body($aktifkan
                        ? "{$record->nama} kembali ditampilkan pada halaman penilaian."
                        : "{$record->nama} tidak lagi ditampilkan pada halaman penilaian.")
                    ->success()
                    ->send();
            });
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListKaryawans::route('/'),
            'create' => Pages\CreateKaryawan::route('/create'),
            'edit' => Pages\EditKaryawan::route('/{record}/edit'),
        ];
    }
}
