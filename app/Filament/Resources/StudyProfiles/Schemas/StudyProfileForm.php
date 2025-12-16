<?php

namespace App\Filament\Resources\StudyProfiles\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class StudyProfileForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->schema([
                        FileUpload::make('study_profile_image')
                            ->label('Foto Profile Pembelajaran')
                            ->image()
                            ->directory('study-profile')
                            ->disk('public')
                            ->visibility('public')
                            ->required(),
                        TextInput::make('study_profile_title')
                            ->label('Judul')
                            ->required(),
                        TextInput::make('study_profile_desk')
                            ->label('Deskripsi')
                            ->required(),
                    ])
            ]);
    }
}
