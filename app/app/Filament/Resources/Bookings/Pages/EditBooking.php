<?php

namespace App\Filament\Resources\Bookings\Pages;

use App\Filament\Resources\Bookings\BookingResource;
use App\Models\User;
use App\Services\Notices;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditBooking extends EditRecord
{
    protected static string $resource = BookingResource::class;

    /** @var array<int> staff ids before the save, to find who was newly assigned */
    private array $staffBefore = [];

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()->visible(fn () => BookingResource::canDelete($this->record)),
        ];
    }

    protected function beforeSave(): void
    {
        $this->staffBefore = $this->record->staff()->pluck('users.id')->all();
    }

    /** Newly assigned artists get a bell notification + email straight away. */
    protected function afterSave(): void
    {
        $new = array_diff($this->record->staff()->pluck('users.id')->all(), $this->staffBefore);
        foreach (User::whereIn('id', $new)->get() as $artist) {
            Notices::assigned($this->record, $artist);
        }
    }
}
