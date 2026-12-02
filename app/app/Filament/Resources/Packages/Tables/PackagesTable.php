<?php

namespace App\Filament\Resources\Packages\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PackagesTable
{
    public static function configure(Table $table): Table
    {
        return $table->defaultSort('sort_order')->reorderable('sort_order')->columns([
            TextColumn::make('name')->searchable(),
            TextColumn::make('price')->formatStateUsing(fn ($s) => rwf($s)),
            TextColumn::make('people_included')->label('People'),
            TextColumn::make('extra_person_price')->label('Extra person')->formatStateUsing(fn ($s) => $s ? rwf($s) : '—'),
            IconColumn::make('is_featured')->boolean()->label('Popular'),
            IconColumn::make('is_active')->boolean()->label('Visible'),
        ])->recordActions([EditAction::make()])
          ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
