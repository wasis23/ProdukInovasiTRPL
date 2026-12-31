<?php

namespace App\Filament\Resources\StudentProjects\Pages;

use App\Filament\Concerns\RedirectsToIndex;
use App\Filament\Resources\StudentProjects\StudentProjectResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditStudentProject extends EditRecord
{
    use RedirectsToIndex;

    protected static string $resource = StudentProjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
