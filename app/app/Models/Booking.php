<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Booking extends Model
{
    protected $fillable = [
        'reference', 'kind', 'status', 'user_id', 'customer_name', 'customer_email', 'customer_phone',
        'mode', 'location_id', 'address', 'lat', 'lng', 'in_kigali', 'distance_km',
        'pricing_type', 'package_id', 'people_count', 'items', 'subtotal', 'discount', 'travel_fee', 'total', 'usd_rate',
        'event_date', 'event_time', 'notes', 'payment_status', 'paid_amount', 'ip', 'consent_at', 'consent_version',
    ];

    protected $casts = [
        'items' => 'array', 'in_kigali' => 'boolean', 'event_date' => 'date', 'lat' => 'float', 'lng' => 'float',
    ];

    protected static function booted(): void
    {
        static::creating(function (Booking $b) {
            $b->reference ??= static::newReference();
        });

        // Customer is emailed whenever a booking is confirmed / completed / cancelled - from admin, API or anywhere else.
        static::updated(function (Booking $b) {
            if ($b->wasChanged('status')) {
                \App\Services\Notices::bookingStatus($b);
            }
        });
    }

    /** GB-XXXXXX — unambiguous alphabet (no 0/O/1/I) so it can be read over the phone. */
    public static function newReference(): string
    {
        do {
            $ref = 'GB-'.substr(str_shuffle(str_repeat('ABCDEFGHJKLMNPQRSTUVWXYZ23456789', 6)), 0, 6);
        } while (static::where('reference', $ref)->exists());

        return $ref;
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function staff(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'booking_staff')->withTimestamps();
    }

    public function getBalanceAttribute(): int
    {
        return max(0, (int) $this->total - (int) $this->paid_amount);
    }

    /** Recompute paid_amount / payment_status from completed payments (single source of truth). */
    public function syncPayments(): void
    {
        $paid = (int) $this->payments()->where('status', 'completed')->sum('amount');
        $this->forceFill([
            'paid_amount' => $paid,
            'payment_status' => $paid <= 0 ? 'unpaid' : ($paid >= $this->total ? 'paid' : 'partial'),
        ])->save();
    }

    public function mapsLink(): ?string
    {
        return $this->lat && $this->lng ? 'https://www.google.com/maps?q='.$this->lat.','.$this->lng : null;
    }

    public function scopeVisibleTo($q, User $user)
    {
        // Artists only ever see bookings assigned to them.
        if ($user->hasRole('artist') && ! $user->hasAnyRole(['admin', 'manager', 'accountant'])) {
            return $q->whereHas('staff', fn ($s) => $s->where('users.id', $user->id));
        }

        return $q;
    }

    public function __toString(): string
    {
        return Str::upper($this->reference);
    }
}
