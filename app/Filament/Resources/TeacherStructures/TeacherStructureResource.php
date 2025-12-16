<?php

namespace App\Filament\Resources\TeacherStructures;

use App\Filament\Resources\TeacherStructures\Pages\CreateTeacherStructure;
use App\Filament\Resources\TeacherStructures\Pages\EditTeacherStructure;
use App\Filament\Resources\TeacherStructures\Pages\ListTeacherStructures;
use App\Filament\Resources\TeacherStructures\Schemas\TeacherStructureForm;
use App\Filament\Resources\TeacherStructures\Tables\TeacherStructuresTable;
use App\Models\TeacherStructure;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class TeacherStructureResource extends Resource
{
    protected static ?string $model = TeacherStructure::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return TeacherStructureForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TeacherStructuresTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTeacherStructures::route('/'),
            'create' => CreateTeacherStructure::route('/create'),
            'edit' => EditTeacherStructure::route('/{record}/edit'),
        ];
    }
}
