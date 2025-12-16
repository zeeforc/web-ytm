<?php

namespace App\Filament\Resources\TeacherActivities\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TeacherActivitiesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('teacher_activity_image')
                    ->label('Foto Kegiatan Guru')
                    ->disk('public'),
                TextColumn::make('teacher_activity_title')
                    ->label('Judul Kegiatan'),
                TextColumn::make('slug')
                    ->label('Slug'),
                TextColumn::make('teacher_activity_desk')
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
