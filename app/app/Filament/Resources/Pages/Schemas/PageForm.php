<?php

namespace App\Filament\Resources\Pages\Schemas;

use App\Filament\Support\SeoSection;
use Filament\Forms\Components\Builder;
use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Page')->columnSpanFull()->schema([
                TextInput::make('title')->required(),
                TextInput::make('slug')->required()->helperText('The web address, e.g. "about" → /about'),
                Toggle::make('is_published')->default(true),
            ])->columns(3),
            Section::make('Content blocks')->columnSpanFull()->description('Add, reorder and edit blocks — no code needed.')->schema([
                Builder::make('blocks')->label('')->collapsible()->blockNumbers(false)->blocks([
                    Block::make('text')->label('Text section')->icon('heroicon-o-document-text')->schema([
                        TextInput::make('heading'),
                        RichEditor::make('body'),
                    ]),
                    Block::make('image_text')->label('Image + text')->icon('heroicon-o-photo')->schema([
                        FileUpload::make('image')->image()->disk('public')->directory('pages'),
                        TextInput::make('heading'),
                        RichEditor::make('body'),
                        Toggle::make('image_right')->label('Image on the right'),
                    ]),
                    Block::make('cta')->label('Call to action')->icon('heroicon-o-megaphone')->schema([
                        TextInput::make('heading')->required(),
                        TextInput::make('text'),
                        TextInput::make('button_label')->default('Book now'),
                        TextInput::make('button_url')->default('/contact'),
                    ]),
                    Block::make('faq')->label('FAQ')->icon('heroicon-o-question-mark-circle')->schema([
                        TextInput::make('heading')->default('Frequently asked questions'),
                        Repeater::make('items')->schema([
                            TextInput::make('question')->required(),
                            Textarea::make('answer')->required(),
                        ])->collapsible(),
                    ]),
                ]),
            ]),
            SeoSection::make()->columnSpanFull(),
        ]);
    }
}
