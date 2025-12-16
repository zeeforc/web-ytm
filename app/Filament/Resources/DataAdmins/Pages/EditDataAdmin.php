<?php

namespace App\Filament\Resources\DataAdmins\Pages;

use App\Filament\Resources\DataAdmins\DataAdminResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditDataAdmin extends EditRecord
{
    protected static string $resource = DataAdminResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
