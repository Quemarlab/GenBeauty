<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Who is getting made up (Bride, Bridesmaid, Guest…). Adjusts the level price: price × multiplier + surcharge. */
class PersonRole extends Model
{
    protected $fillable = ['name', 'multiplier', 'surcharge', 'is_active', 'sort_order'];

    protected $casts = ['is_active' => 'boolean', 'multiplier' => 'float'];

    public function scopeActive($q)
    {
        return $q->where('is_active', true)->orderBy('sort_order');
    }
}
