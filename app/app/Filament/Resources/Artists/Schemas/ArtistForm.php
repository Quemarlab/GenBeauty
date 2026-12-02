<?php

namespace App\Filament\Resources\Artists\Schemas;

use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ArtistForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->required(),
            TextInput::make('role')->placeholder('Senior Make-up Artist'),
            TextInput::make('instagram')->prefix('@'),
            TextInput::make('sort_order')->numeric()->default(0),
            SpatieMediaLibraryFileUpload::make('photo')->collection('photo')->image()->imageEditor(),
            Textarea::make('bio')->rows(5)->columnSpanFull(),
            Toggle::make('is_active')->default(true)->label('Visible on website'),
        ]);
    }
}
