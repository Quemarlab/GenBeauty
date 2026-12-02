<?php

namespace App\Filament\Resources\Enquiries\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class EnquiriesTable
{
    public static function configure(Table $table): Table
    {
        return $table->defaultSort('created_at', 'desc')->columns([
            TextColumn::make('name')->searchable(),
            TextColumn::make('email')->searchable()->copyable(),
            TextColumn::make('phone'),
            TextColumn::make('service'),
            TextColumn::make('status')->badge()->color(fn ($s) => match ($s) { 'new' => 'danger', 'contacted' => 'warning', default => 'success' }),
            TextColumn::make('created_at')->since()->sortable(),
        ])->filters([SelectFilter::make('status')->options(['new' => 'New', 'contacted' => 'Contacted', 'closed' => 'Closed'])])
          ->recordActions([EditAction::make()->label('Open')])
          ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
