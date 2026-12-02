<?php

namespace App\Filament\Resources\Bookings;

use App\Filament\Resources\Bookings\Pages\CreateBooking;
use App\Filament\Resources\Bookings\Pages\EditBooking;
use App\Filament\Resources\Bookings\Pages\ListBookings;
use App\Filament\Resources\Bookings\Schemas\BookingForm;
use App\Filament\Resources\Bookings\Tables\BookingsTable;
use App\Models\Booking;
use BackedEnum;
use UnitEnum;
use App\Filament\Support\RoleAccess;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\Bookings\RelationManagers\PaymentsRelationManager;

class BookingResource extends Resource
{
    use RoleAccess;

    public static function allowedRoles(): array
    {
        return ['manager', 'artist', 'accountant'];
    }

    protected static ?string $model = Booking::class;

    protected static ?string $recordTitleAttribute = 'reference';

    public static function getGloballySearchableAttributes(): array
    {
        return ['reference', 'customer_name', 'customer_email', 'customer_phone'];
    }

    public static function getGlobalSearchResultDetails(\Illuminate\Database\Eloquent\Model $record): array
    {
        return ['Client' => $record->customer_name, 'Date' => $record->event_date->format('M j, Y'), 'Total' => rwf($record->total), 'Status' => ucfirst($record->status)];
    }

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static string|UnitEnum|null $navigationGroup = 'Bookings';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return BookingForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BookingsTable::configure($table);
    }

    /** Artists only ever see bookings assigned to them. */
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->visibleTo(auth()->user());
    }

    public static function getNavigationBadge(): ?string
    {
        $n = Booking::where('status', 'pending')->visibleTo(auth()->user())->count();

        return $n ? (string) $n : null;
    }

    public static function canDelete($record): bool
    {
        return (bool) auth()->user()?->hasAnyRole(['admin', 'manager']);
    }

    public static function canCreate(): bool
    {
        return (bool) auth()->user()?->hasAnyRole(['admin', 'manager', 'accountant']);
    }

    public static function getRelations(): array
    {
        return [
            PaymentsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBookings::route('/'),
            'create' => CreateBooking::route('/create'),
            'edit' => EditBooking::route('/{record}/edit'),
        ];
    }
}
