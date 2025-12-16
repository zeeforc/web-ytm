<?php

namespace App\Filament\Resources\TeacherStructures\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TeacherStructureForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->schema([
                        FileUpload::make('image')
                            ->label('Foto Guru')
                            ->image()
                            ->directory('teacher-structure')
                            ->disk('public')
                            ->visibility('public')
                            ->required(),
                        TextInput::make('name')
                            ->label('Nama')
                            ->required(),
                        TextInput::make('position')
                            ->label('Jabatan')
                            ->required(),
                    ])
            ]);
    }
}
