<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Motorcycle extends Model
{
    protected $fillable = [
        'sku',
        'slug',
        'name',
        'brand',
        'year',
        'odometer',
        'transmission',
        'transmission_short',
        'engine_cc',
        'engine_cc_short',
        'color',
        'plate_number',
        'plate_region',
        'tax_status',
        'key_info',
        'frame_number',
        'engine_number',
        'ownership_status',
        'completeness',
        'location',
        'buy_price',
        'sell_price',
        'is_negotiable',
        'stock',
        'status',
        'description',
        'main_image',
        'gallery_images',
        'stnk_image',
        'bpkb_image',
        'sold_at',
    ];

    protected function casts(): array
    {
        return [
            'gallery_images' => 'array',
            'is_negotiable' => 'boolean',
            'sold_at' => 'date',
        ];
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->sell_price, 0, ',', '.');
    }

    public function getFormattedBuyPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->buy_price, 0, ',', '.');
    }

    public function getFormattedOdometerAttribute(): string
    {
        return number_format($this->odometer, 0, ',', '.') . ' km';
    }

    public function getProfitAttribute(): int
    {
        return (int) ($this->sell_price - $this->buy_price);
    }

    public function getMarginPercentAttribute(): float
    {
        if ($this->sell_price <= 0) {
            return 0.0;
        }
        return round((($this->sell_price - $this->buy_price) / $this->sell_price) * 100, 1);
    }

    public function getInstallmentEstimateAttribute(): string
    {
        $estimate = (int) round(($this->sell_price * 0.8) / 24 / 10000) * 10000;
        return 'Rp ' . number_format($estimate / 1000, 0, ',', '.') . ' rb/bln';
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'tersedia' => 'TERSEDIA',
            'dibooking' => 'DIBOOKING',
            'terjual' => 'TERJUAL',
            default => strtoupper($this->status),
        };
    }

    public function getImageUrlAttribute(): string
    {
        if (str_starts_with($this->main_image, 'http')) {
            return $this->main_image;
        }
        return asset($this->main_image);
    }

    public function getGalleryUrlsAttribute(): array
    {
        $images = $this->gallery_images ?: [$this->main_image];
        return array_map(fn ($img) => str_starts_with($img, 'http') ? $img : asset($img), $images);
    }
}
