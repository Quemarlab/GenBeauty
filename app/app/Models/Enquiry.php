<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    protected $fillable = ['name', 'email', 'phone', 'service', 'message', 'status', 'ip'];

    protected static function booted(): void
    {
        static::created(fn (Enquiry $e) => \App\Services\Notices::enquiryCreated($e));
    }
}
