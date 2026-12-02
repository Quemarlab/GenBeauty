<?php

namespace App\Filament\Resources\Services\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ServicesTable
{
    public static function configure(Table $table): Table
    {
        return $table->defaultSort('sort_order')->reorderable('sort_order')->columns([
            SpatieMediaLibraryImageColumn::make('image')->collection('image')->conversion('card')->square(),
            TextColumn::make('name')->searchable(),
            TextColumn::make('category')->badge(),
            TextColumn::make('price_from')->formatStateUsing(fn ($state) => $state ? rwf($state) : '—'),
            TextColumn::make('duration_minutes')->suffix(' min'),
            IconColumn::make('is_featured')->boolean()->label('Home'),
            IconColumn::make('is_active')->boolean()->label('Visible'),
        ])->recordActions([EditAction::make()])
          ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
