<?php

namespace App\Filament\Resources\ServiceLevels\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ServiceLevelForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->required()->placeholder('Basic / Advanced / Ceremony'),
            TextInput::make('price')->label('Price for ONE person (RWF)')->numeric()->required()->prefix('RWF')->minValue(0)
                ->helperText('Custom price = this × the person\'s role multiplier + role surcharge.'),
            TextInput::make('duration_minutes')->numeric()->suffix('min'),
            TextInput::make('sort_order')->numeric()->default(0),
            Textarea::make('description')->rows(2)->columnSpanFull(),
            Toggle::make('is_active')->default(true)->label('Visible to clients'),
        ]);
    }
}
