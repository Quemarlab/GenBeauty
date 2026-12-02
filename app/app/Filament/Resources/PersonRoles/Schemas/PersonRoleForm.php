<?php

namespace App\Filament\Resources\PersonRoles\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PersonRoleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->required()->placeholder('Bride, Bridesmaid, Guest…'),
            TextInput::make('multiplier')->numeric()->default(1)->step(0.05)->minValue(0)->required()
                ->helperText('2 = this person costs double the level price (e.g. a bride). 1 = normal price.'),
            TextInput::make('surcharge')->label('Fixed surcharge (RWF)')->numeric()->default(0)->prefix('RWF')->minValue(0)
                ->helperText('Optional extra added on top, e.g. for a bridal trial.'),
            TextInput::make('sort_order')->numeric()->default(0),
            Toggle::make('is_active')->default(true)->label('Visible to clients'),
        ]);
    }
}
