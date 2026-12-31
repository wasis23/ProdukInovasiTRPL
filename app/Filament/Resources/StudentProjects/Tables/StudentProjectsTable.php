<?php

namespace App\Filament\Resources\StudentProjects\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class StudentProjectsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->striped()
            ->columns([
                ImageColumn::make('image')
                    ->label('Gambar')
                    ->disk('public')
                    ->width(72)
                    ->height(44),
                TextColumn::make('title')
                    ->label('Judul Project')
                    ->searchable()
                    ->sortable()
                    ->weight('semibold')
                    ->limit(45)
                    ->tooltip(fn ($record): string => $record->title)
                    ->description(fn ($record): string => $record->student_name),
                TextColumn::make('category')
                    ->label('Kategori')
                    ->badge()
                    ->color('primary')
                    ->placeholder('-')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('angkatan')
                    ->label('Angkatan')
                    ->badge()
                    ->color('gray')
                    ->placeholder('-')
                    ->sortable(),
                TextColumn::make('demo_url')
                    ->label('Demo / Repo')
                    ->url(fn (?string $state): ?string => $state, shouldOpenInNewTab: true)
                    ->formatStateUsing(fn (?string $state): string => $state ? 'Buka Link ↗' : '-')
                    ->color('primary')
                    ->placeholder('-'),
                TextColumn::make('created_at')
                    ->label('Dibuat')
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
