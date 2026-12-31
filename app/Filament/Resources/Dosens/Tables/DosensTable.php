<?php

namespace App\Filament\Resources\Dosens\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DosensTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('name', 'asc')
            ->striped()
            ->columns([
                ImageColumn::make('photo')
                    ->label('Foto')
                    ->circular()
                    ->disk('public'),
                TextColumn::make('name')
                    ->label('Nama Dosen')
                    ->searchable()
                    ->sortable()
                    ->weight('semibold')
                    ->description(fn ($record): ?string => $record->nidn ? "NIDN: {$record->nidn}" : null),
                TextColumn::make('jabatan')
                    ->label('Jabatan')
                    ->badge()
                    ->color('info')
                    ->placeholder('-')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('sinta_score')
                    ->label('SINTA')
                    ->badge()
                    ->color('success')
                    ->placeholder('-')
                    ->sortable(),
                TextColumn::make('keahlian')
                    ->label('Keahlian')
                    ->limit(45)
                    ->tooltip(fn ($record): ?string => $record->keahlian)
                    ->searchable()
                    ->placeholder('-'),
                TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->since()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->recordActions([
                EditAction::make()->label('Edit'),
                DeleteAction::make()->label('Hapus'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
