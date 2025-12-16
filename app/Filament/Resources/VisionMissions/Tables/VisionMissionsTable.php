<?php

namespace App\Filament\Resources\VisionMissions\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class VisionMissionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('visi_title')
                    ->label('Judul Visi'),
                TextColumn::make('misi_title')
                    ->label('Judul Misi'),
                TextColumn::make('visi_desk')
                    ->label('Deskripsi Visi'),
                TextColumn::make('misi_desk')
                    ->label('Deskripsi Misi'),

            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
