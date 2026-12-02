<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KaryawanResource\Pages;
use App\Models\Karyawan;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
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

            Forms\Components\Select::make('status')
                ->options([
                    'Aktif' => 'Aktif',
                    'Nonaktif' => 'Nonaktif',
                ])
                ->default('Aktif')
                ->required()
                ->label('Status'),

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

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->label('Status'),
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

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListKaryawans::route('/'),
            'create' => Pages\CreateKaryawan::route('/create'),
            'edit' => Pages\EditKaryawan::route('/{record}/edit'),
        ];
    }
}
