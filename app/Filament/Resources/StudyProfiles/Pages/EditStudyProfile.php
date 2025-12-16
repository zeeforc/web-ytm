<?php

namespace App\Filament\Resources\StudyProfiles\Pages;

use App\Filament\Resources\StudyProfiles\StudyProfileResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditStudyProfile extends EditRecord
{
    protected static string $resource = StudyProfileResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
