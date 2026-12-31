<?php

namespace App\Filament\Resources\SliderImages;

use App\Filament\Resources\SliderImages\Pages\CreateSliderImage;
use App\Filament\Resources\SliderImages\Pages\EditSliderImage;
use App\Filament\Resources\SliderImages\Pages\ListSliderImages;
use App\Filament\Resources\SliderImages\Schemas\SliderImageForm;
use App\Filament\Resources\SliderImages\Tables\SliderImagesTable;
use App\Models\SliderImage;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class SliderImageResource extends Resource
{
    public static function canViewAny(): bool
    {
        return auth()->user()?->isSuperAdmin() ?? false;
    }

    protected static ?string $model = SliderImage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static string|UnitEnum|null $navigationGroup = 'Tampilan Beranda';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Slider Beranda';
    
    protected static ?string $pluralLabel = 'Slider Beranda';
    
    protected static ?string $modelLabel = 'Slide';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return SliderImageForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SliderImagesTable::configure($table);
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
            'index' => ListSliderImages::route('/'),
            'create' => CreateSliderImage::route('/create'),
            'edit' => EditSliderImage::route('/{record}/edit'),
        ];
    }
}
