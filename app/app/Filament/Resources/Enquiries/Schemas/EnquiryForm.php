<?php

namespace App\Filament\Resources\Enquiries\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class EnquiryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->disabled(),
            TextInput::make('email')->disabled(),
            TextInput::make('phone')->disabled(),
            TextInput::make('service')->disabled(),
            Textarea::make('message')->disabled()->rows(6)->columnSpanFull(),
            Select::make('status')->options(['new' => 'New', 'contacted' => 'Contacted', 'closed' => 'Closed'])->required(),
        ]);
    }
}
