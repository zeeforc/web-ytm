<?php

namespace App\Filament\Resources\StudentActivities\Pages;

use App\Filament\Resources\StudentActivities\StudentActivityResource;
use Filament\Resources\Pages\CreateRecord;

class CreateStudentActivity extends CreateRecord
{
    protected static string $resource = StudentActivityResource::class;
}
