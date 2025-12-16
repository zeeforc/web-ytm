<?php

namespace App\Filament\Resources\TeacherActivities\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Date;

class TeacherActivityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->schema([
                        FileUpload::make('teacher_activity_image')
                            ->label('Foto Kegiatan Guru')
                            ->image()
                            ->directory('teacher')
                            ->disk('public')
                            ->visibility('public')
                            ->required(),
                        TextInput::make('teacher_activity_title')
                            ->label('Judul Kegiatan')
                            ->required(),
                        TextInput::make('teacher_activity_desk')
                            ->label('Deskripsi Kegiatan')
                            ->required(),
                        DateTimePicker::make('date')
                            ->label('Tanggal Kegiatan')
                            ->default(Date::now())
                            ->required(),
                    ])
            ]);
    }
}
