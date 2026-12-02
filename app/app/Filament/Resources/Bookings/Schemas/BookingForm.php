<?php

namespace App\Filament\Resources\Bookings\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\HtmlString;

/**
 * Who can change what:
 *  - admin / manager : everything
 *  - artist          : status only, on bookings assigned to them
 *  - accountant      : read-only here; takes payments with the "Record payment" action
 * Disabled Filament fields are not saved, so this is enforced on the server, not just hidden in the UI.
 */
class BookingForm
{
    private static function manages(): bool
    {
        return (bool) auth()->user()?->hasAnyRole(['admin', 'manager']);
    }

    public static function configure(Schema $schema): Schema
    {
        $manages = fn () => self::manages();
        $locked = fn () => ! self::manages();

        return $schema->components([
            Section::make('Status & team')->columnSpanFull()->schema([
                TextEntry::make('reference')->label('Reference')->state(fn ($record) => $record?->reference ?? 'Assigned on save')->weight('bold')->copyable(),
                Select::make('status')->options(['pending' => 'Pending', 'confirmed' => 'Confirmed', 'completed' => 'Completed', 'cancelled' => 'Cancelled'])->default('pending')->required()
                    ->disabled(fn () => ! auth()->user()?->hasAnyRole(['admin', 'manager', 'artist'])),
                Select::make('kind')->options(['booking' => 'Booking', 'request' => 'Quote request'])->default('booking')->required()->disabled($locked),
                Select::make('staff')->label('Assigned artists / staff')->relationship('staff', 'name', fn ($query) => $query->role(['artist', 'manager', 'admin']))
                    ->multiple()->preload()->searchable()->disabled($locked)->columnSpanFull(),
            ])->columns(3),

            Section::make('Customer')->columnSpanFull()->schema([
                TextInput::make('customer_name')->required(),
                TextInput::make('customer_email')->email()->required(),
                TextInput::make('customer_phone')->tel()->required(),
            ])->columns(3)->disabled($locked),

            Section::make('Appointment')->columnSpanFull()->schema([
                DatePicker::make('event_date')->required(),
                TimePicker::make('event_time')->seconds(false),
                Select::make('mode')->options(['studio' => 'Client comes to shop / site', 'home' => 'We travel to client'])->required()->live(),
                Select::make('location_id')->label('Shop / site')->relationship('location', 'name')->searchable()->preload()
                    ->visible(fn ($get) => $get('mode') === 'studio'),
                TextInput::make('address')->label('Client address')->visible(fn ($get) => $get('mode') === 'home')->columnSpan(2),
                TextInput::make('lat')->numeric()->visible(fn ($get) => $get('mode') === 'home'),
                TextInput::make('lng')->numeric()->visible(fn ($get) => $get('mode') === 'home'),
                TextEntry::make('where')->label('Location')->columnSpanFull()->visible(fn ($record) => (bool) $record?->mapsLink())
                    ->state(fn ($record): Htmlable => new HtmlString(
                        ($record?->mode === 'home' ? ($record->in_kigali ? '✅ Inside Kigali' : '📍 Outside Kigali').' — ' : '')
                        .e($record?->address).' · <a class="text-primary-600 underline" target="_blank" rel="noopener" href="'.e($record?->mapsLink()).'">Open in Google Maps</a>'
                    )),
                Textarea::make('notes')->rows(3)->columnSpanFull(),
            ])->columns(3)->disabled($locked),

            Section::make('Price (RWF)')->columnSpanFull()->description('Locked to what the client was quoted. Managers can override if a deal was negotiated.')->schema([
                Select::make('pricing_type')->options(['package' => 'Package', 'custom' => 'Custom'])->required(),
                Select::make('package_id')->relationship('package', 'name')->searchable()->preload(),
                TextInput::make('people_count')->numeric()->minValue(1)->default(1),
                TextInput::make('subtotal')->numeric()->prefix('RWF')->default(0),
                TextInput::make('discount')->numeric()->prefix('RWF')->default(0),
                TextInput::make('travel_fee')->numeric()->prefix('RWF')->default(0),
                TextInput::make('total')->numeric()->prefix('RWF')->default(0)->required(),
                TextEntry::make('breakdown')->label('Breakdown')->columnSpanFull()->visible(fn ($record) => ! empty($record?->items['lines']))
                    ->state(function ($record): Htmlable {
                        $rows = collect($record->items['lines'])->map(fn ($l) => '<tr><td class="pr-6 py-1">'.e($l['label']).' <span class="text-gray-500">'.e($l['detail'] ?? '').'</span></td><td class="py-1 text-right">'.e(rwf($l['amount'])).'</td></tr>')->implode('');

                        return new HtmlString('<table class="text-sm">'.$rows.'</table>');
                    }),
            ])->columns(4)->disabled($locked)->collapsible(),

            Section::make('Payment')->columnSpanFull()->schema([
                TextEntry::make('payment_summary')->label('Paid so far')->state(fn ($record) => $record ? rwf($record->paid_amount).' of '.rwf($record->total).' · balance '.rwf($record->balance) : '—'),
                TextEntry::make('payment_status')->badge()->color(fn ($state) => match ($state) { 'paid' => 'success', 'partial' => 'warning', default => 'danger' }),
            ])->columns(2)->visible(fn ($record) => (bool) $record),
        ]);
    }
}
