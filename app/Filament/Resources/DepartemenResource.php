<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DepartemenResource\Pages;
use App\Models\Departemen;
use BackedEnum;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class DepartemenResource extends Resource
{
    protected static ?string $model = Departemen::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-building-office-2';
    protected static ?string $navigationLabel = 'Departemen';

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Forms\Components\TextInput::make('nama')
                ->required()
                ->maxLength(255)
                ->label('Nama Departemen'),

            Forms\Components\TextInput::make('kode')
                ->maxLength(50)
                ->label('Kode'),

            Forms\Components\Textarea::make('deskripsi')
                ->label('Deskripsi'),

            Forms\Components\TextInput::make('urutan')
                ->numeric()
                ->default(1)
                ->label('Urutan'),

            Forms\Components\Toggle::make('aktif')
                ->default(true)
                ->label('Status Aktif'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama')->searchable()->sortable()->label('Nama'),
                Tables\Columns\TextColumn::make('slug')->searchable()->label('Slug')->copyable(),
                Tables\Columns\TextColumn::make('kode')->searchable()->label('Kode'),
                Tables\Columns\TextColumn::make('urutan')->sortable()->label('Urutan'),
                Tables\Columns\IconColumn::make('aktif')->boolean()->label('Aktif'),
            ])
            ->actions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDepartemens::route('/'),
            'create' => Pages\CreateDepartemen::route('/create'),
            'edit' => Pages\EditDepartemen::route('/{record}/edit'),
        ];
    }
}