<?php

namespace App\Filament\Resources\Users\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')->searchable(),
            TextColumn::make('email')->searchable()->copyable(),
            TextColumn::make('roles.name')->badge()->label('Role'),
            TextColumn::make('created_at')->since()->label('Added'),
        ])->recordActions([
            EditAction::make(),
            DeleteAction::make()->visible(fn ($record) => $record->id !== auth()->id()),
        ]);
    }
}
