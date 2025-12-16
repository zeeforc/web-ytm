<?php

namespace App\Filament\Resources\StudyProfiles\Pages;

use App\Filament\Resources\StudyProfiles\StudyProfileResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListStudyProfiles extends ListRecords
{
    protected static string $resource = StudyProfileResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
