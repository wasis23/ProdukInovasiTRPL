<?php

namespace App\Filament\Resources\SliderImages\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SliderImagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->striped()
            ->columns([
                ImageColumn::make('image_path')
                    ->label('Preview Slide')
                    ->disk('public')
                    ->width(120)
                    ->height(52),
                TextColumn::make('title')
                    ->label('Judul Slide')
                    ->placeholder('Tanpa judul')
                    ->weight('semibold')
                    ->searchable()
                    ->sortable()
                    ->description(fn ($record): ?string => $record->description ? \Illuminate\Support\Str::limit($record->description, 60) : null),
                TextColumn::make('focus_x')
                    ->label('Fokus X')
                    ->badge()
                    ->color('gray')
                    ->formatStateUsing(fn ($state) => $state . '%')
                    ->sortable(),
                TextColumn::make('focus_y')
                    ->label('Fokus Y')
                    ->badge()
                    ->color('gray')
                    ->formatStateUsing(fn ($state) => $state . '%')
                    ->sortable(),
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
