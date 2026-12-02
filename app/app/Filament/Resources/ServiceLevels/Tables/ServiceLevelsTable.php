<?php

namespace App\Filament\Resources\ServiceLevels\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ServiceLevelsTable
{
    public static function configure(Table $table): Table
    {
        return $table->defaultSort('sort_order')->reorderable('sort_order')->columns([
            TextColumn::make('name')->searchable(),
            TextColumn::make('price')->label('Per person')->formatStateUsing(fn ($s) => rwf($s)),
            TextColumn::make('duration_minutes')->suffix(' min'),
            IconColumn::make('is_active')->boolean()->label('Visible'),
        ])->recordActions([EditAction::make()])
          ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
