<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'description', 'price', 'category',
        'image_url', 'is_available', 'is_popular',
        'is_spicy', 'spicy_level', 'coming_soon',
        'reviews_count', 'rating',
    ];

    protected $casts = [
        'is_available' => 'boolean',
        'is_popular'   => 'boolean',
        'is_spicy'     => 'boolean',
        'coming_soon'  => 'boolean',
        'price'        => 'decimal:2',
        'rating'       => 'decimal:1',
    ];

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getPriceFormattedAttribute(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    public function getSpicyBadgeAttribute(): string
    {
        return match($this->spicy_level) {
            'extra_pedas' => '🌶️🌶️ Extra Pedas',
            'pedas'       => '🌶️ Pedas',
            default       => '',
        };
    }

    public function scopeAvailable($query)
    {
        return $query->where('is_available', true)->where('coming_soon', false);
    }

    public function scopeByCategory($query, string $cat)
    {
        return $query->where('category', $cat);
    }
}
