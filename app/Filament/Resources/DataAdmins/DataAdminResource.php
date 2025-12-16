<?php

namespace App\Filament\Resources\DataAdmins;

use App\Filament\Resources\DataAdmins\Pages\CreateDataAdmin;
use App\Filament\Resources\DataAdmins\Pages\EditDataAdmin;
use App\Filament\Resources\DataAdmins\Pages\ListDataAdmins;
use App\Filament\Resources\DataAdmins\Schemas\DataAdminForm;
use App\Filament\Resources\DataAdmins\Tables\DataAdminsTable;
use App\Models\User;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class DataAdminResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog;

    protected static ?string $recordTitleAttribute = 'User Login';

    protected static ?string $navigationLabel = 'User Login';

    public static function getPluralLabel(): ?string
    {
        return 'User Login';
    }

    public static function getLabel(): ?string
    {
        return 'User Login';
    }

    public static function form(Schema $schema): Schema
    {
        return DataAdminForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DataAdminsTable::configure($table);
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
            'index' => ListDataAdmins::route('/'),
            'create' => CreateDataAdmin::route('/create'),
            'edit' => EditDataAdmin::route('/{record}/edit'),
        ];
    }
}
