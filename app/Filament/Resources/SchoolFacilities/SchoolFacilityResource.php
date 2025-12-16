<?php

namespace App\Filament\Resources\SchoolFacilities;

use App\Filament\Resources\SchoolFacilities\Pages\CreateSchoolFacility;
use App\Filament\Resources\SchoolFacilities\Pages\EditSchoolFacility;
use App\Filament\Resources\SchoolFacilities\Pages\ListSchoolFacilities;
use App\Filament\Resources\SchoolFacilities\Schemas\SchoolFacilityForm;
use App\Filament\Resources\SchoolFacilities\Tables\SchoolFacilitiesTable;
use App\Models\SchoolFacilities;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class SchoolFacilityResource extends Resource
{
    protected static ?string $model = SchoolFacilities::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice2;

    protected static string | UnitEnum | null $navigationGroup = 'Fasilitas & Galery';

    protected static ?string $recordTitleAttribute = 'Fasilitas Sekolah';

    protected static ?string $navigationLabel = 'Fasilitas Sekolah';

    public static function getPluralLabel(): ?string
    {
        return 'Fasilitas Sekolah';
    }

    public static function getLabel(): ?string
    {
        return 'Fasilitas Sekolah';
    }

    public static function form(Schema $schema): Schema
    {
        return SchoolFacilityForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SchoolFacilitiesTable::configure($table);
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
            'index' => ListSchoolFacilities::route('/'),
            'create' => CreateSchoolFacility::route('/create'),
            'edit' => EditSchoolFacility::route('/{record}/edit'),
        ];
    }
}
