<?php

namespace App\Filament\Resources\Locations\Schemas;

use App\Filament\Forms\LocationPicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class LocationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Place')->columnSpanFull()->schema([
                Select::make('type')->options(['shop' => 'Shop (permanent)', 'site' => 'Site (pop-up / partner venue)'])->default('shop')->required(),
                TextInput::make('name')->required()->placeholder('GenBeauty Studio — Kimihurura'),
                TextInput::make('address')->placeholder('Street, neighbourhood'),
                TextInput::make('city')->default('Kigali'),
                TextInput::make('phone'),
                TextInput::make('hours')->placeholder('Mon–Sat, 8am – 6pm'),
                Textarea::make('description')->rows(3)->columnSpanFull(),
                SpatieMediaLibraryFileUpload::make('image')->collection('image')->image()->imageEditor()->columnSpanFull(),
                Toggle::make('is_active')->default(true)->label('Visible to clients'),
                TextInput::make('sort_order')->numeric()->default(0),
            ])->columns(2),
            Section::make('Position on the map')->columnSpanFull()->description('Clients see this on the map and get live travel time from where they are.')->schema([
                LocationPicker::make('picker'),
                TextInput::make('lat')->label('Latitude')->numeric()->required()->live(onBlur: true),
                TextInput::make('lng')->label('Longitude')->numeric()->required()->live(onBlur: true),
            ])->columns(2),
        ]);
    }
}
