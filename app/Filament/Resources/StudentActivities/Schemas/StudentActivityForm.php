<?php

namespace App\Filament\Resources\StudentActivities\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Date;

class StudentActivityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->schema([
                        FileUpload::make('activity_image')
                            ->label('Foto Kegiatan Siswa')
                            ->image()
                            ->directory('student')
                            ->disk('public')
                            ->visibility('public')
                            ->required(),
                        TextInput::make('activity_title')
                            ->label('Judul Kegiatan')
                            ->required(),
                        TextInput::make('activity_desk')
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
