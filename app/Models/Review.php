<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'reviewer_name', 'location', 'rating',
        'review_text', 'menu_tag', 'source', 'is_visible',
    ];

    protected $casts = [
        'is_visible' => 'boolean',
    ];

    public function getStarsAttribute(): string
    {
        return str_repeat('★', $this->rating) . str_repeat('☆', 5 - $this->rating);
    }

    public function scopeVisible($query)
    {
        return $query->where('is_visible', true);
    }
}
