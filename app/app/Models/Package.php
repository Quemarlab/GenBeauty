<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Package extends Model
{
    use HasSlug;

    protected $fillable = ['name', 'slug', 'tagline', 'description', 'price', 'people_included', 'extra_person_price', 'duration_minutes', 'includes', 'is_featured', 'is_active', 'sort_order'];

    protected $casts = ['includes' => 'array', 'is_featured' => 'boolean', 'is_active' => 'boolean'];

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()->generateSlugsFrom('name')->saveSlugsTo('slug');
    }

    public function scopeActive($q)
    {
        return $q->where('is_active', true)->orderBy('sort_order');
    }
}
