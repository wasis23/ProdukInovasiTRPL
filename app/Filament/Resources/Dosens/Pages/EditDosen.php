<?php

namespace App\Filament\Resources\Dosens\Pages;

use App\Filament\Concerns\RedirectsToIndex;
use App\Filament\Resources\Dosens\DosenResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditDosen extends EditRecord
{
    use RedirectsToIndex;

    protected static string $resource = DosenResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
