<?php

namespace App\Filament\Resources\StudyProfiles;

use App\Filament\Resources\StudyProfiles\Pages\CreateStudyProfile;
use App\Filament\Resources\StudyProfiles\Pages\EditStudyProfile;
use App\Filament\Resources\StudyProfiles\Pages\ListStudyProfiles;
use App\Filament\Resources\StudyProfiles\Schemas\StudyProfileForm;
use App\Filament\Resources\StudyProfiles\Tables\StudyProfilesTable;
use App\Models\StudyProfile;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class StudyProfileResource extends Resource
{
    protected static ?string $model = StudyProfile::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAcademicCap;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return StudyProfileForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return StudyProfilesTable::configure($table);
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
            'index' => ListStudyProfiles::route('/'),
            'create' => CreateStudyProfile::route('/create'),
            'edit' => EditStudyProfile::route('/{record}/edit'),
        ];
    }
}
