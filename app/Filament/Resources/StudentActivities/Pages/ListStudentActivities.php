<?php

namespace App\Filament\Resources\StudentActivities\Pages;

use App\Filament\Resources\StudentActivities\StudentActivityResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListStudentActivities extends ListRecords
{
    protected static string $resource = StudentActivityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
