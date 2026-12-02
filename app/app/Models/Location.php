<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

/** A place clients can come to: a shop (permanent) or a site (temporary / partner venue). */
class Location extends Model implements HasMedia
{
    use HasSlug, InteractsWithMedia;

    protected $fillable = ['type', 'name', 'slug', 'address', 'city', 'lat', 'lng', 'phone', 'hours', 'description', 'is_active', 'sort_order'];

    protected $casts = ['is_active' => 'boolean', 'lat' => 'float', 'lng' => 'float'];

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()->generateSlugsFrom('name')->saveSlugsTo('slug');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('image')->singleFile();
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('card')->width(800)->format('webp')->nonQueued();
    }

    public function scopeActive($q)
    {
        return $q->where('is_active', true)->orderBy('sort_order');
    }

    /** Minimal public payload for the maps JavaScript. */
    public function toMap(): array
    {
        return [
            'id' => $this->id, 'type' => $this->type, 'name' => $this->name, 'address' => $this->address, 'city' => $this->city,
            'lat' => $this->lat, 'lng' => $this->lng, 'phone' => $this->phone, 'hours' => $this->hours,
            'image' => $this->getFirstMediaUrl('image', 'card') ?: null,
        ];
    }
}
