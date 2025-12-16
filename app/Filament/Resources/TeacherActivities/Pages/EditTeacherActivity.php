<?php

namespace App\Filament\Resources\TeacherActivities\Pages;

use App\Filament\Resources\TeacherActivities\TeacherActivityResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTeacherActivity extends EditRecord
{
    protected static string $resource = TeacherActivityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
