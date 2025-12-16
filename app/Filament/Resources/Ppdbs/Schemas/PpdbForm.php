<?php

namespace App\Filament\Resources\Ppdbs\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PpdbForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->schema([
                        FileUpload::make('ppdb_image')
                            ->label('Foto Poster PPDB')
                            ->image()
                            ->directory('ppdb')
                            ->disk('public')
                            ->visibility('public')
                            ->imageEditor()
                            ->maxSize(5048)
                            ->required(),
                    ])
            ]);
    }
}
