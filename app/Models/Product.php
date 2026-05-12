<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'name',
        'description',
        'image',
        'price',
        'old_price',
        'volume_prices',
        'currency',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'name' => 'array',
            'description' => 'array',
            'price' => 'decimal:2',
            'old_price' => 'decimal:2',
            'volume_prices' => 'array',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get translated name for current locale.
     */
    public function getTranslatedNameAttribute(): string
    {
        $locale = app()->getLocale();
        return $this->name[$locale] ?? $this->name['ar'] ?? '';
    }

    /**
     * Get translated description for current locale.
     */
    public function getTranslatedDescriptionAttribute(): string
    {
        $locale = app()->getLocale();
        return $this->description[$locale] ?? $this->description['ar'] ?? '';
    }

    /**
     * Get the full image URL correctly.
     */
    public function getImageUrlAttribute(): string
    {
        return $this->optimizedImage(800);
    }

    public function optimizedImage(int $width = 800, int $quality = 80): string
    {
        if (!$this->image) {
            return '';
        }
        if (str_contains($this->image, 'res.cloudinary.com')) {
            return preg_replace(
                '#/upload/(v\d+/)#',
                '/upload/f_auto,q_auto,w_' . $width . '/$1',
                $this->image
            );
        }
        if (str_starts_with($this->image, 'http')) {
            return $this->image;
        }
        if (str_starts_with($this->image, 'assets/')) {
            return asset($this->image);
        }
        return asset('storage/' . $this->image);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
