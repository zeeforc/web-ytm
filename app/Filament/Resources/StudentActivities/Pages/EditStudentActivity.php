<?php

namespace App\Filament\Resources\StudentActivities\Pages;

use App\Filament\Resources\StudentActivities\StudentActivityResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditStudentActivity extends EditRecord
{
    protected static string $resource = StudentActivityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
