<?php

namespace App\Filament\Resources\Services\Schemas;

use App\Filament\Support\SeoSection;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Service')->columnSpanFull()->schema([
                TextInput::make('name')->required(),
                TextInput::make('slug')->helperText('Auto-generated if blank.'),
                TextInput::make('category')->helperText('e.g. Bridal, Events, Learn — used to group services.'),
                TextInput::make('price_from')->numeric()->prefix('RWF')->label('Starting price (RWF)'),
                TextInput::make('duration_minutes')->numeric()->suffix('min'),
                TextInput::make('sort_order')->numeric()->default(0),
                Textarea::make('short_description')->rows(2)->maxLength(300)->columnSpanFull(),
                SpatieMediaLibraryFileUpload::make('image')->collection('image')->image()->imageEditor()->columnSpanFull(),
                RichEditor::make('description')->columnSpanFull(),
                Toggle::make('is_featured')->label('Show on home page'),
                Toggle::make('is_active')->default(true)->label('Visible on website'),
            ])->columns(3),
            SeoSection::make()->columnSpanFull(),
        ]);
    }
}
