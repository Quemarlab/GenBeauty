<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = ['booking_id', 'amount', 'method', 'status', 'reference', 'provider', 'provider_ref', 'notes', 'received_by', 'paid_at'];

    // Mirror the DB defaults so a freshly created model (not yet re-read) already knows its status.
    protected $attributes = ['status' => 'completed', 'method' => 'cash'];

    protected $casts = ['paid_at' => 'datetime'];

    protected static function booted(): void
    {
        // Keep the booking's paid_amount / payment_status in sync no matter how a payment is created, edited or removed
        // (cashier screen today, MoMo / card webhooks tomorrow).
        $sync = fn (Payment $p) => $p->booking?->syncPayments();
        static::saved($sync);
        static::created(function (Payment $p) {
            if ($p->status === 'completed') {
                \App\Services\Notices::paymentReceived($p);
            }
        });
        static::deleted($sync);
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }
}
