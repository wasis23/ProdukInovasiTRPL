<?php

namespace App\Filament\Resources\SliderImages\Pages;

use App\Filament\Concerns\RedirectsToIndex;
use App\Filament\Resources\SliderImages\SliderImageResource;
use Filament\Resources\Pages\CreateRecord;

class CreateSliderImage extends CreateRecord
{
    use RedirectsToIndex;

    protected static string $resource = SliderImageResource::class;
}
