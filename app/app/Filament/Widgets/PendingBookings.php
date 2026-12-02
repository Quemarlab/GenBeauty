<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

/** "Needs attention": bookings waiting for a decision, soonest first. */
class PendingBookings extends TableWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Needs your attention — pending bookings';

    public static function canView(): bool
    {
        return (bool) auth()->user()?->hasAnyRole(['admin', 'manager', 'accountant']);
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(fn () => Booking::query()->where('status', 'pending')->orderBy('event_date'))
            ->paginated(false)->defaultPaginationPageOption(6)
            ->emptyStateHeading('All caught up')->emptyStateDescription('No bookings are waiting for confirmation.')
            ->columns([
                TextColumn::make('reference')->weight('bold'),
                TextColumn::make('customer_name')->label('Client')->description(fn (Booking $b) => $b->customer_phone),
                TextColumn::make('event_date')->date('D, M j')->badge()->color(fn (Booking $b) => $b->event_date->isPast() ? 'danger' : ($b->event_date->diffInDays(now()) <= 3 ? 'warning' : 'gray')),
                TextColumn::make('kind')->badge()->formatStateUsing(fn ($s) => $s === 'request' ? 'Quote request' : 'Booking'),
                TextColumn::make('total')->formatStateUsing(fn ($s) => rwf($s)),
            ])
            ->recordActions([
                Action::make('confirm')->label('Confirm')->icon('heroicon-o-check')->color('success')->requiresConfirmation()
                    ->visible(fn () => auth()->user()?->hasAnyRole(['admin', 'manager']))
                    ->action(fn (Booking $b) => $b->update(['status' => 'confirmed'])),
                Action::make('open')->label('Open')->url(fn (Booking $b) => url('/admin/bookings/'.$b->id.'/edit')),
            ]);
    }
}
