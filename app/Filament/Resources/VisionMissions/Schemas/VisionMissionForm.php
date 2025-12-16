<?php

namespace App\Filament\Resources\VisionMissions\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class VisionMissionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->schema([
                        TextInput::make('visi_title')
                            ->label('Judul Visi')
                            ->placeholder('Visi Kami')
                            ->required(),
                        TextInput::make('misi_title')
                            ->label('Judul Misi')
                            ->placeholder('Misi Kami')
                            ->required(),
                        Textarea::make('visi_desk')
                            ->label('Deskripsi Visi')
                            ->required(),
                        Textarea::make('misi_desk')
                            ->label('Deskripsi Misi')
                            ->required(),
                    ])
            ]);
    }
}
