<?php

namespace App\Filament\Resources\Bookings\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

/** Read-only payment history (who received what, when). New payments go through the "Record payment" action. */
class PaymentsRelationManager extends RelationManager
{
    protected static string $relationship = 'payments';

    protected static ?string $title = 'Payments';

    public static function canViewForRecord($ownerRecord, string $pageClass): bool
    {
        return (bool) auth()->user()?->hasAnyRole(['admin', 'manager', 'accountant']);
    }

    public function table(Table $table): Table
    {
        return $table->defaultSort('paid_at', 'desc')->columns([
            TextColumn::make('paid_at')->dateTime('M j, H:i'),
            TextColumn::make('amount')->formatStateUsing(fn ($s) => rwf($s))->weight('bold'),
            TextColumn::make('method')->badge(),
            TextColumn::make('reference'),
            TextColumn::make('receiver.name')->label('Received by'),
            TextColumn::make('status')->badge(),
        ]);
    }
}
