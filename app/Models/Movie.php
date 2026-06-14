<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Movie extends Model
{
    protected $fillable = [
        'title', 'original_title', 'description', 'poster', 'banner', 'trailer_url',
        'duration', 'age_rating', 'country', 'release_year', 'director',
        'cast', 'rating', 'ratings_count', 'status',
    ];

    public function genres(): BelongsToMany
    {
        return $this->belongsToMany(Genre::class);
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(Session::class);
    }

    public function tickets(): HasManyThrough
    {
        return $this->hasManyThrough(Ticket::class, Session::class);
    }

    public function ratings(): HasMany
    {
        return $this->hasMany(Rating::class);
    }

    public function favorites(): HasMany
    {
        return $this->hasMany(Favorite::class);
    }

    public function watchHistories(): HasMany
    {
        return $this->hasMany(WatchHistory::class);
    }

    public function getDurationFormattedAttribute(): string
    {
        $hours   = intdiv($this->duration, 60);
        $minutes = $this->duration % 60;
        return $hours > 0 ? "{$hours} ч {$minutes} мин" : "{$minutes} мин";
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'coming_soon' => 'Скоро в кино',
            'now_showing' => 'Сейчас в кино',
            'archived'    => 'Архив',
            default       => '',
        };
    }
}
