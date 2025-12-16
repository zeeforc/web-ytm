<?php

namespace App\Filament\Resources\StudentActivities\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class StudentActivitiesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('activity_image')
                    ->label('Foto Kegiatan Siswa')
                    ->disk('public'),
                TextColumn::make('activity_title')
                    ->label('Judul Kegiatan'),
                TextColumn::make('slug')
                    ->label('Slug'),
                TextColumn::make('activity_desk')
                    ->label('Judul Kegiatan'),
                TextColumn::make('date')
                    ->label('Tanggal Kegiatan'),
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
