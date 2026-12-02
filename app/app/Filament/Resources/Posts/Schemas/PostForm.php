<?php

namespace App\Filament\Resources\Posts\Schemas;

use App\Filament\Support\SeoSection;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Article')->columnSpanFull()->schema([
                TextInput::make('title')->required()->maxLength(160),
                TextInput::make('slug')->helperText('Leave blank to auto-generate from the title.')->maxLength(180),
                Textarea::make('excerpt')->rows(2)->maxLength(400)->helperText('Short summary shown on the blog list.'),
                SpatieMediaLibraryFileUpload::make('cover')->collection('cover')->image()->imageEditor()->helperText('Landscape image, at least 1600px wide.'),
                RichEditor::make('content')->required()->columnSpanFull()
                    ->fileAttachmentsDisk('public')->fileAttachmentsDirectory('blog-attachments'),
            ])->columns(2),
            Section::make('Publishing')->columnSpanFull()->schema([
                Select::make('post_category_id')->label('Category')->relationship('category', 'name')->searchable()->preload()
                    ->createOptionForm([TextInput::make('name')->required()]),
                Select::make('status')->options(['draft' => 'Draft', 'published' => 'Published'])->default('draft')->required(),
                DateTimePicker::make('published_at')->helperText('Set a future date to schedule the post.'),
                Select::make('user_id')->label('Author')->relationship('author', 'name')->default(fn () => auth()->id()),
            ])->columns(2),
            SeoSection::make()->columnSpanFull(),
        ]);
    }
}
