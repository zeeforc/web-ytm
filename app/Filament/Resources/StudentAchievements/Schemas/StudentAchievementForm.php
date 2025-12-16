<?php

namespace App\Filament\Resources\StudentAchievements\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class StudentAchievementForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->schema([
                        FileUpload::make('image')
                            ->label('Foto Prestasi Siswa')
                            ->image()
                            ->directory('student-achievment')
                            ->disk('public')
                            ->visibility('public')
                            ->required()
                    ])
            ]);
    }
}
