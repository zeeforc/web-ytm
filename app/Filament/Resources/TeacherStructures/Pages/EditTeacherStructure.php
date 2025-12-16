<?php

namespace App\Filament\Resources\TeacherStructures\Pages;

use App\Filament\Resources\TeacherStructures\TeacherStructureResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTeacherStructure extends EditRecord
{
    protected static string $resource = TeacherStructureResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
