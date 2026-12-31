<?php

namespace App\Filament\Resources\SliderImages\Pages;

use App\Filament\Concerns\RedirectsToIndex;
use App\Filament\Resources\SliderImages\SliderImageResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSliderImage extends EditRecord
{
    use RedirectsToIndex;

    protected static string $resource = SliderImageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
