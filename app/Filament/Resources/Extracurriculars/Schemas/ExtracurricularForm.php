<?php

namespace App\Filament\Resources\Extracurriculars\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ExtracurricularForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->schema([
                        FileUpload::make('extra_image')
                            ->label('Foto Ekstrakurikuler')
                            ->image()
                            ->directory('extra')
                            ->disk('public')
                            ->visibility('public')
                            ->required(),
                        TextInput::make('extra_title')
                            ->label('Nama')
                            ->required(),
                        TextInput::make('extra_desk')
                            ->label('Deskripsi')
                            ->required(),
                    ])
            ]);
    }
}
