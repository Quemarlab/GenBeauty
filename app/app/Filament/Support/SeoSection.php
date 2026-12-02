<?php

namespace App\Filament\Support;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;

/** Reusable "Search engine (SEO)" block so every content type is editable the same way. */
class SeoSection
{
    public static function make(): Section
    {
        return Section::make('Search engine (SEO)')
            ->description('Leave blank to auto-generate from the content. Google shows ~60 characters of title and ~155 of description.')
            ->collapsed()
            ->schema([
                TextInput::make('meta_title')->maxLength(70)->helperText('Shown as the clickable title in Google.'),
                Textarea::make('meta_description')->rows(2)->maxLength(160)->helperText('Shown under the title in Google.'),
            ]);
    }
}
