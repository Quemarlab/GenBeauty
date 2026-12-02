<?php

namespace App\Filament\Resources\GalleryItems\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class GalleryItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            SpatieMediaLibraryFileUpload::make('image')->collection('image')->image()->imageEditor()->required()->label('Photo'),
            SpatieMediaLibraryFileUpload::make('before')->collection('before')->image()->label('"Before" photo (optional)')
                ->helperText('Add one to show a before/after slider.'),
            Select::make('album_id')->label('Album')->relationship('album', 'title')->searchable()->preload(),
            TextInput::make('title'),
            TextInput::make('alt_text')->helperText('Describe the photo — good for accessibility and Google Images.'),
            TextInput::make('caption'),
            TextInput::make('sort_order')->numeric()->default(0),
            Toggle::make('is_featured')->label('Show on home page'),
            Toggle::make('is_active')->default(true)->label('Visible on website'),
        ]);
    }
}
