<?php

namespace App\Filament\Resources\Dosens\Pages;

use App\Filament\Concerns\RedirectsToIndex;
use App\Filament\Resources\Dosens\DosenResource;
use Filament\Resources\Pages\CreateRecord;

class CreateDosen extends CreateRecord
{
    use RedirectsToIndex;

    protected static string $resource = DosenResource::class;
}
