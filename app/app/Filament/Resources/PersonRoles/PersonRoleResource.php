<?php

namespace App\Filament\Resources\PersonRoles;

use App\Filament\Resources\PersonRoles\Pages\CreatePersonRole;
use App\Filament\Resources\PersonRoles\Pages\EditPersonRole;
use App\Filament\Resources\PersonRoles\Pages\ListPersonRoles;
use App\Filament\Resources\PersonRoles\Schemas\PersonRoleForm;
use App\Filament\Resources\PersonRoles\Tables\PersonRolesTable;
use App\Models\PersonRole;
use BackedEnum;
use UnitEnum;
use App\Filament\Support\RoleAccess;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PersonRoleResource extends Resource
{
    use RoleAccess;

    public static function allowedRoles(): array
    {
        return ['manager'];
    }

    protected static ?string $model = PersonRole::class;

    protected static ?string $recordTitleAttribute = 'name';

    public static function getGloballySearchableAttributes(): array
    {
        return ['name'];
    }

    public static function getGlobalSearchResultDetails(\Illuminate\Database\Eloquent\Model $record): array
    {
        return [];
    }

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static string|UnitEnum|null $navigationGroup = 'Pricing & places';

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return PersonRoleForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PersonRolesTable::configure($table);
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
            'index' => ListPersonRoles::route('/'),
            'create' => CreatePersonRole::route('/create'),
            'edit' => EditPersonRole::route('/{record}/edit'),
        ];
    }
}
