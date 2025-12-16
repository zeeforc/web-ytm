<?php

namespace App\Filament\Resources\StudentAchievements;

use App\Filament\Resources\StudentAchievements\Pages\CreateStudentAchievement;
use App\Filament\Resources\StudentAchievements\Pages\EditStudentAchievement;
use App\Filament\Resources\StudentAchievements\Pages\ListStudentAchievements;
use App\Filament\Resources\StudentAchievements\Schemas\StudentAchievementForm;
use App\Filament\Resources\StudentAchievements\Tables\StudentAchievementsTable;
use App\Models\StudentAchievement;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class StudentAchievementResource extends Resource
{
    protected static ?string $model = StudentAchievement::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTrophy;

    protected static string | UnitEnum | null $navigationGroup = 'Prestasi & PPDB';

    protected static ?string $recordTitleAttribute = 'Prestasi Siswa';

    protected static ?string $navigationLabel = 'Prestasi Siswa';

    public static function getPluralLabel(): ?string
    {
        return 'Prestasi Siswa';
    }

    public static function getLabel(): ?string
    {
        return 'Prestasi Siswa';
    }

    public static function form(Schema $schema): Schema
    {
        return StudentAchievementForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return StudentAchievementsTable::configure($table);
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
            'index' => ListStudentAchievements::route('/'),
            'create' => CreateStudentAchievement::route('/create'),
            'edit' => EditStudentAchievement::route('/{record}/edit'),
        ];
    }
}
