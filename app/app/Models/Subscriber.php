<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subscriber extends Model
{
    protected $fillable = ['email', 'subscribed_at', 'consent_at', 'consent_version'];

    protected $casts = ['subscribed_at' => 'datetime'];
}
