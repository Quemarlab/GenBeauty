<?php

namespace App\Services;

use App\Models\{Booking, Location, User};
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingService
{
    public function __construct(private PriceCalculator $prices, private Geo $geo) {}

    public function create(array $data, ?string $ip = null): Booking
    {
        $location = null;
        if ($data['mode'] === 'studio') {
            $location = Location::active()->find($data['location_id'] ?? 0)
                ?? throw ValidationException::withMessages(['location_id' => 'Please choose where you would like to come.']);
        }

        // Always recompute on the server — never trust totals sent by the browser.
        $quote = $this->prices->quote($data + ['lat' => $data['lat'] ?? null, 'lng' => $data['lng'] ?? null]);

        $distance = null;
        if ($data['mode'] === 'home' && ($nearest = Location::active()->where('type', 'shop')->get()->map(
            fn ($l) => $this->geo->distanceKm($l->lat, $l->lng, (float) $data['lat'], (float) $data['lng'])
        )->min())) {
            $distance = $nearest;
        }

        $booking = DB::transaction(fn () => Booking::create([
            'kind' => $data['kind'],
            'customer_name' => $data['customer_name'], 'customer_email' => strtolower($data['customer_email']), 'customer_phone' => $data['customer_phone'],
            'mode' => $data['mode'], 'location_id' => $location?->id,
            'address' => $data['mode'] === 'home' ? ($data['address'] ?? null) : $location->address,
            'lat' => $data['mode'] === 'home' ? $data['lat'] : $location->lat,
            'lng' => $data['mode'] === 'home' ? $data['lng'] : $location->lng,
            'in_kigali' => $quote['in_kigali'], 'distance_km' => $distance,
            'pricing_type' => $data['pricing_type'], 'package_id' => $data['pricing_type'] === 'package' ? $data['package_id'] : null,
            'people_count' => $quote['people'],
            'items' => ['lines' => $quote['lines'], 'discount_percent' => $quote['discount_percent'], 'duration_minutes' => $quote['duration_minutes']],
            'subtotal' => $quote['subtotal'], 'discount' => $quote['discount'], 'travel_fee' => $quote['travel_fee'], 'total' => $quote['total'],
            'usd_rate' => $quote['usd_rate'],
            'event_date' => $data['event_date'], 'event_time' => $data['event_time'] ?? null, 'notes' => $data['notes'] ?? null,
            'ip' => $ip,
        ]));

        // Ping the team inside the admin portal (bell icon). Email/SMS can be added here later.
        $recipients = User::role(['admin', 'manager', 'accountant'])->get();
        if ($recipients->isNotEmpty()) {
            Notification::make()
                ->title(($booking->kind === 'request' ? 'New quote request ' : 'New booking ').$booking->reference)
                ->body($booking->customer_name.' · '.$booking->event_date->format('M j').' · RWF '.number_format($booking->total))
                ->icon('heroicon-o-calendar-days')
                ->sendToDatabase($recipients);
        }

        return $booking;
    }
}
