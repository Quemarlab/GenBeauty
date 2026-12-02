<?php

namespace App\Filament\Resources\Bookings\Tables;

use App\Models\Booking;
use App\Models\Payment;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class BookingsTable
{
    public static function configure(Table $table): Table
    {
        return $table->defaultSort('event_date', 'desc')->columns([
            TextColumn::make('reference')->searchable()->copyable()->weight('bold'),
            TextColumn::make('customer_name')->label('Client')->searchable()->description(fn (Booking $b) => $b->customer_phone),
            TextColumn::make('event_date')->date('D, M j Y')->sortable()->description(fn (Booking $b) => $b->event_time ? substr($b->event_time, 0, 5) : null),
            TextColumn::make('mode')->badge()->formatStateUsing(fn ($s) => $s === 'home' ? 'We travel' : 'At shop/site')
                ->description(fn (Booking $b) => $b->mode === 'home' ? ($b->in_kigali ? 'In Kigali' : 'Outside Kigali') : $b->location?->name),
            TextColumn::make('people_count')->label('People'),
            TextColumn::make('total')->formatStateUsing(fn ($s) => rwf($s))->sortable()->description(fn (Booking $b) => $b->balance > 0 ? 'Due '.rwf($b->balance) : null),
            TextColumn::make('payment_status')->badge()->color(fn ($s) => match ($s) { 'paid' => 'success', 'partial' => 'warning', default => 'danger' }),
            TextColumn::make('status')->badge()->color(fn ($s) => match ($s) { 'confirmed' => 'info', 'completed' => 'success', 'cancelled' => 'gray', default => 'warning' }),
            TextColumn::make('staff.name')->label('Team')->badge()->placeholder('Unassigned'),
        ])->filters([
            SelectFilter::make('status')->options(['pending' => 'Pending', 'confirmed' => 'Confirmed', 'completed' => 'Completed', 'cancelled' => 'Cancelled']),
            SelectFilter::make('payment_status')->options(['unpaid' => 'Unpaid', 'partial' => 'Partly paid', 'paid' => 'Paid']),
            SelectFilter::make('mode')->options(['studio' => 'At shop/site', 'home' => 'We travel']),
            SelectFilter::make('kind')->options(['booking' => 'Bookings', 'request' => 'Quote requests']),
        ])->recordActions([
            self::recordPayment(),
            EditAction::make()->label('Open'),
        ]);
    }

    /** Cashier flow: money taken at the shop or on site is recorded here, with who took it and when. */
    public static function recordPayment(): Action
    {
        return Action::make('recordPayment')
            ->label('Record payment')->icon('heroicon-o-banknotes')->color('success')
            ->visible(fn (Booking $b) => $b->balance > 0 && $b->status !== 'cancelled' && auth()->user()?->hasAnyRole(['admin', 'manager', 'accountant']))
            ->schema(fn (Booking $b) => [
                TextInput::make('amount')->label('Amount received (RWF)')->numeric()->required()->prefix('RWF')->minValue(1)->maxValue($b->balance)->default($b->balance)
                    ->helperText('Balance due: '.rwf($b->balance)),
                Select::make('method')->options(['cash' => 'Cash', 'momo' => 'Mobile Money', 'card' => 'Card (POS)', 'bank' => 'Bank transfer', 'other' => 'Other'])->default('cash')->required(),
                TextInput::make('reference')->label('Receipt / transaction no.'),
                Textarea::make('notes')->rows(2),
            ])
            ->action(function (Booking $b, array $data) {
                Payment::create($data + ['booking_id' => $b->id, 'status' => 'completed', 'received_by' => auth()->id(), 'paid_at' => now()]);
                Notification::make()->title('Payment recorded')->body(rwf($data['amount']).' for '.$b->reference)->success()->send();
            });
    }
}
