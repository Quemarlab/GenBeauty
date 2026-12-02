<?php

namespace App\Filament\Resources\Locations\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class LocationsTable
{
    public static function configure(Table $table): Table
    {
        return $table->defaultSort('sort_order')->reorderable('sort_order')->columns([
            TextColumn::make('name')->searchable(),
            TextColumn::make('type')->badge()->color(fn ($s) => $s === 'shop' ? 'primary' : 'warning'),
            TextColumn::make('address')->limit(40),
            TextColumn::make('phone'),
            IconColumn::make('is_active')->boolean()->label('Visible'),
        ])->recordActions([EditAction::make()])
          ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
