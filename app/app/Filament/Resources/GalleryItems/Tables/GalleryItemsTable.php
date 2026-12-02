<?php

namespace App\Filament\Resources\GalleryItems\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class GalleryItemsTable
{
    public static function configure(Table $table): Table
    {
        return $table->defaultSort('sort_order')->reorderable('sort_order')->columns([
            SpatieMediaLibraryImageColumn::make('image')->collection('image')->conversion('thumb')->square(),
            TextColumn::make('title')->searchable(),
            TextColumn::make('album.title')->badge(),
            IconColumn::make('is_featured')->boolean()->label('Home'),
            IconColumn::make('is_active')->boolean()->label('Visible'),
        ])->filters([SelectFilter::make('album_id')->relationship('album', 'title')->label('Album')])
          ->recordActions([EditAction::make()])
          ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
