<?php

namespace App\Filament\Resources\DataAdmins\Pages;

use App\Filament\Resources\DataAdmins\DataAdminResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDataAdmins extends ListRecords
{
    protected static string $resource = DataAdminResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
