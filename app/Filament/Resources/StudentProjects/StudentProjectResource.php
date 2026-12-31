<?php

namespace App\Filament\Resources\StudentProjects;

use App\Filament\Resources\StudentProjects\Pages\CreateStudentProject;
use App\Filament\Resources\StudentProjects\Pages\EditStudentProject;
use App\Filament\Resources\StudentProjects\Pages\ListStudentProjects;
use App\Filament\Resources\StudentProjects\Schemas\StudentProjectForm;
use App\Filament\Resources\StudentProjects\Tables\StudentProjectsTable;
use App\Models\StudentProject;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

use Illuminate\Database\Eloquent\Model;

class StudentProjectResource extends Resource
{
    public static function canViewAny(): bool
    {
        $user = auth()->user();

        return $user?->isSuperAdmin() || $user?->isKaprodi() || false;
    }

    public static function canView(Model $record): bool
    {
        $user = auth()->user();

        return $user?->isSuperAdmin() || $user?->isKaprodi() || false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->isSuperAdmin() ?? false;
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()?->isSuperAdmin() ?? false;
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()?->isSuperAdmin() ?? false;
    }

    public static function canDeleteAny(): bool
    {
        return auth()->user()?->isSuperAdmin() ?? false;
    }

    protected static ?string $model = StudentProject::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRocketLaunch;

    protected static string|UnitEnum|null $navigationGroup = 'Produk & Inovasi';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Project Mahasiswa';

    protected static ?string $pluralLabel = 'Project Mahasiswa';

    protected static ?string $modelLabel = 'Project Mahasiswa';

    protected static ?string $recordTitleAttribute = 'title';

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function form(Schema $schema): Schema
    {
        return StudentProjectForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return StudentProjectsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListStudentProjects::route('/'),
            'create' => CreateStudentProject::route('/create'),
            'edit' => EditStudentProject::route('/{record}/edit'),
        ];
    }
}
