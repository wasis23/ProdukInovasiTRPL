<?php

namespace App\Filament\Resources\News\Pages;

use App\Filament\Concerns\RedirectsToIndex;
use App\Filament\Resources\News\NewsResource;
use Filament\Resources\Pages\CreateRecord;

class CreateNews extends CreateRecord
{
    use RedirectsToIndex;

    protected static string $resource = NewsResource::class;
}
