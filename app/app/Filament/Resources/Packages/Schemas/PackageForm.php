<?php

namespace App\Filament\Resources\Packages\Schemas;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PackageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Package')->columnSpanFull()->schema([
                TextInput::make('name')->required()->placeholder('Bridal Signature'),
                TextInput::make('tagline')->placeholder('The full wedding-day experience'),
                TextInput::make('price')->label('Price (RWF)')->numeric()->required()->prefix('RWF')->minValue(0),
                TextInput::make('people_included')->numeric()->default(1)->minValue(1)->required()->helperText('How many people this price covers.'),
                TextInput::make('extra_person_price')->label('Price per extra person (RWF)')->numeric()->prefix('RWF')->helperText('Leave empty to NOT allow extra people on this package.'),
                TextInput::make('duration_minutes')->numeric()->suffix('min'),
                Textarea::make('description')->rows(3)->columnSpanFull(),
                Repeater::make('includes')->label('What is included')->simple(TextInput::make('item')->required())->addActionLabel('Add item')->columnSpanFull()->reorderable(),
                Toggle::make('is_featured')->label('Highlight as "Most popular"'),
                Toggle::make('is_active')->default(true)->label('Visible to clients'),
                TextInput::make('sort_order')->numeric()->default(0),
            ])->columns(2),
        ]);
    }
}
