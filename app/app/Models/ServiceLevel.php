<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Custom pricing tier, e.g. Basic / Advanced / Ceremony — a base price per person. */
class ServiceLevel extends Model
{
    protected $fillable = ['name', 'description', 'price', 'duration_minutes', 'is_active', 'sort_order'];

    protected $casts = ['is_active' => 'boolean'];

    public function scopeActive($q)
    {
        return $q->where('is_active', true)->orderBy('sort_order');
    }
}
