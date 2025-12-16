<?php

namespace App\Filament\Resources\SchoolFacilities\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SchoolFacilityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->schema([
                        FileUpload::make('facility_image')
                            ->label('Foto Fasilitas')
                            ->image()
                            ->directory('school-facilities')
                            ->disk('public')
                            ->visibility('public')
                            ->required(),
                        TextInput::make('facility_title')
                            ->label('Nama')
                            ->required(),
                        TextInput::make('facility_desk')
                            ->label('Deskripsi')
                            ->required(),
                    ])
            ]);
    }
}
