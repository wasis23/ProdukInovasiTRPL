<?php

namespace App\Filament\Resources\News;

use App\Filament\Resources\News\Pages\CreateNews;
use App\Filament\Resources\News\Pages\EditNews;
use App\Filament\Resources\News\Pages\ListNews;
use App\Filament\Resources\News\Schemas\NewsForm;
use App\Filament\Resources\News\Tables\NewsTable;
use App\Models\News;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

use Illuminate\Database\Eloquent\Model;

class NewsResource extends Resource
{
    public static function canViewAny(): bool
    {
        $user = auth()->user();

        return $user?->isSuperAdmin() || $user?->isDosen() || false;
    }

    public static function canCreate(): bool
    {
        $user = auth()->user();

        return $user?->isSuperAdmin() || $user?->isDosen() || false;
    }

    public static function canEdit(Model $record): bool
    {
        $user = auth()->user();

        return $user?->isSuperAdmin() || $user?->isDosen() || false;
    }

    public static function canDelete(Model $record): bool
    {
        $user = auth()->user();

        return $user?->isSuperAdmin() || $user?->isDosen() || false;
    }

    public static function canDeleteAny(): bool
    {
        $user = auth()->user();

        return $user?->isSuperAdmin() || $user?->isDosen() || false;
    }

    protected static ?string $model = News::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedNewspaper;

    protected static string|UnitEnum|null $navigationGroup = 'Publikasi & Akademik';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Berita & Informasi';

    protected static ?string $pluralLabel = 'Berita & Informasi';

    protected static ?string $modelLabel = 'Berita';

    protected static ?string $recordTitleAttribute = 'title';

    public static function getNavigationBadge(): ?string
    {
        $drafts = static::getModel()::where('is_published', false)->count();

        return $drafts > 0 ? "{$drafts} draft" : (string) static::getModel()::count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return static::getModel()::where('is_published', false)->exists() ? 'warning' : 'success';
    }

    public static function form(Schema $schema): Schema
    {
        return NewsForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return NewsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListNews::route('/'),
            'create' => CreateNews::route('/create'),
            'edit' => EditNews::route('/{record}/edit'),
        ];
    }
}
