<?php

namespace App\Filament\Resources\TeacherStructures\Pages;

use App\Filament\Resources\TeacherStructures\TeacherStructureResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTeacherStructures extends ListRecords
{
    protected static string $resource = TeacherStructureResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
