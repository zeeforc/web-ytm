<?php

namespace App\Filament\Resources\Ppdbs;

use App\Filament\Resources\Ppdbs\Pages\CreatePpdb;
use App\Filament\Resources\Ppdbs\Pages\EditPpdb;
use App\Filament\Resources\Ppdbs\Pages\ListPpdbs;
use App\Filament\Resources\Ppdbs\Schemas\PpdbForm;
use App\Filament\Resources\Ppdbs\Tables\PpdbsTable;
use App\Models\Ppdb;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class PpdbResource extends Resource
{
    protected static ?string $model = Ppdb::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArchiveBoxArrowDown;

    protected static string | UnitEnum | null $navigationGroup = 'Prestasi & PPDB';

    protected static ?string $recordTitleAttribute = 'PPDB';

    protected static ?string $navigationLabel = 'PPDB';

    public static function getPluralLabel(): ?string
    {
        return 'PPDB';
    }

    public static function getLabel(): ?string
    {
        return 'PPDB';
    }

    public static function form(Schema $schema): Schema
    {
        return PpdbForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PpdbsTable::configure($table);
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
            'index' => ListPpdbs::route('/'),
            'create' => CreatePpdb::route('/create'),
            'edit' => EditPpdb::route('/{record}/edit'),
        ];
    }
}
