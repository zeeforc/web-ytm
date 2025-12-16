<?php

namespace App\Filament\Resources\TeacherActivities;

use App\Filament\Resources\TeacherActivities\Pages\CreateTeacherActivity;
use App\Filament\Resources\TeacherActivities\Pages\EditTeacherActivity;
use App\Filament\Resources\TeacherActivities\Pages\ListTeacherActivities;
use App\Filament\Resources\TeacherActivities\Schemas\TeacherActivityForm;
use App\Filament\Resources\TeacherActivities\Tables\TeacherActivitiesTable;
use App\Models\TeacherActivity;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class TeacherActivityResource extends Resource
{
    protected static ?string $model = TeacherActivity::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBarSquare;

    protected static string | UnitEnum | null $navigationGroup = 'Kegiatan Dan Agenda';

    protected static ?string $recordTitleAttribute = 'Agenda Guru';

    protected static ?string $navigationLabel = 'Agenda Guru';

    public static function getPluralLabel(): ?string
    {
        return 'Agenda Guru';
    }

    public static function getLabel(): ?string
    {
        return 'Agenda Guru';
    }

    public static function form(Schema $schema): Schema
    {
        return TeacherActivityForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TeacherActivitiesTable::configure($table);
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
            'index' => ListTeacherActivities::route('/'),
            'create' => CreateTeacherActivity::route('/create'),
            'edit' => EditTeacherActivity::route('/{record}/edit'),
        ];
    }
}
