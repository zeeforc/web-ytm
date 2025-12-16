<?php

namespace App\Filament\Resources\StudentActivities;

use App\Filament\Resources\StudentActivities\Pages\CreateStudentActivity;
use App\Filament\Resources\StudentActivities\Pages\EditStudentActivity;
use App\Filament\Resources\StudentActivities\Pages\ListStudentActivities;
use App\Filament\Resources\StudentActivities\Schemas\StudentActivityForm;
use App\Filament\Resources\StudentActivities\Tables\StudentActivitiesTable;
use App\Models\StudentActivity;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class StudentActivityResource extends Resource
{
    protected static ?string $model = StudentActivity::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBarSquare;

    protected static string | UnitEnum | null $navigationGroup = 'Kegiatan Dan Agenda';

    protected static ?string $recordTitleAttribute = 'Kegiatan Siswa';

    protected static ?string $navigationLabel = 'Kegiatan Siswa';

    public static function getPluralLabel(): ?string
    {
        return 'Kegiatan Siswa';
    }

    public static function getLabel(): ?string
    {
        return 'Kegiatan Siswa';
    }

    public static function form(Schema $schema): Schema
    {
        return StudentActivityForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return StudentActivitiesTable::configure($table);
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
            'index' => ListStudentActivities::route('/'),
            'create' => CreateStudentActivity::route('/create'),
            'edit' => EditStudentActivity::route('/{record}/edit'),
        ];
    }
}
