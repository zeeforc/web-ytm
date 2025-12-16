<?php

namespace App\Filament\Resources\TeacherActivities\Pages;

use App\Filament\Resources\TeacherActivities\TeacherActivityResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTeacherActivities extends ListRecords
{
    protected static string $resource = TeacherActivityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
