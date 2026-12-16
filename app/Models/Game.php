<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Game extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'synopsis',
        'release_year',
        'rating',
        'playtime_hours',
        'cover_url',
        'backdrop_url',
        'featured',
        'status',
        'category_id',
    ];

    protected function casts(): array
    {
        return [
            'featured' => 'boolean',
            'rating' => 'float',
            'release_year' => 'integer',
            'playtime_hours' => 'integer',
        ];
    }

    public function getHeroBackdropAttribute(): string
    {
        return $this->backdrop_url ?: $this->cover_url;
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'released' => 'Sorti',
            'upcoming' => 'À venir',
            'early_access' => 'Accès anticipé',
            default => (string) $this->status,
        };
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function platforms(): BelongsToMany
    {
        return $this->belongsToMany(Platform::class);
    }
}
