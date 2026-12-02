<?php

namespace App\Filament\Resources\Testimonials\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class TestimonialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->required(),
            TextInput::make('role')->placeholder('Bride, Photoshoot client…'),
            Textarea::make('quote')->required()->rows(4)->columnSpanFull(),
            TextInput::make('rating')->numeric()->minValue(1)->maxValue(5)->default(5),
            TextInput::make('sort_order')->numeric()->default(0),
            Toggle::make('is_published')->default(true)->label('Visible on website'),
        ]);
    }
}
