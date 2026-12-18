<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class RestaurantSetting extends Model
{
    protected $fillable = [
        'restaurant_name',
        'tagline',
        'logo',
        'phone',
        'email',
        'address',
        'opening_hours',
        'map_url',
        'social_links',
        'primary_color',
        'secondary_color',
        'background_color',
        'hero_title',
        'hero_description',
        'hero_image',
        'about_title',
        'about_description',
        'about_image',
    ];

    protected $casts = [
        'social_links' => 'array',
    ];

    protected $appends = [
        'logo_url',
        'hero_image_url',
        'about_image_url',
    ];

    public static function current(): self
    {
        return static::query()->first() ?? new static([
            'restaurant_name' => 'رستوران بهارنارنج',
            'primary_color' => '#293D2F',
            'secondary_color' => '#C87955',
            'background_color' => '#F7F5EF',
        ]);
    }

    public function getLogoUrlAttribute(): ?string
    {
        return $this->logo ? Storage::url($this->logo) : null;
    }

    public function getHeroImageUrlAttribute(): ?string
    {
        return $this->hero_image ? Storage::url($this->hero_image) : null;
    }

    public function getAboutImageUrlAttribute(): ?string
    {
        return $this->about_image ? Storage::url($this->about_image) : null;
    }
}