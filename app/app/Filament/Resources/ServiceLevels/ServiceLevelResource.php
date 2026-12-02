<?php

namespace App\Filament\Resources\ServiceLevels;

use App\Filament\Resources\ServiceLevels\Pages\CreateServiceLevel;
use App\Filament\Resources\ServiceLevels\Pages\EditServiceLevel;
use App\Filament\Resources\ServiceLevels\Pages\ListServiceLevels;
use App\Filament\Resources\ServiceLevels\Schemas\ServiceLevelForm;
use App\Filament\Resources\ServiceLevels\Tables\ServiceLevelsTable;
use App\Models\ServiceLevel;
use BackedEnum;
use UnitEnum;
use App\Filament\Support\RoleAccess;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ServiceLevelResource extends Resource
{
    use RoleAccess;

    public static function allowedRoles(): array
    {
        return ['manager'];
    }

    protected static ?string $model = ServiceLevel::class;

    protected static ?string $recordTitleAttribute = 'name';

    public static function getGloballySearchableAttributes(): array
    {
        return ['name'];
    }

    public static function getGlobalSearchResultDetails(\Illuminate\Database\Eloquent\Model $record): array
    {
        return ['Price' => rwf($record->price)];
    }

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSparkles;

    protected static string|UnitEnum|null $navigationGroup = 'Pricing & places';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return ServiceLevelForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ServiceLevelsTable::configure($table);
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
            'index' => ListServiceLevels::route('/'),
            'create' => CreateServiceLevel::route('/create'),
            'edit' => EditServiceLevel::route('/{record}/edit'),
        ];
    }
}
